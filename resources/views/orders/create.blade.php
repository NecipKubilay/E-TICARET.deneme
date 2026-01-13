@extends('layouts.app')

@section('title', 'Sipariş Oluştur - E-Ticaret')

@section('content')
    <div class="container">
        <h1 class="mb-4">Sipariş Oluştur</h1>

        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Teslimat Adresi Seçin</h5>
                    </div>
                    <div class="card-body">
                        @if($addresses->count() > 0)
                            <form action="{{ route('orders.store') }}" method="POST" id="orderForm">
                                @csrf
                                @foreach($addresses as $address)
                                    <div class="form-check mb-3 p-3 border rounded">
                                        <input class="form-check-input" type="radio" name="address_id"
                                            id="address{{ $address->id }}" value="{{ $address->id }}" required>
                                        <label class="form-check-label w-100" for="address{{ $address->id }}">
                                            <strong>{{ $address->title }}</strong><br>
                                            {{ $address->address_line }}<br>
                                            {{ $address->district }} / {{ $address->city }}
                                            @if($address->postal_code)
                                                - {{ $address->postal_code }}
                                            @endif
                                        </label>
                                    </div>
                                @endforeach
                            </form>
                        @else
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle"></i>
                                Kayıtlı adresiniz yok.
                                <a href="{{ route('addresses.create') }}">Yeni adres ekleyin</a>.
                            </div>
                        @endif
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Sipariş Detayları</h5>
                    </div>
                    <div class="card-body">
                        @foreach($cartItems as $item)
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <strong>{{ $item->product->name }}</strong>
                                    <span class="text-muted">x{{ $item->quantity }}</span>
                                </div>
                                <span>{{ number_format($item->product->price * $item->quantity, 2) }} ₺</span>
                            </div>
                        @endforeach
                    </div>
                </div>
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
                            <strong class="text-primary h4">{{ number_format($total, 2) }} ₺</strong>
                        </div>
                        <div class="d-grid">
                            @if($addresses->count() > 0)
                                <button type="submit" form="orderForm" class="btn btn-success btn-lg">
                                    <i class="bi bi-check-circle"></i> Siparişi Onayla
                                </button>
                            @else
                                <a href="{{ route('addresses.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-circle"></i> Adres Ekle
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection