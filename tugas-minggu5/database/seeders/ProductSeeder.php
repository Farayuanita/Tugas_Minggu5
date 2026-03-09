<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    
    public function run(): void
    {
        \App\Models\Product::insert([
            ['name' => 'Tepung Terigu Segitiga Biru 1kg', 'barcode' => 'TPG001', 'price' => 15000, 'buy_price' => 12000, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Mentega Wisman 250g', 'barcode' => 'MTG002', 'price' => 85000, 'buy_price' => 70000, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Gula Pasir Gulaku 1kg', 'barcode' => 'GUL003', 'price' => 18000, 'buy_price' => 15000, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Coklat Bubuk Van Houten 180g', 'barcode' => 'CKL004', 'price' => 45000, 'buy_price' => 38000, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Ragi Instan Fermipan 11g', 'barcode' => 'RGI005', 'price' => 5000, 'buy_price' => 3500, 'created_at' => now(), 'updated_at' => now()],
        ]);
        
        \App\Models\Outlet::insert([
            ['code' => 'OUT001', 'name' => 'Gudang Pusat Surabaya', 'location' => 'Jl. Mawar No. 10', 'phone' => '031-111222', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'OUT002', 'name' => 'Toko Cabang Sidoarjo', 'location' => 'Jl. Melati No. 55', 'phone' => '031-333444', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
