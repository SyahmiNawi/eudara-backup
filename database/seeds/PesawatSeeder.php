<?php

use Illuminate\Database\Seeder;

class PesawatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
    	\DB::table('pesawat')->delete();

    	$pesawat = [
    		[
    			"nama_pesawat" => "Mi-17-IV (01)",
    			"isy_panggilan" => "BOMBA 01"
    		],
    		[
    			"nama_pesawat" => "Mi-17-IV (02)",
    			"isy_panggilan" => "BOMBA 02"
    		],
    		[
    			"nama_pesawat" => "A109E (B0B)",
    			"isy_panggilan" => "BOMBA 03"
    		],
    		[
    			"nama_pesawat" => "Mi-171 (03)",
    			"isy_panggilan" => "BOMBA 04"
    		],
    		[
    			"nama_pesawat" => "Mi-171 (04)",
    			"isy_panggilan" => "BOMBA 05"
    		],
    		[
    			"nama_pesawat" => "AW139 (BOC)",
    			"isy_panggilan" => "BOMBA 06"
    		],
    		[
    			"nama_pesawat" => "AW139 (BOD)",
    			"isy_panggilan" => "BOMBA 07"
    		],
    		[
    			"nama_pesawat" => "AW139 (BOE)",
    			"isy_panggilan" => "BOMBA 08"
    		],
    		[
    			"nama_pesawat" => "AW139 (BOF)",
    			"isy_panggilan" => "BOMBA 09"
    		]
    	];

    	foreach ($pesawat as $key => $value) {
    		\DB::table('pesawat')->insert($value);
    	}
    }
}
