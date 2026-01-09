<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PenjualanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['penjualan_id'=>1,'user_id'=>3,'pembeli'=>'Andi','penjualan_kode'=>'PNJ001','penjualan_tanggal'=>Carbon::now()->subDays(10)],
            ['penjualan_id'=>2,'user_id'=>3,'pembeli'=>'Budi','penjualan_kode'=>'PNJ002','penjualan_tanggal'=>Carbon::now()->subDays(9)],
            ['penjualan_id'=>3,'user_id'=>3,'pembeli'=>'Citra','penjualan_kode'=>'PNJ003','penjualan_tanggal'=>Carbon::now()->subDays(8)],
            ['penjualan_id'=>4,'user_id'=>3,'pembeli'=>'Dewi','penjualan_kode'=>'PNJ004','penjualan_tanggal'=>Carbon::now()->subDays(7)],
            ['penjualan_id'=>5,'user_id'=>3,'pembeli'=>'Eko','penjualan_kode'=>'PNJ005','penjualan_tanggal'=>Carbon::now()->subDays(6)],
            ['penjualan_id'=>6,'user_id'=>3,'pembeli'=>'Fajar','penjualan_kode'=>'PNJ006','penjualan_tanggal'=>Carbon::now()->subDays(5)],
            ['penjualan_id'=>7,'user_id'=>3,'pembeli'=>'Gina','penjualan_kode'=>'PNJ007','penjualan_tanggal'=>Carbon::now()->subDays(4)],
            ['penjualan_id'=>8,'user_id'=>3,'pembeli'=>'Hadi','penjualan_kode'=>'PNJ008','penjualan_tanggal'=>Carbon::now()->subDays(3)],
            ['penjualan_id'=>9,'user_id'=>3,'pembeli'=>'Indah','penjualan_kode'=>'PNJ009','penjualan_tanggal'=>Carbon::now()->subDays(2)],
            ['penjualan_id'=>10,'user_id'=>3,'pembeli'=>'Joko','penjualan_kode'=>'PNJ010','penjualan_tanggal'=>Carbon::now()->subDay()],
        ];

        DB::table('t_penjualan')->insert($data);
    }
}