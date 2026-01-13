@extends('layouts.app')

@section('title', 'Profil Düzenle - E-Ticaret')

@section('content')
    <div class="container">
        <h1 class="mb-4">Profil Bilgilerim</h1>

        <div class="row">
            <div class="col-md-8">
                <!-- Profil Bilgileri Güncelleme -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Kişisel Bilgiler</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('profile.update') }}">
                            @csrf
                            @method('PATCH')

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="first_name" class="form-label">Ad *</label>
                                    <input type="text" class="form-control @error('first_name') is-invalid @enderror"
                                        id="first_name" name="first_name"
                                        value="{{ old('first_name', auth()->user()->first_name) }}" required>
                                    @error('first_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="last_name" class="form-label">Soyad *</label>
                                    <input type="text" class="form-control @error('last_name') is-invalid @enderror"
                                        id="last_name" name="last_name"
                                        value="{{ old('last_name', auth()->user()->last_name) }}" required>
                                    @error('last_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">E-posta *</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                                    name="email" value="{{ old('email', auth()->user()->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">Telefon</label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone"
                                    name="phone" value="{{ old('phone', auth()->user()->phone) }}"
                                    placeholder="05XX XXX XX XX">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle"></i> Bilgileri Güncelle
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Şifre Değiştirme -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Şifre Değiştir</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('password.update') }}">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="current_password" class="form-label">Mevcut Şifre *</label>
                                <input type="password" class="form-control @error('current_password') is-invalid @enderror"
                                    id="current_password" name="current_password" required>
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Yeni Şifre *</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                    id="password" name="password" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">En az 8 karakter olmalıdır.</div>
                            </div>

                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label">Yeni Şifre (Tekrar) *</label>
                                <input type="password" class="form-control" id="password_confirmation"
                                    name="password_confirmation" required>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-warning">
                                    <i class="bi bi-shield-lock"></i> Şifreyi Güncelle
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Hesap Silme -->
                <div class="card border-danger">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0">Hesabı Sil</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">
                            Hesabınızı sildiğinizde tüm verileriniz kalıcı olarak silinecektir.
                            Bu işlem geri alınamaz.
                        </p>
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                            <i class="bi bi-trash"></i> Hesabı Sil
                        </button>
                    </div>
                </div>
            </div>

            <!-- Yan Bilgi Paneli -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="bi bi-person-circle" style="font-size: 5rem; color: #0d6efd;"></i>
                        </div>
                        <h5>{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</h5>
                        <p class="text-muted mb-2">{{ auth()->user()->email }}</p>
                        @if(auth()->user()->isAdmin())
                            <span class="badge bg-danger">Admin</span>
                        @else
                            <span class="badge bg-primary">Müşteri</span>
                        @endif
                        <hr>
                        <p class="text-muted small mb-0">
                            Üyelik Tarihi: {{ auth()->user()->created_at->format('d.m.Y') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Hesap Silme Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Hesabı Sil</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('DELETE')
                    <div class="modal-body">
                        <p>Hesabınızı silmek istediğinizden emin misiniz?</p>
                        <p class="text-danger"><strong>Bu işlem geri alınamaz!</strong></p>
                        <div class="mb-3">
                            <label for="password_delete" class="form-label">Şifrenizi girin:</label>
                            <input type="password" class="form-control" id="password_delete" name="password" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                        <button type="submit" class="btn btn-danger">Hesabı Sil</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection