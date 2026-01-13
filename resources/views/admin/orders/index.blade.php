@extends('layouts.admin')

@section('title', 'Sipariş Yönetimi - Admin Panel')

@section('content')
    <div class="container-fluid">
        <h1 class="mb-4">Sipariş Yönetimi</h1>

        @if($orders->count() > 0)
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Müşteri</th>
                                    <th>Telefon</th>
                                    <th>Toplam</th>
                                    <th>Durum</th>
                                    <th>Tarih</th>
                                    <th>İşlem</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                    <tr>
                                        <td>{{ $order->id }}</td>
                                        <td>{{ $order->user->first_name }} {{ $order->user->last_name }}</td>
                                        <td>{{ $order->user->phone }}</td>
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
                                                <i class="bi bi-eye"></i> Detay
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $orders->links() }}
                    </div>
                </div>
            </div>
        @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Henüz sipariş bulunmamaktadır.
            </div>
        @endif
    </div>
@endsection