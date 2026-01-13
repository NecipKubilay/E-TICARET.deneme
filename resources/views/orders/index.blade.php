@extends('layouts.app')

@section('title', 'Siparişlerim - E-Ticaret')

@section('content')
    <div class="container">
        <h1 class="mb-4">Siparişlerim</h1>

        @if($orders->count() > 0)
            @foreach($orders as $order)
                <div class="card mb-3">
                    <div class="card-header">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <strong>Sipariş #{{ $order->id }}</strong>
                                <span class="text-muted">- {{ $order->created_at->format('d.m.Y H:i') }}</span>
                            </div>
                            <div class="col-md-6 text-end">
                                @if($order->status === 'preparing')
                                    <span class="badge bg-warning">Hazırlanıyor</span>
                                @elseif($order->status === 'shipped')
                                    <span class="badge bg-info">Kargoda</span>
                                @else
                                    <span class="badge bg-success">Teslim Edildi</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <h6>Ürünler:</h6>
                                <ul class="list-unstyled">
                                    @foreach($order->orderItems as $item)
                                        <li class="mb-1">
                                            {{ $item->product->name }}
                                            <span class="text-muted">x{{ $item->quantity }}</span>
                                            - {{ number_format($item->price * $item->quantity, 2) }} ₺
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="col-md-4 text-end">
                                <h5 class="text-primary">{{ number_format($order->total_price, 2) }} ₺</h5>
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-eye"></i> Detay
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Henüz siparişiniz bulunmamaktadır.
                <a href="{{ route('products.index') }}">Alışverişe başlayın!</a>
            </div>
        @endif
    </div>
@endsection