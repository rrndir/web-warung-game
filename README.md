<div align="center">
  <img src="public/image/wg.png" alt="Logo Warung Game" width="160">

  # Warung Game

  **Katalog game, konsol, dan aksesori gaming berbasis Laravel**

  Platform Warung Game memudahkan pelanggan menemukan game, konsol, dan aksesori gaming melalui katalog produk, kategori, halaman detail, serta panel administrasi.
</div>

## Fitur

- Katalog game, konsol, dan aksesori gaming dengan foto referensi produk
- Filter produk berdasarkan kategori
- Halaman detail untuk setiap game
- Tampilan grid responsif untuk desktop dan mobile
- Pendaftaran dan login pelanggan dengan email/password, serta Google jika OAuth dikonfigurasi
- Panel admin untuk mengelola kategori dan produk
- Status publikasi produk agar hanya produk aktif yang ditampilkan
- Keranjang belanja pelanggan dengan pemeriksaan stok dan pembatasan akses per akun
- Checkout fisik dengan estimasi tarif kurir RajaOngkir, pembayaran transfer bank, dan unggah bukti transfer
- Pilihan pemenuhan pesanan fisik (ongkir/resi) atau digital (kode game per unit)
- Panel admin untuk verifikasi pembayaran, pengiriman fisik, dan penyerahan kode digital
- Akun pelanggan dan informasi lokasi toko

## Teknologi

- PHP 8.1 atau lebih baru
- Laravel 10
- MySQL / MariaDB
- Bootstrap
- jQuery
- Vite
- Blade Template

## Screenshot

Berikut tampilan utama Warung Game:

![Logo Warung Game](public/image/wg.png)

## Persyaratan

Pastikan perangkat memiliki:

- PHP 8.1+
- Composer
- Node.js dan npm
- MySQL atau MariaDB
- Extension PHP yang dibutuhkan oleh Laravel

## Cara Menjalankan Project

1. Masuk ke folder project:

   ```bash
   cd web-3
   ```

2. Install dependency PHP:

   ```bash
   composer install
   ```

3. Install dependency frontend:

   ```bash
   npm install
   ```

4. Buat file konfigurasi environment:

   ```bash
   cp .env.example .env
   ```

   Jika `.env.example` belum tersedia, buat `.env` dari template bawaan Laravel atau minta konfigurasi database dari administrator project.

5. Generate application key:

   ```bash
   php artisan key:generate
   ```

