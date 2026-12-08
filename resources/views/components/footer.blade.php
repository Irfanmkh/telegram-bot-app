<footer class="relative pt-10 pb-10 sm:pb-14 px-4 sm:px-6 lg:px-8 overflow-hidden">
    <div class="max-w-7xl mx-auto">
        <div
            class="relative overflow-hidden rounded-3xl border border-violetPrimary-200/80 bg-white/55 backdrop-blur-2xl shadow-editorial px-7 py-9 sm:px-12 sm:py-11">

            <!-- Architectural Watermark Monogram (Subtle Glass Engraving) -->
            <div aria-hidden="true"
                class="pointer-events-none select-none absolute -bottom-7 right-6 font-serif text-[7.5rem] sm:text-[9.5rem] font-bold leading-none tracking-tighter text-violetPrimary-900/[0.035]">
                af.
            </div>

            <!-- Top Row: Brand Editorial + Minimal Navigation -->
            <div
                class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-8 pb-8 border-b border-violetPrimary-200/60">

                <!-- Brand Identity -->
                <div class="max-w-md">
                    <a href="{{ url('/') }}" class="inline-flex items-baseline gap-1.5 group">
                        <div class="flex items-center">
                            <img src="{{ asset('images/logos.png') }}" alt="Ayo Fasih!"
                                class="h-8 sm:h-9 w-auto object-contain" />
                        </div>
                    </a>
                    <p class="mt-2.5 text-sm text-obsidian/65 leading-relaxed">
                        Kesalahan ucap adalah bagian dari proses menuju fasih, bukan sesuatu yang menakutkan.
                    </p>
                </div>

                <!-- Clean Editorial Links -->
                <nav aria-label="Footer Navigation"
                    class="flex flex-wrap items-center gap-x-7 gap-y-3 text-sm font-medium text-obsidian/75">
                    <a href="{{ url('/') }}" class="hover:text-violetPrimary-800 transition-colors">
                        Beranda
                    </a>
                    <a href="{{ url('/class') }}" class="hover:text-violetPrimary-800 transition-colors">
                        Kelas
                    </a>
                    <a href="{{ url('/about-us') }}" class="hover:text-violetPrimary-800 transition-colors">
                        Cerita Founder
                    </a>
                    <a href="{{ url('/register') }}"
                        class="inline-flex items-center gap-1.5 text-violetPrimary-800 font-semibold hover:text-champagne-700 transition-colors">
                        <span>Gabung Grup</span>
                        <span aria-hidden="true">↗</span>
                    </a>
                </nav>
            </div>

            <!-- Bottom Row: Status Pill, Copyright & Tactile Glass Socials -->
            <div class="relative z-10 pt-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">

                <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-obsidian/55">
                    <span>&copy; {{ date('Y') }} Ayo Fasih! All rights reserved.</span>
                    <span class="hidden sm:inline text-obsidian/25">&bull;</span>

                </div>

                <!-- Social Tactile Glass Buttons (Telegram, Instagram, TikTok) -->
                <div class="flex items-center gap-2.5">
                    <!-- Telegram -->
                    <a href="#" aria-label="Telegram Ayo Fasih"
                        class="flex h-9 w-9 items-center justify-center rounded-full border border-violetPrimary-200/80 bg-white/60 text-obsidian/75 transition-all duration-200 hover:-translate-y-0.5 hover:border-violetPrimary-400 hover:bg-violetPrimary-800 hover:text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                            fill="currentColor">
                            <path
                                d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z" />
                        </svg>
                    </a>

                    <!-- Instagram -->
                    <a href="#" aria-label="Instagram Ayo Fasih"
                        class="flex h-9 w-9 items-center justify-center rounded-full border border-violetPrimary-200/80 bg-white/60 text-obsidian/75 transition-all duration-200 hover:-translate-y-0.5 hover:border-violetPrimary-400 hover:bg-violetPrimary-800 hover:text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                            <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
                        </svg>
                    </a>

                    <!-- TikTok -->
                    <a href="#" aria-label="TikTok Ayo Fasih"
                        class="flex h-9 w-9 items-center justify-center rounded-full border border-violetPrimary-200/80 bg-white/60 text-obsidian/75 transition-all duration-200 hover:-translate-y-0.5 hover:border-violetPrimary-400 hover:bg-violetPrimary-800 hover:text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                            fill="currentColor">
                            <path
                                d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z" />
                        </svg>
                    </a>
                </div>
            </div>

        </div>
    </div>
</footer>
