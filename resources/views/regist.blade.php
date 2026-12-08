@extends('layouts.app')

@section('content')
    @php
        $isPromoActive = \App\Models\Setting::isPromoAllAccessActive();
        $allClassNames = $packages->pluck('name')->implode(', ');
        $promoTitle = \App\Models\Setting::get(
            'promo_title',
            'Promo Bulan Ini: Beli 1 Kelas Gratis Akses Semua Kelas!',
        );
    @endphp

    <section id="register" class="py-20 sm:py-24 px-4 sm:px-6 lg:px-8">
        <div class="max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">

            <!-- Kolom Kiri: Judul & Info Promo -->
            <div class="lg:col-span-5 lg:pt-2">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-champagne-700 mb-3">
                    Pendaftaran Kelas
                </p>
                <h1 class="font-serif text-3xl sm:text-4xl font-bold text-obsidian tracking-tight leading-tight">
                    Formulir Pendaftaran
                </h1>
                <p class="text-sm sm:text-base text-obsidian/70 mt-3 leading-relaxed">
                    Isi data dirimu di bawah ini untuk memulai langkah belajar di Ayo Fasih!
                </p>

                @if ($isPromoActive)
                    <div class="mt-7 border-l-2 border-champagne-600 pl-4 py-1 space-y-1.5">
                        <p class="text-xs font-bold uppercase tracking-wider text-champagne-700">
                            Info Promo Aktif
                        </p>
                        <p class="font-serif text-base font-semibold text-obsidian leading-snug">
                            {{ $promoTitle }}
                        </p>
                        <p class="text-xs text-obsidian/70 leading-relaxed">
                            Cukup daftar dan bayar <span class="font-semibold text-obsidian">1 paket kelas</span> apa
                            saja, Anda otomatis mendapatkan akses ke seluruh channel materi (<span
                                class="font-medium text-violetPrimary-800">{{ $allClassNames }}</span>).
                        </p>
                    </div>
                @endif
            </div>

            <!-- Kolom Kanan: Form -->
            <div class="lg:col-span-7">
                <div class="glass-card rounded-2xl border border-violetPrimary-200/80 p-6 sm:p-8 shadow-glass">
                    <form action="{{ route('checkout.process') }}" method="POST" class="space-y-5">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <!-- Nama Lengkap -->
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold uppercase tracking-wider text-obsidian/80">
                                    Nama Lengkap
                                </label>
                                <input type="text" name="name" value="{{ old('name') }}" required
                                    class="w-full bg-alabaster/90 border border-violetPrimary-200 rounded-xl px-4 py-3 text-obsidian placeholder-obsidian/40 focus:outline-none focus:border-violetPrimary-600 focus:ring-1 focus:ring-violetPrimary-600 transition text-sm"
                                    placeholder="Budi Pratama">
                            </div>

                            <!-- Nomor Telegram -->
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold uppercase tracking-wider text-obsidian/80">
                                    Nomor Telegram
                                </label>
                                <input type="number" name="phone" value="{{ old('phone') }}" required
                                    class="w-full bg-alabaster/90 border border-violetPrimary-200 rounded-xl px-4 py-3 text-obsidian placeholder-obsidian/40 focus:outline-none focus:border-violetPrimary-600 focus:ring-1 focus:ring-violetPrimary-600 transition text-sm"
                                    placeholder="081234567890">
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="space-y-1.5">
                            <label class="block text-xs font-semibold uppercase tracking-wider text-obsidian/80">
                                Alamat Email
                            </label>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                class="w-full bg-alabaster/90 border border-violetPrimary-200 rounded-xl px-4 py-3 text-obsidian placeholder-obsidian/40 focus:outline-none focus:border-violetPrimary-600 focus:ring-1 focus:ring-violetPrimary-600 transition text-sm"
                                placeholder="budi@email.com">
                        </div>

                        <!-- Dropdown Pilih Paket (Dinamis dari $packages) -->
                        <div class="space-y-1.5 relative" id="package-dropdown-wrapper">
                            <label class="block text-xs font-semibold uppercase tracking-wider text-obsidian/80">
                                Pilih Paket Pembelajaran
                            </label>

                            <select name="package_id" id="real-package-select" required class="sr-only" tabindex="-1">
                                <option value="" disabled selected>-- Pilih Paket Pembelajaran --</option>
                                @foreach ($packages as $package)
                                    <option value="{{ $package->id }}"
                                        {{ old('package_id') == $package->id ? 'selected' : '' }}>
                                        {{ $package->name }}
                                    </option>
                                @endforeach
                            </select>

                            <button type="button" id="package-dropdown-btn"
                                class="w-full bg-alabaster/90 border border-violetPrimary-200 rounded-xl px-4 py-3 text-left text-obsidian focus:outline-none focus:border-violetPrimary-600 focus:ring-1 focus:ring-violetPrimary-600 transition text-sm flex items-center justify-between gap-2 cursor-pointer">
                                <span id="package-dropdown-label" class="text-obsidian/50 truncate">
                                    -- Pilih Paket Pembelajaran --
                                </span>
                                <svg id="package-dropdown-arrow"
                                    class="h-4 w-4 text-obsidian/60 shrink-0 transition-transform duration-200"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div id="package-dropdown-menu"
                                class="hidden absolute z-50 left-0 right-0 mt-1.5 bg-alabaster border border-violetPrimary-200 rounded-xl shadow-editorial overflow-hidden">

                                @if ($isPromoActive)
                                    <div class="bg-champagne-100/80 border-b border-champagne-500/25 px-4 py-3">
                                        <p class="text-xs font-semibold text-champagne-700">{{ $promoTitle }}</p>
                                        <p class="text-[11px] text-obsidian/75 mt-0.5 leading-relaxed">
                                            Cukup pilih 1 kelas di bawah, otomatis dapat akses ke semua channel:
                                            <span class="font-semibold text-obsidian">{{ $allClassNames }}</span>.
                                        </p>
                                    </div>
                                @endif

                                <div class="max-h-60 overflow-y-auto divide-y divide-violetPrimary-200/50">
                                    @foreach ($packages as $package)
                                        <button type="button" data-value="{{ $package->id }}"
                                            data-label="{{ $package->name }} - Rp {{ number_format($package->price, 0, ',', '.') }}"
                                            class="package-option w-full text-left px-4 py-3 hover:bg-violetPrimary-50 transition-colors flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 cursor-pointer">
                                            <span class="text-sm font-medium text-obsidian">{{ $package->name }}</span>
                                            <div class="text-xs sm:text-right">
                                                <span class="font-semibold text-violetPrimary-800">
                                                    Rp {{ number_format($package->price, 0, ',', '.') }}
                                                </span>
                                                @if ($package->original_price > $package->price)
                                                    <span class="text-obsidian/45 line-through ml-1.5">
                                                        Rp {{ number_format($package->original_price, 0, ',', '.') }}
                                                    </span>
                                                @endif
                                            </div>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Footer Form -->
                        <div
                            class="pt-4 border-t border-violetPrimary-200/60 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <p class="text-xs text-obsidian/65 leading-relaxed sm:max-w-[270px]">
                                Setelah klik tombol di samping, Anda akan mendapatkan rincian pembayaran unik dan diarahkan
                                ke
                                <span class="font-semibold text-obsidian">Bot Telegram</span> untuk verifikasi otomatis.
                            </p>
                            <button type="submit"
                                class="btn btn-primary rounded-full px-7 font-semibold shadow-glass shrink-0 cursor-pointer">
                                Lanjut ke Pembayaran
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const wrapper = document.getElementById('package-dropdown-wrapper');
            const btn = document.getElementById('package-dropdown-btn');
            const menu = document.getElementById('package-dropdown-menu');
            const arrow = document.getElementById('package-dropdown-arrow');
            const label = document.getElementById('package-dropdown-label');
            const realSelect = document.getElementById('real-package-select');
            const options = document.querySelectorAll('.package-option');

            const syncSelectedOption = (val) => {
                if (!val) return;
                const matched = Array.from(options).find(opt => opt.getAttribute('data-value') === String(val));
                if (!matched) return;

                realSelect.value = matched.getAttribute('data-value');
                label.textContent = matched.getAttribute('data-label');
                label.classList.remove('text-obsidian/50');
                label.classList.add('text-obsidian', 'font-medium');

                options.forEach(opt => opt.classList.remove('bg-violetPrimary-100/70'));
                matched.classList.add('bg-violetPrimary-100/70');
            };

            if (realSelect.value) {
                syncSelectedOption(realSelect.value);
            }

            btn.addEventListener('click', function() {
                const isHidden = menu.classList.contains('hidden');
                menu.classList.toggle('hidden', !isHidden);
                arrow.classList.toggle('rotate-180', isHidden);
            });

            options.forEach(option => {
                option.addEventListener('click', function() {
                    syncSelectedOption(this.getAttribute('data-value'));
                    menu.classList.add('hidden');
                    arrow.classList.remove('rotate-180');
                });
            });

            document.addEventListener('click', function(e) {
                if (!wrapper.contains(e.target)) {
                    menu.classList.add('hidden');
                    arrow.classList.remove('rotate-180');
                }
            });
        });
    </script>
@endsection