6. Sesuaikan koneksi database pada file `.env`:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nama_database
   DB_USERNAME=nama_user
   DB_PASSWORD=password_database
   ```

7. Jalankan migration dan seeder:

   ```bash
   php artisan migrate --seed
   ```

8. Buat symbolic link storage:

   ```bash
   php artisan storage:link
   ```

9. Jalankan server aplikasi:

   ```bash
   php artisan serve
   ```

10. Buka project melalui:

   ```text
   http://127.0.0.1:8000
   ```

Untuk proses pengembangan frontend:

```bash
npm run dev
```

Untuk build asset production:

```bash
npm run build
```

### Pengaturan transfer bank dan pesanan

Isi konfigurasi rekening pada `.env` sebelum menerima pembayaran. Jangan gunakan nomor rekening contoh:

```env
SHOP_BANK_NAME=
SHOP_BANK_ACCOUNT_NUMBER=
SHOP_BANK_ACCOUNT_NAME="Warung Game"
```

Migrasi untuk checkout, pembayaran, dan pilihan fisik/digital dapat dijalankan dengan:

```bash
php artisan migrate
```

Untuk pengiriman fisik, customer memilih lokasi tujuan, kurir, dan layanan beserta tarif/estimasi RajaOngkir saat checkout. Total yang mencakup ongkir diverifikasi kembali ke API ketika pesanan dibuat, lalu customer langsung diarahkan ke halaman pembayaran. Setelah bukti pembayaran disetujui admin, admin mengatur pengiriman dengan memasukkan nomor resi. Pengiriman digital tidak memerlukan alamat maupun ongkir.

Atur API RajaOngkir Komerce di `.env` server (jangan kirim API key melalui chat atau commit ke Git):

```env
RAJAONGKIR_API_KEY=
RAJAONGKIR_BASE_URL=https://rajaongkir.komerce.id/api/v1
# Isi ID kecamatan/kelurahan asal sesuai lokasi toko dari endpoint pencarian tujuan.
RAJAONGKIR_ORIGIN_CITY_ID=
```

Endpoint yang digunakan adalah `/destination/domestic-destination` untuk pencarian lokasi dan `/calculate/domestic-cost` untuk tarif. Lokasi asal harus memakai ID lokasi (kecamatan/kelurahan) yang sesuai alamat toko; `Jakarta Barat` saja belum cukup spesifik untuk kalkulasi. Cari ID dengan endpoint pencarian pada dokumentasi Komerce menggunakan API key milik sendiri. Pastikan paket/API key mengaktifkan layanan ini. Setelah mengubah `.env`, jalankan `php artisan config:clear`.

## Login Admin

Panel administrasi dapat dibuka melalui:

```text
http://127.0.0.1:8000/backend/login
```

Gunakan akun admin yang dibuat melalui database seeder atau buat akun baru langsung dari database. Jangan menyimpan password admin atau nilai rahasia pada repository publik.

## Struktur Penting

- `app/Http/Controllers/BerandaController.php` — data halaman utama
- `app/Http/Controllers/ProdukController.php` — katalog, kategori, dan detail produk
- `app/Http/Controllers/LoginController.php` — login administrator
- `resources/views/v_beranda/index.blade.php` — tampilan grid utama
- `resources/views/v_produk/produkKategori.blade.php` — hasil filter kategori
- `resources/views/v_layouts/app.blade.php` — layout utama, navigasi, widget, dan footer
- `database/seeders/GameCatalogSeeder.php` — data game awal
- `database/seeders/TrendingGameCatalogSeeder.php` — listing rilisan game terbaru
- `database/seeders/GamingHardwareCatalogSeeder.php` — contoh katalog konsol dan aksesori
- `public/image/wg.png` — logo Warung Game
- `public/frontend/img/game/` — cover produk frontend
- `public/frontend/img/catalog/` — foto referensi konsol dan aksesori gaming
- `public/storage/img-produk/` — thumbnail produk dari database

## Catatan Produk

- Produk hanya tampil di katalog publik jika memiliki `status = 1`.
- Produk baru umumnya dibuat dengan status `0` dan perlu dipublikasikan melalui admin.
- Setiap produk dapat dihubungkan dengan satu kategori.
- Cover produk disimpan sebagai file gambar dan thumbnail melalui kolom `foto`.
- Seeder menyediakan produk bermerk dan model spesifik: Sony PlayStation 3 Slim 160GB dan PlayStation 4 Slim 500GB stok lama; Sony PlayStation 5 Disc Edition; Nintendo Switch OLED Neon Red/Blue; Microsoft Xbox Series X 1TB dan Xbox One Wireless Controller Model 1697; Hama PS4 Gaming Headset; serta GIGABYTE AORUS AGC300 Gaming Chair.
- Katalog contoh menganggap produk baru sesuai permintaan. PS3 dan PS4 sudah tidak diproduksi, sehingga hanya layak ditawarkan sebagai stok lama; verifikasi kondisi unit, segel, kelengkapan, dan garansi terlebih dahulu. Harga adalah acuan listing/estimasi pada 24 November 2026, bukan jaminan transaksi. Stok sengaja tetap 0 karena stok nyata belum dikonfirmasi; atur stok melalui panel admin sebelum menerima pesanan.
- Katalog rilisan baru menambahkan Grand Theft Auto VI untuk PS5 (code-in-box Region 3) dan Xbox Series X|S (download code), serta Resident Evil Requiem untuk PS5. Harga merupakan snapshot listing marketplace pada 24 November 2026; format, region, harga jual, dan ketersediaan harus dikonfirmasi sebelum transaksi. Produk baru disisipkan tanpa menimpa harga atau stok yang telah diubah admin.
- The Legend of Zelda: Ocarina of Time untuk Nintendo Switch 2 adalah remake resmi yang diumumkan Nintendo Direct 8 September 2026 dan dirilis 5 November 2026. Produk tampil di kategori `Nintendo Switch 2`; gambar katalog berasal dari pemilik toko. Harga referensi Rp 1.735.000 merupakan konversi US$94,95 pada screenshot NintendoEverything dengan kurs jual USD BCA Rp 18.275 per dolar, dibulatkan ke ribuan terdekat pada 24 November 2026. Harga tersebut bukan konfirmasi harga lokal; stok Warung Game tetap 0 hingga dikonfirmasi.
- Dua slide banner beranda memakai gambar Zelda dari pemilik toko: `public/image/zeldaaaa.png` dan `public/image/zeldda.jpg`; keduanya mempromosikan Ocarina of Time sebagai game resmi Nintendo Switch 2.
- Foto di katalog adalah foto referensi model, bukan foto unit persediaan Warung Game. Kredit dan lisensi foto ditampilkan di halaman detail produk dan dicatat di bawah.
- Untuk menambahkan kategori dan contoh produk perangkat ke database yang sudah ada, jalankan `php artisan db:seed --class=GamingHardwareCatalogSeeder`. Seeder ini membutuhkan akun admin yang sudah tersedia.
- Untuk menambahkan katalog rilisan baru ke database yang sudah ada, jalankan `php artisan db:seed --class=TrendingGameCatalogSeeder`. Seeder ini membutuhkan akun admin dan tidak mengubah produk yang sudah ada.

### Harga acuan dan sumber

Pembanding listing baru/stok lama diperiksa pada 24 November 2026. Marketplace dapat mencampur varian, kondisi, dan kelengkapan; nilai katalog adalah acuan, bukan penawaran stok terverifikasi.

| Produk | Harga acuan |
| --- | ---: |
| Sony PlayStation 3 Slim 160GB (stok lama) | Rp 2.200.000 |
| Sony PlayStation 4 Slim 500GB (stok lama) | Rp 3.400.000 |
| Sony PlayStation 5 Disc Edition | Rp 11.500.000 |
| Nintendo Switch OLED Neon Red/Blue | Rp 5.900.000 |
| Microsoft Xbox Series X 1TB | Rp 12.500.000 |
| Microsoft Xbox One Wireless Controller Model 1697 (stok lama) | Rp 1.200.000 |
| Hama PS4 Gaming Headset (stok lama) | Rp 350.000* |
| GIGABYTE AORUS AGC300 Gaming Chair | Rp 3.298.000 |

Pembanding: [PS3 Slim baru/stok lama](https://biggo.id/s/ps3+slim+segel+baru), [PS4 Slim 500GB baru/stok lama](https://biggo.id/s/ps4+slim+500gb+baru+segel), [PS5 Slim Disc baru](https://biggo.id/s/ps5+slim+disc+baru), [Switch OLED baru](https://biggo.id/s/nintendo+switch+oled+baru), [Xbox Series X baru](https://biggo.id/s/xbox+series+x+baru), [Xbox Wireless Controller baru](https://biggo.id/s/xbox+wireless+controller+baru), dan [AORUS AGC300](https://biggo.id/s/aorus+gaming+chair). *Harga headset Hama adalah estimasi; listing baru yang dapat dibandingkan untuk model tepat ini tidak ditemukan, jadi konfirmasi ke pemasok sebelum dipublikasikan sebagai harga final.

### Rilisan game terbaru

| Produk | Harga referensi |
| --- | ---: |
| Rockstar Games Grand Theft Auto VI PS5 Code-in-Box Region 3 | Rp 1.390.000 |
| Rockstar Games Grand Theft Auto VI Xbox Series X\|S Download Code | Rp 1.679.000 |
| Capcom Resident Evil Requiem PS5 | Rp 940.000 |
| Nintendo The Legend of Zelda: Ocarina of Time Nintendo Switch 2 | Rp 1.735.000 (konversi referensi US$94,95; harga lokal/stok belum dikonfirmasi) |

Informasi rilis/platform: [Grand Theft Auto VI di PlayStation](https://www.playstation.com/en-us/games/grand-theft-auto-vi/), [Grand Theft Auto VI di Rockstar Games](https://www.rockstargames.com/VI), [Resident Evil Requiem di PlayStation](https://www.playstation.com/en-us/games/resident-evil-requiem/), [Nintendo Direct Zelda 40th Anniversary](https://www.nintendo.com/us/nintendo-direct/9-8-2026/), [pengumuman Nintendo](https://www.nintendo.com/us/whatsnew/the-legend-of-zelda-40th-anniversary-celebration-revealed-in-new-nintendo-direct-presentation/), dan [Nintendo Store Ocarina of Time](https://www.nintendo.com/us/store/products/the-legend-of-zelda-ocarina-of-time-switch-2/). Pembanding harga: [GTA VI PS5](https://biggo.id/s/grand+theft+auto+vi+ps5+disc), [GTA VI Xbox](https://biggo.id/s/grand+theft+auto+vi+xbox+series+x), dan [Resident Evil Requiem PS5](https://biggo.id/s/resident+evil+requiem+ps5). Foto GTA VI, Resident Evil Requiem, dan Zelda pada katalog berasal dari gambar yang ditambahkan pemilik toko.

### Kredit foto katalog

Semua foto di bawah adalah referensi produk. Foto disalin tanpa mengubah isi gambar; tautan membuka halaman sumber yang mencantumkan detail lisensi.

| Produk | Sumber dan lisensi |
| --- | --- |
| Sony PlayStation 3 Slim | [Evan-Amos, domain publik](https://commons.wikimedia.org/wiki/File:Sony-PlayStation-PS3-Slim-Console-BR.jpg) |
| PlayStation 4 Slim | [ITEagle Europe / Sebastiaan Broekhoven, CC BY-SA 4.0](https://commons.wikimedia.org/wiki/File:Sony_PlayStation_4_Slim_CUH-22xx_-_front_three-quarter_view.jpg) |
| PlayStation 5 | [Osh33m, CC BY-SA 4.0](https://commons.wikimedia.org/wiki/File:PlayStation_5_and_DualSense.jpg) |
| Nintendo Switch OLED | [Kyu3a, CC BY-SA 4.0](https://commons.wikimedia.org/wiki/File:Nintendo_Switch_OLED_Model_-_3.jpg) |
| Xbox Series X | [Ian Hughes, CC BY 2.0](https://commons.wikimedia.org/wiki/File:Xbox_series_X_(50648118708).jpg) |
| Controller wireless | [mliu92, CC BY-SA 2.0](https://commons.wikimedia.org/wiki/File:Xbox_One_Wireless_Controller_(Model_1697)_(50634403513).jpg) |
| Headset gaming | [Hama GmbH & Co KG, CC BY-SA 4.0](https://commons.wikimedia.org/wiki/File:PS4-Headset.jpg) |
| Kursi gaming | [Solomon203, CC BY-SA 4.0](https://commons.wikimedia.org/wiki/File:Aorus_gaming_chair_on_the_stage_20230205.jpg) |

## Alur Pengembangan

1. Buat perubahan pada source code.
2. Pastikan perubahan aman:

   ```bash
   php artisan optimize:clear
   php artisan test
   ```

3. Tambahkan perubahan ke Git:

   ```bash
   git add .
   git commit -m "Update Warung Game project"
   git push
   ```

## Kontribusi

Kontribusi dapat dilakukan melalui branch baru dan Pull Request. Jangan commit file seperti `.env`, `vendor`, `node_modules`, `storage`, atau kredensial rahasia.

## Lisensi

Project ini dikembangkan untuk kebutuhan pembelajaran dan pengembangan Warung Game.
