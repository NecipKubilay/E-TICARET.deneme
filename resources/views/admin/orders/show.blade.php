@extends('layouts.admin')

@section('title', 'Sipariş Detay - Admin Panel')

@section('content')
    <div class="container-fluid">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.orders.index') }}">Siparişler</a></li>
                <li class="breadcrumb-item active">Sipariş #{{ $order->id }}</li>
            </ol>
        </nav>

        <h1 class="mb-4">Sipariş Detayı #{{ $order->id }}</h1>

        <div class="row">
            <div class="col-md-8">
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="mb-0">Müşteri Bilgileri</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Ad Soyad:</strong> {{ $order->user->first_name }} {{ $order->user->last_name }}
                                </p>
                                <p><strong>Email:</strong> {{ $order->user->email }}</p>
                                <p><strong>Telefon:</strong> {{ $order->user->phone }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Teslimat Adresi:</strong></p>
                                <p class="mb-0">
                                    {{ $order->address->title }}<br>
                                    {{ $order->address->address_line }}<br>
                                    {{ $order->address->district }} / {{ $order->address->city }}
                                    @if($order->address->postal_code)
                                        <br>{{ $order->address->postal_code }}
                                    @endif
                                </p>
                            </div>
                        </div>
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
                                    <tr>
                                        <td colspan="3" class="text-end"><strong>Toplam:</strong></td>
                                        <td><strong>{{ number_format($order->total_price, 2) }} ₺</strong></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Sipariş Durumu</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                            @csrf
                            @method('PATCH')

                            <div class="mb-3">
                                <label for="status" class="form-label">Durum:</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="preparing" {{ $order->status === 'preparing' ? 'selected' : '' }}>
                                        Hazırlanıyor</option>
                                    <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Kargoda
                                    </option>
                                    <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Teslim
                                        Edildi</option>
                                </select>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle"></i> Durumu Güncelle
                                </button>
                            </div>
                        </form>

                        <hr>

                        <p><strong>Sipariş Tarihi:</strong><br>{{ $order->created_at->format('d.m.Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection