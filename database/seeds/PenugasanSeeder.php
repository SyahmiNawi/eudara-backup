<?php

use Illuminate\Database\Seeder;

class PenugasanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
    	\DB::table('penugasan')->delete();

    	$penugasan = [
    		[
    			"kategori_id" => 1,
    			"nama_penugasan" => "Pemadaman Kebakaran Hutan",
    			"kod_penugasan" => "A1"
    		],
    		[
    			"kategori_id" => 1,
    			"nama_penugasan" => "Pemadaman Kebakaran Bangunan",
    			"kod_penugasan" => "A2"
    		],
    		[
    			"kategori_id" => 1,
    			"nama_penugasan" => "Pemadaman Kebakaran Vessel/Kapal",
    			"kod_penugasan" => "A3"
    		],
    		[
    			"kategori_id" => 1,
    			"nama_penugasan" => "Pemadaman Kebakaran Pelantar",
    			"kod_penugasan" => "A4"
    		],
    		[
    			"kategori_id" => 2,
    			"nama_penugasan" => "Mencari dan Menyelamat",
    			"kod_penugasan" => "B1"
    		],
    		[
    			"kategori_id" => 2,
    			"nama_penugasan" => "Medical Evacuation",
    			"kod_penugasan" => "B2"
    		],
    		[
    			"kategori_id" => 2,
    			"nama_penugasan" => "Body Evacuation",
    			"kod_penugasan" => "B3"
    		],
    		[
    			"kategori_id" => 2,
    			"nama_penugasan" => "Aerial Evacuation",
    			"kod_penugasan" => "B4"
    		],
    		[
    			"kategori_id" => 3,
    			"nama_penugasan" => "Penerbangan Ihsan",
    			"kod_penugasan" => "C1"
    		],
    		[
    			"kategori_id" => 3,
    			"nama_penugasan" => "Tugas-tugas Khas",
    			"kod_penugasan" => "C2"
    		],
    		[
    			"kategori_id" => 4,
    			"nama_penugasan" => "Payung Terjun",
    			"kod_penugasan" => "D1"
    		],
    		[
    			"kategori_id" => 4,
    			"nama_penugasan" => "Demonstrasi/Pameran Statik",
    			"kod_penugasan" => "D2"
    		],
    		[
    			"kategori_id" => 4,
    			"nama_penugasan" => "Lintas Hormat (Flypast)",
    			"kod_penugasan" => "D3"
    		],
    		[
    			"kategori_id" => 4,
    			"nama_penugasan" => "Latihan Bomba",
    			"kod_penugasan" => "D4"
    		]
    	];

    	foreach ($penugasan as $key => $value) {
    		\DB::table('penugasan')->insert($value);
    	}
    }
}
