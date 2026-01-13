@extends('layouts.app')

@section('title', 'Ana Sayfa - E-Ticaret')

@section('content')
    <!-- Slider Section -->
    <div id="mainCarousel" class="carousel slide mb-5" data-bs-ride="carousel" data-bs-interval="1500">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="2"></button>
        </div>

        <div class="carousel-inner">
            <!-- Slide 1 -->
            <div class="carousel-item active">
                <div class="slider-content bg-gradient-primary">
                    <div class="container">
                        <div class="row align-items-center" style="min-height: 400px;">
                            <div class="col-md-6 text-white">
                                <h1 class="display-4 fw-bold mb-3">E-Ticaret Sitemize Hoş Geldiniz!</h1>
                                <p class="lead mb-4">En kaliteli ürünleri en uygun fiyatlarla bulabileceğiniz adres.</p>
                                <a href="{{ route('products.index') }}" class="btn btn-light btn-lg">
                                    <i class="bi bi-bag-check"></i> Alışverişe Başla
                                </a>
                            </div>
                            <div class="col-md-6 text-center">
                                <i class="bi bi-cart-check" style="font-size: 10rem; color: rgba(255,255,255,0.3);"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="carousel-item">
                <div class="slider-content bg-gradient-success">
                    <div class="container">
                        <div class="row align-items-center" style="min-height: 400px;">
                            <div class="col-md-6 text-white">
                                <h1 class="display-4 fw-bold mb-3">Özel Fırsatlar!</h1>
                                <p class="lead mb-4">Seçili ürünlerde %50'ye varan indirimler sizi bekliyor.</p>
                                <a href="{{ route('products.index') }}" class="btn btn-light btn-lg">
                                    <i class="bi bi-tags"></i> Fırsatları Gör
                                </a>
                            </div>
                            <div class="col-md-6 text-center">
                                <i class="bi bi-gift" style="font-size: 10rem; color: rgba(255,255,255,0.3);"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="carousel-item">
                <div class="slider-content bg-gradient-info">
                    <div class="container">
                        <div class="row align-items-center" style="min-height: 400px;">
                            <div class="col-md-6 text-white">
                                <h1 class="display-4 fw-bold mb-3">Hızlı Teslimat!</h1>
                                <p class="lead mb-4">Siparişleriniz aynı gün kargoda, kapınızda!</p>
                                <a href="{{ route('products.index') }}" class="btn btn-light btn-lg">
                                    <i class="bi bi-truck"></i> Hemen Sipariş Ver
                                </a>
                            </div>
                            <div class="col-md-6 text-center">
                                <i class="bi bi-lightning-charge"
                                    style="font-size: 10rem; color: rgba(255,255,255,0.3);"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
            <span class="visually-hidden">Önceki</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
            <span class="visually-hidden">Sonraki</span>
        </button>
    </div>

    <div class="container">
        <!-- Products Section -->
        <h2 class="mb-4">
            <i class="bi bi-star-fill text-warning"></i> Öne Çıkan Ürünler
        </h2>

        @if($products->count() > 0)
            <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
                @foreach($products as $product)
                    <div class="col">
                        <div class="card h-100 shadow-sm hover-card">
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
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('products.show', $product) }}" class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-eye"></i> Detay
                                        </a>
                                        @auth
                                            @if(!auth()->user()->isAdmin())
                                                <form action="{{ route('cart.add') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                    <input type="hidden" name="quantity" value="1">
                                                    <button type="submit" class="btn btn-primary btn-sm w-100" {{ $product->stock < 1 ? 'disabled' : '' }}>
                                                        <i class="bi bi-cart-plus"></i>
                                                        {{ $product->stock < 1 ? 'Stokta Yok' : 'Sepete Ekle' }}
                                                    </button>
                                                </form>
                                            @endif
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

    @push('styles')
        <style>
            .slider-content {
                padding: 60px 0;
            }

            .bg-gradient-primary {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            }

            .bg-gradient-success {
                background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            }

            .bg-gradient-info {
                background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            }

            .hover-card {
                transition: transform 0.3s ease, box-shadow 0.3s ease;
            }

            .hover-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2) !important;
            }

            .carousel-item {
                transition: transform 0.6s ease-in-out;
            }
        </style>
    @endpush
@endsection