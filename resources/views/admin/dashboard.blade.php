@extends('layouts.admin')

@section('title', 'Dashboard - Admin Panel')

@section('content')
    <div class="container-fluid">
        <h1 class="mb-4">Dashboard</h1>

        <!-- İstatistik Kartları -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-white bg-primary">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title">Toplam Ürün</h6>
                                <h2 class="mb-0">{{ $stats['total_products'] }}</h2>
                            </div>
                            <i class="bi bi-box-seam" style="font-size: 3rem; opacity: 0.5;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-white bg-success">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title">Toplam Sipariş</h6>
                                <h2 class="mb-0">{{ $stats['total_orders'] }}</h2>
                            </div>
                            <i class="bi bi-cart-check" style="font-size: 3rem; opacity: 0.5;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-white bg-info">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title">Toplam Müşteri</h6>
                                <h2 class="mb-0">{{ $stats['total_customers'] }}</h2>
                            </div>
                            <i class="bi bi-people" style="font-size: 3rem; opacity: 0.5;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-white bg-warning">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title">Bekleyen Sipariş</h6>
                                <h2 class="mb-0">{{ $stats['pending_orders'] }}</h2>
                            </div>
                            <i class="bi bi-clock-history" style="font-size: 3rem; opacity: 0.5;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Son Siparişler -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Son Siparişler</h5>
            </div>
            <div class="card-body">
                @if($recentOrders->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Müşteri</th>
                                    <th>Ürün Sayısı</th>
                                    <th>Toplam</th>
                                    <th>Durum</th>
                                    <th>Tarih</th>
                                    <th>İşlem</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentOrders as $order)
                                    <tr>
                                        <td>{{ $order->id }}</td>
                                        <td>{{ $order->user->first_name }} {{ $order->user->last_name }}</td>
                                        <td>{{ $order->orderItems->count() }}</td>
                                        <td>{{ number_format($order->total_price, 2) }} ₺</td>
                                        <td>
                                            @if($order->status === 'preparing')
                                                <span class="badge bg-warning">Hazırlanıyor</span>
                                            @elseif($order->status === 'shipped')
                                                <span class="badge bg-info">Kargoda</span>
                                            @else
                                                <span class="badge bg-success">Teslim Edildi</span>
                                            @endif
                                        </td>
                                        <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                                        <td>
                                            <a href="{{ route('admin.orders.show', $order) }}"
                                                class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted mb-0">Henüz sipariş bulunmamaktadır.</p>
                @endif
            </div>
        </div>
    </div>
@endsection