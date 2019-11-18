<?php

use Illuminate\Database\Seeder;

class NegeriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \DB::table('negeri')->delete();

        $negeri = [
        	['negeri' => 'Johor', 'id' => 1],
        	['negeri' => 'Kedah', 'id' => 2],
        	['negeri' => 'Kelantan', 'id' => 3],
        	['negeri' => 'Melaka', 'id' => 4],
        	['negeri' => 'Negeri Sembilan', 'id' => 5],
        	['negeri' => 'Pahang', 'id' => 6],
        	['negeri' => 'Pulau Pinang', 'id' => 7],
        	['negeri' => 'Perak', 'id' => 8],
        	['negeri' => 'Perlis', 'id' => 9],
        	['negeri' => 'Sabah', 'id' => 10],
        	['negeri' => 'Serawak', 'id' => 11],
        	['negeri' => 'Selangor', 'id' => 12],
        	['negeri' => 'Terengganu', 'id' => 13],
            ['negeri' => 'Wilayah Persekutuan', 'id' => 14],
        	['negeri' => 'Ibu Pejabat', 'id' => 15]
        ];

        foreach ($negeri as $key => $value) {
        	\DB::table('negeri')->insert($value);
        }
    }
}
