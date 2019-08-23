<?php

use Illuminate\Database\Seeder;

class PenugasanKategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \DB::table('penugasan_kategori')->delete();

        $penugasan_kategori = [
        	['penugasan_kategori' => 'KEBOMBAAN', 'id' => 1, 'kod' => 'A'],
        	['penugasan_kategori' => 'PENYELAMAT', 'id' => 2, 'kod' => 'B'],
        	['penugasan_kategori' => 'KHIDMAT KHAS', 'id' => 3, 'kod' => 'C'],
        	['penugasan_kategori' => 'LATIHAN BERSAMA', 'id' => 4, 'kod' => 'D'],
        ];

        foreach ($penugasan_kategori as $key => $value) {
        	\DB::table('penugasan_kategori')->insert($value);
        }
    }
}
