<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {

        $this->call(GredSeeder::class);
        $this->call(JawatanSeeder::class);
        $this->call(KategoriSeeder::class);
        $this->call(PengkalanSeeder::class);
		$this->call(UserTableSeeder::class);
		$this->call(PermissionTableSeeder::class);
		$this->call(RoleTableSeeder::class);
		$this->call(RoleUserTableSeeder::class);
		$this->call(PermissionRoleTableSeeder::class);
    }
}
