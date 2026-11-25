<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class TrendingGameCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', '1')->first();
        if (!$admin) {
            $this->command->error('Admin user is required before seeding the new game catalog.');
            return;
        }

        foreach (['Action Adventure', 'Survival Horror', 'Nintendo Switch 2'] as $categoryName) {
            Kategori::firstOrCreate(['nama_kategori' => $categoryName]);
        }

        $categoryIds = Kategori::pluck('id', 'nama_kategori');
        $imageDirectory = public_path('storage/img-produk');
        if (!is_dir($imageDirectory) && !mkdir($imageDirectory, 0755, true) && !is_dir($imageDirectory)) {
            throw new RuntimeException('Unable to create the product image directory: ' . $imageDirectory);
        }

        $games = [
            [
                'nama_produk' => 'Rockstar Games Grand Theft Auto VI PS5 Code-in-Box Region 3',
                'kategori' => 'Action Adventure',
                'harga' => 1390000,
                'foto' => 'grand-theft-auto-vi-cover.jpg',
                'image_source' => 'image/gta iv',
                'berat' => 100,
                'detail' => '<p>Grand Theft Auto VI untuk PlayStation 5, format code-in-box Region 3 (kode digital di dalam kemasan, bukan disc). Status rilis PS5 dapat diperiksa melalui <a href="https://www.playstation.com/en-us/games/grand-theft-auto-vi/" rel="noopener noreferrer">halaman resmi PlayStation</a>.</p>',
            ],
            [
                'nama_produk' => 'Rockstar Games Grand Theft Auto VI Xbox Series X|S Download Code',
                'kategori' => 'Action Adventure',
                'harga' => 1679000,
                'foto' => 'grand-theft-auto-vi-cover.jpg',
                'image_source' => 'image/gta iv',
                'berat' => 0,
                'detail' => '<p>Grand Theft Auto VI untuk Xbox Series X|S, format download code digital (bukan disc). Informasi platform tersedia di <a href="https://www.rockstargames.com/VI" rel="noopener noreferrer">situs resmi Rockstar Games</a>.</p>',
            ],
            [
                'nama_produk' => 'Capcom Resident Evil Requiem PS5',
                'kategori' => 'Survival Horror',
                'harga' => 940000,
                'foto' => 'resident-evil-requiem-cover.jpg',
                'image_source' => 'image/resident evil requim',
                'berat' => 100,
                'detail' => '<p>Resident Evil Requiem untuk PlayStation 5 dari Capcom, dirilis 27 Februari 2026. Detail platform dan tanggal rilis tercantum di <a href="https://www.playstation.com/en-us/games/resident-evil-requiem/" rel="noopener noreferrer">halaman resmi PlayStation</a>.</p>',
            ],
            [
                'nama_produk' => 'Nintendo The Legend of Zelda: Ocarina of Time Nintendo Switch 2',
                'legacy_name' => 'The Legend of Zelda: Ocarina of Time (Teaser, Belum Terkonfirmasi)',
                'kategori' => 'Nintendo Switch 2',
                'harga' => 1735000,
                'foto' => 'zelda-ocarina-of-time-switch-2.png',
                'image_source' => 'image/zelda.png',
                'berat' => 0,
                'detail' => '<p>Versi remake resmi The Legend of Zelda: Ocarina of Time untuk Nintendo Switch 2, dibangun ulang dengan visual dan fitur baru. Nintendo mengumumkan game ini melalui <a href="https://www.nintendo.com/us/nintendo-direct/9-8-2026/" rel="noopener noreferrer">Nintendo Direct 8 September 2026</a> dan mencantumkan tanggal rilis 5 November 2026. Informasi produk tersedia di <a href="https://www.nintendo.com/us/store/products/the-legend-of-zelda-ocarina-of-time-switch-2/" rel="noopener noreferrer">Nintendo Store</a>.</p>',
            ],
        ];

        foreach ($games as $game) {
            $source = public_path($game['image_source']);
            if (!is_file($source)) {
                throw new RuntimeException('Game catalog image is missing: ' . $source);
            }

            foreach ([
                $game['foto'],
                'thumb_lg_' . $game['foto'],
                'thumb_md_' . $game['foto'],
                'thumb_sm_' . $game['foto'],
            ] as $fileName) {
                if (!copy($source, $imageDirectory . '/' . $fileName)) {
                    throw new RuntimeException('Unable to copy game catalog image: ' . $fileName);
                }
            }

            $legacyProduct = isset($game['legacy_name'])
                ? Produk::where('nama_produk', $game['legacy_name'])->first()
                : null;
            $product = Produk::where('nama_produk', $game['nama_produk'])->first();
            if (!$product && $legacyProduct) {
                $legacyProduct->update(['nama_produk' => $game['nama_produk']]);
                $product = $legacyProduct;
            }

            if (!$product) {
                $product = Produk::create([
                    'nama_produk' => $game['nama_produk'],
                    'kategori_id' => $categoryIds[$game['kategori']],
                    'user_id' => $admin->id,
                    'status' => 1,
                    'detail' => $game['detail'],
                    'harga' => $game['harga'],
                    'stok' => 10,
                    'berat' => $game['berat'],
                    'foto' => $game['foto'],
                ]);
            } else {
                $updates = [
                    'kategori_id' => $categoryIds[$game['kategori']],
                    'detail' => $game['detail'],
                    'stok' => 10,
                    'foto' => $game['foto'],
                ];
                if ($product->harga <= 0 && $game['harga'] > 0) {
                    $updates['harga'] = $game['harga'];
                }
                $product->update($updates);
            }

        }
    }
}
