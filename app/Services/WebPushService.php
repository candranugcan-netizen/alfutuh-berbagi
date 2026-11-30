<?php

namespace App\Services;

use App\Models\PushSubscription;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class WebPushService
{
    private const P256_SPKI_PREFIX_HEX = '3059301306072a8648ce3d020106082a8648ce3d030107034200';

    /**
     * Ambil atau buat pasangan kunci VAPID (P-256) secara otomatis.
     */
    public function getVapidKeys(): array
    {
        $envPublic = env('VAPID_PUBLIC_KEY');
        $envPrivate = env('VAPID_PRIVATE_PEM');
        if ($envPublic && $envPrivate) {
            return [
                'public_key' => $envPublic,
                'private_pem' => str_replace('\n', "\n", $envPrivate),
            ];
        }

        $path = storage_path('app/vapid_keys.json');
        if (file_exists($path)) {
            $decoded = json_decode((string) file_get_contents($path), true);
            if (!empty($decoded['public_key']) && !empty($decoded['private_pem'])) {
                return $decoded;
            }
        }

        $resource = openssl_pkey_new([
            'curve_name' => 'prime256v1',
            'private_key_type' => OPENSSL_KEYTYPE_EC,
        ]);

        if (!$resource) {
            throw new \RuntimeException('Gagal membuat kunci VAPID OpenSSL.');
        }

        $details = openssl_pkey_get_details($resource);
        $x = str_pad($details['ec']['x'], 32, "\x00", STR_PAD_LEFT);
        $y = str_pad($details['ec']['y'], 32, "\x00", STR_PAD_LEFT);
        $uncompressedPub = "\x04" . $x . $y;

        $privatePem = '';
        openssl_pkey_export($resource, $privatePem);

        $keys = [
            'public_key' => $this->base64UrlEncode($uncompressedPub),
            'private_pem' => $privatePem,
        ];

        $dir = dirname($path);
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        @file_put_contents($path, json_encode($keys, JSON_PRETTY_PRINT));

        return $keys;
    }

    public function getPublicKey(): string
    {
        return $this->getVapidKeys()['public_key'];
    }

    /**
     * Kirim notifikasi Web Push ke seluruh perangkat admin yang berlangganan.
     */
    public function sendToAllAdmins(array $payload): int
    {
        try {
            if (!Schema::hasTable('push_subscriptions')) {
                return 0;
            }

            $subscriptions = PushSubscription::with('user')->get()->filter(function ($sub) {
                return $sub->user && $sub->user->isAdmin();
            });

            if ($subscriptions->isEmpty()) {
                return 0;
            }

            $jsonPayload = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $sentCount = 0;

            foreach ($subscriptions as $subscription) {
                if ($this->sendNotification($subscription, $jsonPayload)) {
                    $sentCount++;
                }
            }

            return $sentCount;
        } catch (\Throwable $e) {
            Log::warning('WebPush sendToAllAdmins error: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Kirim Web Push ke satu subscription tertentu.
     */
    public function sendNotification(PushSubscription $subscription, string $jsonPayload): bool
    {
        try {
            if (!$subscription->public_key || !$subscription->auth_token) {
                return false;
            }

            $keys = $this->getVapidKeys();
            $jwt = $this->createVapidJwt($subscription->endpoint, $keys['private_pem']);
            $encryptedBody = $this->encryptPayload(
                $jsonPayload,
                $subscription->public_key,
                $subscription->auth_token
            );

            $response = Http::withBody($encryptedBody, 'application/octet-stream')
                ->withHeaders([
                    'Authorization' => 'vapid t=' . $jwt . ', k=' . $keys['public_key'],
                    'Content-Encoding' => 'aes128gcm',
                    'TTL' => '86400',
                    'Urgency' => 'high',
                ])
                ->timeout(8)
                ->post($subscription->endpoint);

            if (in_array($response->status(), [404, 410], true)) {
                $subscription->delete();
                return false;
            }

            if (!$response->successful()) {
                Log::warning('WebPush endpoint rejected', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::warning('WebPush sendNotification error: ' . $e->getMessage());
            return false;
        }
    }

    private function createVapidJwt(string $endpoint, string $privatePem): string
    {
        $parts = parse_url($endpoint);
        $audience = ($parts['scheme'] ?? 'https') . '://' . ($parts['host'] ?? '');
        if (!empty($parts['port'])) {
            $audience .= ':' . $parts['port'];
        }

        $fromEmail = config('mail.from.address') ?: 'admin@alfutuh.com';
        $header = $this->base64UrlEncode(json_encode(['typ' => 'JWT', 'alg' => 'ES256']));
        $claims = $this->base64UrlEncode(json_encode([
            'aud' => $audience,
            'exp' => time() + 43200,
            'sub' => 'mailto:' . $fromEmail,
        ]));

        $signingInput = $header . '.' . $claims;
        $privateKey = openssl_pkey_get_private($privatePem);
        if (!$privateKey) {
            throw new \RuntimeException('Kunci privat VAPID tidak valid.');
        }

        $derSignature = '';
        if (!openssl_sign($signingInput, $derSignature, $privateKey, OPENSSL_ALGO_SHA256)) {
            throw new \RuntimeException('Gagal menandatangani JWT VAPID.');
        }

        $rawSignature = $this->derToRawEcdsa($derSignature);
        return $signingInput . '.' . $this->base64UrlEncode($rawSignature);
    }

    private function encryptPayload(string $payload, string $clientPublicKeyB64, string $clientAuthB64): string
    {
        $clientPubRaw = $this->base64UrlDecode($clientPublicKeyB64);
        $authSecret = $this->base64UrlDecode($clientAuthB64);

        if (strlen($clientPubRaw) !== 65 || strlen($authSecret) !== 16) {
            throw new \InvalidArgumentException('Kunci subscription Web Push tidak valid.');
        }

        $ephemeralKey = openssl_pkey_new([
            'curve_name' => 'prime256v1',
            'private_key_type' => OPENSSL_KEYTYPE_EC,
        ]);
        $ephemeralDetails = openssl_pkey_get_details($ephemeralKey);
        $serverPubRaw = "\x04"
            . str_pad($ephemeralDetails['ec']['x'], 32, "\x00", STR_PAD_LEFT)
            . str_pad($ephemeralDetails['ec']['y'], 32, "\x00", STR_PAD_LEFT);

        $clientDer = hex2bin(self::P256_SPKI_PREFIX_HEX) . $clientPubRaw;
        $clientPem = "-----BEGIN PUBLIC KEY-----\n"
            . chunk_split(base64_encode($clientDer), 64, "\n")
            . "-----END PUBLIC KEY-----\n";
        $clientPubKey = openssl_pkey_get_public($clientPem);
        if (!$clientPubKey) {
            throw new \RuntimeException('Gagal memuat public key perangkat klien.');
        }

        $sharedSecret = openssl_pkey_derive($clientPubKey, $ephemeralKey, 32);
        if ($sharedSecret === false) {
            throw new \RuntimeException('Gagal menurunkan shared secret ECDH.');
        }

        $salt = random_bytes(16);
        $ikm = hash_hkdf('sha256', $sharedSecret, 32, "WebPush: info\x00" . $clientPubRaw . $serverPubRaw, $authSecret);
        $cek = hash_hkdf('sha256', $ikm, 16, "Content-Encoding: aes128gcm\x00", $salt);
        $nonce = hash_hkdf('sha256', $ikm, 12, "Content-Encoding: nonce\x00", $salt);

        $tag = '';
        $ciphertext = openssl_encrypt($payload . "\x02", 'aes-128-gcm', $cek, OPENSSL_RAW_DATA, $nonce, $tag, '', 16);
        if ($ciphertext === false) {
            throw new \RuntimeException('Gagal mengenkripsi payload Web Push.');
        }

        $recordSize = pack('N', 4096);
        $keyIdLen = chr(strlen($serverPubRaw));

        return $salt . $recordSize . $keyIdLen . $serverPubRaw . $ciphertext . $tag;
    }

    private function derToRawEcdsa(string $der): string
    {
        $offset = 2; // Skip 0x30 + sequence length
        if (ord($der[1]) & 0x80) {
            $offset += (ord($der[1]) & 0x7f);
        }

        // Integer R
        $offset++; // 0x02
        $rLen = ord($der[$offset++]);
        $r = substr($der, $offset, $rLen);
        $offset += $rLen;

        // Integer S
        $offset++; // 0x02
        $sLen = ord($der[$offset++]);
        $s = substr($der, $offset, $sLen);

        $r = str_pad(ltrim($r, "\x00"), 32, "\x00", STR_PAD_LEFT);
        $s = str_pad(ltrim($s, "\x00"), 32, "\x00", STR_PAD_LEFT);

        return substr($r, -32) . substr($s, -32);
    }

    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private function base64UrlDecode(string $data): string
    {
        $remainder = strlen($data) % 4;
        if ($remainder) {
            $data .= str_repeat('=', 4 - $remainder);
        }
        return base64_decode(strtr($data, '-_', '+/')) ?: '';
    }
}
