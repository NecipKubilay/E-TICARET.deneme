@extends('layouts.app')

@section('title', 'Ödeme Başarılı - E-Ticaret')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-success">
                    <div class="card-body text-center py-5">
                        <div class="mb-4">
                            <i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;"></i>
                        </div>
                        <h2 class="text-success mb-3">Ödemeniz Başarıyla Tamamlandı!</h2>
                        <p class="lead">Siparişiniz için teşekkür ederiz.</p>

                        <div class="alert alert-success mt-4">
                            <strong>Sipariş No:</strong> #{{ $order->id }}<br>
                            <strong>Toplam Tutar:</strong> {{ number_format($order->total_price, 2) }} ₺
                        </div>

                        <p class="text-muted">
                            Siparişiniz hazırlanmaya başlandı. Kısa süre içinde kargoya teslim edilecektir.
                            Sipariş durumunuzu "Siparişlerim" sayfasından takip edebilirsiniz.
                        </p>

                        <div class="d-grid gap-2 mt-4">
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-primary btn-lg">
                                <i class="bi bi-eye"></i> Sipariş Detaylarını Gör
                            </a>
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-house"></i> Ana Sayfaya Dön
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection