<?php

use Illuminate\Database\Seeder;

class CronSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \DB::table('configuration_system_schedulers')->delete();
        $row = [
            [
                'command_key' => 'check_laporan_udara',
                'command_name' => 'eudara:check_laporan_udara',
                'description' => 'Check Laporan Udara',
                'cron' => '0 8 * * *',
            ],
        ];

        foreach ($row as $item) {
            \App\Models\ConfigurationSystemScheduler::create($item);
        }
    }
}
