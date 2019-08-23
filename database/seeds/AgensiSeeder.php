<?php

use Illuminate\Database\Seeder;

class AgensiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
    	\DB::table('agensi')->delete();

    	$agensi = [
    		[
    			"nama" => "JAKOA",
    			"option" => "Johor,Kedah,Kelantan,Kuala Lumpur,Labuan,Melaka,Negeri Sembilan,Pahang,Perak,Perlis,Pulau Pinang,Putrajaya,Sabah,Sarawak,Selangor,Terengganu"
    		],
    		[
    			"nama" => "KKM",
    			"option" => "Johor,Kedah,Kelantan,Kuala Lumpur,Labuan,Melaka,Negeri Sembilan,Pahang,Perak,Perlis,Pulau Pinang,Putrajaya,Sabah,Sarawak,Selangor,Terengganu,"
    		],
    		[
    			"nama" => "PPO",
    			"option" => "Ibu Pejabat"
    		],
    		[
    			"nama" => "PGO",
    			"option" => "Johor,Kedah,Kelantan,Kuala Lumpur,Labuan,Melaka,Negeri Sembilan,Pahang,Perak,Perlis,Pulau Pinang,Putrajaya,Sabah,Sarawak,Selangor,Terengganu,"
    		],
    		[
    			"nama" => "ATM",
    			"option" => "Johor,Kedah,Kelantan,Kuala Lumpur,Labuan,Melaka,Negeri Sembilan,Pahang,Perak,Perlis,Pulau Pinang,Putrajaya,Sabah,Sarawak,Selangor,Terengganu,"
    		],
    		[
    			"nama" => "PDRM",
    			"option" => "Johor,Kedah,Kelantan,Kuala Lumpur,Labuan,Melaka,Negeri Sembilan,Pahang,Perak,Perlis,Pulau Pinang,Putrajaya,Sabah,Sarawak,Selangor,Terengganu,"
    		],
    		[
    			"nama" => "Maritim",
    			"option" => "Johor,Kedah,Kelantan,Kuala Lumpur,Labuan,Melaka,Negeri Sembilan,Pahang,Perak,Perlis,Pulau Pinang,Putrajaya,Sabah,Sarawak,Selangor,Terengganu,"
    		],
    		[
    			"nama" => "MRCC",
    			"option" => "Johor,Kedah,Kelantan,Kuala Lumpur,Labuan,Melaka,Negeri Sembilan,Pahang,Perak,Perlis,Pulau Pinang,Putrajaya,Sabah,Sarawak,Selangor,Terengganu,"
    		],
    		[
    			"nama" => "MRO AIROD",
    			"option" => "Johor,Kedah,Kelantan,Kuala Lumpur,Labuan,Melaka,Negeri Sembilan,Pahang,Perak,Perlis,Pulau Pinang,Putrajaya,Sabah,Sarawak,Selangor,Terengganu,"
    		],
    		[
    			"nama" => "MRO GALAKSI",
    			"option" => "Johor,Kedah,Kelantan,Kuala Lumpur,Labuan,Melaka,Negeri Sembilan,Pahang,Perak,Perlis,Pulau Pinang,Putrajaya,Sabah,Sarawak,Selangor,Terengganu,"
    		],
    		[
    			"nama" => "RCC",
    			"option" => "Johor,Kedah,Kelantan,Kuala Lumpur,Labuan,Melaka,Negeri Sembilan,Pahang,Perak,Perlis,Pulau Pinang,Putrajaya,Sabah,Sarawak,Selangor,Terengganu,"
    		],
    		[
    			"nama" => "Lain-lain",
    			"option" => ""
    		]
    	];

    	foreach ($agensi as $key => $value) {
    		\DB::table('agensi')->insert($value);
    	}
    }
}
