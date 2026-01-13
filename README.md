# 🛒 Laravel E-Ticaret Projesi

Modern, güvenli ve ölçeklenebilir bir e-ticaret platformu. Laravel 11 ile geliştirilmiştir.

![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0+-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)

## 📋 İçindekiler

- [Özellikler](#-özellikler)
- [Teknolojiler](#-teknolojiler)
- [Kurulum](#-kurulum)
- [Kullanım](#-kullanım)
- [Proje Yapısı](#-proje-yapısı)
- [Ekran Görüntüleri](#-ekran-görüntüleri)
- [Katkıda Bulunma](#-katkıda-bulunma)
- [Lisans](#-lisans)

## ✨ Özellikler

### 👤 Kullanıcı Özellikleri
- ✅ Kayıt olma ve güvenli giriş sistemi
- ✅ Profil yönetimi (ad, soyad, telefon, email)
- ✅ Çoklu adres yönetimi
- ✅ Ürün arama ve filtreleme
- ✅ Sepet yönetimi (ekleme, güncelleme, silme)
- ✅ Sipariş oluşturma ve takibi
- ✅ Güvenli ödeme sistemi (iyzico entegrasyonu)
- ✅ Sipariş geçmişi görüntüleme

### 🔐 Admin Özellikleri
- ✅ Kapsamlı admin paneli
- ✅ Ürün yönetimi (CRUD işlemleri)
- ✅ Resim yükleme ve yönetimi
- ✅ Stok takibi
- ✅ Sipariş yönetimi
- ✅ Sipariş durumu güncelleme (Hazırlanıyor/Kargoda/Teslim Edildi)
- ✅ Dashboard istatistikleri

### 🔒 Güvenlik
- ✅ CSRF koruması
- ✅ SQL Injection koruması (Eloquent ORM)
- ✅ XSS koruması (Blade Template)
- ✅ Şifre hashleme (bcrypt)
- ✅ Rol tabanlı yetkilendirme (Middleware)
- ✅ Form validasyonları

## 🛠️ Teknolojiler

### Backend
- **Laravel 11.x** - PHP Framework
- **MySQL 8.0+** - Veritabanı
- **Laravel Breeze** - Authentication
- **Eloquent ORM** - Veritabanı işlemleri

### Frontend
- **Blade Templates** - Template Engine
- **Bootstrap 5.3** - CSS Framework
- **Bootstrap Icons** - İkonlar
- **Responsive Design** - Mobil uyumlu

### Ödeme Sistemi
- **iyzico Payment Gateway** - Ödeme altyapısı
- **3D Secure** - Güvenli ödeme

## 📦 Kurulum

### Gereksinimler
- PHP >= 8.2
- Composer
- MySQL >= 8.0
- Node.js & NPM (opsiyonel)



## 🎯 Kullanım

### Test Kullanıcıları

**Admin Hesabı:**
- Email: `admin@eticaret.com`
- Şifre: `admin123`
- Admin Panel: `http://localhost:8000/admin`

**Müşteri Hesabı:**
- Email: `musteri@test.com`
- Şifre: `musteri123`



## 📁 Proje Yapısı

```
E-TICARET/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Admin controller'ları
│   │   │   ├── Auth/           # Authentication
│   │   │   ├── CartController.php
│   │   │   ├── OrderController.php
│   │   │   ├── PaymentController.php
│   │   │   └── ProductController.php
│   │   └── Middleware/
│   │       └── AdminMiddleware.php
│   └── Models/
│       ├── User.php
│       ├── Product.php
│       ├── Order.php
│       ├── OrderItem.php
│       ├── Cart.php
│       ├── Address.php
│       └── Payment.php
├── database/
│   ├── migrations/             # Veritabanı migration'ları
│   └── seeders/               # Test verileri
├── resources/
│   └── views/
│       ├── layouts/           # Layout dosyaları
│       ├── home.blade.php     # Ana sayfa
│       ├── products/          # Ürün sayfaları
│       ├── cart/              # Sepet sayfaları
│       ├── orders/            # Sipariş sayfaları
│       ├── addresses/         # Adres sayfaları
│       ├── payment/           # Ödeme sayfaları
│       └── admin/             # Admin sayfaları
├── routes/
│   └── web.php                # Route tanımlamaları
└── config/
    └── iyzico.php             # iyzico konfigürasyonu
```




