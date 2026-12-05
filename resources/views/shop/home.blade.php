@extends('layouts.shop')

@section('title', 'Kärcher Professional Indonesia — Solusi Pembersihan Profesional')

@section('description', 'Temukan mesin pembersih profesional Kärcher: high-pressure cleaner, vacuum, floor scrubber, sweeper, dan solusi industri.')

@section('content')
    @php
        $heroCategories = $categories->filter(fn ($category) => \App\Support\Shop::imageUrl($category->logo_path))->take(4);
    @endphp

    {{-- Hero --}}
    <section class="relative overflow-hidden bg-neutral-900 text-white">
        <div class="pointer-events-none absolute -right-32 -top-32 h-[30rem] w-[30rem] rotate-12 bg-brand-400/10"></div>
        <div class="pointer-events-none absolute -bottom-40 right-40 h-72 w-72 rotate-12 border border-brand-400/20"></div>

        <div class="relative mx-auto max-w-7xl px-4 py-12 lg:py-16">
            <nav class="flex items-center gap-2 text-xs text-neutral-400">
                <a href="{{ route('home') }}" class="transition hover:text-white">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-white">Professional</span>
            </nav>

            <div class="mt-8 grid items-center gap-12 lg:grid-cols-[1.1fr_0.9fr]">
                <div>
                    <span class="inline-flex items-center gap-2 bg-brand-400 px-2.5 py-1 text-[11px] font-bold uppercase tracking-[0.18em] text-neutral-900">
                        Kärcher Professional
                    </span>
                    <h1 class="mt-5 text-4xl font-bold leading-[1.05] sm:text-5xl lg:text-6xl">
                        Solusi pembersihan untuk setiap <span class="text-brand-400">tantangan profesional</span>
                    </h1>
                    <p class="mt-5 max-w-xl text-base leading-relaxed text-neutral-300">
                        Menemukan solusi optimal untuk setiap tugas pembersihan adalah faktor ekonomi penting bagi
                        setiap bisnis. Karena itu kami menyusun rangkaian produk yang luas agar tepat dengan kebutuhan Anda.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="#kategori" class="bg-brand-400 px-6 py-3 text-sm font-bold text-neutral-900 transition hover:bg-brand-300">
                            Jelajahi Kategori
                        </a>
                        <a href="{{ route('products.index') }}" class="border border-white/30 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                            Semua Produk
                        </a>
                    </div>

                    <dl class="mt-10 grid max-w-lg grid-cols-3 gap-4 border-t border-white/10 pt-6">
                        <div>
                            <dt class="text-[11px] uppercase tracking-widest text-neutral-500">Kategori</dt>
                            <dd class="mt-1 text-2xl font-bold text-white">{{ $categories->count() }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] uppercase tracking-widest text-neutral-500">Original</dt>
                            <dd class="mt-1 text-2xl font-bold text-white">100%</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] uppercase tracking-widest text-neutral-500">Seit</dt>
                            <dd class="mt-1 text-2xl font-bold text-white">1935</dd>
                        </div>
                    </dl>
                </div>

                <div class="relative hidden lg:block">
                    @if ($heroCategories->isNotEmpty())
                        <div class="grid grid-cols-2 gap-3">
                            @foreach ($heroCategories as $heroCategory)
                                <a href="{{ route('categories.show', $heroCategory) }}"
                                   class="group relative flex aspect-square items-center justify-center overflow-hidden border border-white/10 bg-white p-6 transition hover:border-brand-400">
                                    <img
                                        src="{{ \App\Support\Shop::imageUrl($heroCategory->logo_path) }}"
                                        alt="{{ $heroCategory->name }}"
                                        class="h-full w-full object-contain transition duration-300 group-hover:scale-105"
                                    >
                                    <span class="absolute bottom-0 left-0 right-0 bg-neutral-900/90 px-3 py-2 text-[11px] font-semibold uppercase tracking-wide text-white opacity-0 transition group-hover:opacity-100">
                                        {{ $heroCategory->name }}
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="relative flex aspect-square items-center justify-center border border-white/10 bg-gradient-to-br from-neutral-800 to-neutral-900">
                            <div class="text-center">
                                <span class="mx-auto flex h-24 w-24 items-center justify-center bg-brand-400 text-neutral-900">
                                    <x-heroicon-m-wrench-screwdriver class="h-12 w-12" />
                                </span>
                                <p class="mt-6 text-[11px] uppercase tracking-[0.3em] text-neutral-500">Made in Germany</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Product groups --}}
    <section id="kategori" class="mx-auto max-w-7xl scroll-mt-32 px-4 py-14">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-brand-600">Product Groups</p>
                <h2 class="mt-2 text-2xl font-bold text-neutral-900 sm:text-3xl">Kategori Produk</h2>
                <p class="mt-2 max-w-2xl text-sm text-neutral-500">
                    Pilih kelompok produk yang sesuai dengan tugas pembersihan Anda.
                </p>
            </div>
            <a href="{{ route('products.index') }}" class="text-sm font-semibold text-neutral-900 underline decoration-brand-400 decoration-2 underline-offset-4 transition hover:decoration-brand-500">
                Lihat semua produk
            </a>
        </div>

        <div class="mt-9 grid grid-cols-2 gap-x-6 gap-y-9 sm:grid-cols-3 lg:grid-cols-4">
            @forelse ($categories as $category)
                <a href="{{ route('categories.show', $category) }}" class="group block">
                    <div class="flex aspect-[4/3] items-center justify-center overflow-hidden bg-neutral-50 p-5 ring-1 ring-neutral-200 transition group-hover:ring-brand-400">
                        @if ($category->logo_path && \App\Support\Shop::imageUrl($category->logo_path))
                            <img
                                src="{{ \App\Support\Shop::imageUrl($category->logo_path) }}"
                                alt="{{ $category->name }}"
                                loading="lazy"
                                class="h-full w-full object-contain transition duration-300 group-hover:scale-105"
                            >
                        @else
                            <x-heroicon-m-tag class="h-10 w-10 text-neutral-300" />
                        @endif
                    </div>
                    <h3 class="mt-4 text-center text-sm font-semibold leading-snug text-neutral-900 transition group-hover:text-brand-600">
                        {{ $category->name }}
                    </h3>
                    <p class="mt-1 text-center text-xs text-neutral-400">{{ $category->products_count }} produk</p>
                </a>
            @empty
                <p class="col-span-full py-10 text-center text-sm text-neutral-400">Belum ada kategori.</p>
            @endforelse
        </div>
    </section>

    {{-- Promo panels --}}
    <section class="mx-auto max-w-7xl px-4 pb-14">
        <div class="grid gap-4 md:grid-cols-2">
            <a href="{{ route('products.index') }}" class="group relative flex min-h-56 flex-col justify-between overflow-hidden bg-neutral-900 p-8 text-white">
                <div class="pointer-events-none absolute -right-10 -top-10 h-40 w-40 rotate-12 bg-brand-400/10"></div>
                <div class="relative">
                    <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-brand-400">Product Group</p>
                    <h2 class="mt-2 text-2xl font-bold">Aksesori</h2>
                    <p class="mt-3 max-w-sm text-sm leading-relaxed text-neutral-300">
                        Aksesori original untuk melengkapi mesin Anda dan mendapatkan hasil pembersihan maksimal.
                    </p>
                </div>
                <span class="relative mt-8 inline-flex items-center gap-2 text-sm font-semibold text-brand-400">
                    Lihat aksesori
                    <x-heroicon-m-arrow-right class="h-4 w-4 transition group-hover:translate-x-1" />
                </span>
            </a>

            <a href="{{ route('products.index') }}" class="group relative flex min-h-56 flex-col justify-between overflow-hidden bg-brand-400 p-8 text-neutral-900">
                <div class="pointer-events-none absolute -bottom-12 -right-8 h-44 w-44 rotate-12 border border-neutral-900/20"></div>
                <div class="relative">
                    <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-neutral-800">Product Group</p>
                    <h2 class="mt-2 text-2xl font-bold">Produk Pembersih &amp; Perawatan</h2>
                    <p class="mt-3 max-w-sm text-sm leading-relaxed text-neutral-800">
                        Formula pembersih khusus untuk setiap permukaan, mesin, dan aplikasi profesional.
                    </p>
                </div>
                <span class="relative mt-8 inline-flex items-center gap-2 text-sm font-semibold text-neutral-900">
                    Lihat produk
                    <x-heroicon-m-arrow-right class="h-4 w-4 transition group-hover:translate-x-1" />
                </span>
            </a>
        </div>
    </section>

    {{-- WOMA --}}
    <section class="border-y border-neutral-200 bg-neutral-50 py-14">
        <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 lg:grid-cols-2">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-brand-600">WOMA</p>
                <h2 class="mt-2 text-2xl font-bold text-neutral-900 sm:text-3xl">Teknologi tekanan tinggi untuk industri</h2>
                <p class="mt-4 text-sm leading-relaxed text-neutral-600">
                    WOMA menghadirkan solusi high-pressure untuk aplikasi industri yang menuntut performa tinggi,
                    keandalan, dan efisiensi. Cocok untuk pembersihan permukaan, pemotongan material, dan proses
                    produksi yang membutuhkan tekanan ekstrem.
                </p>
                <p class="mt-3 text-sm leading-relaxed text-neutral-600">
                    Didukung oleh pengalaman Kärcher di bidang pembersihan profesional, setiap unit dirancang untuk
                    operasi jangka panjang dengan biaya perawatan yang rendah.
                </p>
                <a href="{{ route('products.index') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-neutral-900 underline decoration-brand-400 decoration-2 underline-offset-4 hover:decoration-brand-500">
                    Jelajahi solusi industri
                    <x-heroicon-m-arrow-right class="h-4 w-4" />
                </a>
            </div>

            <div class="relative flex aspect-[16/10] max-h-[420px] items-center justify-center overflow-hidden border border-neutral-200 bg-neutral-900">
                <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_30%_20%,rgba(255,213,0,0.16),transparent_60%)]"></div>
                <div class="relative text-center">
                    <span class="mx-auto flex h-20 w-20 items-center justify-center bg-brand-400 text-neutral-900">
                        <x-heroicon-m-bolt class="h-10 w-10" />
                    </span>
                    <p class="mt-5 text-[11px] uppercase tracking-[0.3em] text-neutral-500">High Pressure Technology</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Industry solutions --}}
    <section id="layanan" class="mx-auto max-w-7xl scroll-mt-32 px-4 py-14">
        <div class="grid gap-10 lg:grid-cols-[0.9fr_1.1fr]">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-brand-600">Industry Solutions</p>
                <h2 class="mt-2 text-2xl font-bold text-neutral-900 sm:text-3xl">Solusi industri untuk kebutuhan profesional</h2>
                <p class="mt-4 text-sm leading-relaxed text-neutral-600">
                    Menemukan solusi optimal untuk setiap tugas pembersihan adalah faktor ekonomi penting bagi
                    setiap jenis bisnis. Aspek lingkungan juga semakin penting secara global.
                </p>
                <p class="mt-3 text-sm leading-relaxed text-neutral-600">
                    Itulah sebabnya kami menyesuaikan rangkaian produk yang luas secara presisi dengan kebutuhan Anda.
                </p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="border border-neutral-200 p-6">
                    <span class="flex h-11 w-11 items-center justify-center bg-brand-400 text-neutral-900">
                        <x-heroicon-m-globe-alt class="h-6 w-6" />
                    </span>
                    <h3 class="mt-4 text-base font-bold text-neutral-900">eco!efficiency</h3>
                    <p class="mt-2 text-sm leading-relaxed text-neutral-500">
                        Teknologi yang mengurangi konsumsi energi, air, dan bahan pembersih tanpa mengorbankan hasil.
                    </p>
                </div>

                <div class="border border-neutral-200 p-6">
                    <span class="flex h-11 w-11 items-center justify-center bg-neutral-900 text-brand-400">
                        <x-heroicon-m-check-badge class="h-6 w-6" />
                    </span>
                    <h3 class="mt-4 text-base font-bold text-neutral-900">Blue Competence</h3>
                    <p class="mt-2 text-sm leading-relaxed text-neutral-500">
                        Komitmen pada pengembangan produk yang efisien, ramah lingkungan, dan berkelanjutan.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Featured products --}}
    @if ($featuredProducts->isNotEmpty())
        <section class="border-t border-neutral-100 bg-neutral-50 py-14">
            <div class="mx-auto max-w-7xl px-4">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-brand-600">Featured</p>
                        <h2 class="mt-2 text-2xl font-bold text-neutral-900 sm:text-3xl">Produk Pilihan</h2>
                    </div>
                    <a href="{{ route('products.index') }}" class="text-sm font-semibold text-neutral-900 underline decoration-brand-400 decoration-2 underline-offset-4 transition hover:decoration-brand-500">
                        Lihat semua produk
                    </a>
                </div>

                <div class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                    @foreach ($featuredProducts as $product)
                        <x-shop.product-card :product="$product" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Benefits --}}
    <section class="bg-neutral-900 py-12 text-white">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-8 px-4 sm:grid-cols-2 lg:grid-cols-4">
            @php
                $benefits = [
                    ['icon' => 'shipping', 'title' => 'Pengiriman Cepat', 'desc' => 'Jabodetabek & seluruh Indonesia'],
                    ['icon' => 'cube', 'title' => 'Produk Original', 'desc' => 'Garansi resmi Kärcher'],
                    ['icon' => 'shield', 'title' => 'Kualitas Jerman', 'desc' => 'Teknologi cleaning terpercaya'],
                    ['icon' => 'support', 'title' => 'Dukungan Produk', 'desc' => 'Product advisor siap membantu'],
                ];
            @endphp

            @foreach ($benefits as $benefit)
                <div class="flex items-start gap-4">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center bg-brand-400 text-neutral-900">
                        @if ($benefit['icon'] === 'shipping')
                            <x-heroicon-m-truck class="h-6 w-6" />
                        @elseif ($benefit['icon'] === 'cube')
                            <x-heroicon-m-cube class="h-6 w-6" />
                        @elseif ($benefit['icon'] === 'shield')
                            <x-heroicon-m-shield-check class="h-6 w-6" />
                        @else
                            <x-heroicon-m-lifebuoy class="h-6 w-6" />
                        @endif
                    </span>
                    <div>
                        <p class="font-semibold text-white">{{ $benefit['title'] }}</p>
                        <p class="mt-0.5 text-sm text-neutral-400">{{ $benefit['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Brands --}}
    @if ($brands->isNotEmpty())
        <section class="border-t border-neutral-100 py-14">
            <div class="mx-auto max-w-7xl px-4">
                <p class="text-center text-[11px] font-bold uppercase tracking-[0.22em] text-brand-600">Brands</p>
                <h2 class="mt-2 text-center text-2xl font-bold text-neutral-900 sm:text-3xl">Brand Unggulan</h2>
                <div class="mt-8 flex flex-wrap items-center justify-center gap-x-10 gap-y-6">
                    @foreach ($brands as $brand)
                        <div class="flex items-center gap-2 text-neutral-500 transition hover:text-neutral-900">
                            @if ($brand->logo_path)
                                <img src="{{ \App\Support\Shop::imageUrl($brand->logo_path) }}" alt="{{ $brand->name }}" class="h-8 w-auto">
                            @else
                                <span class="text-lg font-black uppercase tracking-tight">{{ $brand->name }}</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
