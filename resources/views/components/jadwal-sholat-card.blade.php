@props(['showIslamiButton' => false])

<div x-data="{
        city: localStorage.getItem('alfutuh_prayer_city') || 'Yogyakarta',
        cities: ['Yogyakarta', 'Gunungkidul', 'Jakarta', 'Bandung', 'Surabaya', 'Semarang', 'Solo', 'Medan', 'Makassar', 'Palembang'],
        timings: {
            Fajr: '04:05',
            Dhuhr: '11:36',
            Asr: '14:58',
            Maghrib: '17:46',
            Isha: '18:59'
        },
        hijriDate: '',
        nextPrayerKey: 'Maghrib',
        nextPrayerName: 'Maghrib',
        passedKeys: [],
        countdown: '--:--:--',
        loading: false,
        timer: null,
        hijriMonthMap: {
            1: 'Muharram', 2: 'Shafar', 3: 'Rabiul Awal', 4: 'Rabiul Akhir',
            5: 'Jumadil Awal', 6: 'Jumadil Akhir', 7: 'Rajab', 8: 'Sya\u2019ban',
            9: 'Ramadhan', 10: 'Syawal', 11: 'Dzulqadah', 12: 'Dzulhijjah'
        },

        init() {
            this.fetchTimes();
            this.startCountdown();
        },

        async fetchTimes() {
            const todayKey = new Date().toISOString().slice(0, 10);
            const cacheKey = `alfutuh_prayer_${todayKey}_${this.city}`;
            const cached = localStorage.getItem(cacheKey);

            if (cached) {
                try {
                    const parsed = JSON.parse(cached);
                    this.applyData(parsed);
                    return;
                } catch (e) {}
            }

            this.loading = true;
            try {
                const queryCity = this.city === 'Gunungkidul' ? 'Wonosari' : this.city;
                const res = await fetch(`https://api.aladhan.com/v1/timingsByCity?city=${encodeURIComponent(queryCity)}&country=Indonesia&method=20`);
                const json = await res.json();
                if (json.code === 200 && json.data) {
                    localStorage.setItem(cacheKey, JSON.stringify(json.data));
                    this.applyData(json.data);
                }
            } catch (err) {
                // Gunakan fallback default jika offline
            } finally {
                this.loading = false;
            }
        },

        detectGps() {
            if (!navigator.geolocation) return;
            this.loading = true;
            navigator.geolocation.getCurrentPosition(async (pos) => {
                try {
                    const { latitude, longitude } = pos.coords;
                    const res = await fetch(`https://api.aladhan.com/v1/timings?latitude=${latitude}&longitude=${longitude}&method=20`);
                    const json = await res.json();
                    if (json.code === 200 && json.data) {
                        this.applyData(json.data);
                    }
                } catch (e) {
                } finally {
                    this.loading = false;
                }
            }, () => {
                this.loading = false;
            });
        },

        changeCity(newCity) {
            this.city = newCity;
            localStorage.setItem('alfutuh_prayer_city', newCity);
            this.fetchTimes();
        },

        applyData(data) {
            if (data.timings) {
                this.timings = {
                    Fajr: (data.timings.Fajr || '04:05').slice(0, 5),
                    Dhuhr: (data.timings.Dhuhr || '11:36').slice(0, 5),
                    Asr: (data.timings.Asr || '14:58').slice(0, 5),
                    Maghrib: (data.timings.Maghrib || '17:46').slice(0, 5),
                    Isha: (data.timings.Isha || '18:59').slice(0, 5),
                };
            }
            if (data.date && data.date.hijri) {
                const h = data.date.hijri;
                const mNum = parseInt(h.month?.number, 10);
                const mName = this.hijriMonthMap[mNum] || h.month?.en || '';
                this.hijriDate = `${h.day} ${mName} ${h.year} H`;
                window.dispatchEvent(new CustomEvent('hijri-updated', { detail: { day: parseInt(h.day, 10), month: mName, year: h.year } }));
            }
            this.updateNextPrayer();
        },

        startCountdown() {
            this.updateNextPrayer();
            this.timer = setInterval(() => this.updateNextPrayer(), 1000);
        },

        updateNextPrayer() {
            const now = new Date();
            const list = [
                { key: 'Fajr', label: 'Subuh', time: this.timings.Fajr },
                { key: 'Dhuhr', label: 'Dzuhur', time: this.timings.Dhuhr },
                { key: 'Asr', label: 'Ashar', time: this.timings.Asr },
                { key: 'Maghrib', label: 'Maghrib', time: this.timings.Maghrib },
                { key: 'Isha', label: 'Isya', time: this.timings.Isha },
            ];

            let next = null;
            const passed = [];
            for (const item of list) {
                const [hh, mm] = item.time.split(':').map(Number);
                const target = new Date(now.getFullYear(), now.getMonth(), now.getDate(), hh, mm, 0);
                if (target > now && !next) {
                    next = { ...item, target };
                } else if (target <= now) {
                    passed.push(item.key);
                }
            }

            if (!next) {
                const [hh, mm] = list[0].time.split(':').map(Number);
                const target = new Date(now.getFullYear(), now.getMonth(), now.getDate() + 1, hh, mm, 0);
                next = { ...list[0], target };
            }

            this.passedKeys = passed;
            this.nextPrayerKey = next.key;
            this.nextPrayerName = next.label;
            const diff = Math.max(0, Math.floor((next.target - now) / 1000));
            const h = String(Math.floor(diff / 3600)).padStart(2, '0');
            const m = String(Math.floor((diff % 3600) / 60)).padStart(2, '0');
            const s = String(diff % 60).padStart(2, '0');
            this.countdown = `${h}:${m}:${s}`;
        }
    }"
    class="bg-white rounded-3xl overflow-hidden border border-[#D6E6F2] shadow-[0_8px_24px_rgba(43,91,132,0.08)]">

    <!-- Top Band: Lokasi, Hijriah & Countdown Utama -->
    <div class="relative bg-[#2B5B84] text-white px-4 py-3.5 sm:px-6 sm:py-4 overflow-hidden">
        <div class="absolute -right-8 -top-10 w-32 h-32 rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute right-16 -bottom-12 w-24 h-24 rounded-full bg-white/5 pointer-events-none"></div>

        <div class="relative flex items-center justify-between gap-3">
            <!-- Kiri: Lokasi & Tanggal Hijriah -->
            <div class="min-w-0 space-y-1">
                <div class="inline-flex items-center gap-1.5 bg-white/15 border border-white/15 rounded-full px-2.5 py-1">
                    <svg class="w-3 h-3 text-sky-100 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <select x-model="city" @change="changeCity($event.target.value)"
                            aria-label="Pilih kota jadwal sholat"
                            class="bg-transparent text-[11px] sm:text-xs font-bold text-white border-0 p-0 pr-5 focus:ring-0 cursor-pointer leading-none">
                        <template x-for="c in cities" :key="c">
                            <option :value="c" x-text="c" class="text-slate-800 bg-white"></option>
                        </template>
                    </select>
                    <button type="button" @click="detectGps()"
                            title="Deteksi Lokasi GPS"
                            aria-label="Deteksi Lokasi GPS"
                            class="text-sky-100 hover:text-white transition pl-0.5">
                        <svg class="w-3.5 h-3.5" :class="loading ? 'animate-spin' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="3" stroke-width="2"/>
                            <path stroke-linecap="round" stroke-width="2" d="M12 2v3m0 14v3M2 12h3m14 0h3"/>
                        </svg>
                    </button>
                </div>

                <div class="flex items-center gap-1.5 pl-0.5 text-[11px] sm:text-xs text-sky-100/95 font-medium truncate">
                    <span class="font-bold text-white">Jadwal Sholat</span>
                    <span x-show="hijriDate" x-text="'· ' + hijriDate" class="truncate"></span>
                </div>
            </div>

            <!-- Kanan: Countdown Menuju Waktu Berikutnya -->
            <div class="text-right shrink-0">
                <p class="text-[10px] sm:text-[11px] font-semibold text-sky-100 leading-none">
                    Menuju <span class="font-extrabold text-white" x-text="nextPrayerName"></span>
                </p>
                <p class="text-lg sm:text-2xl font-black tracking-tight tabular-nums leading-tight mt-0.5 text-white" x-text="countdown"></p>
            </div>
        </div>
    </div>

    <!-- Grid 5 Waktu Sholat -->
    <div class="p-3 sm:p-4 bg-white">
        <div class="grid grid-cols-5 gap-1.5 sm:gap-2.5">
            <template x-for="item in [
                { label: 'Subuh', key: 'Fajr' },
                { label: 'Dzuhur', key: 'Dhuhr' },
                { label: 'Ashar', key: 'Asr' },
                { label: 'Maghrib', key: 'Maghrib' },
                { label: 'Isya', key: 'Isha' }
            ]" :key="item.key">
                <div :class="nextPrayerKey === item.key
                        ? 'bg-[#EFF6FB] border-[#2B5B84] ring-1 ring-[#2B5B84]/20 shadow-xs'
                        : (passedKeys.includes(item.key)
                            ? 'bg-slate-50/70 border-slate-100 opacity-65'
                            : 'bg-[#F8FBFD] border-[#E2EEF6]')"
                     class="rounded-2xl py-2.5 px-1 sm:py-3.5 sm:px-2 text-center border transition flex flex-col items-center justify-center gap-0.5">
                    <span class="text-[10px] sm:text-[11px] font-bold tracking-tight"
                          :class="nextPrayerKey === item.key ? 'text-[#2B5B84]' : 'text-slate-500'"
                          x-text="item.label"></span>
                    <span class="text-xs sm:text-base font-extrabold tabular-nums tracking-tight"
                          :class="nextPrayerKey === item.key ? 'text-[#1E4363]' : 'text-slate-800'"
                          x-text="timings[item.key]"></span>
                    <span x-show="nextPrayerKey === item.key"
                          class="w-1.5 h-1.5 rounded-full bg-[#2B5B84] mt-0.5"
                          aria-hidden="true"></span>
                </div>
            </template>
        </div>
    </div>
</div>
