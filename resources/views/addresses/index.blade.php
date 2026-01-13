@extends('layouts.app')

@section('title', 'Adreslerim - E-Ticaret')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Adreslerim</h1>
            <a href="{{ route('addresses.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Yeni Adres Ekle
            </a>
        </div>

        @if($addresses->count() > 0)
            <div class="row">
                @foreach($addresses as $address)
                    <div class="col-md-6 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">{{ $address->title }}</h5>
                                <p class="card-text">
                                    {{ $address->address_line }}<br>
                                    {{ $address->district }} / {{ $address->city }}
                                    @if($address->postal_code)
                                        <br>Posta Kodu: {{ $address->postal_code }}
                                    @endif
                                </p>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('addresses.edit', $address) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i> Düzenle
                                    </a>
                                    <form action="{{ route('addresses.destroy', $address) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Bu adresi silmek istediğinizden emin misiniz?')">
                                            <i class="bi bi-trash"></i> Sil
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Henüz kayıtlı adresiniz bulunmamaktadır.
            </div>
        @endif
    </div>
@endsection