# Berber Randevu Sistemi – Kurulum Rehberi

**Gereksinimler:** PHP 7.4+ (PDO MySQL, fileinfo, mbstring, curl), MySQL 5.7+ veya MariaDB 10.2+.

## 1) cPanel'de veritabanı oluşturma
1. cPanel → **MySQL® Veritabanları**: yeni veritabanı oluşturun, yeni kullanıcı ekleyin, kullanıcıyı veritabanına **TÜM YETKİLERLE** bağlayın.
2. cPanel → **phpMyAdmin** → veritabanını seçin → **İçe Aktar** → `database.sql` dosyasını yükleyip çalıştırın.

## 2) Dosyaları yükleme
1. Tüm klasörü `public_html` (veya alt klasör) içine yükleyin (Dosya Yöneticisi → zip yükle → Extract).
2. `uploads/` klasörünün yazılabilir olduğundan emin olun (izin 755, gerekirse 775).

## 3) Ayarlar – `includes/config.php`
```php
define('DB_HOST','localhost');
define('DB_NAME','cpaneluser_berber');
define('DB_USER','cpaneluser_kullanici');
define('DB_PASS','sifreniz');
define('BASE_URL','');                 // alt klasördeyse '/berber'
define('SITE_URL','https://www.siteniz.com');
```
`robots.txt` içindeki `ALAN-ADINIZ.com` ifadesini kendi alan adınızla değiştirin.

## 4) İlk giriş
- Adres: `https://siteniz.com/login.php`
- E-posta: `admin@berber.com`  |  Şifre: `Admin123!`
- **Hemen şifrenizi değiştirin.** Yönetim → Müşteriler yalnızca müşterileri listeler; yönetici şifresi için phpMyAdmin → `users` tablosunda `id=1` satırının `password_hash` alanına yeni bir hash yazın.
  Hash üretmek için geçici bir `h.php` dosyası oluşturun: `<?php echo password_hash('YeniSifreniz', PASSWORD_DEFAULT);` — çıktıyı kopyalayıp dosyayı **silin**.

## 5) Yönetim paneli (`/admin/`)
| Bölüm | Ne yapar |
|---|---|
| Panel | Günlük/haftalık/aylık istatistik, bugünkü randevular |
| Takvim / Randevular | Aylık takvim, filtre, durum değiştirme, telefonla randevu ekleme |
| Çalışanlar | Çalışan, fotoğraf, **haftalık saatler**, **izin günleri** |
| Hizmetler | Fiyat ve süre yönetimi |
| Kampanyalar | % veya ₺ indirim, kodlu/otomatik, tarih aralığı |
| Site İçeriği | Ana sayfa, hakkımızda, iletişim, Instagram/WhatsApp/Maps, randevu kuralları |
| Bildirimler | E-posta/SMS ayarları, mesaj şablonları, gönderim kaydı |
| Raporlar | Gelir, çalışan performansı, hizmet bazlı, günlük gelir |

## 6) E-posta & SMS
- **E-posta:** PHP `mail()` kullanılır (cPanel'de varsayılan çalışır). Bildirimler → "Gönderen e-posta" alanına alan adınıza ait bir adres yazın.
- **SMS:** SMS sağlayıcınızın HTTP API adresini `{phone}` ve `{message}` yer tutucularıyla girin (Netgsm, İletimerkezi vb. GET/POST destekler) ve SMS'i açın.
- **Hatırlatma (opsiyonel):** cPanel → Cron Jobs → saatlik:
  `0 * * * * /usr/local/bin/php /home/KULLANICI/public_html/cron/reminders.php`

## 7) Randevu mantığı
- Müsait saatler: çalışanın o günkü mesaisi, izinleri, hizmet süresi ve mevcut randevulardan otomatik hesaplanır.
- Çift rezervasyon: işlem kilidi + veritabanı **UNIQUE** anahtarı ile engellenir.
- İptal/değişiklik: randevudan X saat öncesine kadar (Site İçeriği → Randevu Kuralları). Misafirler randevu bağlantısıyla yönetir.

## 8) Güvenlik
PDO hazırlıklı sorgular (SQL injection), çıktı kaçışlama (XSS), tüm POST'larda CSRF token, `password_hash`, oturum yenileme, giriş deneme sınırı, güvenli dosya yükleme (MIME doğrulama, `uploads/` içinde PHP çalıştırma kapalı). Sitenizde HTTPS kullanın.

## Klasör yapısı
```
index.php, about.php, services.php, prices.php, team.php, gallery.php, contact.php
booking.php, appointment.php, login.php, register.php, account.php, logout.php
admin/       yönetim paneli      api/slots.php   müsait saat servisi
includes/    config, fonksiyonlar, header/footer   cron/   hatırlatma
assets/      css + js            uploads/        yüklenen görseller
database.sql eksiksiz veritabanı
```
