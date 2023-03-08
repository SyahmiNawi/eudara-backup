<?php

namespace App\Console\Commands;

use App\Models\Maintenance;
use Illuminate\Console\Command;

class CheckPendingMaintenance extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'eudara:check_pending';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check pending in aircraft maintenance';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {

        $now = \Carbon\Carbon::now();

        $maintenances = Maintenance::where('status', 1)->where('date_estimated', '<', $now)->where('date_out', null)->get();
        $this->info('total found: ' . count($maintenances));

        foreach ($maintenances as $key => $data) {
            $this->info($data->id);
            $data->status = 2;
            $data->save();
        }
    }
}
