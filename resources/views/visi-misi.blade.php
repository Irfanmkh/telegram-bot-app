@extends('layouts.app')

@section('content')
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-28 pb-24">
        <!-- Header -->
        <header class="border-b border-violetPrimary-200/70 pb-10 mb-14">

            <h1 class="font-serif text-4xl sm:text-5xl font-bold text-violetPrimary-700 tracking-tight">
                Visi &amp; Misi Kami
            </h1>
        </header>

        <!-- Visi -->
        <section aria-labelledby="visi-heading" class="mb-20">
            <span id="visi-heading"
                class="inline-block text-xl font-bold font-serif uppercase tracking-[0.2em] text-violetPrimary-700 mb-4">
                Visi
            </span>
            <blockquote class="border-l-2 border-violetPrimary-600 pl-6 sm:pl-8 py-1">
                <p
                    class="font-serif text-2xl sm:text-3xl lg:text-[2.15rem] font-medium text-obsidian leading-[1.38] tracking-tight">
                    Menjadi platform pendidikan bahasa Inggris modern terdepan yang menciptakan lingkungan belajar inklusif,
                    meruntuhkan rasa takut salah, serta mencetak
                    <span class="text-violetPrimary-700 font-semibold">generasi pembicara yang percaya diri, luwes, dan
                        berwawasan global.</span>
                </p>
            </blockquote>
        </section>

        <!-- Misi -->
        <section aria-labelledby="misi-heading" class="border-t border-violetPrimary-200/70 pt-14">
            <span id="misi-heading"
                class="inline-block text-xl font-bold font-serif  uppercase tracking-[0.2em] text-violetPrimary-700 mb-8">
                Misi
            </span>

            <div class="divide-y divide-violetPrimary-200/60 border-y border-violetPrimary-200/60">
                <!-- Misi 01 -->
                <div class="py-7 sm:py-8 grid grid-cols-1 sm:grid-cols-12 gap-3 sm:gap-8 items-baseline">
                    <div class="sm:col-span-4 flex items-baseline gap-3">
                        <span class="font-serif text-sm font-semibold text-champagne-700">01</span>
                        <h2 class="font-serif text-xl font-bold text-obsidian">
                            Fear-Free Learning
                        </h2>
                    </div>
                    <p class="sm:col-span-8 text-obsidian/75 text-base leading-relaxed">
                        Membangun ruang belajar yang suportif di mana pembelajar bebas mengekspresikan diri tanpa takut
                        dihakimi atas kesalahan tata bahasa maupun pelafalan.
                    </p>
                </div>

                <!-- Misi 02 -->
                <div class="py-7 sm:py-8 grid grid-cols-1 sm:grid-cols-12 gap-3 sm:gap-8 items-baseline">
                    <div class="sm:col-span-4 flex items-baseline gap-3">
                        <span class="font-serif text-sm font-semibold text-champagne-700">02</span>
                        <h2 class="font-serif text-xl font-bold text-obsidian">
                            Practical &amp; Real-World
                        </h2>
                    </div>
                    <p class="sm:col-span-8 text-obsidian/75 text-base leading-relaxed">
                        Menyajikan kurikulum yang relevan dengan tren komunikasi global dan percakapan sehari-hari,
                        bukan sekadar teori buku teks yang kaku.
                    </p>
                </div>

                <!-- Misi 03 -->
                <div class="py-7 sm:py-8 grid grid-cols-1 sm:grid-cols-12 gap-3 sm:gap-8 items-baseline">
                    <div class="sm:col-span-4 flex items-baseline gap-3">
                        <span class="font-serif text-sm font-semibold text-champagne-700">03</span>
                        <h2 class="font-serif text-xl font-bold text-obsidian">
                            International Standard
                        </h2>
                    </div>
                    <p class="sm:col-span-8 text-obsidian/75 text-base leading-relaxed">
                        Menghubungkan pembelajar lokal dengan teknik pelafalan (pronunciation) berstandar internasional
                        secara mudah dan menyenangkan.
                    </p>
                </div>

                <!-- Misi 04 -->
                <div class="py-7 sm:py-8 grid grid-cols-1 sm:grid-cols-12 gap-3 sm:gap-8 items-baseline">
                    <div class="sm:col-span-4 flex items-baseline gap-3">
                        <span class="font-serif text-sm font-semibold text-champagne-700">04</span>
                        <h2 class="font-serif text-xl font-bold text-obsidian">
                            Community-Driven Growth
                        </h2>
                    </div>
                    <p class="sm:col-span-8 text-obsidian/75 text-base leading-relaxed">
                        Mengembangkan komunitas digital interaktif berbasis micro-learning dan gamifikasi untuk
                        mendukung konsistensi dalam belajar.
                    </p>
                </div>
            </div>
        </section>
    </div>
@endsection
