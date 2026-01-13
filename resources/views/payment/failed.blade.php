@extends('layouts.app')

@section('title', 'Ödeme Başarısız - E-Ticaret')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-danger">
                    <div class="card-body text-center py-5">
                        <div class="mb-4">
                            <i class="bi bi-x-circle-fill text-danger" style="font-size: 5rem;"></i>
                        </div>
                        <h2 class="text-danger mb-3">Ödeme İşlemi Başarısız!</h2>
                        <p class="lead">Ödemeniz işlenirken bir hata oluştu.</p>

                        @if(session('error'))
                            <div class="alert alert-danger mt-4">
                                {{ session('error') }}
                            </div>
                        @endif

                        <p class="text-muted">
                            Lütfen kart bilgilerinizi kontrol ederek tekrar deneyiniz.
                            Sorun devam ederse bankanızla iletişime geçebilirsiniz.
                        </p>

                        <div class="d-grid gap-2 mt-4">
                            <a href="{{ route('payment.checkout', $order) }}" class="btn btn-danger btn-lg">
                                <i class="bi bi-arrow-repeat"></i> Tekrar Dene
                            </a>
                            <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-cart"></i> Sepete Dön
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