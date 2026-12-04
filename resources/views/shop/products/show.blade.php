@extends('layouts.shop')

@section('title', $product->name.' — Karcher')

@section('content')
    @php
        $gallery = $product->images->pluck('image_path')->all();

        if ($product->image_path && ! in_array($product->image_path, $gallery, true)) {
            $gallery[] = $product->image_path;
        }

        $mainImage = $gallery[0] ?? null;
        $specs = collect([
            'Model' => $product->model_number,
            'Size' => $product->size,
            'Color' => $product->color,
        ])->filter()->all();
        $inStock = (int) $product->quantity_on_hand > 0;
    @endphp

    <div class="mx-auto max-w-7xl px-4 py-8">
        <nav class="text-sm text-neutral-500">
            <a href="{{ route('home') }}" class="hover:text-brand-600">Beranda</a>
            <span class="mx-2 text-neutral-300">/</span>
            @if ($product->category)
                <a href="{{ route('categories.show', $product->category) }}" class="hover:text-brand-600">{{ $product->category->name }}</a>
                <span class="mx-2 text-neutral-300">/</span>
            @endif
            <span class="text-neutral-800">{{ Str::limit($product->name, 40) }}</span>
        </nav>

        @if (session('status'))
            <div class="mt-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700">
                {{ session('status') }}
                <a href="{{ route('cart.index') }}" class="ml-2 underline hover:text-green-900">Lihat keranjang</a>
            </div>
        @endif

        <div class="mt-6 grid grid-cols-1 gap-10 lg:grid-cols-2">
            {{-- Gallery --}}
            <div class="lg:max-w-sm">
                <div class="overflow-hidden rounded-xl border border-neutral-200 bg-neutral-50">
                    @if ($mainImage && \App\Support\Shop::imageUrl($mainImage))
                        <img src="{{ \App\Support\Shop::imageUrl($mainImage) }}" alt="{{ $product->name }}" class="aspect-square w-full object-cover">
                    @else
                        <div class="flex aspect-square items-center justify-center">
                            <x-heroicon-m-photo class="h-16 w-16 text-neutral-300" />
                        </div>
                    @endif
                </div>

                @if (count($gallery) > 1)
                    <div class="mt-3 flex gap-3 overflow-x-auto">
                        @foreach ($gallery as $image)
                            <img src="{{ \App\Support\Shop::imageUrl($image) }}" alt="{{ $product->name }}"
                                 class="h-20 w-20 shrink-0 cursor-pointer rounded-lg border border-neutral-200 object-cover hover:border-brand-500">
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Details --}}
            <div>
                @if ($product->brand)
                    <p class="text-sm font-semibold uppercase tracking-wide text-brand-600">{{ $product->brand->name }}</p>
                @endif

                <h1 class="mt-2 text-2xl font-bold leading-tight text-neutral-900">{{ $product->name }}</h1>

                <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-neutral-500">
                    <span>SKU: <span class="font-medium text-neutral-700">{{ $product->sku }}</span></span>
                    @if ($product->customer_sku)
                        <span>Customer SKU: <span class="font-medium text-neutral-700">{{ $product->customer_sku }}</span></span>
                    @endif
                    @if ($product->unit)
                        <span>Unit: <span class="font-medium text-neutral-700">{{ $product->unit->symbol ?: $product->unit->name }}</span></span>
                    @endif
                </div>

                <p class="mt-5 text-3xl font-bold text-brand-600">
                    Rp {{ number_format((float) $product->selling_price, 0, ',', '.') }}
                    @if ($product->list_price && (float) $product->list_price > (float) $product->selling_price)
                        <span class="ml-2 text-base font-normal text-neutral-400 line-through">Rp {{ number_format((float) $product->list_price, 0, ',', '.') }}</span>
                    @endif
                </p>

                <div class="mt-3 flex flex-wrap items-center gap-2 text-sm">
                    @if ($inStock)
                        <span class="rounded-full bg-green-50 px-2.5 py-0.5 text-xs font-semibold text-green-600">Ready · {{ $product->quantity_on_hand }} tersedia</span>
                    @else
                        <span class="rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-semibold text-red-600">Habis</span>
                        @if ($product->leadtime)
                            <span class="text-neutral-500">Lead time {{ $product->leadtime }} hari</span>
                        @endif
                    @endif
                    @if ($product->supply_city)
                        <span class="text-neutral-500">Kota supply: {{ $product->supply_city }}</span>
                    @endif
                </div>

                @if ($product->is_sellable)
                    <form method="POST" action="{{ route('cart.add') }}" class="mt-6 flex flex-wrap items-center gap-3">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="number" name="quantity" min="1" value="1"
                               class="w-24 rounded-lg border border-neutral-300 px-3 py-2 text-center text-sm outline-none focus:border-brand-500">
                        <button type="submit"
                                class="rounded-lg bg-brand-600 px-5 py-2 text-sm font-semibold text-white transition hover:bg-brand-700">
                            Beli
                        </button>
                    </form>
                @endif

                {{-- Description --}}
                @if ($product->description)
                    <div class="mt-7">
                        <h2 class="text-lg font-bold text-neutral-900">Deskripsi Produk</h2>
                        <div class="prose mt-4 max-w-none text-sm leading-relaxed text-neutral-600">
                            {{ $product->description }}
                        </div>
                    </div>
                @endif

                {{-- Specifications --}}
                @php($allSpecs = array_merge($specs, $product->metadata ?? []))
                @if (! empty($allSpecs))
                    <div class="mt-7">
                        <h2 class="text-lg font-bold text-neutral-900">Spesifikasi</h2>
                        <dl class="mt-4 divide-y divide-neutral-100 rounded-xl border border-neutral-200">
                            @foreach ($allSpecs as $key => $value)
                                <div class="flex justify-between px-4 py-3 text-sm">
                                    <dt class="text-neutral-500">{{ Str::title(str_replace('_', ' ', (string) $key)) }}</dt>
                                    <dd class="font-medium text-neutral-800">{{ $value }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>
                @endif
            </div>
        </div>
@endsection
