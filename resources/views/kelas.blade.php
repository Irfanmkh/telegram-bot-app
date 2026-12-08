@extends('layouts.app')

@section('content')
    @php
        $isPromoActive = \App\Models\Setting::isPromoAllAccessActive();
        $promoTitle = \App\Models\Setting::get(
            'promo_title',
            'Promo Bulan Ini: Beli 1 Kelas Gratis Akses Semua Kelas!',
        );

        // Aman jika route mengirim $packages maupun $class
        $packages = $packages ?? ($class ?? collect());
    @endphp

    {{-- 1. EDITORIAL HEADER & PROMO BANNER --}}
    <section class="relative pt-28 pb-14 sm:pt-36 sm:pb-20 px-4 sm:px-6 lg:px-8 overflow-hidden">
        <div class="max-w-6xl mx-auto">


            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-end">
                <div class="lg:col-span-7">


                    <h1
                        class="font-serif text-4xl sm:text-5xl lg:text-[3.25rem] font-bold text-obsidian leading-[1.12] tracking-tight">
                        Pilih Ruang Kelas yang Sesuai Targetmu.
                    </h1>
                </div>


            </div>


            <!-- Glassmorphic Promo Banner (Muncul jika Promo Aktif) -->
            @if ($isPromoActive)
                <div
                    class="mt-10 relative overflow-hidden rounded-2xl border border-champagne-500/40 bg-violetPrimary-900 p-6 sm:p-7 text-alabaster shadow-glass">
                    <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-start sm:items-center gap-4">

                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="text-[10px] font-bold uppercase tracking-wider">
                                        Penawaran Terbatas
                                    </span>

                                </div>
                                <p class="font-serif text-lg sm:text-xl font-semibold text-white leading-snug">
                                    {{ $promoTitle }}
                                </p>
                            </div>
                        </div>

                        <a href="#kelas"
                            class="btn btn-sm sm:btn-md rounded-full border-none bg-champagne-500 hover:bg-champagne-400 text-obsidian font-semibold px-6 shrink-0">
                            Klaim Sekarang
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- 2. KATALOG KELAS DINAMIS --}}
    <section id="kelas" class="py-12 sm:py-16 px-4 sm:px-6 lg:px-8 border-t border-violetPrimary-200/50">
        <div class="max-w-6xl mx-auto">
            <!-- Sub-Header Katalog -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-10">
                <div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-obsidian tracking-tight">
                        Daftar Kelas Aktif
                    </h2>
                    <p class="text-xs sm:text-sm text-obsidian/60 mt-1">
                        Sistem berlangganan bulanan yang praktis. Mulai latihan di hari yang sama setelah pendaftaran.
                    </p>
                </div>

                @if ($packages->isNotEmpty())
                    <span
                        class="self-start sm:self-auto rounded-full border border-violetPrimary-200/80 bg-white/50 px-4 py-1.5 text-xs font-medium text-obsidian/70 backdrop-blur-md">
                        Menampilkan <strong class="text-violetPrimary-800">{{ $packages->count() }}</strong> program kelas
                    </span>
                @endif
            </div>

            <!-- Grid Kelas Dinamis -->
            @if ($packages->isEmpty())
                <div class="border border-violetPrimary-200/80 rounded-2xl p-12 text-center bg-white/40 backdrop-blur-xl">
                    <p class="font-serif text-xl font-semibold text-obsidian mb-2">Kelas Sedang Disiapkan</p>
                    <p class="text-sm text-obsidian/65 max-w-md mx-auto">
                        Kurikulum dan jadwal mentor untuk periode terbaru sedang difinalisasi. Silakan cek kembali dalam
                        waktu dekat.
                    </p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-7">
                    @foreach ($packages as $index => $package)
                        @php
                            $hasDiscount =
                                !empty($package->original_price) && $package->original_price > $package->price;
                            $discountPercent = $hasDiscount
                                ? round((($package->original_price - $package->price) / $package->original_price) * 100)
                                : 0;
                        @endphp

                        <article
                            class="group relative flex flex-col justify-between overflow-hidden rounded-2xl border border-violetPrimary-200/70 bg-white/45 p-7 backdrop-blur-xl transition-all duration-300 hover:-translate-y-1 hover:border-violetPrimary-500/50 hover:bg-white/70 hover:shadow-glass sm:p-8">

                            <div>
                                <!-- Card Header -->
                                <div class="flex items-center justify-between mb-7">
                                    <span class="font-serif text-sm font-semibold tracking-widest text-champagne-700">
                                        {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                    </span>

                                    <div class="flex items-center gap-2">
                                        @if ($hasDiscount && $discountPercent > 0)
                                            <span
                                                class="rounded-full border border-champagne-500/35 bg-champagne-100/80 px-3 py-1 text-[11px] font-semibold text-champagne-700">
                                                Hemat {{ $discountPercent }}%
                                            </span>
                                        @else
                                            <span
                                                class="rounded-full border border-violetPrimary-200/80 bg-violetPrimary-50/70 px-3 py-1 text-[11px] font-medium text-violetPrimary-800">
                                                Akses Bulanan
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Card Content -->
                                <div class="mb-7">
                                    <h3
                                        class="mb-3 font-serif text-2xl font-bold leading-snug text-obsidian group-hover:text-violetPrimary-900 transition-colors">
                                        {{ $package->name }}
                                    </h3>

                                    <p class="text-sm leading-relaxed text-obsidian/65">
                                        {{ !empty($package->description)
                                            ? trim(html_entity_decode(strip_tags($package->description)))
                                            : "Akses penuh channel materi {$package->name} & grup latihan interaktif via Telegram." }}
                                    </p>
                                </div>

                                <!-- Micro-Highlights Fasilitas Kelas -->
                                <ul class="space-y-2.5 mb-8 text-xs text-obsidian/75">
                                    <li class="flex items-center gap-2.5">
                                        <span
                                            class="flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-violetPrimary-100 text-[10px] font-bold text-violetPrimary-800">✓</span>
                                        <span>Grup diskusi & *voice note* Telegram</span>
                                    </li>
                                    <li class="flex items-center gap-2.5">
                                        <span
                                            class="flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-violetPrimary-100 text-[10px] font-bold text-violetPrimary-800">✓</span>
                                        <span>Koreksi *pronunciation* & *natural phrasing*</span>
                                    </li>
                                    <li class="flex items-center gap-2.5">
                                        <span
                                            class="flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-violetPrimary-100 text-[10px] font-bold text-violetPrimary-800">✓</span>
                                        <span>Sesi interaksi bersama mentor internasional</span>
                                    </li>
                                </ul>
                            </div>

                            <!-- Card Footer -->
                            <div class="border-t border-violetPrimary-200/60 pt-6">
                                <div class="flex items-end justify-between gap-3 mb-5">
                                    <div>
                                        @if ($hasDiscount)
                                            <span class="mb-0.5 block text-xs text-obsidian/45 line-through">
                                                Rp {{ number_format($package->original_price, 0, ',', '.') }}
                                            </span>
                                        @endif

                                        <div class="flex items-baseline gap-1">
                                            <span
                                                class="font-serif text-3xl font-bold leading-tight text-violetPrimary-800">
                                                Rp {{ number_format($package->price, 0, ',', '.') }}
                                            </span>
                                            <span class="text-xs text-obsidian/50">/bulan</span>
                                        </div>
                                    </div>


                                </div>

                                <a href="{{ url('/register?package_id=' . $package->id) }}"
                                    class="btn btn-primary w-full rounded-full font-semibold text-sm shadow-glass transition-transform duration-200 group-hover:scale-[1.01]">
                                    Daftar Kelas Ini
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- 3. ALUR BELAJAR DI TELEGRAM (HOW IT WORKS) --}}
    {{-- <section class="py-20 sm:py-24 px-4 sm:px-6 lg:px-8 border-t border-violetPrimary-200/50">
        <div class="max-w-6xl mx-auto">
            <div class="max-w-2xl mb-14">
                <span class="text-xs font-bold uppercase tracking-widest text-champagne-700">
                    Metode Praktis
                </span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-obsidian mt-2 leading-tight">
                    Belajar Tanpa Beban, Langsung dari Telegram.
                </h2>
                <p class="text-sm sm:text-base text-obsidian/65 mt-3 leading-relaxed">
                    Tidak perlu menginstal aplikasi tambahan atau menyesuaikan jadwal kaku. Semua latihan dirancang menyatu
                    dengan rutinitas harianmu.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    $steps = [
                        [
                            'num' => 'I',
                            'title' => 'Pilih Kelas & Daftar',
                            'desc' =>
                                'Tentukan kelas sesuai kebutuhanmu, selesaikan pendaftaran, dan dapatkan tautan akses grup privat.',
                        ],
                        [
                            'num' => 'II',
                            'title' => 'Terima Prompt Harian',
                            'desc' =>
                                'Setiap hari mentor membagikan topik obrolan nyata, kosakata kontekstual, atau studi kasus singkat.',
                        ],
                        [
                            'num' => 'III',
                            'title' => 'Kirim Voice Note',
                            'desc' =>
                                'Rekam pendapatmu selama 1–2 menit. Tidak perlu takut salah—grup ini adalah ruang aman untuk berlatih.',
                        ],
                        [
                            'num' => 'IV',
                            'title' => 'Dapat Koreksi Personal',
                            'desc' =>
                                'Mentor mengoreksi pelafalan, tata bahasa, dan memberikan alternatif kalimat yang terdengar lebih natural.',
                        ],
                    ];
                @endphp

                @foreach ($steps as $step)
                    <div
                        class="rounded-2xl border border-violetPrimary-200/70 bg-white/40 p-6 sm:p-7 backdrop-blur-xl flex flex-col justify-between">
                        <div>
                            <div
                                class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-champagne-500/30 bg-champagne-100/60 font-serif text-sm font-bold text-champagne-700 mb-6">
                                {{ $step['num'] }}
                            </div>
                            <h3 class="font-serif text-xl font-bold text-obsidian mb-2.5">
                                {{ $step['title'] }}
                            </h3>
                            <p class="text-sm text-obsidian/65 leading-relaxed">
                                {{ $step['desc'] }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section> --}}

    {{-- 4. STANDAR PENGALAMAN BELAJAR (VALUE PILLARS) --}}
    <section class="py-16 sm:py-20 px-4 sm:px-6 lg:px-8 border-t border-violetPrimary-200/50">
        <div class="max-w-6xl mx-auto">
            <div class="rounded-3xl border border-violetPrimary-200/80 bg-white/50 p-8 sm:p-12 backdrop-blur-xl">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                    <div class="lg:col-span-5">
                        <span class="text-xs font-bold uppercase tracking-widest text-violetPrimary-700">
                            Kenapa Ayo Fasih!
                        </span>
                        <h2 class="font-serif text-3xl font-bold text-obsidian mt-2 leading-tight">
                            Fokus pada Keberanian Bicara, Bukan Hafalan Rumus.
                        </h2>
                        <p class="text-sm text-obsidian/65 mt-4 leading-relaxed">
                            Banyak orang paham grammar saat membaca, tetapi mendadak kaku saat harus berbicara. Kami
                            menjembatani celah tersebut lewat interaksi manusiawi setiap hari.
                        </p>
                    </div>

                    <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="rounded-2xl border border-violetPrimary-200/60 bg-alabaster/80 p-5">
                            <h4 class="font-serif text-lg font-bold text-obsidian mb-1.5">Eksposur Aksen Global</h4>
                            <p class="text-xs text-obsidian/65 leading-relaxed">
                                Terbiasa mendengar dan merespons cara bicara mentor dari berbagai negara secara langsung.
                            </p>
                        </div>

                        <div class="rounded-2xl border border-violetPrimary-200/60 bg-alabaster/80 p-5">
                            <h4 class="font-serif text-lg font-bold text-obsidian mb-1.5">Lingkungan Tanpa Penghakiman</h4>
                            <p class="text-xs text-obsidian/65 leading-relaxed">
                                Semua peserta berangkat dari tujuan yang sama: bertumbuh bersama tanpa rasa malu saat
                                keliru.
                            </p>
                        </div>

                        <div class="rounded-2xl border border-violetPrimary-200/60 bg-alabaster/80 p-5">
                            <h4 class="font-serif text-lg font-bold text-obsidian mb-1.5">Materi Ringkas & Relevan</h4>
                            <p class="text-xs text-obsidian/65 leading-relaxed">
                                Topik pembahasan disesuaikan dengan situasi kerja, perjalanan, interview, hingga obrolan
                                kasual.
                            </p>
                        </div>

                        <div class="rounded-2xl border border-violetPrimary-200/60 bg-alabaster/80 p-5">
                            <h4 class="font-serif text-lg font-bold text-obsidian mb-1.5">Fleksibel 24 Jam</h4>
                            <p class="text-xs text-obsidian/65 leading-relaxed">
                                Setor latihan kapan saja di sela kesibukan kuliah atau kantor tanpa takut tertinggal sesi.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. FAQ (MENGGUNAKAN DAISYUI COLLAPSE ACCORDION) --}}
    <section class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8 border-t border-violetPrimary-200/50">
        <div class="max-w-3xl mx-auto">
            <div class="text-center mb-12">
                <span class="text-xs font-bold uppercase tracking-widest text-champagne-700">
                    Pertanyaan Umum
                </span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-obsidian mt-2">
                    Hal yang Sering Ditanyakan
                </h2>
            </div>

            <div class="space-y-3.5">
                <div
                    class="collapse collapse-plus rounded-2xl border border-violetPrimary-200/70 bg-white/45 backdrop-blur-xl">
                    <input type="radio" name="ayofasih-faq" checked="checked" />
                    <div class="collapse-title font-serif text-lg font-semibold text-obsidian">
                        Apakah kelas ini cocok untuk pemula yang masih terbata-bata?
                    </div>
                    <div class="collapse-content text-sm text-obsidian/70 leading-relaxed">
                        <p>
                            Sangat cocok. Justru Ayo Fasih! dirancang untuk membantu kamu melewati rasa gugup di tahap
                            awal. Mentor akan membimbing secara bertahap mulai dari kalimat sederhana hingga kamu terbiasa
                            menyusun pendapat sendiri.
                        </p>
                    </div>
                </div>

                <div
                    class="collapse collapse-plus rounded-2xl border border-violetPrimary-200/70 bg-white/45 backdrop-blur-xl">
                    <input type="radio" name="ayofasih-faq" />
                    <div class="collapse-title font-serif text-lg font-semibold text-obsidian">
                        Bagaimana sistem berlangganan bulanannya bekerja?
                    </div>
                    <div class="collapse-content text-sm text-obsidian/70 leading-relaxed">
                        <p>
                            Setelah kamu memilih kelas dan menyelesaikan pembayaran, akunmu langsung mendapatkan akses penuh
                            ke channel materi dan grup praktik Telegram selama 30 hari. Kamu bebas memperpanjang di bulan
                            berikutnya sesuai kebutuhan belajarmu.
                        </p>
                    </div>
                </div>

                <div
                    class="collapse collapse-plus rounded-2xl border border-violetPrimary-200/70 bg-white/45 backdrop-blur-xl">
                    <input type="radio" name="ayofasih-faq" />
                    <div class="collapse-title font-serif text-lg font-semibold text-obsidian">
                        Apakah ada jadwal jam khusus harus online di Telegram?
                    </div>
                    <div class="collapse-content text-sm text-obsidian/70 leading-relaxed">
                        <p>
                            Tidak ada jam wajib. Materi dan tantangan harian dibagikan setiap hari, dan kamu bisa mengirim
                            rekaman *voice note* maupun jawaban kapan saja saat waktu luang. Mentor akan meninjau dan
                            memberikan umpan balik secara berkala setiap harinya.
                        </p>
                    </div>
                </div>

                <div
                    class="collapse collapse-plus rounded-2xl border border-violetPrimary-200/70 bg-white/45 backdrop-blur-xl">
                    <input type="radio" name="ayofasih-faq" />
                    <div class="collapse-title font-serif text-lg font-semibold text-obsidian">
                        Siapa saja mentor yang membimbing di dalam grup?
                    </div>
                    <div class="collapse-content text-sm text-obsidian/70 leading-relaxed">
                        <p>
                            Kamu akan dibimbing oleh kombinasi mentor Indonesia berpengalaman (yang siap membantu
                            menjelaskan nuansa bahasa secara mudah) serta mentor warga negara asing (*native/international
                            mentors*) untuk melatih keberanian dan kealamian percakapanmu.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. CLOSING EDITORIAL CTA --}}
    <section class="pb-24 pt-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-5xl mx-auto">
            <div
                class="relative overflow-hidden rounded-3xl border border-violetPrimary-300/60 bg-white/55 p-8 sm:p-12 text-center backdrop-blur-xl shadow-glass">
                <span class="text-xs font-bold uppercase tracking-widest text-violetPrimary-700">
                    Mulai Langkah Pertamamu
                </span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-obsidian mt-2.5 max-w-2xl mx-auto leading-tight">
                    Kefasihan Sejati Dimulai Saat Kamu Berani Bersuara.
                </h2>
                <p class="text-sm sm:text-base text-obsidian/65 mt-3.5 max-w-xl mx-auto leading-relaxed">
                    Pilih kelas yang paling dekat dengan tujuanmu hari ini dan mulai bangun kebiasaan berbicara bahasa
                    Inggris setiap hari.
                </p>

                <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-3.5">
                    <a href="#kelas" class="btn btn-primary rounded-full px-8 font-semibold text-sm shadow-glass">
                        Pilih Kelas Sekarang
                    </a>
                    <a href="{{ url('/') }}"
                        class="btn btn-ghost rounded-full px-7 text-sm font-semibold text-obsidian/80 hover:bg-violetPrimary-100/60">
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
