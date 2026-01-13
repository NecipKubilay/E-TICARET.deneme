@extends('layouts.app')

@section('title', 'Ürünler - E-Ticaret')

@section('content')
    <div class="container">
        <h1 class="mb-4">Tüm Ürünler</h1>

        @if($products->count() > 0)
            <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
                @foreach($products as $product)
                    <div class="col">
                        <div class="card h-100">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}"
                                    style="height: 200px; object-fit: cover;">
                            @else
                                <div class="bg-secondary text-white d-flex align-items-center justify-content-center"
                                    style="height: 200px;">
                                    <i class="bi bi-image" style="font-size: 3rem;"></i>
                                </div>
                            @endif
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">{{ $product->name }}</h5>
                                <p class="card-text text-muted small">{{ Str::limit($product->description, 80) }}</p>
                                <div class="mt-auto">
                                    <p class="h5 text-primary mb-3">{{ number_format($product->price, 2) }} ₺</p>
                                    <p class="text-muted small mb-3">
                                        <i class="bi bi-box-seam"></i> Stok: {{ $product->stock }}
                                    </p>
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('products.show', $product) }}" class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-eye"></i> Detay
                                        </a>
                                        @auth
                                            <form action="{{ route('cart.add') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="btn btn-primary btn-sm w-100" {{ $product->stock < 1 ? 'disabled' : '' }}>
                                                    <i class="bi bi-cart-plus"></i>
                                                    {{ $product->stock < 1 ? 'Stokta Yok' : 'Sepete Ekle' }}
                                                </button>
                                            </form>
                                        @else
                                            <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
                                                <i class="bi bi-cart-plus"></i> Sepete Ekle
                                            </a>
                                        @endauth
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $products->links() }}
            </div>
        @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Henüz ürün bulunmamaktadır.
            </div>
        @endif
    </div>
@endsection