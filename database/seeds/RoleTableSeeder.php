<?php

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \DB::table('roles')->delete();

                //create member user
        Role::create([
            'id' => 1,
            'name' => 'superadmin',
            'display_name' => 'Super Admin',
            'supervisor_id' => null,
            'description' => 'Grant all access to cms',
            'created_at' => date('Y-m-d'),
            'updated_at' => date('Y-m-d'),
        ]);
    }
}
