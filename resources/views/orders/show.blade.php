@extends('layouts.app')

@section('title', 'Sipariş Detay - E-Ticaret')

@section('content')
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Ana Sayfa</a></li>
                <li class="breadcrumb-item"><a href="{{ route('orders.index') }}">Siparişlerim</a></li>
                <li class="breadcrumb-item active">Sipariş #{{ $order->id }}</li>
            </ol>
        </nav>

        <h1 class="mb-4">Sipariş Detayı #{{ $order->id }}</h1>

        <div class="row">
            <div class="col-md-8">
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="mb-0">Sipariş Bilgileri</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Sipariş Tarihi:</strong><br>
                                {{ $order->created_at->format('d.m.Y H:i') }}
                            </div>
                            <div class="col-md-6">
                                <strong>Durum:</strong><br>
                                @if($order->status === 'preparing')
                                    <span class="badge bg-warning">Hazırlanıyor</span>
                                @elseif($order->status === 'shipped')
                                    <span class="badge bg-info">Kargoda</span>
                                @else
                                    <span class="badge bg-success">Teslim Edildi</span>
                                @endif
                            </div>
                        </div>

                        <h6>Teslimat Adresi:</h6>
                        <p class="mb-0">
                            <strong>{{ $order->address->title }}</strong><br>
                            {{ $order->address->address_line }}<br>
                            {{ $order->address->district }} / {{ $order->address->city }}
                            @if($order->address->postal_code)
                                - {{ $order->address->postal_code }}
                            @endif
                        </p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Sipariş Detayları</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Ürün</th>
                                        <th>Birim Fiyat</th>
                                        <th>Adet</th>
                                        <th>Toplam</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->orderItems as $item)
                                        <tr>
                                            <td>{{ $item->product->name }}</td>
                                            <td>{{ number_format($item->price, 2) }} ₺</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>{{ number_format($item->price * $item->quantity, 2) }} ₺</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Sipariş Özeti</h5>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Toplam:</strong>
                            <strong class="text-primary h4">{{ number_format($order->total_price, 2) }} ₺</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection