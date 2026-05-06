<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name'        => 'Tas Rajut',
                'description' => 'Tas rajut handmade dengan desain unik dan bahan berkualitas.',
                'price'       => 150000.00,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Topi Anyaman',
                'description' => 'Topi anyaman tradisional dengan motif batik modern.',
                'price'       => 85000.00,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Dekorasi Dinding',
                'description' => 'Dekorasi dinding dari bahan daur ulang dengan desain kreatif.',
                'price'       => 120000.00,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Buku Catatan',
                'description' => 'Buku catatan dengan cover kerajinan tangan dan kertas berkualitas.',
                'price'       => 45000.00,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Lampu Hias',
                'description' => 'Lampu hias dari bahan kaca daur ulang dengan desain etnik.',
                'price'       => 200000.00,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Gantungan Kunci',
                'description' => 'Gantungan kunci unik dari bahan kayu dan kain perca.',
                'price'       => 25000.00,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('products')->insertBatch($data);
    }
}