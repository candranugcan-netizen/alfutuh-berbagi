<!-- Welcome / Splash Screen Al Futuh -->
<div x-data="{
        show: false,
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
            if (sessionStorage.getItem('alfutuh_welcome_seen')) {
                return;
            }

            let idx = Math.floor(Math.random() * this.quotes.length);
            const lastIdx = localStorage.getItem('alfutuh_last_quote_idx');
            if (lastIdx !== null && this.quotes.length > 1 && String(idx) === String(lastIdx)) {
                idx = (idx + 1) % this.quotes.length;
            }
            localStorage.setItem('alfutuh_last_quote_idx', String(idx));
            this.quote = this.quotes[idx];

            requestAnimationFrame(() => {
                this.show = true;
            });

            setTimeout(() => {
                this.dismiss();
            }, 5000);
        },
        dismiss() {
            this.show = false;
            sessionStorage.setItem('alfutuh_welcome_seen', 'true');
        }
    }"
    x-show="show"
    x-transition:enter="transition ease-out duration-700"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in-out duration-700"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    @click="dismiss()"
    class="fixed inset-0 z-[100] bg-[#155E4B] text-white flex flex-col justify-between items-center px-6 py-8 sm:py-10 select-none cursor-pointer"
    style="display: none;">

    <!-- Spacer Atas (agar quote tetap tepat di tengah) -->
    <div></div>

    <!-- Konten Quote Utama di Tengah -->
    <div x-show="show"
         x-transition:enter="transition ease-out duration-1000"
         x-transition:enter-start="opacity-0 translate-y-3"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-500"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="max-w-lg w-full text-center space-y-5 my-auto px-2">
        <div class="inline-flex items-center gap-2 bg-white/10 border border-white/15 px-3.5 py-1 rounded-full">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-200 animate-pulse"></span>
            <span class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-emerald-50">Pesan Kebaikan</span>
        </div>

        <blockquote class="text-lg sm:text-2xl font-bold leading-relaxed text-white tracking-tight">
            “<span x-text="quote.text"></span>”
        </blockquote>

        <p class="text-xs sm:text-sm font-extrabold text-emerald-200 tracking-wide" x-text="'— ' + quote.source"></p>

        <p class="text-[10px] text-emerald-100/60 pt-2">Ketuk layar untuk melanjutkan</p>
    </div>

    <!-- Logo Al Futuh Kecil di Tengah Bawah -->
    <div class="flex flex-col items-center gap-1.5 pt-4">
        <img src="{{ asset('images/icon-192.png') }}" alt="Al Futuh" class="w-9 h-9 rounded-xl bg-white/95 p-1 object-contain shadow-sm">
        <span class="text-[10px] font-extrabold tracking-[0.25em] uppercase text-emerald-100/85">Al Futuh</span>
    </div>
</div>
