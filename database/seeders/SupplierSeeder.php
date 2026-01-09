<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'supplier_id'    => 1,
                'supplier_kode'  => 'SUP001',
                'supplier_nama'  => 'PT Sumber Makmur',
                'supplier_alamat'=> 'Jl. Raya Industri No. 12, Surabaya',
            ],
            [
                'supplier_id'    => 2,
                'supplier_kode'  => 'SUP002',
                'supplier_nama'  => 'CV Segar Abadi',
                'supplier_alamat'=> 'Jl. Pahlawan No. 45, Malang',
            ],
            [
                'supplier_id'    => 3,
                'supplier_kode'  => 'SUP003',
                'supplier_nama'  => 'UD Elektronik Jaya',
                'supplier_alamat'=> 'Jl. Diponegoro No. 7, Sidoarjo',
            ],
        ];
        DB::table('m_supplier')->insert($data);
    }
}
