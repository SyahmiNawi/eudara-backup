<?php

use Illuminate\Database\Seeder;

class GredSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \DB::table('gred')->delete();

        $gred = [
        	['kod' => 'KB 19', 'id' => 1],
        	['kod' => 'KB 22', 'id' => 2],
        	['kod' => 'KB 24', 'id' => 3],
        	['kod' => 'KB 26', 'id' => 4],
        	['kod' => 'KB 29', 'id' => 5],
        	['kod' => 'KB 32', 'id' => 6],
        	['kod' => 'KB 38', 'id' => 7],
        	['kod' => 'KB 41', 'id' => 8],
        	['kod' => 'KB 44', 'id' => 9],
        	['kod' => 'KB 48', 'id' => 10],
        	['kod' => 'KB 52', 'id' => 11],
        	['kod' => 'N 19', 'id' => 12],
        	['kod' => 'N 29', 'id' => 13],
        	['kod' => 'W 29', 'id' => 14]
        ];

        foreach ($gred as $key => $value) {
        	\DB::table('gred')->insert($value);
        }

    }
}
