<?php

use App\Models\AircraftStatus;
use App\Models\Pesawat;
use Illuminate\Database\Seeder;

class AircraftStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $aircraft = Pesawat::get();
        $id = [];
        $status = AircraftStatus::get();
        foreach ($status as $key => $value) {
            array_push($id, $value->pesawat_id);
        }


        foreach ($aircraft as $key => $x)
        {
            $result = in_array($x->id, (array)$id);
            if($result) {
                $this->command->info($x->nama_pesawat);
            } else {
                AircraftStatus::insert([
                    'pesawat_id' => $x->id
                 ]);
            }
        }
    }
}
