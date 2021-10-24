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
        // \DB::table('roles')->delete();

        // //create member user
        // Role::create([
        //     'id' => 1,
        //     'name' => 'superadmin',
        //     'display_name' => 'Super Admin',
        //     'supervisor_id' => null,
        //     'description' => 'Grant all access to cms',
        //     'created_at' => date('Y-m-d'),
        //     'updated_at' => date('Y-m-d'),
        // ]);

        // Role::create([
        //     'id' => 2,
        //     'name' => 'pgou',
        //     'display_name' => 'PGOU',
        //     'supervisor_id' => null,
        //     'description' => 'PGOU',
        //     'created_at' => date('Y-m-d'),
        //     'updated_at' => date('Y-m-d'),
        // ]);

        // Role::create([
        //     'id' => 3,
        //     'name' => 'ketua_pgou',
        //     'display_name' => 'Ketua PGOU',
        //     'supervisor_id' => null,
        //     'description' => 'Ketua PGOU',
        //     'created_at' => date('Y-m-d'),
        //     'updated_at' => date('Y-m-d'),
        // ]);

        // Role::create([
        //     'id' => 4,
        //     'name' => 'admin',
        //     'display_name' => 'IT / Admin',
        //     'supervisor_id' => null,
        //     'description' => 'IT / Admin',
        //     'created_at' => date('Y-m-d'),
        //     'updated_at' => date('Y-m-d'),
        // ]);

        // Role::create([
        //     'id' => 5,
        //     'name' => 'pgo',
        //     'display_name' => 'PGO',
        //     'supervisor_id' => null,
        //     'description' => 'PGO',
        //     'created_at' => date('Y-m-d'),
        //     'updated_at' => date('Y-m-d'),
        // ]);

        // Role::create([
        //     'id' => 6,
        //     'name' => 'ppo',
        //     'display_name' => 'PPO',
        //     'supervisor_id' => null,
        //     'description' => 'PPO',
        //     'created_at' => date('Y-m-d'),
        //     'updated_at' => date('Y-m-d'),
        // ]);

        // Role::create([
        //     'id' => 7,
        //     'name' => 'ppon',
        //     'display_name' => 'PPON',
        //     'supervisor_id' => null,
        //     'description' => 'PPON',
        //     'created_at' => date('Y-m-d'),
        //     'updated_at' => date('Y-m-d'),
        // ]);

        // Role::create([
        //     'id' => 8,
        //     'name' => 'timbalan',
        //     'display_name' => 'Timbalan Pengarah Bomba Negeri',
        //     'supervisor_id' => null,
        //     'description' => 'Timbalan Pengarah Bomba Negeri',
        //     'created_at' => date('Y-m-d'),
        //     'updated_at' => date('Y-m-d'),
        // ]);

        // Role::create([
        //     'id' => 9,
        //     'name' => 'pengarah',
        //     'display_name' => 'Pengarah Bomba Negeri',
        //     'supervisor_id' => null,
        //     'description' => 'Pengarah Bomba Negeri',
        //     'created_at' => date('Y-m-d'),
        //     'updated_at' => date('Y-m-d'),
        // ]);

        // Role::create([
        //     'id' => 10,
        //     'name' => 'ketua_ppo',
        //     'display_name' => 'Ketua PPO',
        //     'supervisor_id' => null,
        //     'description' => 'Ketua PPO',
        //     'created_at' => date('Y-m-d'),
        //     'updated_at' => date('Y-m-d'),
        // ]);

        // Role::create([
        //     'id' => 11,
        //     'name' => 'pegawai_ppo',
        //     'display_name' => 'Pegawai Kanan PPO',
        //     'supervisor_id' => null,
        //     'description' => 'Pegawai Kanan PPO',
        //     'created_at' => date('Y-m-d'),
        //     'updated_at' => date('Y-m-d'),
        // ]);

        // Role::create([
        //     'id' => 12,
        //     'name' => 'pujbpm',
        //     'display_name' => 'Pegawai Memerintah PUJBPM',
        //     'supervisor_id' => null,
        //     'description' => 'Pegawai Memerintah PUJBPM',
        //     'created_at' => date('Y-m-d'),
        //     'updated_at' => date('Y-m-d'),
        // ]);

        // Role::create([
        //     'id' => 13,
        //     'name' => 'ketua_cawangan',
        //     'display_name' => 'Ketua Cawangan Operasi Udara',
        //     'supervisor_id' => null,
        //     'description' => 'Ketua Cawangan Operasi Udara',
        //     'created_at' => date('Y-m-d'),
        //     'updated_at' => date('Y-m-d'),
        // ]);

        // Role::create([
        //     'id' => 14,
        //     'name' => 'pbu',
        //     'display_name' => 'PBU',
        //     'supervisor_id' => null,
        //     'description' => 'PBU',
        //     'created_at' => date('Y-m-d'),
        //     'updated_at' => date('Y-m-d'),
        // ]);

        // Role::create([
        //     'id' => 15,
        //     'name' => 'tkp',
        //     'display_name' => 'TKP (O)',
        //     'supervisor_id' => null,
        //     'description' => 'TKP (O)',
        //     'created_at' => date('Y-m-d'),
        //     'updated_at' => date('Y-m-d'),
        // ]);

        // Role::create([
        //     'id' => 16,
        //     'name' => 'pilot',
        //     'display_name' => 'Pilot',
        //     'supervisor_id' => null,
        //     'description' => 'Pilot',
        //     'created_at' => date('Y-m-d'),
        //     'updated_at' => date('Y-m-d'),
        // ]);

        // Role::create([
        //     'id' => 17,
        //     'name' => 'aqm',
        //     'display_name' => 'AQM',
        //     'supervisor_id' => null,
        //     'description' => 'AQM',
        //     'created_at' => date('Y-m-d'),
        //     'updated_at' => date('Y-m-d'),
        // ]);

        // Role::create([
        //     'id' => 18,
        //     'name' => 'paskub',
        //     'display_name' => 'PASKUB',
        //     'supervisor_id' => null,
        //     'description' => 'PASKUB',
        //     'created_at' => date('Y-m-d'),
        //     'updated_at' => date('Y-m-d'),
        // ]);

        //  Role::create([
        //     'id' => 19,
        //     'name' => 'penyelia_paskub',
        //     'display_name' => 'Penyelia PASKUB',
        //     'supervisor_id' => null,
        //     'description' => 'Penyelia PASKUB',
        //     'created_at' => date('Y-m-d'),
        //     'updated_at' => date('Y-m-d'),
        // ]);

        Role::create([
            'id' => 20,
            'name' => 'bahagian_udara',
            'display_name' => 'Bahagian Udara',
            'supervisor_id' => null,
            'description' => 'Bahagian Udara',
            'created_at' => date('Y-m-d'),
            'updated_at' => date('Y-m-d'),
        ]);
    }
}
