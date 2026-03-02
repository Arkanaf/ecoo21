@extends('layouts.app')

@section('content')
<div class="product-page">
    <a href="{{ url()->previous() }}" class="back-link">↖ Kembali</a>

    <div class="product-card">
        <div class="product-image-wrapper">
            @php
                $imgUrl = $product->image ? asset($product->image) : 'https://placehold.co/800x700/CD853F/white?text='.urlencode($product->name);
            @endphp
            <img src="{{ $imgUrl }}" alt="{{ $product->name }}" class="product-detail-image">
        </div>

        <div class="product-info">
            <h1 class="product-name">{{ $product->name }}</h1>
            <div class="product-rating">
                <span class="stars-large">★★★★★</span>
                <span class="rating-text">4.8 dari 5 (243 ulasan)</span>
            </div>
            <div class="product-price">Rp{{ number_format($product->price,0,',','.') }}</div>

            @if($product->description)
                <div class="product-description">
                    {{ $product->description }}
                </div>
            @endif

            <div class="product-actions">
                <a href="{{ env('TOKOPEDIA_LINK','https://www.tokopedia.com/search?q=') }}{{ urlencode($product->name) }}" target="_blank" class="btn-tokopedia">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"/></svg>
                    Beli di Tokopedia
                </a>
                <a href="https://wa.me/{{ env('WHATSAPP_NUMBER','6281234567890') }}?text={{ urlencode('Halo, saya tertarik dengan produk ' . $product->name) }}" target="_blank" class="btn-whatsapp">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.67-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.076 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421-7.403h-.004a9.87 9.87 0 00-5.031 1.378c-1.56.934-2.846 2.271-3.694 3.782C1.896 10.56 1.59 12.446 2.476 14.232c.886 1.787 2.474 3.285 4.399 4.155a9.84 9.84 0 004.844 1.245h.005c.838 0 1.666-.063 2.468-.187 2.041-.314 3.869-1.188 5.115-2.674 1.246-1.486 1.872-3.35 1.872-5.322 0-1.415-.274-2.74-.814-3.961-.54-1.22-1.31-2.3-2.282-3.16-.972-.86-2.127-1.528-3.4-1.978-1.273-.45-2.618-.68-4.028-.68zm0 0"/></svg>
                    Beli via WhatsApp
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
