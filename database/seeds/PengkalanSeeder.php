<?php

use Illuminate\Database\Seeder;

class PengkalanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \DB::table('pengkalan')->delete();

        $pengkalan = [
        	['nama' => 'BERTAM', 'id' => 1],
        	['nama' => 'MIRI', 'id' => 2],
        	['nama' => 'SUBANG', 'id' => 3],
        ];

        foreach ($pengkalan as $key => $value) {
        	\DB::table('pengkalan')->insert($value);
        }
    }
}
