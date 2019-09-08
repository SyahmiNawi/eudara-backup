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
        		'name' => 'user',
                'display_name' => 'Pengguna',
                'description' => 'Pengguna'
        	],
        	[
                'id' => 4,
        		'name' => 'roles',
        		'display_name' => 'Roles & Permission',
        		'description' => 'Roles & Permission'
        	],
        	[
                'id' => 5,
        		'name' => 'create_permohonan',
        		'display_name' => 'Cipta Permohonan',
        		'description' => 'Cipta Permohonan'
        	],
            [
                'id' => 6,
                'name' => 'update_permohonan',
                'display_name' => 'Kemaskini Permohonan',
                'description' => 'Kemaskini Permohonan'
            ],
            [
                'id' => 7,
                'name' => 'papar_permohonan',
                'display_name' => 'Papar Permohonan',
                'description' => 'Papar Permohonan'
            ],
            [
                'id' => 8,
                'name' => 'sah_permohonan',
                'display_name' => 'Pengesahan Permohonan',
                'description' => 'Pengesahan Permohonan'
            ],
            [
                'id' => 9,
                'name' => 'create_penugasan',
                'display_name' => 'Cipta Task Order',
                'description' => 'Cipta Task Order'
            ],
            [
                'id' => 10,
                'name' => 'update_penugasan',
                'display_name' => 'Kemaskini Task Order',
                'description' => 'Kemaskini Task Order'
            ],
            [
                'id' => 11,
                'name' => 'papar_penugasan',
                'display_name' => 'Papar Task Order',
                'description' => 'Papar Task Order'
            ],
            [
                'id' => 12,
                'name' => 'create_brief',
                'display_name' => 'Cipta Mission Brief',
                'description' => 'Cipta Mission Brief'
            ],
            [
                'id' => 13,
                'name' => 'update_brief',
                'display_name' => 'Kemaskini Mission Brief',
                'description' => 'Kemaskini Mission Brief'
            ],
            [
                'id' => 14,
                'name' => 'papar_brief',
                'display_name' => 'Papar Mission Brief',
                'description' => 'Papar Mission Brief'
            ],
            [
                'id' => 15,
                'name' => 'create_operasi',
                'display_name' => 'Cipta Laporan Operasi',
                'description' => 'Cipta Laporan Operasi'
            ],
            [
                'id' => 16,
                'name' => 'update_operasi',
                'display_name' => 'Kemaskini Laporan Operasi',
                'description' => 'Kemaskini Laporan Operasi'
            ],
            [
                'id' => 17,
                'name' => 'papar_operasi',
                'display_name' => 'Papar Laporan Operasi',
                'description' => 'Papar Laporan Operasi'
            ],
        ];

        foreach ($permission as $key => $value) {
            Permission::create($value);
        }
    }
}
