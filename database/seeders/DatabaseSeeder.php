<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Produk;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'azkasr836@gmail.com'],
            [
                'name'     => 'Azka Store',
                'username' => 'admin',
                'password' => Hash::make('admin123'),
            ]
        );

        // Hapus baris lama dengan format id_produk nama file jika masih ada
        Produk::whereIn('id_produk', [
            'Laptop Gaming Ryzen 7.jpg',
            'Keyboard RGB.jpg',
        ])->delete();

        $produks = [
            [
                'id_produk'   => 'PRD-001',
                'gambar'      => 'images/laptop-ryzen7.jpg',
                'nama_produk' => 'Laptop Gaming Ryzen 7',
                'kategori'    => 'Elektronik',
                'harga'       => 12500000,
                'stok'        => 10,
                'deskripsi'   => 'Laptop performa tinggi untuk kuliah, pemrograman, dan desain grafis.',
            ],
            [
                'id_produk'   => 'PRD-002',
                'gambar'      => 'images/Mechanical Keyboard RGB.jpg',
                'nama_produk' => 'Mechanical Keyboard RGB',
                'kategori'    => 'Aksesoris',
                'harga'       => 450000,
                'stok'        => 25,
                'deskripsi'   => 'Keyboard mekanikal dengan lampu latar RGB dan switch responsif.',
            ],
            [
                'id_produk'   => 'PRD-003',
                'gambar'      => 'images/Wireless Gaming Mouse.jpg',
                'nama_produk' => 'Wireless Gaming Mouse',
                'kategori'    => 'Aksesoris',
                'harga'       => 275000,
                'stok'        => 30,
                'deskripsi'   => 'Mouse nirkabel ringan dengan sensor presisi tinggi untuk kerja dan game.',
            ],
            [
                'id_produk'   => 'PRD-004',
                'gambar'      => 'images/Monitor IPS 24 Inch FHD.jpg',
                'nama_produk' => 'Monitor IPS 24 Inch FHD',
                'kategori'    => 'Elektronik',
                'harga'       => 1850000,
                'stok'        => 8,
                'deskripsi'   => 'Monitor 24 inci panel IPS tajam dan nyaman untuk multitasking.',
            ],
            [
                'id_produk'   => 'PRD-005',
                'gambar'      => 'images/Headset Wireless Studio.jpg',
                'nama_produk' => 'Headset Wireless Studio',
                'kategori'    => 'Audio',
                'harga'       => 520000,
                'stok'        => 18,
                'deskripsi'   => 'Headset dengan suara jernih, bantalan empuk, dan mikrofon peredam bising.',
            ],
            [
                'id_produk'   => 'PRD-006',
                'gambar'      => 'images/SSD NVMe 1TB Gen4.jpg',
                'nama_produk' => 'SSD NVMe 1TB Gen4',
                'kategori'    => 'Penyimpanan',
                'harga'       => 1150000,
                'stok'        => 15,
                'deskripsi'   => 'Penyimpanan SSD NVMe berkecepatan tinggi untuk boot dan transfer data cepat.',
            ],
            [
                'id_produk'   => 'PRD-007',
                'gambar'      => 'images/USB-C Hub 7-in-1 (1).jpg',
                'nama_produk' => 'USB-C Hub 7-in-1',
                'kategori'    => 'Aksesoris',
                'harga'       => 230000,
                'stok'        => 22,
                'deskripsi'   => 'Hub multi-port USB-C dengan HDMI, USB 3.0, dan pembaca kartu SD.',
            ],
            [
                'id_produk'   => 'PRD-008',
                'gambar'      => 'images/Webcam Full HD 1080p.jpg',
                'nama_produk' => 'Webcam Full HD 1080p',
                'kategori'    => 'Elektronik',
                'harga'       => 340000,
                'stok'        => 14,
                'deskripsi'   => 'Kamera web 1080p dengan autofokus untuk rapat daring dan kelas online.',
            ],
            [
                'id_produk'   => 'PRD-009',
                'gambar'      => 'images/Laptop Stand Aluminium.jpg',
                'nama_produk' => 'Laptop Stand Aluminium',
                'kategori'    => 'Aksesoris',
                'harga'       => 165000,
                'stok'        => 28,
                'deskripsi'   => 'Dudukan laptop aluminium ergonomis untuk sirkulasi udara lebih baik.',
            ],
            [
                'id_produk'   => 'PRD-010',
                'gambar'      => 'images/Power Bank Fast Charge 20000mAh.jpg',
                'nama_produk' => 'Power Bank Fast Charge 20000mAh',
                'kategori'    => 'Elektronik',
                'harga'       => 495000,
                'stok'        => 16,
                'deskripsi'   => 'Power bank kapasitas besar dengan pengisian cepat untuk ponsel dan perangkat portabel.',
            ],
        ];

        $kodeValid = array_column($produks, 'id_produk');
        Produk::whereNotIn('id_produk', $kodeValid)->delete();

        foreach ($produks as $produk) {
            Produk::updateOrCreate(
                ['id_produk' => $produk['id_produk']],
                [
                    'gambar'      => $produk['gambar'],
                    'nama_produk' => $produk['nama_produk'],
                    'kategori'    => $produk['kategori'],
                    'harga'       => $produk['harga'],
                    'stok'        => $produk['stok'],
                    'deskripsi'   => $produk['deskripsi'],
                ]
            );
        }
    }
}