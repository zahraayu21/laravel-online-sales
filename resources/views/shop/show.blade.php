@extends('layouts.app')
@section('title', $product->name)
@section('content')
<div class="product-detail">
    <a href="{{ route('shop.index') }}" class="search-reset">← Kembali ke katalog</a>

    <div class="detail-grid">
        <div class="detail-image">
            @if($product->image)
                <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}">
            @else
                <div class="thumb product-placeholder" aria-hidden="true">□</div>
            @endif
        </div>

        <div class="detail-info">
            <span class="eyebrow">{{ $product->category->name }}</span>
            <h1>{{ $product->name }}</h1>
            <p class="muted">SKU: {{ $product->sku }}</p>

            <p class="detail-price">
                Rp{{ number_format($product->price,2,',','.') }}
            </p>

            <p class="stock {{ $product->stock===0?'empty':'' }}">
                {{ $product->stock>0?$product->stock.' tersedia':'Stok habis' }}
            </p>

            <div class="description">
                {{ $product->description ?: 'Belum ada deskripsi produk.' }}
            </div>

            <div class="detail-actions">
                @if($product->stock > 0)
                    <form method="POST" action="{{ route('cart.store', $product) }}">
                        @csrf
                        <label for="quantity">Jumlah</label>
                        <input
                            style="width:70px"
                            type="number"
                            name="quantity"
                            id="quantity"
                            min="1"
                            max="{{ $product->stock }}"
                            value="1"
                        >
                        <button type="submit" class="btn">Tambah ke Keranjang</button>
                    </form>
                @endif

                <a href="{{ route('shop.index') }}" class="btn btn-light">
                    Lihat Produk Lain
                </a>
            </div>
        </div>
    </div>
</div>
@endsection