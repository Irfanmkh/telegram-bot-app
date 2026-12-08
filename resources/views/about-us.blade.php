@extends('layouts.app')

@section('content')
    <!-- Header / Hero Section -->

    <section id="founder" class="relative py-14 px-4 sm:px-6 overflow-hidden">
        <!-- Subtle Royal Violet & Champagne Ambient Glow behind the Glass Spread -->


        <div class="max-w-6xl mx-auto relative z-10">
            <!-- Refined Frosted Glass Magazine Container -->
            <div class="rounded-[2.25rem] p-6 sm:p-10 lg:p-14">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

                    <!-- Left Column (5 cols): Editorial Stage Portrait Frame -->
                    <div class="lg:col-span-5">
                        <div class="relative group mx-auto max-w-md lg:max-w-none">
                            <!-- Outer Champagne Gold Hairline Frame -->
                            <div
                                class="relative rounded-3xl overflow-hidden border border-champagne-500/40 bg-obsidian shadow-2xl aspect-[4/5]">
                                <img src="/images/aziz.jpeg"
                                    onerror="this.onerror=null;this.src='https://placehold.co/800x1000/18181B/DDD6FE?text=Abdul+Aziz+%E2%80%94+Founder+of+Ayo+Fasih!';"
                                    alt="Abdul Aziz — Founder of Ayo Fasih!"
                                    class="w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-[1.03]" />
                                <!-- Deep Royal Violet & Obsidian Atmospheric Vignette at Base for Seamless Contrast -->
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-violetPrimary-950/90 via-obsidian/20 to-transparent">
                                </div>
                                <div
                                    class="absolute inset-0 ring-1 ring-inset ring-white/15 rounded-3xl pointer-events-none">
                                </div>

                                <!-- Floating Frosted-Glass Identity Badge Overlapping Bottom -->
                                <div
                                    class="absolute bottom-4 inset-x-4 sm:bottom-5 sm:inset-x-5 rounded-2xl p-4 bg-white/15 backdrop-blur-md border border-white/25 text-white shadow-lg">
                                    <div class="flex items-center justify-between gap-3">
                                        <div>
                                            <p
                                                class="font-serif text-base sm:text-lg font-bold tracking-tight text-white leading-snug">
                                                Abdul Aziz
                                            </p>
                                            <p class="text-xs font-medium text-violetPrimary-100 mt-0.5">
                                                Founder of Ayo Fasih!
                                            </p>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column (7 cols): Founder's Manifesto & Narrative -->
                    <div class="lg:col-span-7 space-y-6">
                        <!-- Eyebrow Pill -->

                        <!-- Pull-Quote Hero Headline -->
                        <blockquote
                            class="font-serif text-2xl sm:text-3xl lg:text-[2.1rem] font-semibold text-obsidian leading-[1.24] tracking-tight">
                            “Five years in services and marketing taught me one simple truth, people don’t buy mere
                            information. They buy the
                            <span class="italic text-violetPrimary-700 underline decoration-2 underline-offset-4">courage
                                to speak up.”</span>
                        </blockquote>

                        <!-- Narrative Paragraphs -->
                        <div class="space-y-4 text-sm sm:text-base text-zinc-600 leading-relaxed">
                            <p>
                                My name is <strong class="font-semibold text-obsidian">Abdul Aziz</strong> founder of
                                <strong class="font-semibold text-violetPrimary-800">Ayo Fasih!</strong>, from Indonesia.
                                For five years, I worked on the front lines of service learning how people communicate,
                                build trust, and bridge differences.
                            </p>
                            <p>
                                Then I saw a gap, many people actually understand English, yet hesitate to speak it. Afraid
                                of making mistakes. Afraid of sounding imperfect.
                            </p>
                            <p>
                                Out of that friction, <strong class="font-semibold text-obsidian">Ayo Fasih!</strong> was
                                born. Not just another language class. Not just theory. A space where speaking feels
                                natural, human, and confident.
                            </p>
                        </div>

                        <!-- Closing Signature Callout Card -->
                        <div
                            class="rounded-2xl p-5 sm:p-6 bg-gradient-to-r from-violetPrimary-50/90 via-white/90 to-champagne-50/70 border border-violetPrimary-200/70 border-l-4  shadow-sm space-y-4">
                            <p class="font-serif italic text-base sm:text-lg font-medium text-obsidian leading-relaxed">
                                “Because true fluency isn’t about sounding like someone else it’s about being yourself,
                                clearly.”
                            </p>

                            <div
                                class="pt-3 border-t border-violetPrimary-200/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div>
                                    <div class="font-serif italic text-xl font-bold text-violetPrimary-900 tracking-wide">
                                        Abdul Aziz
                                    </div>
                                    <div class="text-xs text-zinc-500 font-medium">
                                        Founder, Ayo Fasih!
                                    </div>
                                </div>

                                <a href="#kelas"
                                    class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-violetPrimary-700 hover:text-violetPrimary-900 transition-colors group">
                                    <span>Mulai Berani Bicara di Grup</span>
                                    <span class="transition-transform group-hover:translate-x-1">→</span>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>




    <!-- Metode Pembelajaran (Highlight) -->
    @php
        $valueKeywords = [
            [
                'text' => 'SPEAK',
                'badge' => 'bg-violetPrimary-100 text-violetPrimary-800 border border-violetPrimary-200',
            ],
            [
                'text' => 'CONNECT',
                'badge' => 'bg-champagne-100 text-champagne-700 border border-champagne-500/30',
            ],
            [
                'text' => 'EMPOWER',
                'badge' => 'bg-violetPrimary-100 text-violetPrimary-800 border border-violetPrimary-200',
            ],
            [
                'text' => 'PRACTICE',
                'badge' => 'bg-champagne-100 text-champagne-700 border border-champagne-500/30',
            ],
            [
                'text' => 'GROW',
                'badge' => 'bg-violetPrimary-100 text-violetPrimary-800 border border-violetPrimary-200',
            ],
            [
                'text' => 'REPEAT',
                'badge' => 'bg-champagne-100 text-champagne-700 border border-champagne-500/30',
            ],
        ];

        // Duplikasi item pertama di akhir untuk transisi loop tanpa patah
        $loopKeywords = array_merge($valueKeywords, [$valueKeywords[0]]);
    @endphp

    <style>
        @keyframes ayofasih-values-rotate {

            0%,
            12% {
                transform: translateY(0);
            }

            16.66%,
            28.66% {
                transform: translateY(calc(var(--ticker-h) * -1));
            }

            33.33%,
            45.33% {
                transform: translateY(calc(var(--ticker-h) * -2));
            }

            50%,
            62% {
                transform: translateY(calc(var(--ticker-h) * -3));
            }

            66.66%,
            78.66% {
                transform: translateY(calc(var(--ticker-h) * -4));
            }

            83.33%,
            95.33% {
                transform: translateY(calc(var(--ticker-h) * -5));
            }

            100% {
                transform: translateY(calc(var(--ticker-h) * -6));
            }
        }

        .ayofasih-ticker-wrap {
            --ticker-h: 3.25rem;
            display: inline-flex;
            height: var(--ticker-h);
            overflow: hidden;
            vertical-align: middle;
        }

        @media (min-width: 1024px) {
            .ayofasih-ticker-wrap {
                --ticker-h: 4rem;
            }
        }

        .ayofasih-values-list {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            will-change: transform;
            animation: ayofasih-values-rotate 12s cubic-bezier(0.22, 1, 0.36, 1) infinite;
        }

        .ayofasih-values-item {
            box-sizing: border-box;
            height: var(--ticker-h);
            flex: 0 0 var(--ticker-h);
            width: fit-content;
            display: inline-flex;
            align-items: center;
            justify-content: flex-start;
            padding: 0 0.875rem;
            border-radius: 0.875rem;
            white-space: nowrap;
            line-height: 1;
        }
    </style>

    <section class="py-12 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div
                class="relative overflow-hidden rounded-3xl bg-alabaster border border-violetPrimary-200/90 shadow-editorial p-8 md:p-12">
                <!-- Diagonal Grid Background Layer -->
                <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0 opacity-45"
                    style="
                background-image:
                    repeating-linear-gradient(45deg, rgba(109, 40, 217, 0.08) 0, rgba(109, 40, 217, 0.08) 1px, transparent 1px, transparent 20px),
                    repeating-linear-gradient(-45deg, rgba(109, 40, 217, 0.08) 0, rgba(109, 40, 217, 0.08) 1px, transparent 1px, transparent 20px);
                background-size: 40px 40px;
            ">
                </div>

                <!-- Soft Radial Mask -->
                <div aria-hidden="true"
                    class="pointer-events-none absolute inset-0 z-0 bg-gradient-to-r from-alabaster/90 via-alabaster/75 to-alabaster/60">
                </div>

                <!-- 2-Column Grid Content -->
                <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 items-center gap-8 lg:gap-10">
                    <!-- Kolom Kiri: Deskripsi Global Speaking Partner -->
                    <div class="lg:col-span-7 text-center lg:text-left">
                        <h3
                            class="font-serif text-2xl sm:text-3xl md:text-4xl font-semibold text-obsidian mb-4 tracking-tight">
                            Global Speaking Partner
                        </h3>
                        <p class="text-obsidian/75 text-base leading-relaxed max-w-2xl mx-auto lg:mx-0">
                            Pembelajaran berbasis modul terstruktur yang diimbangi dengan
                            <strong class="text-obsidian font-semibold">praktek langsung</strong>. Kamu akan berlatih
                            berinteraksi secara real-time bersama
                            <span class="italic font-medium text-violetPrimary-800">speaking partner</span> kami dari
                            <span class="text-violetPrimary-700 font-semibold border-b-2 border-champagne-500/50 pb-0.5">
                                Arab Saudi, India, Malawi dan Sudan
                            </span>.
                        </p>
                    </div>

                    <!-- Kolom Kanan: Rotating Core Values -->
                    <div
                        class="lg:col-span-5 flex flex-col items-center lg:items-end justify-center pt-6 lg:pt-0 border-t lg:border-t-0 lg:border-l border-violetPrimary-200/70 lg:pl-10">


                        <div
                            class="flex items-center justify-center lg:justify-end gap-2.5 sm:gap-3 font-serif text-3xl sm:text-4xl lg:text-[2.75rem] font-bold text-obsidian tracking-tight">
                            <span>WE</span>
                            <span class="ayofasih-ticker-wrap">
                                <span class="ayofasih-values-list">
                                    @foreach ($loopKeywords as $index => $keyword)
                                        <span class="ayofasih-values-item {{ $keyword['badge'] }}"
                                            @if ($loop->last) aria-hidden="true" @endif>
                                            {{ $keyword['text'] }}
                                        </span>
                                    @endforeach
                                </span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-alabaster/80 border-t border-violetPrimary-200/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header + Animasi Teks -->
            <div class="text-center max-w-3xl mx-auto mb-16">




                <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-violetPrimary-800">
                    CORE VALUES
                </h2>
                <p class="text-obsidian/70 mt-3 text-sm sm:text-base leading-relaxed">
                    Prinsip yang kami pegang teguh untuk menciptakan ekosistem belajar yang ideal.
                </p>
            </div>

            <!-- 3 Kartu Core Values -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Value 1 -->
                <div
                    class="glass-card border border-violetPrimary-200/80 hover:border-violetPrimary-500/50 transition-all duration-300 rounded-2xl p-8 flex flex-col items-start shadow-glass">
                    <span class="w-8 h-1 rounded-full bg-violetPrimary-600 mb-4"></span>
                    <h3 class="font-serif text-xl font-bold text-obsidian mb-3">
                        Empowerment Over Perfection
                    </h3>
                    <p class="text-obsidian/75 text-sm leading-relaxed">
                        Percaya diri untuk mulai berbicara lebih bernilai daripada menunggu hingga tata bahasa maupun
                        pengucapan menjadi sempurna.
                    </p>
                </div>

                <!-- Value 2 -->
                <div
                    class="glass-card border border-violetPrimary-200/80 hover:border-violetPrimary-500/50 transition-all duration-300 rounded-2xl p-8 flex flex-col items-start shadow-glass">
                    <span class="w-8 h-1 rounded-full bg-champagne-600 mb-4"></span>
                    <h3 class="font-serif text-xl font-bold text-obsidian mb-3">
                        Authentic Communication
                    </h3>
                    <p class="text-obsidian/75 text-sm leading-relaxed">
                        Mengutamakan kelancaran (fluency) dan pemahaman konteks dalam dunia nyata dibanding terpaku pada <em
                            class="italic text-obsidian font-medium">textbook</em> semata.
                    </p>
                </div>

                <!-- Value 3 -->
                <div
                    class="glass-card border border-violetPrimary-200/80 hover:border-violetPrimary-500/50 transition-all duration-300 rounded-2xl p-8 flex flex-col items-start shadow-glass">
                    <span class="w-8 h-1 rounded-full bg-violetPrimary-600 mb-4"></span>
                    <h3 class="font-serif text-xl font-bold text-obsidian mb-3">
                        Bold &amp; Inclusive
                    </h3>
                    <p class="text-obsidian/75 text-sm leading-relaxed">
                        Terbuka bagi semua tingkat kemampuan dengan gaya penyampaian materi yang selalu segar, ramah, dan
                        adaptif terhadap kebutuhan siswa.
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection
