<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class EventController extends Controller
{
    /**
     * Halaman Daftar Event Publik (Event Akan Datang & Sudah Berlangsung)
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        if (!Schema::hasTable('events')) {
            $upcomingEvents = collect();
            $pastEvents = collect();
        } else {
            $today = now()->toDateString();

            $baseQuery = Event::withCount('registrations')
                ->where('is_published', true)
                ->when($search !== '', function ($q) use ($search) {
                    $q->where(function ($sub) use ($search) {
                        $sub->where('judul', 'like', "%{$search}%")
                            ->orWhere('pemateri', 'like', "%{$search}%")
                            ->orWhere('lokasi', 'like', "%{$search}%");
                    });
                });

            $upcomingEvents = (clone $baseQuery)
                ->where(function ($q) use ($today) {
                    $q->whereNull('tanggal')
                      ->orWhereDate('tanggal', '>=', $today);
                })
                ->orderByRaw('CASE WHEN tanggal IS NULL THEN 1 ELSE 0 END')
                ->orderBy('tanggal')
                ->latest('id')
                ->get();

            $pastEvents = (clone $baseQuery)
                ->whereNotNull('tanggal')
                ->whereDate('tanggal', '<', $today)
                ->orderByDesc('tanggal')
                ->latest('id')
                ->get();
        }

        return view('events.index', compact('upcomingEvents', 'pastEvents', 'search'));
    }

    /**
     * Halaman Pendaftaran Event (dengan Sponsor, Info Lengkap, & Form)
     */
    public function register(string $slug)
    {
        if (!Schema::hasTable('events')) {
            abort(404);
        }

        $event = Event::with('sponsors')
            ->withCount('registrations')
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        if (!$event->is_registration_open) {
            return redirect()->route('events.index')
                ->with('info', 'Pendaftaran untuk event ini belum dibuka atau sudah ditutup.');
        }

        return view('events.register', compact('event'));
    }

    /**
     * Simpan Pendaftaran Event User
     */
    public function storeRegistration(Request $request, string $slug)
    {
        if (!Schema::hasTable('events')) {
            abort(404);
        }

        $event = Event::withCount('registrations')
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        if (!$event->is_registration_open) {
            return redirect()->route('events.index')
                ->with('info', 'Pendaftaran untuk event ini sedang ditutup.');
        }

        if ($event->is_registration_expired) {
            return redirect()->back()
                ->with('error', 'Maaf, batas waktu pendaftaran untuk event ini sudah berakhir.');
        }

        if ($event->is_quota_full) {
            return redirect()->back()
                ->with('error', 'Maaf, kuota pendaftaran untuk event ini sudah penuh.');
        }

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'no_hp' => ['required', 'string', 'max:30'],
            'alamat' => ['required', 'string', 'max:500'],
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'no_hp.required' => 'Nomor HP / WhatsApp wajib diisi.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
        ]);

        $kode = 'EVT-' . strtoupper(Str::random(6));
        while (EventRegistration::where('kode_pendaftaran', $kode)->exists()) {
            $kode = 'EVT-' . strtoupper(Str::random(6));
        }

        $registration = EventRegistration::create([
            'event_id' => $event->id,
            'kode_pendaftaran' => $kode,
            'nama_lengkap' => trim($validated['nama_lengkap']),
            'no_hp' => trim($validated['no_hp']),
            'alamat' => trim($validated['alamat']),
        ]);

        return redirect()->route('events.register', $event->slug)
            ->with('registration_success', [
                'kode' => $registration->kode_pendaftaran,
                'nama_lengkap' => $registration->nama_lengkap,
                'no_hp' => $registration->no_hp,
                'alamat' => $registration->alamat,
            ]);
    }
}
