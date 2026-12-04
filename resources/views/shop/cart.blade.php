@extends('layouts.shop')

@section('title', 'Keranjang — Karcher')

@section('content')
    <div class="mx-auto max-w-5xl px-4 py-8">
        <nav class="text-sm text-neutral-500">
            <a href="{{ route('home') }}" class="hover:text-brand-600">Beranda</a>
            <span class="mx-2 text-neutral-300">/</span>
            <span class="text-neutral-800">Keranjang</span>
        </nav>

        <h1 class="mt-4 text-2xl font-bold text-neutral-900">Keranjang Belanja</h1>

        @if (session('status'))
            <div class="mt-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700">
                {{ session('status') }}
            </div>
        @endif

        @if ($items->isEmpty())
            <div class="mt-8 rounded-xl border border-neutral-200 bg-white p-10 text-center">
                <p class="text-neutral-600">Keranjang Anda masih kosong.</p>
                <a href="{{ route('products.index') }}"
                   class="mt-4 inline-flex rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">
                    Mulai belanja
                </a>
            </div>
        @else
            <div class="mt-6 overflow-x-auto rounded-xl border border-neutral-200 bg-white">
                <table class="w-full min-w-[640px] text-sm">
                    <thead>
                        <tr class="border-b border-neutral-200 bg-neutral-50 text-left text-xs font-semibold uppercase tracking-wide text-neutral-500">
                            <th class="px-4 py-3">Produk</th>
                            <th class="px-4 py-3 text-right">Harga</th>
                            <th class="px-4 py-3 text-center">Jumlah</th>
                            <th class="px-4 py-3 text-right">Subtotal</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @foreach ($items as $item)
                            <tr>
                                <td class="px-4 py-4">
                                    <p class="font-medium text-neutral-900">{{ $item['product']->name }}</p>
                                    <p class="text-xs text-neutral-500">{{ $item['product']->sku }}</p>
                                </td>
                                <td class="px-4 py-4 text-right text-neutral-700">
                                    Rp {{ number_format((float) $item['product']->selling_price, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-4">
                                    <form method="POST" action="{{ route('cart.update') }}" class="flex items-center justify-center gap-2">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $item['product']->id }}">
                                        <input type="number" name="quantity" min="1" value="{{ $item['quantity'] }}"
                                               class="w-16 rounded-lg border border-neutral-300 px-2 py-1.5 text-center text-sm outline-none focus:border-brand-500">
                                        <button type="submit" class="text-xs text-neutral-600 hover:underline">Update</button>
                                    </form>
                                </td>
                                <td class="px-4 py-4 text-right font-semibold text-brand-600">
                                    Rp {{ number_format($item['line_total'], 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-4 text-right">
                                    <form method="POST" action="{{ route('cart.remove') }}">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $item['product']->id }}">
                                        <button type="submit" class="text-xs font-medium text-brand-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6 flex flex-wrap items-center justify-between gap-4">
                <form method="POST" action="{{ route('cart.clear') }}">
                    @csrf
                    <button type="submit" class="text-sm text-neutral-500 hover:text-neutral-800">Kosongkan keranjang</button>
                </form>

                <div class="text-right">
                    <p class="text-sm text-neutral-500">Total</p>
                    <p class="text-2xl font-bold text-neutral-900">Rp {{ number_format($total, 0, ',', '.') }}</p>
                </div>
            </div>

            <p class="mt-6 rounded-lg border border-neutral-200 bg-neutral-50 px-4 py-3 text-xs text-neutral-500">
                Hubungi tim kami untuk menyelesaikan pesanan, pembayaran, dan pengiriman.
            </p>
        @endif
    </div>
@endsection
