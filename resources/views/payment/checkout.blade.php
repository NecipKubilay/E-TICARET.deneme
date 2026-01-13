@extends('layouts.app')

@section('title', 'Ödeme - E-Ticaret')

@section('content')
    <div class="container">
        <h1 class="mb-4">Ödeme</h1>

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-credit-card"></i> Kart Bilgileri</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('payment.process', $order) }}" method="POST" id="paymentForm">
                            @csrf

                            <div class="mb-3">
                                <label for="card_holder_name" class="form-label">Kart Üzerindeki İsim *</label>
                                <input type="text" class="form-control @error('card_holder_name') is-invalid @enderror"
                                    id="card_holder_name" name="card_holder_name" placeholder="AD SOYAD" required>
                                @error('card_holder_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="card_number" class="form-label">Kart Numarası *</label>
                                <input type="text" class="form-control @error('card_number') is-invalid @enderror"
                                    id="card_number" name="card_number" placeholder="1234 5678 9012 3456" maxlength="16"
                                    required>
                                @error('card_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Test Kartı: 5528790000000008</small>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="expire_month" class="form-label">Ay *</label>
                                    <input type="text" class="form-control @error('expire_month') is-invalid @enderror"
                                        id="expire_month" name="expire_month" placeholder="12" maxlength="2" required>
                                    @error('expire_month')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="expire_year" class="form-label">Yıl *</label>
                                    <input type="text" class="form-control @error('expire_year') is-invalid @enderror"
                                        id="expire_year" name="expire_year" placeholder="2030" maxlength="4" required>
                                    @error('expire_year')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="cvc" class="form-label">CVV *</label>
                                    <input type="text" class="form-control @error('cvc') is-invalid @enderror" id="cvc"
                                        name="cvc" placeholder="123" maxlength="3" required>
                                    @error('cvc')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="installment" class="form-label">Taksit Seçeneği</label>
                                <select class="form-select" id="installment" name="installment">
                                    <option value="1">Tek Çekim</option>
                                    <option value="2">2 Taksit</option>
                                    <option value="3">3 Taksit</option>
                                    <option value="6">6 Taksit</option>
                                </select>
                            </div>

                            <div class="alert alert-info">
                                <i class="bi bi-shield-check"></i> Ödemeniz 3D Secure ile güvenli bir şekilde işlenecektir.
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="bi bi-lock-fill"></i> Güvenli Ödeme Yap
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Sipariş Özeti</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Sipariş No:</strong> #{{ $order->id }}</p>
                        <hr>
                        @foreach($order->orderItems as $item)
                            <div class="d-flex justify-content-between mb-2">
                                <span>{{ $item->product->name }} x{{ $item->quantity }}</span>
                                <span>{{ number_format($item->price * $item->quantity, 2) }} ₺</span>
                            </div>
                        @endforeach
                        <hr>
                        <div class="d-flex justify-content-between">
                            <strong>Toplam:</strong>
                            <strong class="text-primary h4">{{ number_format($order->total_price, 2) }} ₺</strong>
                        </div>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-body text-center">
                        <img src="https://www.iyzico.com/assets/images/content/logo-colored.svg" alt="iyzico"
                            style="max-width: 150px;">
                        <p class="text-muted small mt-2 mb-0">Güvenli ödeme altyapısı</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection