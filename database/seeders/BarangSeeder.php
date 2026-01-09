<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Supplier 1 (PT Sumber Makmur)
            ['barang_id'=>1,'kategori_id'=>1,'barang_kode'=>'BRG001','barang_nama'=>'Beras Premium 5kg','harga_beli'=>60000,'harga_jual'=>75000],
            ['barang_id'=>2,'kategori_id'=>2,'barang_kode'=>'BRG002','barang_nama'=>'Air Mineral 1L','harga_beli'=>4000,'harga_jual'=>6000],
            ['barang_id'=>3,'kategori_id'=>3,'barang_kode'=>'BRG003','barang_nama'=>'Lampu LED 10W','harga_beli'=>15000,'harga_jual'=>22000],
            ['barang_id'=>4,'kategori_id'=>4,'barang_kode'=>'BRG004','barang_nama'=>'Kaos Polos','harga_beli'=>35000,'harga_jual'=>50000],
            ['barang_id'=>5,'kategori_id'=>5,'barang_kode'=>'BRG005','barang_nama'=>'Pulpen Gel','harga_beli'=>3000,'harga_jual'=>5000],

            // Supplier 2 (CV Segar Abadi)
            ['barang_id'=>6,'kategori_id'=>1,'barang_kode'=>'BRG006','barang_nama'=>'Mie Instan 1 dus','harga_beli'=>45000,'harga_jual'=>55000],
            ['barang_id'=>7,'kategori_id'=>2,'barang_kode'=>'BRG007','barang_nama'=>'Teh Celup 25pcs','harga_beli'=>8000,'harga_jual'=>11000],
            ['barang_id'=>8,'kategori_id'=>3,'barang_kode'=>'BRG008','barang_nama'=>'Kabel Charger USB','harga_beli'=>12000,'harga_jual'=>18000],
            ['barang_id'=>9,'kategori_id'=>4,'barang_kode'=>'BRG009','barang_nama'=>'Celana Jeans','harga_beli'=>120000,'harga_jual'=>160000],
            ['barang_id'=>10,'kategori_id'=>5,'barang_kode'=>'BRG010','barang_nama'=>'Buku Tulis 40 Lembar','harga_beli'=>4000,'harga_jual'=>7000],

            // Supplier 3 (UD Elektronik Jaya)
            ['barang_id'=>11,'kategori_id'=>1,'barang_kode'=>'BRG011','barang_nama'=>'Gula Pasir 1kg','harga_beli'=>12000,'harga_jual'=>15000],
            ['barang_id'=>12,'kategori_id'=>2,'barang_kode'=>'BRG012','barang_nama'=>'Susu UHT 1L','harga_beli'=>15000,'harga_jual'=>19000],
            ['barang_id'=>13,'kategori_id'=>3,'barang_kode'=>'BRG013','barang_nama'=>'Headset Bluetooth','harga_beli'=>75000,'harga_jual'=>95000],
            ['barang_id'=>14,'kategori_id'=>4,'barang_kode'=>'BRG014','barang_nama'=>'Jaket Hoodie','harga_beli'=>100000,'harga_jual'=>140000],
            ['barang_id'=>15,'kategori_id'=>5,'barang_kode'=>'BRG015','barang_nama'=>'Pensil 2B','harga_beli'=>2000,'harga_jual'=>4000],
        ];

        DB::table('m_barang')->insert($data);
    }
}