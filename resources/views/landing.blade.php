@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section id="hero" class="relative overflow-hidden py-16 sm:py-24 lg:py-36  ">
        <!-- Ornamen Grid Lingkaran Kiri Bawah -->
        <svg aria-hidden="true"
            class="pointer-events-none hidden sm:block absolute -bottom-10 -left-10 w-44 h-44 text-violetPrimary-500/20"
            viewBox="0 0 180 180" fill="none">
            <defs>
                <pattern id="hero-grid-pattern" width="14" height="14" patternUnits="userSpaceOnUse">
                    <path d="M 14 0 L 0 0 0 14" stroke="currentColor" stroke-width="1" />
                </pattern>
                <clipPath id="hero-circle-clip">
                    <circle cx="90" cy="90" r="82" />
                </clipPath>
            </defs>
            <g clip-path="url(#hero-circle-clip)">
                <rect width="180" height="180" fill="url(#hero-grid-pattern)" />
            </g>
        </svg>

        <!-- Dekorasi Asterisk Kanan Atas -->
        <svg aria-hidden="true"
            class="pointer-events-none hidden md:block absolute top-10 right-12 lg:right-24 w-9 h-9 text-violetPrimary-600/70"
            viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round">
            <line x1="20" y1="4" x2="20" y2="36" />
            <line x1="4" y1="20" x2="36" y2="20" />
            <line x1="8.7" y1="8.7" x2="31.3" y2="31.3" />
            <line x1="31.3" y1="8.7" x2="8.7" y2="31.3" />
        </svg>

        <!-- Titik Aksen Kanan -->
        <span aria-hidden="true"
            class="pointer-events-none hidden lg:block absolute top-28 right-8 w-2.5 h-2.5 rounded-full bg-violetPrimary-700"></span>

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <!-- Eyebrow / Kategori -->

            <!-- Headline Utama dengan Coretan Lingkaran Brush -->
            <h1
                class="font-serif text-4xl sm:text-6xl lg:text-7xl font-bold text-violetPrimary-700 leading-[1.08] tracking-tight">
                Bikin Inggris kamu
                <span class="block mt-1 sm:mt-2">
                    makin
                    <span class="relative inline-block px-3 py-0.5 font-extrabold text-violetPrimary-800">
                        <span class="relative z-10">fasih</span>

                        <!-- Coretan Lingkaran Spidol (Champagne/Coral-Amber) -->
                        <svg aria-hidden="true"
                            class="pointer-events-none absolute -inset-x-3 -inset-y-2 w-[calc(100%+1.5rem)] h-[calc(100%+1rem)] text-champagne-600"
                            viewBox="0 0 240 110" fill="none" preserveAspectRatio="none">
                            <path
                                d="M18 56C14 26 78 10 136 14C194 18 228 36 223 62C218 88 156 99 94 95C42 91 12 73 24 46C34 24 92 14 152 19"
                                stroke="currentColor" stroke-width="5.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>

                        <!-- Dekorasi Bintang/Asterisk Kecil di Pojok Kanan Atas Kata -->

                    </span>
                </span>
            </h1>

            <!-- Subheadline dengan Coretan Garis Bawah -->
            <p class="mt-7 sm:mt-8 text-xl sm:text-3xl font-bold text-violetPrimary-700 leading-snug">
                Kesalahan ucap adalah bagian dari proses menuju fasih,
                <span class="relative inline-block">
                    <span class="relative z-10">bukan sesuatu yang menakutkan.</span>
                    <!-- Garis Bawah Coretan Ganda -->
                    <svg aria-hidden="true"
                        class="pointer-events-none absolute left-0 -bottom-2.5 w-full h-4 text-champagne-600"
                        viewBox="0 0 220 22" fill="none" preserveAspectRatio="none">
                        <path d="M4 8C68 5 152 4 216 7" stroke="currentColor" stroke-width="5" stroke-linecap="round" />
                        <path d="M56 16C106 14 158 14 198 16" stroke="currentColor" stroke-width="4" stroke-linecap="round"
                            opacity="0.85" />
                    </svg>
                </span>
            </p>

            <!-- Deskripsi Singkat -->
            {{-- <p class="mt-8 max-w-xl mx-auto text-sm sm:text-base text-obsidian/75 leading-relaxed">
                Latihan ngobrol santai, materi slang &amp; pronunciation yang aplikatif, speaking partner global, serta
                komunitas aktif yang bikin kamu makin berani bicara setiap hari.
            </p> --}}

            <!-- Tombol CTA -->
            <div class="mt-8 flex flex-wrap items-center justify-center gap-3.5">
                <a href="/register" class="btn btn-primary rounded-full px-7 shadow-glass">
                    Mulai Belajar Sekarang
                </a>
                <a href="#materi"
                    class="btn btn-outline border-violetPrimary-200 text-violetPrimary-800 hover:bg-violetPrimary-50 hover:border-violetPrimary-500 rounded-full px-6">
                    Lihat Kelas
                </a>
            </div>
        </div>
    </section>

    <style>
        @keyframes mentor-flag-marquee {
            0% {
                transform: translate3d(0, 0, 0);
            }

            100% {
                transform: translate3d(-50%, 0, 0);
            }
        }

        .mentor-flag-track {
            display: flex;
            flex-wrap: nowrap;
            width: max-content;
            will-change: transform;
            animation: mentor-flag-marquee var(--marquee-duration, 28s) linear infinite;
        }

        .mentor-flag-group {
            display: flex;
            flex-wrap: nowrap;
            align-items: center;
            gap: 1rem;
            padding-right: 1rem;
            /* Menyamakan jarak sambungan tepat di titik -50% */
            shrink: 0;
        }

        @media (hover: hover) {
            .mentor-flag-track:hover {
                animation-play-state: paused;
            }
        }
    </style>

    @if ($mentors->isNotEmpty())
        @php
            $uniqueCountries = $mentors->pluck('country_name')->filter()->unique()->values();

            // Pastikan satu set minimal berisi 10 card agar selalu penuh di layar lebar (meski DB cuma ada 1-2 data)
            $repeatMultiplier = max(1, (int) ceil(10 / $mentors->count()));
            $baseMentors = collect();
            for ($i = 0; $i < $repeatMultiplier; $i++) {
                $baseMentors = $baseMentors->concat($mentors);
            }

            // Kecepatan konstan ~4 detik per card (berapapun jumlah datanya)
            $marqueeDuration = $baseMentors->count() * 4;
        @endphp

        <div class="w-full py-6">
            <!-- Label Rotating Negara + Bendera -->
            <div class="text-center mb-5 px-4">
                <span
                    class="inline-flex flex-wrap items-center justify-center gap-2 text-sm sm:text-base font-semibold text-obsidian">
                    <span>Mentor &amp; Speaking Partner dari</span>
                    <span class="text-rotate font-bold">
                        <span>
                            @foreach ($uniqueCountries as $countryName)
                                <span>{{ $countryName }}</span>
                            @endforeach
                        </span>
                    </span>
                </span>
            </div>

            <!-- Marquee Mulus (2 Grup Identik) -->
            <div
                class="relative w-full overflow-hidden py-2 [mask-image:linear-gradient(to_right,transparent,black_8%,black_92%,transparent)]">
                <div class="mentor-flag-track" style="--marquee-duration: {{ $marqueeDuration }}s;">
                    @for ($groupIndex = 0; $groupIndex < 2; $groupIndex++)
                        <div class="mentor-flag-group" @if ($groupIndex === 1) aria-hidden="true" @endif>
                            @foreach ($baseMentors as $mentor)
                                <div
                                    class="glass-card rounded-full pl-2.5 pr-5 py-2 flex items-center gap-3.5 shadow-glass border border-violetPrimary-200/80 hover:border-violetPrimary-500/60 transition-colors shrink-0">
                                    <!-- Bendera Negara -->
                                    <div
                                        class="w-11 h-11 rounded-full bg-white border border-violetPrimary-200 flex items-center justify-center overflow-hidden shadow-sm shrink-0">
                                        @if ($mentor->country_flag_url)
                                            <img src="{{ $mentor->country_flag_url }}"
                                                alt="Bendera {{ $mentor->country_name }}" class="w-full h-full object-cover"
                                                loading="lazy" />
                                        @endif
                                    </div>

                                    <!-- Nama & Negara Mentor -->
                                    <div class="text-left leading-tight">
                                        <div class="text-sm font-bold text-obsidian whitespace-nowrap">
                                            {{ $mentor->name }}
                                        </div>
                                        <div class="flex items-center gap-1.5 mt-0.5">
                                            <span class="text-xs font-semibold text-violetPrimary-700">
                                                {{ $mentor->country_name }}
                                            </span>
                                            <span class="text-champagne-600 text-[10px]">&bull;</span>
                                            <span class="text-[11px] font-medium text-obsidian/65">
                                                {{ $mentor->role ?? 'Speaking Partner' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    @endif


    {{-- <!-- Tagline Section (Statement) -->
    <section class="py-16  text-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <svg class="w-10 h-10 mx-auto text-champagne-100/70 mb-4" fill="currentColor" viewBox="0 0 24 24">
                <path
                    d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
            </svg>
            <h2 class="font-serif text-2xl sm:text-3xl lg:text-4xl font-semibold text-white leading-snug tracking-tight">
                "Kesalahan ucap adalah bagian dari proses menuju fasih, <span class="text-champagne-100">bukan sesuatu yang
                    menakutkan.</span>"
            </h2>
        </div>
    </section> --}}

    <!-- Materi Unggulan Section -->
    <section id="materi" class="py-24 bg-alabaster border-t border-violetPrimary-200/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16">

                <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-obsidian">Materi Unggulan</h2>
                <p class="text-obsidian/70 mt-4 text-base">Materi praktis yang dirancang khusus untuk penggunaan
                    sehari-hari
                    dan dunia profesional.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Card 1 -->
                <div class="card glass-card hover:border-violetPrimary-500/50 rounded-2xl p-8 transition-all shadow-glass">
                    <div
                        class="w-12 h-12 rounded-xl bg-violetPrimary-100 border border-violetPrimary-200 flex items-center justify-center mb-6 text-violetPrimary-700">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path
                                d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-obsidian mb-2">Slang English</h3>
                    <p class="text-obsidian/75 text-sm leading-relaxed">Kuasai slang kekinian dan ungkapan kasual yang
                        sering digunakan native speaker dalam percakapan sehari-hari.</p>
                </div>

                <!-- Card 2 -->
                <div class="card glass-card hover:border-violetPrimary-500/50 rounded-2xl p-8 transition-all shadow-glass">
                    <div
                        class="w-12 h-12 rounded-xl bg-champagne-100 border border-champagne-500/30 flex items-center justify-center mb-6 text-champagne-700">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M12 2v10" />
                            <path d="M8 6a4 4 0 1 0 8 0" />
                            <path d="M19 10v2a7 7 0 0 1-14 0v-2" />
                            <path d="M12 19v3" />
                            <path d="M8 22h8" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-obsidian mb-2">Pronunciation Boost</h3>
                    <p class="text-obsidian/75 text-sm leading-relaxed">Perbaiki pengucapan kata demi kata agar
                        artikulasi bicaramu lebih jelas, tepat, dan terdengar natural.</p>
                </div>

                <!-- Card 3 -->
                <div class="card glass-card hover:border-violetPrimary-500/50 rounded-2xl p-8 transition-all shadow-glass">
                    <div
                        class="w-12 h-12 rounded-xl bg-violetPrimary-100 border border-violetPrimary-200 flex items-center justify-center mb-6 text-violetPrimary-700">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M12 18h.01" />
                            <path d="M8 10a4 4 0 0 1 8 0c0 2-4 3-4 5" />
                            <path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-obsidian mb-2">Casual Conversation</h3>
                    <p class="text-obsidian/75 text-sm leading-relaxed">Latihan percakapan spontan dalam berbagai situasi
                        agar kamu terbiasa merespons dengan cepat dan percaya diri.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Alur Pendaftaran Section -->
    <section id="alur-daftar" class="py-20 sm:py-24  relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Section -->
            <div class="text-center max-w-2xl mx-auto mb-12 sm:mb-16">

                <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-obsidian tracking-tight">
                    Cara Bergabung di <span class="text-violetPrimary-700">Ayo Fasih!</span>
                </h2>
                <p class="text-obsidian/70 mt-4 text-sm sm:text-base leading-relaxed">
                    Cukup ikuti 5 langkah praktis berikut untuk mulai berlatih speaking bersama komunitas dan speaking
                    partner pilihanmu.
                </p>
            </div>

            <!-- Card Stepper -->
            <div class="relative isolate ">
                <!-- Opsional: Ambient glow blobs di belakang kartu agar efek blur kaca makin hidup -->
                <div
                    class="pointer-events-none absolute -top-10 -left-10 h-52 w-52 rounded-full bg-violetPrimary-400/25 blur-3xl -z-10">
                </div>
                <div
                    class="pointer-events-none absolute -bottom-10 -right-10 h-56 w-56 rounded-full bg-purple-300/25 blur-3xl -z-10">
                </div>

                <div
                    class="glass-card relative overflow-hidden rounded-3xl p-6 sm:p-10 lg:p-12 bg-gradient-to-br from-white/80 via-white/60 to-violetPrimary-100/55 backdrop-blur-xl backdrop-saturate-150 border border-white/80 ring-1 ring-inset ring-white/70 shadow-[0_20px_50px_rgba(76,29,149,0.08)]">
                    <!-- Top specular glass highlight -->
                    <div
                        class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-white to-transparent">
                    </div>

                    <ul class="steps steps-vertical lg:steps-horizontal w-full text-obsidian">
                        <!-- Step 1: Registrasi -->
                        <li data-content="1" class="step step-primary font-semibold">
                            <div
                                class="text-left lg:text-center mt-1 lg:mt-3 px-2.5 py-2 rounded-2xl bg-white/45 hover:bg-white/70 backdrop-blur-md border border-white/60 transition-all duration-200">
                                <div class="text-base font-bold text-obsidian">Registrasi</div>
                                <p class="text-xs text-obsidian/75 font-normal mt-1 max-w-[190px] leading-relaxed">
                                    Buat akun Ayo Fasih! dan lengkapi data profilmu dalam hitungan menit.
                                </p>
                            </div>
                        </li>

                        <!-- Step 2: Pilih Kelas -->
                        <li data-content="2" class="step step-primary font-semibold">
                            <div
                                class="text-left lg:text-center mt-1 lg:mt-3 px-2.5 py-2 rounded-2xl bg-white/45 hover:bg-white/70 backdrop-blur-md border border-white/60 transition-all duration-200">
                                <div class="text-base font-bold text-obsidian">Pilih Kelas</div>
                                <p class="text-xs text-obsidian/75 font-normal mt-1 max-w-[190px] leading-relaxed">
                                    Tentukan paket kelas atau materi speaking yang paling sesuai targetmu.
                                </p>
                            </div>
                        </li>

                        <!-- Step 3: Beli -->
                        <li data-content="3" class="step step-primary font-semibold">
                            <div
                                class="text-left lg:text-center mt-1 lg:mt-3 px-2.5 py-2 rounded-2xl bg-white/45 hover:bg-white/70 backdrop-blur-md border border-white/60 transition-all duration-200">
                                <div class="text-base font-bold text-obsidian">Beli</div>
                                <p class="text-xs text-obsidian/75 font-normal mt-1 max-w-[190px] leading-relaxed">
                                    Klik beli paket pilihanmu dan tinjau ringkasan detail pesanan.
                                </p>
                            </div>
                        </li>

                        <!-- Step 4: Payment -->
                        <li data-content="4" class="step step-primary font-semibold">
                            <div
                                class="text-left lg:text-center mt-1 lg:mt-3 px-2.5 py-2 rounded-2xl bg-white/45 hover:bg-white/70 backdrop-blur-md border border-white/60 transition-all duration-200">
                                <div class="text-base font-bold text-obsidian">Payment</div>
                                <p class="text-xs text-obsidian/75 font-normal mt-1 max-w-[190px] leading-relaxed">
                                    Selesaikan pembayaran dengan praktis melalui metode yang tersedia.
                                </p>
                            </div>
                        </li>

                        <!-- Step 5: Join Group Kelas Telegram -->
                        <li data-content="5" class="step step-primary font-semibold">
                            <div
                                class="text-left lg:text-center mt-1 lg:mt-3 px-2.5 py-2 rounded-2xl bg-violetPrimary-500/10 hover:bg-violetPrimary-500/15 backdrop-blur-md border border-violetPrimary-300/60 transition-all duration-200">
                                <div class="text-base font-bold text-violetPrimary-700">Join Group Kelas Telegram</div>
                                <p class="text-xs text-obsidian/75 font-normal mt-1 max-w-[200px] leading-relaxed">
                                    Otomatis masuk grup Telegram kelas &amp; siap mulai sesi latihan!
                                </p>
                            </div>
                        </li>
                    </ul>

                    <!-- Bottom Action Bar -->
                    <div
                        class="mt-10 p-4 sm:px-6 rounded-2xl bg-white/50 backdrop-blur-md border border-white/75 ring-1 ring-inset ring-white/50 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <p class="text-xs sm:text-sm text-obsidian/80 text-center sm:text-left">
                            Siap mulai perjalananmu? Pendaftaran hanya butuh kurang dari <span
                                class="font-semibold text-obsidian">2 menit</span>.
                        </p>
                        <a href="/register" class="btn btn-primary rounded-full px-7 font-semibold shadow-glass shrink-0">
                            Daftar &amp; Pilih Kelas Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section aria-labelledby="sale-heading"
        class="relative mx-auto flex max-w-7xl flex-col items-center px-4 pt-32 text-center sm:px-6 lg:px-8 pb-36">
        <div class="mx-auto max-w-2xl lg:max-w-none">
            <h2 id="sale-heading"
                class="font-serif text-4xl sm:text-6xl lg:text-7xl font-bold text-violetPrimary-700 leading-[1.08] tracking-tight">
                Promo
                Bulan Ini: <br>Beli 1 Kelas Gratis Akses Semua Kelas!</h2>

            <div id="sale-countdown"
                data-deadline="{{ \Carbon\Carbon::parse(\App\Models\Setting::get('promo_end_date', now()->endOfMonth()->format('Y-m-d H:i:s')))->toIso8601String() }}"
                class="mt-8 flex items-center justify-center gap-4 sm:gap-8 text-center">
                <div class="flex flex-col items-center min-w-[3.5rem] sm:min-w-[4.5rem]">
                    <span id="sale-cd-days" aria-live="polite" aria-label="15"
                        class="sale-cd-num font-serif text-4xl sm:text-5xl font-bold text-violetPrimary-700 leading-none tabular-nums">15</span>
                    <span class="mt-2 text-sm font-medium text-gray-500">Days</span>
                </div>

                <span class="font-serif text-3xl text-violetPrimary-700/50 -mt-5">:</span>

                <div class="flex flex-col items-center min-w-[3.5rem] sm:min-w-[4.5rem]">
                    <span id="sale-cd-hours" aria-live="polite" aria-label="10"
                        class="sale-cd-num font-serif text-4xl sm:text-5xl font-bold text-violetPrimary-700 leading-none tabular-nums">10</span>
                    <span class="mt-2 text-sm font-medium text-gray-500">Hours</span>
                </div>

                <span class="font-serif text-3xl text-violetPrimary-700/50 -mt-5">:</span>

                <div class="flex flex-col items-center min-w-[3.5rem] sm:min-w-[4.5rem]">
                    <span id="sale-cd-minutes" aria-live="polite" aria-label="24"
                        class="sale-cd-num font-serif text-4xl sm:text-5xl font-bold text-violetPrimary-700 leading-none tabular-nums">24</span>
                    <span class="mt-2 text-sm font-medium text-gray-500">Min</span>
                </div>

                <span class="font-serif text-3xl text-violetPrimary-700/50 -mt-5">:</span>

                <div class="flex flex-col items-center min-w-[3.5rem] sm:min-w-[4.5rem]">
                    <span id="sale-cd-seconds" aria-live="polite" aria-label="59"
                        class="sale-cd-num font-serif text-4xl sm:text-5xl font-bold text-violetPrimary-700 leading-none tabular-nums">59</span>
                    <span class="mt-2 text-sm font-medium text-gray-500">Sec</span>
                </div>
            </div>

            <p class="mx-auto mt-4 max-w-xl text-base font-bold text-obsidian">Cukup daftar dan bayar 1 paket kelas apa
                saja, Anda
                otomatis mendapatkan akses ke seluruh channel materi (Pronunciation, Speaking / Casual Coversation, Simple
                Grammar & Vocabulary).</p>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-3.5">
                <a href="/register" class="btn btn-primary rounded-full px-7 shadow-glass">
                    Daftar Sekarang
                </a>

            </div>
        </div>
    </section>

    <style>
        .sale-cd-num {
            display: inline-block;
            transition: opacity 0.2s ease, transform 0.2s ease;
        }

        .sale-cd-num.is-ticking {
            opacity: 0.35;
            transform: translateY(-3px);
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const container = document.getElementById('sale-countdown');
            if (!container) return;

            const deadline = container.getAttribute('data-deadline');
            const targetTime = deadline ? new Date(deadline).getTime() : Date.now();

            const els = {
                days: document.getElementById('sale-cd-days'),
                hours: document.getElementById('sale-cd-hours'),
                minutes: document.getElementById('sale-cd-minutes'),
                seconds: document.getElementById('sale-cd-seconds'),
            };

            const updateUnit = (el, val) => {
                if (!el) return;
                const formatted = String(Math.max(0, Math.floor(val))).padStart(2, '0');
                if (el.textContent !== formatted) {
                    el.classList.add('is-ticking');
                    setTimeout(() => {
                        el.textContent = formatted;
                        el.setAttribute('aria-label', formatted);
                        el.classList.remove('is-ticking');
                    }, 90);
                }
            };

            const render = () => {
                const diff = Math.max(0, targetTime - Date.now());
                updateUnit(els.days, Math.floor(diff / 86400000));
                updateUnit(els.hours, Math.floor((diff / 3600000) % 24));
                updateUnit(els.minutes, Math.floor((diff / 60000) % 60));
                updateUnit(els.seconds, Math.floor((diff / 1000) % 60));
            };

            render();
            setInterval(render, 1000);
        });
    </script>

    <!-- Community Focus Section -->
    {{-- <section id="komunitas" class="py-24 ">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class=" p-8 sm:p-12 lg:p-16 ">
                <div class="grid grid-cols-1  gap-12 items-center">
                    <div class="space-y-6 text-center ">

                        <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-obsidian leading-tight">Group
                            Telegram Aktif disertai Bot</h2>
                        <div class="flex justify-center h-40">
                            <iframe src="https://lottie.host/embed/5cc51f53-5845-41ed-9023-0e680d86973f/lDProoe3Fk.lottie"
                                class="w-full h-full border-0 pointer-events-none" title="Bot Telegram Animation"
                                scrolling="no"></iframe>
                        </div>
                        <p class="text-obsidian/75 text-base leading-relaxed">
                            Belajar Bahasa Inggris tidak cukup hanya teori. Di Telegram group eksklusif kami, kamu bisa
                            latihan daily discussion, tanya jawab materi, serta mendapatkan pengingat otomatis jadwal kelas
                            live.
                        </p>
                        <div>
                            <a href="/register" class="btn btn-primary rounded-full px-7 shadow-glass">
                                Gabung Komunitas
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section> --}}

@endsection
