<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Quiz {{ $event->judul }} - Al Futuh</title>

    <link rel="icon" type="image/png" href="{{ asset('images/icon-192.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/icon-192.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/icon-192.png') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#155E4B">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&family=manrope:500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#F8FAF8] text-slate-800 pb-24 md:pb-12 min-h-screen">

    <header class="bg-white sticky top-0 z-40 border-b border-slate-100 shadow-xs">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
                <a href="{{ route('events.show', $event->slug) }}"
                   class="w-9 h-9 rounded-full bg-[#EAF5EE] hover:bg-[#DCEEE5] border border-[#D2E6DC] flex items-center justify-center text-[#155E4B] shrink-0 transition active:scale-95"
                   aria-label="Kembali ke Info Event">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                <div class="min-w-0">
                    <h1 class="font-extrabold text-sm sm:text-base text-[#155E4B] leading-none truncate">Quiz Event</h1>
                    <p class="text-[10px] font-bold text-slate-400 mt-0.5 truncate">{{ $event->judul }}</p>
                </div>
            </div>

            <a href="{{ route('events.index') }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#155E4B] hover:bg-[#DCEEE5] bg-[#EAF5EE] border border-[#D2E6DC] px-3.5 py-1.5 rounded-full transition shrink-0">
                <span>Semua Event</span>
            </a>
        </div>
    </header>

    <main class="max-w-3xl mx-auto px-4 sm:px-6 pt-5 space-y-5">

        @if(session('quiz_result'))
            @php $res = session('quiz_result'); @endphp
            <div class="bg-[#EAF5EE] border border-[#D2E6DC] rounded-3xl p-6 text-center space-y-3 shadow-xs">
                <span class="inline-block text-[10px] font-extrabold uppercase tracking-wider bg-[#155E4B] text-white px-3 py-1 rounded-full">
                    Hasil Quiz Anda
                </span>
                <h2 class="text-lg sm:text-xl font-extrabold text-slate-800">{{ $res['nama_peserta'] }}</h2>
                <div class="text-4xl font-black text-[#155E4B]">{{ $res['skor'] }}</div>
                <p class="text-xs sm:text-sm text-slate-600">
                    Jawaban Benar: <strong>{{ $res['jumlah_benar'] }} dari {{ $res['total_soal'] }} soal</strong>
                </p>
                <div class="pt-2 flex flex-wrap justify-center gap-2">
                    <a href="{{ route('events.show', $event->slug) }}"
                       class="bg-[#155E4B] hover:bg-[#0E4436] text-white font-bold text-xs px-5 py-2.5 rounded-full transition">
                        Kembali ke Info Event
                    </a>
                </div>
            </div>
        @endif

        @if(!empty($isLocked))
            <div class="bg-white rounded-3xl border border-amber-200 p-6 sm:p-8 text-center space-y-4 shadow-xs max-w-md mx-auto">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-amber-50 text-amber-600 border border-amber-200 flex items-center justify-center">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <rect x="5" y="11" width="14" height="10" rx="2" stroke-width="1.8"/>
                        <path d="M8 11V7a4 4 0 118 0v4" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                </div>
                <div class="space-y-1">
                    <span class="inline-block text-[10px] font-extrabold uppercase tracking-wider bg-amber-100 text-amber-800 px-2.5 py-0.5 rounded-full">
                        Quiz Tertutup
                    </span>
                    <h2 class="text-base sm:text-lg font-extrabold text-slate-800">Masukkan Token Quiz</h2>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Quiz ini bersifat tertutup. Silakan masukkan kode token yang diberikan oleh panitia/admin acara.
                    </p>
                </div>

                @if(session('token_error'))
                    <div class="bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold px-4 py-2.5 rounded-2xl">
                        {{ session('token_error') }}
                    </div>
                @endif

                <form action="{{ route('events.quiz.verify-token', $event->slug) }}" method="POST" class="space-y-3">
                    @csrf
                    <input type="text" name="token" value="{{ old('token') }}" required maxlength="30"
                           placeholder="MASUKKAN TOKEN"
                           class="w-full text-center font-mono uppercase font-black tracking-widest text-base rounded-2xl border-slate-200 bg-[#F8FAF8] focus:border-[#155E4B] focus:ring-[#155E4B] py-3">
                    <button type="submit"
                            class="w-full bg-[#155E4B] hover:bg-[#0E4436] text-white font-extrabold text-xs sm:text-sm py-3 px-6 rounded-full shadow-sm transition active:scale-95">
                        Buka Quiz Sekarang →
                    </button>
                </form>
            </div>
        @else
        <form action="{{ route('events.quiz.submit', $event->slug) }}" method="POST" class="space-y-4">
            @csrf

            <div class="bg-white rounded-3xl border border-slate-100 p-5 space-y-3 shadow-xs">
                <h2 class="text-sm font-extrabold text-[#155E4B]">Data Peserta Quiz</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama_peserta" value="{{ old('nama_peserta') }}" required maxlength="150"
                               placeholder="Masukkan nama Anda"
                               class="w-full rounded-2xl border-slate-200 bg-[#F8FAF8] focus:border-[#155E4B] focus:ring-[#155E4B] text-xs sm:text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nomor HP / WhatsApp (Opsional)</label>
                        <input type="tel" name="no_hp" value="{{ old('no_hp') }}" maxlength="30"
                               placeholder="081234567890"
                               class="w-full rounded-2xl border-slate-200 bg-[#F8FAF8] focus:border-[#155E4B] focus:ring-[#155E4B] text-xs sm:text-sm">
                    </div>
                </div>
            </div>

            @foreach($event->quizQuestions as $idx => $q)
                <div class="bg-white rounded-3xl border border-slate-100 p-5 space-y-3 shadow-xs">
                    <div class="space-y-1">
                        <span class="inline-block text-[10px] font-extrabold uppercase bg-[#F0F6FA] text-[#2B5B84] px-2.5 py-0.5 rounded-full">
                            Pertanyaan {{ $idx + 1 }} / {{ $event->quizQuestions->count() }}
                        </span>
                        <p class="text-sm font-extrabold text-slate-800 leading-relaxed">{{ $q->pertanyaan }}</p>
                    </div>

                    <div class="space-y-2">
                        @foreach($q->options as $key => $val)
                            <label class="flex items-start gap-2.5 p-3 rounded-2xl border border-slate-200 hover:border-[#155E4B] hover:bg-[#F8FAF8] cursor-pointer transition text-xs sm:text-sm">
                                <input type="radio" name="answers[{{ $q->id }}]" value="{{ $key }}" required
                                       class="mt-0.5 text-[#155E4B] focus:ring-[#155E4B]">
                                <span class="font-medium text-slate-700">
                                    <strong class="text-[#155E4B]">{{ $key }}.</strong> {{ $val }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <button type="submit"
                    class="w-full bg-[#155E4B] hover:bg-[#0E4436] text-white font-extrabold text-sm py-3.5 px-6 rounded-full shadow-md transition active:scale-95">
                Kirim Jawaban Quiz
            </button>
        </form>
        @endif

    </main>

    <x-public-footer />

    <x-mobile-bottom-nav />
</body>
</html>
