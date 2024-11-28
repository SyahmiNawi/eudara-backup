<?php

use App\Models\DroneStatus;
use App\Models\Drones;
use Illuminate\Database\Seeder;

class DroneStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $aircraft = Drones::get();
        $id = [];
        $status = DroneStatus::get();
        foreach ($status as $key => $value) {
            array_push($id, $value->pesawat_id);
        }


        foreach ($aircraft as $key => $x)
        {
            $result = in_array($x->id, (array)$id);
            if($result) {
                $this->command->info($x->nama_pesawat);
            } else {
                DroneStatus::insert([
                    'drone_id' => $x->id
                 ]);
            }
        }
    }
}
