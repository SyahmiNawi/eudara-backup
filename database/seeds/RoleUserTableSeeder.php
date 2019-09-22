<?php

use App\Models\User;
use Illuminate\Database\Seeder;

class RoleUserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
    	\DB::table('role_user')->delete();

        \DB::table('role_user')->insert([
            'user_id' => 1,
            'role_id' => 1,
        ]);
        // $users = User::get();
        // foreach ($users as $key => $user) {
        //     \DB::table('role_user')->insert([
        //         'user_id' => $user->id,
        //         'role_id' => rand(1, 18)
        //     ]);
        // }

    }
}
