<?php

use Illuminate\Database\Seeder;

class JawatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
		\DB::table('jawatan')->delete();

        $jawatan = [
        	['kod' => 'Capt', 'id' => 1],
        	['kod' => 'Lt Kol', 'id' => 2],
        	['kod' => 'PB', 'id' => 3],
        	['kod' => 'PKB I', 'id' => 4],
        	['kod' => 'PKB II', 'id' => 5],
        	['kod' => 'PBT', 'id' => 6],
        	['kod' => 'PgB', 'id' => 7],
        	['kod' => 'PgKB I', 'id' => 8],
        	['kod' => 'PgKB II', 'id' => 9],
        	['kod' => 'PKPgB', 'id' => 10],
        	['kod' => 'PKPgB I', 'id' => 11],
        	['kod' => 'PKPgB II', 'id' => 12],
        	['kod' => 'PN', 'id' => 13],
        	['kod' => 'PPgB', 'id' => 14],
            ['kod' => 'TPgB', 'id' => 15],
        	['kod' => 'PKPjB', 'id' => 16],
        ];

        foreach ($jawatan as $key => $value) {
        	\DB::table('jawatan')->insert($value);
        }
    }
}
