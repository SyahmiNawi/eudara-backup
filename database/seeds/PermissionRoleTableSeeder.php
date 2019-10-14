<?php

use Illuminate\Database\Seeder;

class PermissionRoleTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \DB::table('permission_role')->delete();

        // $permissionrole = [
        // 	[
        // 		'permission_id' => 1,
        // 		'role_id' => 1,
        // 	],
        // 	[
        // 		'permission_id' => 2,
        // 		'role_id' => 1,
        // 	],
        // 	[
        // 		'permission_id' => 3,
        // 		'role_id' => 1,
        // 	],
        // 	[
        // 		'permission_id' => 4,
        // 		'role_id' => 1,
        // 	],
        // 	[
        // 		'permission_id' => 5,
        // 		'role_id' => 1,
        // 	],
        // ];
        for ($j=1; $j <= 18; $j++) { 
            for ($x = 1; $x <= 32; $x++) {
                \DB::table('permission_role')->insert([
                    'permission_id' => $x,
                    'role_id' => $j,
                ]);
            }
        }
        // foreach ($permissionrole as $key => $value) {
        // 	\DB::table('permission_role')->insert($value);
        // }
    }
}
