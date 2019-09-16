<?php

use Illuminate\Database\Seeder;

class PSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \DB::table('users')->delete();

        $pengguna = [
            [
                'id' => 1,
                "jawatan_id" => 1,
                'nama' => 'Ahmad Admin',
                "no_kp" => 900000109000,
                'email' => 'eudara_admin@sharklasers.com',
                'password' => bcrypt('password'),
                'created_at' => date('Y-m-d'),
                'updated_at' => date('Y-m-d'),
                "kategori_id" => 6,
                "gred_id" => 11,
                "pengkalan_id" => 1,
            ],
            [
                'id' => 2,
                "jawatan_id" => 1,
                'nama' => 'Ali',
                "no_kp" => 900000109001,
                'email' => 'eudara_pgou@sharklasers.com',
                'password' => bcrypt('password'),
                'created_at' => date('Y-m-d'),
                'updated_at' => date('Y-m-d'),
                "kategori_id" => 6,
                "gred_id" => 11,
                "pengkalan_id" => 1,
            ],
            [
                'id' => 3,
                "jawatan_id" => 1,
                'nama' => 'Ajep',
                "no_kp" => 900000109002,
                'email' => 'eudara_pgo@sharklasers.com',
                'password' => bcrypt('password'),
                'created_at' => date('Y-m-d'),
                'updated_at' => date('Y-m-d'),
                "kategori_id" => 6,
                "gred_id" => 11,
                "pengkalan_id" => 1,
            ],
            [
                'id' => 4,
                "jawatan_id" => 2,
                'nama' => 'Amat',
                "no_kp" => 900000109003,
                'email' => 'eudara_pengarah@sharklasers.com',
                'password' => bcrypt('password'),
                'created_at' => date('Y-m-d'),
                'updated_at' => date('Y-m-d'),
                "kategori_id" => 6,
                "gred_id" => 11,
                "pengkalan_id" => 1,
            ],
            [
                'id' => 5,
                "jawatan_id" => 3,
                'nama' => 'Abu',
                "no_kp" => 900000109004,
                'email' => 'eudara_timbalan@sharklasers.com',
                'password' => bcrypt('password'),
                'created_at' => date('Y-m-d'),
                'updated_at' => date('Y-m-d'),
                "kategori_id" => 6,
                "gred_id" => 11,
                "pengkalan_id" => 1,
            ],
            [
                'id' => 6,
                "jawatan_id" => 4,
                'nama' => 'Amin',
                "no_kp" => 900000109005,
                'email' => 'eudara_ppon@sharklasers.com',
                'password' => bcrypt('password'),
                'created_at' => date('Y-m-d'),
                'updated_at' => date('Y-m-d'),
                "kategori_id" => 6,
                "gred_id" => 11,
                "pengkalan_id" => 1,
            ],
            [
                'id' => 7,
                "jawatan_id" => 4,
                'nama' => 'Amin',
                "no_kp" => 900000109006,
                'email' => 'eudara_ketuappo@sharklasers.com',
                'password' => bcrypt('password'),
                'created_at' => date('Y-m-d'),
                'updated_at' => date('Y-m-d'),
                "kategori_id" => 6,
                "gred_id" => 11,
                "pengkalan_id" => 1,
            ],
            [
                'id' => 8,
                "jawatan_id" => 4,
                'nama' => 'Alep',
                "no_kp" => 900000109007,
                'email' => 'eudara_pegawaippo@sharklasers.com',
                'password' => bcrypt('password'),
                'created_at' => date('Y-m-d'),
                'updated_at' => date('Y-m-d'),
                "kategori_id" => 6,
                "gred_id" => 11,
                "pengkalan_id" => 1,
            ],
            [
                'id' => 9,
                "jawatan_id" => 4,
                'nama' => 'Along',
                "no_kp" => 900000109008,
                'email' => 'eudara_pujbpm@sharklasers.com',
                'password' => bcrypt('password'),
                'created_at' => date('Y-m-d'),
                'updated_at' => date('Y-m-d'),
                "kategori_id" => 6,
                "gred_id" => 11,
                "pengkalan_id" => 1,
            ],
            [
                'id' => 10,
                "jawatan_id" => 4,
                'nama' => 'Alang',
                "no_kp" => 900000109009,
                'email' => 'eudara_ketuacaw@sharklasers.com',
                'password' => bcrypt('password'),
                'created_at' => date('Y-m-d'),
                'updated_at' => date('Y-m-d'),
                "kategori_id" => 6,
                "gred_id" => 11,
                "pengkalan_id" => 1,
            ],
            [
                'id' => 11,
                "jawatan_id" => 4,
                'nama' => 'Acik',
                "no_kp" => 900000109010,
                'email' => 'eudara_ketuapgou@sharklasers.com',
                'password' => bcrypt('password'),
                'created_at' => date('Y-m-d'),
                'updated_at' => date('Y-m-d'),
                "kategori_id" => 6,
                "gred_id" => 11,
                "pengkalan_id" => 1,
            ],
        ];

        foreach ($pengguna as $key => $value) {
            \DB::table('users')->insert($value);
        }
    }
}
