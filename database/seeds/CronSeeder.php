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
                'command_key' => 'clear_error_log',
                'command_name' => 'dh:clear_error_log',
                'description' => 'Clear Error Log',
                'cron' => '0 0 1 * *',
            ]
        ];

        foreach ($row as $item) {
            \App\Models\ConfigurationSystemScheduler::create($item);
        }
    }
}
