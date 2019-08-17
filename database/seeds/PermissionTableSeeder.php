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
        		'name' => 'announcement',
        		'display_name' => 'Announcement',
        		'description' => 'Announcement'
        	],
        	[
                'id' => 3,
        		'name' => 'appointment',
        		'display_name' => 'Appointment',
        		'description' => 'Appointment'
        	],
        	[
                'id' => 4,
        		'name' => 'kwap_application',
        		'display_name' => 'KWAP Applications',
        		'description' => 'KWAP Applications'
        	],
        	[
                'id' => 5,
        		'name' => 'pdpa',
        		'display_name' => 'Personal Data Protection Act',
        		'description' => 'Personal Data Protection Act'
        	],
        ];

        foreach ($permission as $key => $value) {
            Permission::create($value);
        }
    }
}
