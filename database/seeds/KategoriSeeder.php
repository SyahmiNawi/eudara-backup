<?php

use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \DB::table('kategori_pengguna')->delete();

        $kategori = [
        	['nama' => 'ADMIN', 'id' => 1],
        	['nama' => 'AQM', 'id' => 2],
        	['nama' => 'JURUTERA', 'id' => 3],
        	['nama' => 'JURUTERBANG', 'id' => 4],
        	['nama' => 'PASKUB', 'id' => 5],
        	['nama' => 'PEGAWAI MEMERINTAH', 'id' => 6],
        	['nama' => 'PENTADBIRAN', 'id' => 7],
        	['nama' => 'PGOU', 'id' => 8],
        ];

        foreach ($kategori as $key => $value) {
        	\DB::table('kategori_pengguna')->insert($value);
        }
    }
}
