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
        // \DB::table('permissions')->delete();

        $permission = [
        	// [
         //        'id' => 1,
        	// 	'name' => 'dashboard',
        	// 	'display_name' => 'Dashboard',
        	// 	'description' => 'Dashboard'
        	// ],
        	// [
         //        'id' => 2,
        	// 	'name' => 'tetapan',
        	// 	'display_name' => 'Tetapan',
        	// 	'description' => 'Tetapan'
        	// ],
        	// [
         //        'id' => 3,
        	// 	'name' => 'user',
         //        'display_name' => 'Pengguna',
         //        'description' => 'Pengguna'
        	// ],
        	// [
         //        'id' => 4,
        	// 	'name' => 'roles',
        	// 	'display_name' => 'Roles & Permission',
        	// 	'description' => 'Roles & Permission'
        	// ],
        	// [
         //        'id' => 5,
        	// 	'name' => 'create_permohonan',
        	// 	'display_name' => 'Permohonan - Cipta',
        	// 	'description' => 'Permohonan - Cipta'
        	// ],
         //    [
         //        'id' => 6,
         //        'name' => 'update_permohonan',
         //        'display_name' => 'Permohonan - Kemaskini',
         //        'description' => 'Permohonan - Kemaskini'
         //    ],
         //    [
         //        'id' => 7,
         //        'name' => 'papar_permohonan',
         //        'display_name' => 'Permohonan - Papar',
         //        'description' => 'Permohonan - Papar'
         //    ],
         //    [
         //        'id' => 8,
         //        'name' => 'sokong_permohonan',
         //        'display_name' => 'Permohonan - Sokong',
         //        'description' => 'Permohonan - Sokong'
         //    ],
         //    [
         //        'id' => 9,
         //        'name' => 'peraku_permohonan',
         //        'display_name' => 'Permohonan - Peraku',
         //        'description' => 'Permohonan - Peraku'
         //    ],
         //    [
         //        'id' => 10,
         //        'name' => 'lulus_permohonan',
         //        'display_name' => 'Permohonan - Lulus',
         //        'description' => 'Permohonan - Lulus'
         //    ],
         //    [
         //        'id' => 11,
         //        'name' => 'batal_permohonan',
         //        'display_name' => 'Permohonan - Batal',
         //        'description' => 'Permohonan - Batal'
         //    ],
         //    [
         //        'id' => 12,
         //        'name' => 'create_penugasan',
         //        'display_name' => 'Task Order - Cipta',
         //        'description' => 'Task Order - Cipta'
         //    ],
         //    [
         //        'id' => 13,
         //        'name' => 'update_penugasan',
         //        'display_name' => 'Task Order - Kemaskini',
         //        'description' => 'Task Order - Kemaskini'
         //    ],
         //    [
         //        'id' => 14,
         //        'name' => 'papar_penugasan',
         //        'display_name' => 'Task Order - Papar',
         //        'description' => 'Task Order - Papar'
         //    ],
         //    [
         //        'id' => 15,
         //        'name' => 'create_brief',
         //        'display_name' => 'Mission Brief - Cipta',
         //        'description' => 'Mission Brief - Cipta'
         //    ],
         //    [
         //        'id' => 16,
         //        'name' => 'update_brief',
         //        'display_name' => 'Mission Brief - Kemaskini',
         //        'description' => 'Mission Brief - Kemaskini'
         //    ],
         //    [
         //        'id' => 17,
         //        'name' => 'papar_brief',
         //        'display_name' => 'Mission Brief - Papar',
         //        'description' => 'Mission Brief - Papar'
         //    ],
         //    [
         //        'id' => 18,
         //        'name' => 'create_laporan_udara',
         //        'display_name' => 'Laporan Udara - Cipta',
         //        'description' => 'Laporan Udara - Cipta'
         //    ],
         //    [
         //        'id' => 19,
         //        'name' => 'update_laporan_udara',
         //        'display_name' => 'Laporan Udara - Kemaskini',
         //        'description' => 'Laporan Udara - Kemaskini'
         //    ],
         //    [
         //        'id' => 20,
         //        'name' => 'papar_laporan_udara',
         //        'display_name' => 'Laporan Udara - Papar',
         //        'description' => 'Laporan Udara - Papar'
         //    ],
         //    [
         //        'id' => 21,
         //        'name' => 'lulus_penugasan',
         //        'display_name' => 'Task Order - Lulus',
         //        'description' => 'Task Order - Lulus'
         //    ],
         //    [
         //        'id' => 22,
         //        'name' => 'create_laporan_darat',
         //        'display_name' => 'Laporan Darat - Cipta',
         //        'description' => 'Laporan Darat - Cipta'
         //    ],
         //    [
         //        'id' => 23,
         //        'name' => 'update_laporan_darat',
         //        'display_name' => 'Laporan Darat - Kemaskini',
         //        'description' => 'Laporan Darat - Kemaskini'
         //    ],
         //    [
         //        'id' => 24,
         //        'name' => 'papar_laporan_darat',
         //        'display_name' => 'Laporan Darat - Papar',
         //        'description' => 'Laporan Darat - Papar'
         //    ],
         //    [
         //        'id' => 25,
         //        'name' => 'create_passenger',
         //        'display_name' => 'Passenger Manifest - Padam',
         //        'description' => 'Passenger Manifest - Padam'
         //    ],
         //    [
         //        'id' => 26,
         //        'name' => 'update_passenger',
         //        'display_name' => 'Passenger Manifest - Kemaskini',
         //        'description' => 'Passenger Manifest - Kemaskini'
         //    ],
         //    [
         //        'id' => 27,
         //        'name' => 'papar_passenger',
         //        'display_name' => 'Passenger Manifest - Papar',
         //        'description' => 'Passenger Manifest - Papar'
         //    ],
         //    [
         //        'id' => 28,
         //        'name' => 'maklumbalas',
         //        'display_name' => 'Maklumbalas',
         //        'description' => 'Maklumbalas'
         //    ],
         //    [
         //        'id' => 29,
         //        'name' => 'laporan_flying',
         //        'display_name' => 'Laporan Flying',
         //        'description' => 'Laporan Flying'
         //    ],
         //    [
         //        'id' => 30,
         //        'name' => 'laporan_jana',
         //        'display_name' => 'Laporan Jana',
         //        'description' => 'Laporan Jana'
         //    ],
         //    [
         //        'id' => 31,
         //        'name' => 'laporan_statistik',
         //        'display_name' => 'Laporan Statistik',
         //        'description' => 'Laporan Statistik'
         //    ],
         //    [
         //        'id' => 32,
         //        'name' => 'padam_passenger',
         //        'display_name' => 'Passenger Manifest - Padam',
         //        'description' => 'Passenger Manifest - Padam'
         //    ],
            // [
            //     'id' => 33,
            //     'name' => 'selesai_permohonan',
            //     'display_name' => 'Permohonan - Selesai',
            //     'description' => 'Permohonan - Selesai'
            // ],
            // [
            //     'id' => 34,
            //     'name' => 'crew_brief',
            //     'display_name' => 'Mission Brief - Crew',
            //     'description' => 'Mission Brief - Crew'
            // ]
            [
                'id' => 35,
                'name' => 'laporan_sortie',
                'display_name' => 'Laporan Sortie',
                'description' => 'Laporan Sortie'
            ],
        ];

        foreach ($permission as $key => $value) {
            Permission::create($value);
        }
    }
}
