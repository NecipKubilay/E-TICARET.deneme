@extends('layouts.app')

@section('title', $product->name . ' - E-Ticaret')

@section('content')
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Ana Sayfa</a></li>
                <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Ürünler</a></li>
                <li class="breadcrumb-item active">{{ $product->name }}</li>
            </ol>
        </nav>

        <div class="row">
            <div class="col-md-6">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid rounded" alt="{{ $product->name }}">
                @else
                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded"
                        style="height: 400px;">
                        <i class="bi bi-image" style="font-size: 5rem;"></i>
                    </div>
                @endif
            </div>
            <div class="col-md-6">
                <h1 class="mb-3">{{ $product->name }}</h1>

                <div class="mb-4">
                    <span class="h2 text-primary">{{ number_format($product->price, 2) }} ₺</span>
                </div>

                <div class="mb-4">
                    <h5>Stok Durumu:</h5>
                    @if($product->stock > 0)
                        <span class="badge bg-success">
                            <i class="bi bi-check-circle"></i> Stokta Var ({{ $product->stock }} adet)
                        </span>
                    @else
                        <span class="badge bg-danger">
                            <i class="bi bi-x-circle"></i> Stokta Yok
                        </span>
                    @endif
                </div>

                <div class="mb-4">
                    <h5>Açıklama:</h5>
                    <p>{{ $product->description ?? 'Açıklama bulunmamaktadır.' }}</p>
                </div>

                @auth
                    <form action="{{ route('cart.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <div class="mb-3">
                            <label for="quantity" class="form-label">Adet:</label>
                            <input type="number" class="form-control" id="quantity" name="quantity" value="1" min="1"
                                max="{{ $product->stock }}" {{ $product->stock < 1 ? 'disabled' : '' }}
                                style="max-width: 150px;">
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg" {{ $product->stock < 1 ? 'disabled' : '' }}>
                                <i class="bi bi-cart-plus"></i>
                                {{ $product->stock < 1 ? 'Stokta Yok' : 'Sepete Ekle' }}
                            </button>
                        </div>
                    </form>
                @else
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i>
                        Sepete eklemek için <a href="{{ route('login') }}">giriş yapın</a> veya
                        <a href="{{ route('register') }}">kayıt olun</a>.
                    </div>
                @endauth
            </div>
        </div>
    </div>
@endsection