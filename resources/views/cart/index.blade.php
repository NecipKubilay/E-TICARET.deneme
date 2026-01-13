@extends('layouts.app')

@section('title', 'Sepetim - E-Ticaret')

@section('content')
    <div class="container">
        <h1 class="mb-4">Sepetim</h1>

        @if($cartItems->count() > 0)
            <div class="row">
                <div class="col-md-8">
                    @foreach($cartItems as $item)
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-2">
                                        @if($item->product->image)
                                            <img src="{{ asset('storage/' . $item->product->image) }}" class="img-fluid rounded"
                                                alt="{{ $item->product->name }}">
                                        @else
                                            <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded"
                                                style="height: 80px;">
                                                <i class="bi bi-image"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-4">
                                        <h5>{{ $item->product->name }}</h5>
                                        <p class="text-muted mb-0">{{ number_format($item->product->price, 2) }} ₺</p>
                                    </div>
                                    <div class="col-md-3">
                                        <form action="{{ route('cart.update', $item) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <div class="input-group">
                                                <input type="number" class="form-control" name="quantity"
                                                    value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}">
                                                <button type="submit" class="btn btn-outline-primary">
                                                    <i class="bi bi-arrow-repeat"></i>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-md-2">
                                        <p class="h5 mb-0">{{ number_format($item->product->price * $item->quantity, 2) }} ₺</p>
                                    </div>
                                    <div class="col-md-1">
                                        <form action="{{ route('cart.remove', $item) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Sipariş Özeti</h5>
                            <hr>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Ara Toplam:</span>
                                <span>{{ number_format($total, 2) }} ₺</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <strong>Toplam:</strong>
                                <strong class="text-primary">{{ number_format($total, 2) }} ₺</strong>
                            </div>
                            <div class="d-grid">
                                <a href="{{ route('orders.create') }}" class="btn btn-primary">
                                    <i class="bi bi-check-circle"></i> Siparişi Tamamla
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="alert alert-info">
                <i class="bi bi-cart-x"></i> Sepetiniz boş.
                <a href="{{ route('products.index') }}">Alışverişe başlayın!</a>
            </div>
        @endif
    </div>
@endsection