<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Al Futuh - Berbagi Kebaikan, Menguatkan Umat</title>

    <!-- Favicon & PWA Icons -->
    <link rel="icon" type="image/png" href="{{ asset('images/icon-192.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/icon-192.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/icon-192.png') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#155E4B">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="Al Futuh">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&family=manrope:500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#155E4B] text-white min-h-screen overflow-hidden select-none"
      x-data="welcomePage()"
      x-init="init()">

    <div class="relative w-full h-screen flex flex-col items-center justify-center px-6 transition-opacity duration-700 ease-in-out"
         :class="fadingOut ? 'opacity-0' : 'opacity-100'"
         @click="goToLanding()">

        <!-- Tulisan Nasehat / Motivasi di Tengah (Muncul setelah logo turun) -->
        <div class="max-w-lg w-full text-center space-y-5 px-2 pb-24 transition-all duration-1000 ease-out"
             style="opacity: 0; transform: translateY(1rem); pointer-events: none;"
             :style="quoteVisible
                ? 'opacity: 1; transform: translateY(0); pointer-events: auto;'
                : 'opacity: 0; transform: translateY(1rem); pointer-events: none;'">
            <div class="inline-flex items-center gap-2 bg-white/10 border border-white/15 px-3.5 py-1 rounded-full">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-200 animate-pulse"></span>
                <span class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-emerald-50">Pesan Kebaikan</span>
            </div>

            <blockquote class="text-lg sm:text-2xl font-bold leading-relaxed text-white tracking-tight">
                “<span x-text="quote.text"></span>”
            </blockquote>

            <p class="text-xs sm:text-sm font-extrabold text-emerald-200 tracking-wide" x-text="'— ' + quote.source"></p>
        </div>

        <!-- Logo Al Futuh (Muncul di tengah -> Slide down ke bawah & mengecil) -->
        <div class="fixed flex flex-col items-center gap-2 transition-all duration-700 ease-in-out"
             style="left: 50%; bottom: 50%; opacity: 0; transform: translate(-50%, 50%) scale(1.25);"
             :style="logoMoved
                ? `left: 50%; bottom: 1.75rem; opacity: ${logoVisible ? 1 : 0}; transform: translate(-50%, 0) scale(0.75);`
                : `left: 50%; bottom: 50%; opacity: ${logoVisible ? 1 : 0}; transform: translate(-50%, 50%) scale(1.25);`">
            <img src="{{ asset('images/icon-192.png') }}" alt="Al Futuh"
                 class="w-16 h-16 rounded-2xl bg-white/95 p-1.5 object-contain shadow-md">
            <span class="text-xs font-extrabold tracking-[0.25em] uppercase text-emerald-100/90">Al Futuh</span>
        </div>

    </div>

    <script>
        function welcomePage() {
            return {
                logoVisible: false,
                logoMoved: false,
                quoteVisible: false,
                fadingOut: false,
                redirected: false,
                quote: { text: '', source: '' },
                quotes: [
                    {
                        text: 'Berlomba-lombalah kamu dalam berbuat kebaikan. Di mana saja kamu berada, pasti Allah akan mengumpulkan kamu semuanya.',
                        source: 'QS. Al-Baqarah: 148'
                    },
                    {
                        text: 'Perumpamaan orang yang menginfakkan hartanya di jalan Allah seperti sebutir biji yang menumbuhkan tujuh tangkai, pada setiap tangkai ada seratus biji.',
                        source: 'QS. Al-Baqarah: 261'
                    },
                    {
                        text: 'Sebaik-baik manusia adalah yang paling bermanfaat bagi manusia lainnya.',
                        source: 'HR. Ahmad & Ath-Thabrani (Shahih)'
                    },
                    {
                        text: 'Sedekah itu tidak akan mengurangi harta sedikit pun. Tidaklah Allah menambah kepada seorang hamba dengan sifat pemaafnya kecuali kemuliaan.',
                        source: 'HR. Muslim no. 2588'
                    },
                    {
                        text: 'Barang siapa yang meringankan satu kesusahan seorang mukmin di dunia, niscaya Allah akan meringankan baginya satu kesusahan di hari kiamat.',
                        source: 'HR. Muslim no. 2699'
                    },
                    {
                        text: 'Janganlah engkau meremehkan kebaikan sekecil apa pun, meskipun hanya dengan menemui saudaramu dengan wajah yang berseri-seri.',
                        source: 'HR. Muslim no. 2626'
                    },
                    {
                        text: 'Dan tolong-menolonglah kamu dalam (mengerjakan) kebajikan dan takwa, dan jangan tolong-menolong dalam berbuat dosa dan permusuhan.',
                        source: 'QS. Al-Ma\'idah: 2'
                    },
                    {
                        text: 'Amalan yang paling dicintai oleh Allah Ta\'ala adalah amalan yang konsisten (kontinu) walaupun sedikit.',
                        source: 'HR. Bukhari no. 6464 & Muslim no. 783'
                    },
                    {
                        text: 'Barang siapa yang menunjuki kepada kebaikan, maka dia akan mendapatkan pahala seperti pahala orang yang mengerjakannya.',
                        source: 'HR. Muslim no. 1893'
                    },
                    {
                        text: 'Sesungguhnya Allah bersama orang-orang yang bertakwa dan orang-orang yang berbuat kebaikan.',
                        source: 'QS. An-Nahl: 128'
                    }
                ],

                init() {
                    let idx = Math.floor(Math.random() * this.quotes.length);
                    const lastIdx = localStorage.getItem('alfutuh_last_quote_idx');
                    if (lastIdx !== null && this.quotes.length > 1 && String(idx) === String(lastIdx)) {
                        idx = (idx + 1) % this.quotes.length;
                    }
                    localStorage.setItem('alfutuh_last_quote_idx', String(idx));
                    this.quote = this.quotes[idx];

                    // 1. Logo muncul di tengah terlebih dahulu
                    setTimeout(() => {
                        this.logoVisible = true;
                    }, 50);

                    // 2. Logo slide down ke bawah & mengecil (durasi 700ms -> selesai di 1.9s)
                    setTimeout(() => {
                        this.logoMoved = true;
                    }, 1200);

                    // 3. Muncul tulisan nasehat / motivasi setelah logo selesai turun
                    setTimeout(() => {
                        this.quoteVisible = true;
                    }, 2050);

                    // 4. Fade out lalu redirect ke halaman awal setelah 7 detik
                    setTimeout(() => {
                        this.goToLanding();
                    }, 6300);
                },

                goToLanding() {
                    if (this.redirected) return;
                    this.redirected = true;
                    this.fadingOut = true;
                    setTimeout(() => {
                        window.location.replace('{{ route('landing') }}');
                    }, 700);
                }
            };
        }
    </script>
</body>
</html>
