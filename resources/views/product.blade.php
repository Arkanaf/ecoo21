@extends('layouts.app')

@section('content')
<div class="container product-detail">
    <a href="{{ url()->previous() }}" class="back-link">↖ Kembali</a>
    
    <div class="product-detail-grid">
        <div class="product-image-wrapper">
            @if($product->image)
                <img src="/{{ $product->image }}" alt="{{ $product->name }}" class="product-detail-image">
            @else
                <img src="https://placehold.co/600x500/CD853F/white?text={{ urlencode($product->name) }}" alt="{{ $product->name }}" class="product-detail-image">
            @endif
            
            <div class="image-badges">
                <span class="badge badge-trending">⭐ Terlaris</span>
                <span class="badge badge-quality">✓ Premium</span>
            </div>
        </div>

        <div class="product-info-wrapper">
            <div class="product-header">
                <h1 class="product-title">{{ $product->name }}</h1>
                <div class="product-rating-full">
                    <span class="stars-large">★★★★★</span>
                    <span class="rating-text">4.8 dari 5 (243 ulasan)</span>
                </div>
            </div>

            <div class="product-pricing">
                <div class="price-container">
                    <span class="price-label">Harga</span>
                    <div class="price-display">Rp{{ number_format($product->price,0,',','.') }}</div>
                </div>
            </div>

            @if($product->description)
                <div class="product-description-section">
                    <h3>Deskripsi Produk</h3>
                    <p class="product-description">{{ $product->description }}</p>
                </div>
            @endif

            <div class="product-specs">
                <div class="spec-item">
                    <span class="spec-label">📦 Kategori</span>
                    <span class="spec-value">Makanan Tradisional</span>
                </div>
                <div class="spec-item">
                    <span class="spec-label">✓ Stok</span>
                    <span class="spec-value">Tersedia</span>
                </div>
                <div class="spec-item">
                    <span class="spec-label">🚚 Pengiriman</span>
                    <span class="spec-value">Ke Seluruh Indonesia</span>
                </div>
            </div>

            <div class="product-actions">
                <a href="https://wa.me/{{ env('WHATSAPP_NUMBER','6281234567890') }}?text={{ urlencode('Halo, saya tertarik dengan produk ' . $product->name . ' seharga Rp' . number_format($product->price,0,',','.')) }}" target="_blank" class="btn-whatsapp">
                    <span>💬</span> Chat di WhatsApp
                </a>
                <a href="{{ env('TOKOPEDIA_LINK','https://www.tokopedia.com/search?q=') }}{{ urlencode($product->name) }}" target="_blank" class="btn-tokopedia">
                    <span>🛒</span> Beli di Tokopedia
                </a>
            </div>

            <div class="product-guarantee">
                <div class="guarantee-item">
                    <span>🛡️</span>
                    <div>
                        <strong>Jaminan Keaslian</strong>
                        <p>Produk 100% original dari produsen resmi</p>
                    </div>
                </div>
                <div class="guarantee-item">
                    <span>✓</span>
                    <div>
                        <strong>Standar Kebersihan</strong>
                        <p>Diproduksi dengan standar hygiene tertinggi</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
