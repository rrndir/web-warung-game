<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class GamingHardwareCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', '1')->first();
        if (!$admin) {
            $this->command->error('Admin user is required before seeding the gaming hardware catalog.');
            return;
        }

        foreach (['PlayStation', 'Nintendo Switch', 'Xbox', 'Aksesori Gaming'] as $categoryName) {
            Kategori::firstOrCreate(['nama_kategori' => $categoryName]);
        }

        $products = [
            [
                'nama_produk' => 'Sony PlayStation 3 Slim 160GB (Stok Lama)',
                'legacy_nama' => 'PlayStation 3 Slim',
                'kategori' => 'PlayStation',
                'foto' => 'playstation-3-slim-photo.jpg',
                'legacy_foto' => 'playstation-3-slim.svg',
                'legacy_harga' => 1600000,
                'harga' => 2200000,
                'berat' => 3000,
                'detail' => '<p>Konsol Sony PlayStation 3 Slim 160GB, baru stok lama (New Old Stock). PS3 sudah tidak diproduksi; pastikan segel, kelengkapan, dan status garansi unit dengan toko sebelum transaksi.</p>',
                'foto_credit' => '<p>Foto referensi model: <a href="https://commons.wikimedia.org/wiki/File:Sony-PlayStation-PS3-Slim-Console-BR.jpg" rel="noopener noreferrer">Evan-Amos melalui Wikimedia Commons</a> (domain publik). Bukan foto unit persediaan.</p>',
            ],
            [
                'nama_produk' => 'Sony PlayStation 4 Slim 500GB (Stok Lama)',
                'legacy_nama' => 'PlayStation 4 Slim',
                'kategori' => 'PlayStation',
                'foto' => 'playstation-4-slim-photo.jpg',
                'legacy_foto' => 'playstation-4-slim.svg',
                'legacy_harga' => 3250000,
                'harga' => 3400000,
                'berat' => 3000,
                'detail' => '<p>Konsol Sony PlayStation 4 Slim 500GB, baru stok lama (New Old Stock). PS4 sudah tidak diproduksi; pastikan segel, kelengkapan, dan status garansi unit dengan toko sebelum transaksi.</p>',
                'foto_credit' => '<p>Foto referensi model: <a href="https://commons.wikimedia.org/wiki/File:Sony_PlayStation_4_Slim_CUH-22xx_-_front_three-quarter_view.jpg" rel="noopener noreferrer">ITEagle Europe / Sebastiaan Broekhoven melalui Wikimedia Commons</a>, <a href="https://creativecommons.org/licenses/by-sa/4.0/" rel="noopener noreferrer">CC BY-SA 4.0</a>. Bukan foto unit persediaan.</p>',
            ],
            [
                'nama_produk' => 'Sony PlayStation 5 Disc Edition',
                'legacy_nama' => 'PlayStation 5',
                'kategori' => 'PlayStation',
                'foto' => 'playstation-5-photo.jpg',
                'image_source' => 'image/ps5.jpg',
                'legacy_foto' => 'playstation-5.svg',
                'legacy_harga' => 9000000,
                'harga' => 11500000,
                'berat' => 4500,
                'detail' => '<p>Konsol Sony PlayStation 5 Disc Edition, baru.</p>',
                'foto_credit' => '<p>Foto referensi model: <a href="https://commons.wikimedia.org/wiki/File:PlayStation_5_and_DualSense.jpg" rel="noopener noreferrer">Osh33m melalui Wikimedia Commons</a>, <a href="https://creativecommons.org/licenses/by-sa/4.0/" rel="noopener noreferrer">CC BY-SA 4.0</a>. Bukan foto unit persediaan.</p>',
            ],
            [
                'nama_produk' => 'Nintendo Switch OLED Neon Red/Blue',
                'legacy_nama' => 'Nintendo Switch OLED',
                'kategori' => 'Nintendo Switch',
                'foto' => 'nintendo-switch-oled-photo.jpg',
                'image_source' => 'image/switch2.webp',
                'legacy_foto' => 'nintendo-switch-oled.svg',
                'legacy_harga' => 4400000,
                'harga' => 5900000,
                'berat' => 1200,
                'detail' => '<p>Konsol Nintendo Switch OLED Neon Red/Blue, baru.</p>',
                'foto_credit' => '<p>Foto referensi model: <a href="https://commons.wikimedia.org/wiki/File:Nintendo_Switch_OLED_Model_-_3.jpg" rel="noopener noreferrer">Kyu3a melalui Wikimedia Commons</a>, <a href="https://creativecommons.org/licenses/by-sa/4.0/" rel="noopener noreferrer">CC BY-SA 4.0</a>. Bukan foto unit persediaan.</p>',
            ],
            [
                'nama_produk' => 'Microsoft Xbox Series X 1TB',
                'legacy_nama' => 'Xbox Series X',
                'kategori' => 'Xbox',
                'foto' => 'xbox-series-x-photo.jpg',
                'image_source' => 'image/xbox-series.webp',
                'legacy_foto' => 'xbox-series-x.svg',
                'legacy_harga' => 5900000,
                'harga' => 12500000,
                'berat' => 5000,
                'detail' => '<p>Konsol Microsoft Xbox Series X 1TB, baru.</p>',
                'foto_credit' => '<p>Foto referensi model: <a href="https://commons.wikimedia.org/wiki/File:Xbox_series_X_(50648118708).jpg" rel="noopener noreferrer">Ian Hughes melalui Wikimedia Commons</a>, <a href="https://creativecommons.org/licenses/by/2.0/" rel="noopener noreferrer">CC BY 2.0</a>. Bukan foto unit persediaan.</p>',
            ],
            [
                'nama_produk' => 'Microsoft Xbox One Wireless Controller Model 1697',
                'legacy_nama' => 'Wireless Gaming Controller',
                'kategori' => 'Aksesori Gaming',
                'foto' => 'wireless-controller-photo.jpg',
                'image_source' => 'image/stick-gaming.webp',
                'legacy_foto' => 'wireless-gaming-controller.svg',
                'legacy_harga' => 500000,
                'harga' => 1200000,
                'berat' => 500,
                'detail' => '<p>Microsoft Xbox One Wireless Controller Model 1697, baru stok lama.</p>',
                'foto_credit' => '<p>Foto referensi: <a href="https://commons.wikimedia.org/wiki/File:Xbox_One_Wireless_Controller_(Model_1697)_(50634403513).jpg" rel="noopener noreferrer">mliu92 melalui Wikimedia Commons</a>, <a href="https://creativecommons.org/licenses/by-sa/2.0/" rel="noopener noreferrer">CC BY-SA 2.0</a>. Bukan foto unit persediaan.</p>',
            ],
            [
                'nama_produk' => 'Hama PS4 Gaming Headset',
                'legacy_nama' => 'Headset Gaming',
                'kategori' => 'Aksesori Gaming',
                'foto' => 'gaming-headset-photo.jpg',
                'image_source' => 'image/logitechvideo.webp',
                'legacy_foto' => 'gaming-headset.svg',
                'legacy_harga' => 150000,
                'harga' => 350000,
                'berat' => 700,
                'detail' => '<p>Hama PS4 Gaming Headset, baru stok lama.</p>',
                'foto_credit' => '<p>Foto referensi model: <a href="https://commons.wikimedia.org/wiki/File:PS4-Headset.jpg" rel="noopener noreferrer">Hama GmbH &amp; Co KG melalui Wikimedia Commons</a>, <a href="https://creativecommons.org/licenses/by-sa/4.0/" rel="noopener noreferrer">CC BY-SA 4.0</a>. Bukan foto unit persediaan.</p>',
            ],
            [
                'nama_produk' => 'GIGABYTE AORUS AGC300 Gaming Chair',
                'legacy_nama' => 'Kursi Gaming',
                'kategori' => 'Aksesori Gaming',
                'foto' => 'gaming-chair-photo.jpg',
                'image_source' => 'image/kursi-gaming.webp',
                'legacy_foto' => 'gaming-chair.svg',
                'legacy_harga' => 1050000,
                'harga' => 3298000,
                'berat' => 18000,
                'detail' => '<p>Kursi gaming GIGABYTE AORUS AGC300, baru.</p>',
                'foto_credit' => '<p>Foto referensi: <a href="https://commons.wikimedia.org/wiki/File:Aorus_gaming_chair_on_the_stage_20230205.jpg" rel="noopener noreferrer">Solomon203 melalui Wikimedia Commons</a>, <a href="https://creativecommons.org/licenses/by-sa/4.0/" rel="noopener noreferrer">CC BY-SA 4.0</a>. Bukan foto unit persediaan.</p>',
            ],
        ];

        $imageDirectory = public_path('storage/img-produk');
        if (!is_dir($imageDirectory) && !mkdir($imageDirectory, 0755, true) && !is_dir($imageDirectory)) {
            throw new RuntimeException('Unable to create the product image directory.');
        }

        foreach ($products as $productData) {
            $source = isset($productData['image_source'])
                ? public_path($productData['image_source'])
                : public_path('frontend/img/catalog/' . $productData['foto']);
            if (!is_file($source)) {
                throw new RuntimeException('Missing gaming hardware product photo: ' . $source);
            }
            $catalogSource = public_path('frontend/img/catalog/' . $productData['foto']);
            if ($source !== $catalogSource && !copy($source, $catalogSource)) {
                throw new RuntimeException('Unable to update gaming hardware catalog photo: ' . $catalogSource);
            }

            foreach ([
                $productData['foto'],
                'thumb_lg_' . $productData['foto'],
                'thumb_md_' . $productData['foto'],
                'thumb_sm_' . $productData['foto'],
            ] as $fileName) {
                if (!copy($source, $imageDirectory . '/' . $fileName)) {
                    throw new RuntimeException('Unable to copy gaming hardware product photo: ' . $fileName);
                }
            }

            $product = Produk::firstOrNew(['nama_produk' => $productData['nama_produk']]);
            if (!$product->exists) {
                $product = Produk::firstOrNew(['nama_produk' => $productData['legacy_nama']]);
            }
            $detail = $productData['detail'] . $productData['foto_credit'];
            $categoryId = Kategori::where('nama_kategori', $productData['kategori'])->value('id');
            if (!$categoryId) {
                throw new RuntimeException('Missing product category: ' . $productData['kategori']);
            }

            if ($product->exists) {
                $changed = false;
                if ($product->nama_produk === $productData['legacy_nama']) {
                    $product->nama_produk = $productData['nama_produk'];
                    $changed = true;
                }
                if ((int) $product->harga <= 0 || (int) $product->harga === $productData['legacy_harga']) {
                    $product->harga = $productData['harga'];
                    $changed = true;
                }
                if ($product->foto === $productData['legacy_foto']) {
                    $product->foto = $productData['foto'];
                    $changed = true;
                }
                if ((string) $product->detail !== $detail) {
                    $product->detail = $detail;
                    $changed = true;
                }
                if ((int) $product->stok !== 10) {
                    $product->stok = 10;
                    $changed = true;
                }
                if ($changed) {
                    $product->save();
                }

                continue;
            }

            $product->fill([
                'kategori_id' => $categoryId,
                'user_id' => $admin->id,
                'status' => 1,
                'nama_produk' => $productData['nama_produk'],
                'detail' => $detail,
                'harga' => $productData['harga'],
                'stok' => 10,
                'berat' => $productData['berat'],
                'foto' => $productData['foto'],
            ])->save();
        }
    }
}
