# Grand Hotel - Otel Rezervasyon Sistemi

Laravel ile geliştirilmiş, müşteri ve yönetici
panellerine sahip web tabanlı otel rezervasyon sistemi.

## Projenin Amacı

Otel rezervasyon işlemlerini dijital ortama taşımak,
oda yönetimini kolaylaştırmak ve müşterilerin
internet üzerinden rezervasyon yapmasını sağlamaktır.

## Kullanılan Teknolojiler

- PHP 8.2
- Laravel 12
- MySQL
- HTML5
- CSS3
- JavaScript
- Bootstrap 5
- Bootstrap Icons
- Chart.js
- Blade Template Engine
- iyzico Sandbox API
- WampServer
- Composer
- Git ve GitHub

## Müşteri Paneli

- Kullanıcı kaydı ve giriş
- Otel odalarını görüntüleme
- Oda fotoğraflarını inceleme
- Tarihe göre müsait oda arama
- Kişi sayısına göre filtreleme
- Rezervasyon oluşturma
- Otomatik fiyat hesaplama
- Rezervasyon durumunu takip etme
- Uygun rezervasyonları iptal etme
- Online test ödemesi yapma
- Ödeme durumunu görüntüleme

## Yönetici Paneli

- Yönetim kontrol paneli
- Oda ekleme, düzenleme ve silme
- Oda fotoğrafı yükleme
- Oda durumlarını yönetme
- Rezervasyonları onaylama ve reddetme
- Rezervasyonları tamamlama
- Müşteri kayıtlarını görüntüleme
- Ödeme işlemlerini takip etme
- Gelir raporlarını görüntüleme
- Grafiklerle istatistikleri inceleme

## Veritabanı Yapısı

| Tablo | Açıklama |
|---|---|
| users | Kullanıcı bilgileri |
| room_types | Oda türleri |
| rooms | Otel odaları |
| reservations | Rezervasyon kayıtları |
| payments | Ödeme kayıtları |

## Güvenlik Özellikleri

- Rol bazlı yetkilendirme
- Şifrelerin hash yöntemiyle saklanması
- CSRF koruması
- Form doğrulama
- Yetkisiz erişimin engellenmesi
- Çakışan rezervasyonların engellenmesi
- Ödeme tutarı ve imza doğrulaması
- Çift ödeme riskine karşı kontroller
- Gizli API anahtarlarının korunması

## Online Ödeme Sistemi

Projede iyzico Sandbox ödeme altyapısı kullanılmıştır.

Müşteriler onaylanan rezervasyonları için
test ortamında online ödeme yapabilir.

Gerçek para transferi gerçekleştirilmez.
Kart bilgileri uygulamanın veritabanında saklanmaz.

Bekleyen ödemeler Laravel Scheduler aracılığıyla
her 5 dakikada bir sorgulanabilir.

## Kurulum

### 1. Gerekli yazılımlar

- PHP 8.2 veya üzeri
- Composer
- MySQL
- Git
- WampServer veya uygun bir PHP ortamı

### 2. PHP paketlerini yükleyin

```bash
composer install
```

### 3. Ortam ayarlarını oluşturun

Windows CMD:

```bash
copy .env.example .env
php artisan key:generate
```

### 4. Veritabanını oluşturun

MySQL üzerinde hotel_db isimli bir veritabanı
oluşturun ve InnoDB kullanıldığından emin olun.

.env dosyasındaki veritabanı ayarlarını düzenleyin.

```bash
php artisan migrate
```

Yönetici hesabı, oda türleri ve örnek odalar
ayrıca oluşturulmalıdır.

### 5. Depolama bağlantısını oluşturun

```bash
php artisan storage:link
```

### 6. iyzico Sandbox ayarları

Kendi Sandbox API anahtarlarınızı
.env dosyasına ekleyin.

API anahtarlarını kimseyle paylaşmayın.

### 7. Projeyi çalıştırın

```bash
php artisan serve
```

Tarayıcı adresi:

http://127.0.0.1:8000

### 8. Otomatik ödeme kontrolünü başlatın

Ayrı bir terminal ekranında:

```bash
php artisan schedule:work
```

Manuel ödeme kontrolü:

```bash
php artisan payments:reconcile
```

## Proje Mimarisi

Proje MVC mimarisi kullanılarak geliştirilmiştir.

- Model: Veritabanı işlemleri
- View: Kullanıcı arayüzleri
- Controller: Uygulama işlemleri

## Projenin Durumu

Bu proje eğitim amaçlı geliştirilmiştir.

Ödeme sistemi Sandbox ortamında çalışmaktadır.
Başarılı test ödemesi gerçekleştirilmiştir.

Otomatik zamanlayıcı test edilmiştir.
Bekleyen ödeme senaryolarının kapsamlı testi
ve canlı sunucu güvenlik kontrolleri gereklidir.

## Akademik Bilgiler

- Bölüm: Yönetim Bilişim Sistemleri
- Proje: Grand Hotel - Otel Rezervasyon Sistemi
- Akademik Yıl: 2026-2027
- Proje Türü: Üniversite Ders Projesi

## Geliştirici

Abdurrahman Safsaf