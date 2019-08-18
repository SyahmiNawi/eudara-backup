<?php

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \DB::table('permissions')->delete();

        $permission = [
        	[
                'id' => 1,
        		'name' => 'dashboard',
        		'display_name' => 'Dashboard',
        		'description' => 'Dashboard'
        	],
        	[
                'id' => 2,
        		'name' => 'tetapan',
        		'display_name' => 'Tetapan',
        		'description' => 'Tetapan'
        	],
        	[
                'id' => 3,
        		'name' => 'menu',
        		'display_name' => 'Menu 1',
        		'description' => 'Menu 1'
        	],
        	[
                'id' => 4,
        		'name' => 'roles',
        		'display_name' => 'Roles & Permission',
        		'description' => 'Roles & Permission'
        	],
        	[
                'id' => 5,
        		'name' => 'user',
        		'display_name' => 'Pengguna',
        		'description' => 'Pengguna'
        	],
        ];

        foreach ($permission as $key => $value) {
            Permission::create($value);
        }
    }
}
