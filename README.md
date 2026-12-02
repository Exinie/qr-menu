# QR Menü

Kafeler veya restoranlar için basit bir QR menü ve yönetim paneli.

Bir kafe için geliştirdim, 2 yıl kadar canlıda kullanıldı ve kullanılmaya devam ediyor. Bu depo projeyi sonradan gözden geçirip yeniden düzenlediğim halidir.

## Özellikler
- SPA yapısında mobil uyumlu menü
- Ürün, kategori ve kullanıcı yönetimi

## Ekran Görüntüleri

<p align="center">
  <img src="docs/screenshots/menu.webp" alt="QR Menü" width="415">
  <img src="docs/screenshots/admin.webp" alt="Yönetim Paneli" width="415">
</p>

## Teknolojiler
Vanilla PHP 8.4, MariaDB / MySQL, Bootstrap 5, vanilla JS.

## Kurulum
1. `database/schema.sql` dosyasını veritabanı sunucusunda içe aktar.
2. `.env` dosyasını oluştur ve doldur.
3. Web sunucusunun kök dizinini `public/` olarak ayarla.

Varsayılan kullanıcı adı ve şifre: admin:admin
