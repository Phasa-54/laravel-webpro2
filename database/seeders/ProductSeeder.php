<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product; // Pastikan Model Product dipanggil

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::insert([
            [
                'kode_barang' => 'STI01',
                'nama_barang' => 'Alhijra Mohammad Phasa Alisyahbana',
                'kategori' => 'Mahasiswa',
                'stok_tersedia' => 1,
                'harga_satuan' => 1,
                'satuan' => 'Orang'
            ],
            [
                'kode_barang' => 'STI202303572',
                'nama_barang' => 'Alhijra Mohammad Phasa Alisyahbana',
                'kategori' => 'Mahasiswa',
                'stok_tersedia' => 1,
                'harga_satuan' => 1,
                'satuan' => 'Orang'
            ],
            [
                'kode_barang' => 'STI02',
                'nama_barang' => 'Alhijra Mohammad Phasa Alisyahbana',
                'kategori' => 'Mahasiswa',
                'stok_tersedia' => 1,
                'harga_satuan' => 1,
                'satuan' => 'Orang'
            ],
            [
                'kode_barang' => 'Barang-1',
                'nama_barang' => 'Action Figur',
                'kategori' => 'Mainan',
                'stok_tersedia' => 150,
                'harga_satuan' => 65000,
                'satuan' => 'pcs'
            ],
            [
                'kode_barang' => 'Barang-2',
                'nama_barang' => 'Bola UCL',
                'kategori' => 'Peralatan Olahraga',
                'stok_tersedia' => 45,
                'harga_satuan' => 185000,
                'satuan' => 'buah'
            ],
            [
                'kode_barang' => 'Barang-3',
                'nama_barang' => 'Baling Baling Pesawat',
                'kategori' => 'Pesawat',
                'stok_tersedia' => 300,
                'harga_satuan' => 25000,
                'satuan' => 'pcs'
            ]
        ]);
    }
}
