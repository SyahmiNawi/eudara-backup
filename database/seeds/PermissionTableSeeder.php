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
        	[
                'id' => 1,
        		'name' => 'dashboard',
        		'display_name' => 'Dashboard',
        		'description' => 'Dashboard',
        		'category' => 'Dashboard',
        		'subcategory' => 'crud'
        	],
        	[
                'id' => 2,
        		'name' => 'tetapan',
        		'display_name' => 'Tetapan',
        		'description' => 'Tetapan',
        		'category' => 'Tetapan',
        		'subcategory' => 'crud'
        	],
        	[
                'id' => 3,
        		'name' => 'user',
                'display_name' => 'Pengguna',
                'description' => 'Pengguna',
        		'category' => 'Pengguna',
        		'subcategory' => 'crud'
        	],
        	[
                'id' => 4,
        		'name' => 'roles',
        		'display_name' => 'Roles & Permission',
        		'description' => 'Roles & Permission',
        		'category' => 'Roles & Permission',
        		'subcategory' => 'crud'
        	],
        	[
                'id' => 5,
        		'name' => 'create_permohonan',
        		'display_name' => 'Permohonan - Cipta',
        		'description' => 'Permohonan - Cipta',
        		'category' => 'Permohonan',
        		'subcategory' => 'create'
        	],
            [
                'id' => 6,
                'name' => 'update_permohonan',
                'display_name' => 'Permohonan - Kemaskini',
                'description' => 'Permohonan - Kemaskini',
        		'category' => 'Permohonan',
        		'subcategory' => 'update'
            ],
            [
                'id' => 7,
                'name' => 'papar_permohonan',
                'display_name' => 'Permohonan - Papar',
                'description' => 'Permohonan - Papar',
        		'category' => 'Permohonan',
        		'subcategory' => 'show'
            ],
            [
                'id' => 8,
                'name' => 'sokong_permohonan',
                'display_name' => 'Permohonan - Sokong',
                'description' => 'Permohonan - Sokong',
        		'category' => 'Permohonan',
        		'subcategory' => 'sokong'
            ],
            [
                'id' => 9,
                'name' => 'peraku_permohonan',
                'display_name' => 'Permohonan - Peraku',
                'description' => 'Permohonan - Peraku',
        		'category' => 'Permohonan',
        		'subcategory' => 'peraku'
            ],
            [
                'id' => 10,
                'name' => 'lulus_permohonan',
                'display_name' => 'Permohonan - Lulus',
                'description' => 'Permohonan - Lulus',
        		'category' => 'Permohonan',
        		'subcategory' => 'lulus'
            ],
            [
                'id' => 11,
                'name' => 'batal_permohonan',
                'display_name' => 'Permohonan - Batal',
                'description' => 'Permohonan - Batal',
        		'category' => 'Permohonan',
        		'subcategory' => 'batal'
            ],
            [
                'id' => 12,
                'name' => 'create_penugasan',
                'display_name' => 'Task Order - Cipta',
                'description' => 'Task Order - Cipta',
        		'category' => 'Task Order',
        		'subcategory' => 'create'
            ],
            [
                'id' => 13,
                'name' => 'update_penugasan',
                'display_name' => 'Task Order - Kemaskini',
                'description' => 'Task Order - Kemaskini',
        		'category' => 'Task Order',
        		'subcategory' => 'update'
            ],
            [
                'id' => 14,
                'name' => 'papar_penugasan',
                'display_name' => 'Task Order - Papar',
                'description' => 'Task Order - Papar',
        		'category' => 'Task Order',
        		'subcategory' => 'show'
            ],
            [
                'id' => 15,
                'name' => 'create_brief',
                'display_name' => 'Mission Brief - Cipta',
                'description' => 'Mission Brief - Cipta',
        		'category' => 'Mission Brief',
        		'subcategory' => 'create'
            ],
            [
                'id' => 16,
                'name' => 'update_brief',
                'display_name' => 'Mission Brief - Kemaskini',
                'description' => 'Mission Brief - Kemaskini',
        		'category' => 'Mission Brief',
        		'subcategory' => 'update'
            ],
            [
                'id' => 17,
                'name' => 'papar_brief',
                'display_name' => 'Mission Brief - Papar',
                'description' => 'Mission Brief - Papar',
        		'category' => 'Mission Brief',
        		'subcategory' => 'show'
            ],
            [
                'id' => 18,
                'name' => 'create_laporan_udara',
                'display_name' => 'Laporan Udara - Cipta',
                'description' => 'Laporan Udara - Cipta',
        		'category' => 'Laporan Udara',
        		'subcategory' => 'create'
            ],
            [
                'id' => 19,
                'name' => 'update_laporan_udara',
                'display_name' => 'Laporan Udara - Kemaskini',
                'description' => 'Laporan Udara - Kemaskini',
        		'category' => 'Laporan Udara',
        		'subcategory' => 'update'
            ],
            [
                'id' => 20,
                'name' => 'papar_laporan_udara',
                'display_name' => 'Laporan Udara - Papar',
                'description' => 'Laporan Udara - Papar',
        		'category' => 'Laporan Udara',
        		'subcategory' => 'show'
            ],
            [
                'id' => 21,
                'name' => 'lulus_penugasan',
                'display_name' => 'Task Order - Lulus',
                'description' => 'Task Order - Lulus',
        		'category' => 'Task Order',
        		'subcategory' => 'lulus'
            ],
            [
                'id' => 22,
                'name' => 'create_laporan_darat',
                'display_name' => 'Laporan Pasukan Khas Udara - Cipta',
                'description' => 'Laporan Pasukan Khas Udara - Cipta',
        		'category' => 'Laporan Pasukan Khas Udara',
        		'subcategory' => 'create'
            ],
            [
                'id' => 23,
                'name' => 'update_laporan_darat',
                'display_name' => 'Laporan Pasukan Khas Udara - Kemaskini',
                'description' => 'Laporan Pasukan Khas Udara - Kemaskini',
        		'category' => 'Laporan Pasukan Khas Udara',
        		'subcategory' => 'update'
            ],
            [
                'id' => 24,
                'name' => 'papar_laporan_darat',
                'display_name' => 'Laporan Pasukan Khas Udara - Papar',
                'description' => 'Laporan Pasukan Khas Udara - Papar',
        		'category' => 'Laporan Pasukan Khas Udara',
        		'subcategory' => 'show'
            ],
            [
                'id' => 25,
                'name' => 'create_passenger',
                'display_name' => 'Passenger Manifest - Cipta',
                'description' => 'Passenger Manifest - Cipta',
        		'category' => 'Passenger Manifest',
        		'subcategory' => 'create'
            ],
            [
                'id' => 26,
                'name' => 'update_passenger',
                'display_name' => 'Passenger Manifest - Kemaskini',
                'description' => 'Passenger Manifest - Kemaskini',
        		'category' => 'Passenger Manifest',
        		'subcategory' => 'update'
            ],
            [
                'id' => 27,
                'name' => 'papar_passenger',
                'display_name' => 'Passenger Manifest - Papar',
                'description' => 'Passenger Manifest - Papar',
        		'category' => 'Passenger Manifest',
        		'subcategory' => 'show'
            ],
            [
                'id' => 28,
                'name' => 'maklumbalas',
                'display_name' => 'Maklumbalas',
                'description' => 'Maklumbalas',
        		'category' => 'Maklumbalas',
        		'subcategory' => 'crud'
            ],
            [
                'id' => 29,
                'name' => 'laporan_flying',
                'display_name' => 'Laporan Flying',
                'description' => 'Laporan Flying',
        		'category' => 'Laporan Flying',
        		'subcategory' => 'crud'
            ],
            [
                'id' => 30,
                'name' => 'laporan_jana',
                'display_name' => 'Laporan Jana',
                'description' => 'Laporan Jana',
        		'category' => 'Laporan Jana',
        		'subcategory' => 'crud'
            ],
            [
                'id' => 31,
                'name' => 'laporan_statistik',
                'display_name' => 'Laporan Statistik',
                'description' => 'Laporan Statistik',
        		'category' => 'Laporan Statistik',
        		'subcategory' => 'crud'
            ],
            [
                'id' => 32,
                'name' => 'padam_passenger',
                'display_name' => 'Passenger Manifest - Padam',
                'description' => 'Passenger Manifest - Padam',
        		'category' => 'Passenger Manifest',
        		'subcategory' => 'delete'
            ],
            [
                'id' => 33,
                'name' => 'selesai_permohonan',
                'display_name' => 'Permohonan - Selesai',
                'description' => 'Permohonan - Selesai',
        		'category' => 'Permohonan',
        		'subcategory' => 'selesai'
            ],
            [
                'id' => 34,
                'name' => 'crew_brief',
                'display_name' => 'Mission Brief - Crew',
                'description' => 'Mission Brief - Crew',
        		'category' => 'Mission Brief',
        		'subcategory' => 'crud'
            ],
            [
                'id' => 35,
                'name' => 'laporan_sortie',
                'display_name' => 'Laporan Sortie',
                'description' => 'Laporan Sortie',
        		'category' => 'Laporan Sortie',
        		'subcategory' => 'crud'
            ],
            [
                'id' => 36,
                'name' => 'create_publication',
                'display_name' => 'Technical Publication - Create',
                'description' => 'Technical Publication - Create',
        		'category' => 'Technical Publication',
        		'subcategory' => 'create'
            ],
            [
                'id' => 37,
                'name' => 'display_publication',
                'display_name' => 'Technical Publication - Display',
                'description' => 'Technical Publication - Display',
        		'category' => 'Technical Publication',
        		'subcategory' => 'show'
            ],
            [
                'id' => 38,
                'name' => 'update_publication',
                'display_name' => 'Technical Publication - Update',
                'description' => 'Technical Publication - Update',
        		'category' => 'Technical Publication',
        		'subcategory' => 'update'
            ],
            [
                'id' => 39,
                'name' => 'delete_publication',
                'display_name' => 'Technical Publication - Delete',
                'description' => 'Technical Publication - Delete',
        		'category' => 'Technical Publication',
        		'subcategory' => 'delete'
            ],
            [
                'id' => 40,
                'name' => 'create_record',
                'display_name' => 'Technical Record - Create',
                'description' => 'Technical Record - Create',
        		'category' => 'Technical Record',
        		'subcategory' => 'create'
            ],
            [
                'id' => 41,
                'name' => 'display_record',
                'display_name' => 'Technical Record - Display',
                'description' => 'Technical Record - Display',
        		'category' => 'Technical Record',
        		'subcategory' => 'show'
            ],
            [
                'id' => 42,
                'name' => 'update_record',
                'display_name' => 'Technical Record - Update',
                'description' => 'Technical Record - Update',
        		'category' => 'Technical Record',
        		'subcategory' => 'update'
            ],
            [
                'id' => 43,
                'name' => 'delete_record',
                'display_name' => 'Technical Record - Delete',
                'description' => 'Technical Record - Delete',
        		'category' => 'Technical Record',
        		'subcategory' => 'delete'
            ],
            [
                'id' => 44,
                'name' => 'create_maintenance',
                'display_name' => 'Aircraft Maintenance - Create',
                'description' => 'Aircraft Maintenance - Create',
        		'category' => 'Aircraft Maintenance',
        		'subcategory' => 'create'
            ],
            [
                'id' => 45,
                'name' => 'display_maintenance',
                'display_name' => 'Aircraft Maintenance - Display',
                'description' => 'Aircraft Maintenance - Display',
        		'category' => 'Aircraft Maintenance',
        		'subcategory' => 'show'
            ],
            [
                'id' => 46,
                'name' => 'update_maintenance',
                'display_name' => 'Aircraft Maintenance - Update',
                'description' => 'Aircraft Maintenance - Update',
        		'category' => 'Aircraft Maintenance',
        		'subcategory' => 'update'
            ],
            [
                'id' => 47,
                'name' => 'delete_maintenance',
                'display_name' => 'Aircraft Maintenance - Delete',
                'description' => 'Aircraft Maintenance - Delete',
        		'category' => 'Aircraft Maintenance',
        		'subcategory' => 'delete'
            ],
            [
                'id' => 48,
                'name' => 'create_readiness',
                'display_name' => 'Aircrew Readiness - Create',
                'description' => 'Aircrew Readiness - Create',
        		'category' => 'Aircrew Readiness',
        		'subcategory' => 'create'
            ],
            [
                'id' => 49,
                'name' => 'display_readiness',
                'display_name' => 'Aircrew Readiness - Display',
                'description' => 'Aircrew Readiness - Display',
        		'category' => 'Aircrew Readiness',
        		'subcategory' => 'show'
            ],
            [
                'id' => 50,
                'name' => 'update_readiness',
                'display_name' => 'Aircrew Readiness - Update',
                'description' => 'Aircrew Readiness - Update',
        		'category' => 'Aircrew Readiness',
        		'subcategory' => 'update'
            ],
            [
                'id' => 51,
                'name' => 'delete_readiness',
                'display_name' => 'Aircrew Readiness - Delete',
                'description' => 'Aircrew Readiness - Delete',
        		'category' => 'Aircrew Readiness',
        		'subcategory' => 'delete'
            ],
            [
                'id' => 52,
                'name' => 'create_tasking',
                'display_name' => 'Tasking Schedule - Create',
                'description' => 'Tasking Schedule - Create',
        		'category' => 'Tasking Schedule',
        		'subcategory' => 'create'
            ],
            [
                'id' => 53,
                'name' => 'display_tasking',
                'display_name' => 'Tasking Schedule - Display',
                'description' => 'Tasking Schedule - Display',
        		'category' => 'Tasking Schedule',
        		'subcategory' => 'show'
            ],
            [
                'id' => 54,
                'name' => 'update_tasking',
                'display_name' => 'Tasking Schedule - Update',
                'description' => 'Tasking Schedule - Update',
        		'category' => 'Tasking Schedule',
        		'subcategory' => 'update'
            ],
            [
                'id' => 55,
                'name' => 'delete_tasking',
                'display_name' => 'Tasking Schedule - Delete',
                'description' => 'Tasking Schedule - Delete',
        		'category' => 'Tasking Schedule',
        		'subcategory' => 'delete'
            ],
            [
                'id' => 56,
                'name' => 'create_training',
                'display_name' => 'Training Schedule - Create',
                'description' => 'Training Schedule - Create',
        		'category' => 'Training Schedule',
        		'subcategory' => 'create'
            ],
            [
                'id' => 57,
                'name' => 'display_training',
                'display_name' => 'Training Schedule - Display',
                'description' => 'Training Schedule - Display',
        		'category' => 'Training Schedule',
        		'subcategory' => 'show'
            ],
            [
                'id' => 58,
                'name' => 'update_training',
                'display_name' => 'Training Schedule - Update',
                'description' => 'Training Schedule - Update',
        		'category' => 'Training Schedule',
        		'subcategory' => 'update'
            ],
            [
                'id' => 59,
                'name' => 'delete_training',
                'display_name' => 'Training Schedule - Delete',
                'description' => 'Training Schedule - Delete',
        		'category' => 'Training Schedule',
        		'subcategory' => 'delete'
            ],
            [
                'id' => 60,
                'name' => 'create_landing',
                'display_name' => 'Landing Point - Create',
                'description' => 'Landing Point - Create',
        		'category' => 'Landing Point',
        		'subcategory' => 'create'
            ],
            [
                'id' => 61,
                'name' => 'display_landing',
                'display_name' => 'Landing Point - Display',
                'description' => 'Landing Point - Display',
        		'category' => 'Landing Point',
        		'subcategory' => 'show'
            ],
            [
                'id' => 62,
                'name' => 'update_landing',
                'display_name' => 'Landing Point - Update',
                'description' => 'Landing Point - Update',
        		'category' => 'Landing Point',
        		'subcategory' => 'update'
            ],
            [
                'id' => 63,
                'name' => 'delete_landing',
                'display_name' => 'Landing Point - Delete',
                'description' => 'Landing Point - Delete',
        		'category' => 'Landing Point',
        		'subcategory' => 'delete'
            ],
            [
                'id' => 64,
                'name' => 'create_aircraft_status',
                'display_name' => 'Aircraft Status - Create',
                'description' => 'Aircraft Status - Create',
        		'category' => 'Aircraft Status',
        		'subcategory' => 'create'
            ],
            [
                'id' => 65,
                'name' => 'display_aircraft_status',
                'display_name' => 'Aircraft Status - Display',
                'description' => 'Aircraft Status - Display',
        		'category' => 'Aircraft Status',
        		'subcategory' => 'show'
            ],
            [
                'id' => 66,
                'name' => 'update_aircraft_status',
                'display_name' => 'Aircraft Status - Update',
                'description' => 'Aircraft Status - Update',
        		'category' => 'Aircraft Status',
        		'subcategory' => 'update'
            ],
            [
                'id' => 67,
                'name' => 'delete_aircraft_status',
                'display_name' => 'Aircraft Status - Delete',
                'description' => 'Aircraft Status - Delete',
        		'category' => 'Aircraft Status',
        		'subcategory' => 'delete'
            ],
            [
                'id' => 68,
                'name' => 'administrator',
                'display_name' => 'Administration',
                'description' => 'Administration',
        		'category' => 'Administration',
        		'subcategory' => 'administration'
            ],
            [
                'id' => 69,
                'name' => 'update_maintenance_amo',
                'display_name' => 'Aircraft Maintenance - Update (AMO)',
                'description' => 'Aircraft Maintenance - Update (AMO)',
        		'category' => 'Aircraft Maintenance',
        		'subcategory' => 'update(amo)'
            ],
            [
                'id' => 70,
                'name' => 'create_drone_status',
                'display_name' => 'Drone Status - Create',
                'description' => 'Drone Status - Create',
                'category' => 'Drone Status',
                'subcategory' => 'create'
            ],
            [
                'id' => 71,
                'name' => 'display_drone_status',
                'display_name' => 'Drone Status - Display',
                'description' => 'Drone Status - Display',
                'category' => 'Drone Status',
                'subcategory' => 'show'
            ],
            [
                'id' => 72,
                'name' => 'update_drone_status',
                'display_name' => 'Drone Status - Update',
                'description' => 'Drone Status - Update',
                'category' => 'Drone Status',
                'subcategory' => 'update'
            ],
            [
                'id' => 73,
                'name' => 'delete_drone_status',
                'display_name' => 'Drone Status - Delete',
                'description' => 'Drone Status - Delete',
                'category' => 'Drone Status',
                'subcategory' => 'delete'
            ],
            [
                'id' => 74,
                'name' => 'create_drone_location',
                'display_name' => 'Drone Location - Create',
                'description' => 'Drone Location - Create',
                'category' => 'Drone Location',
                'subcategory' => 'create'
            ],
            [
                'id' => 75,
                'name' => 'display_drone_location',
                'display_name' => 'Drone Location - Display',
                'description' => 'Drone Location - Display',
                'category' => 'Drone Location',
                'subcategory' => 'show'
            ],
            [
                'id' => 76,
                'name' => 'update_drone_location',
                'display_name' => 'Drone Location - Update',
                'description' => 'Drone Location - Update',
                'category' => 'Drone Location',
                'subcategory' => 'update'
            ],
            [
                'id' => 77,
                'name' => 'delete_drone_location',
                'display_name' => 'Drone Location - Delete',
                'description' => 'Drone Location - Delete',
                'category' => 'Drone Location',
                'subcategory' => 'delete'
            ]
        ];

        foreach ($permission as $key => $value) {
            $this->command->info($value['id'] . ' - ' . $value['name']);
            Permission::updateOrCreate(['id' => $value['id'] ] ,$value);
        }
    }
}
