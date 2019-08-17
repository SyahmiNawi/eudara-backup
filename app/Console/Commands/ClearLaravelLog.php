<?php

namespace App\Console\Commands;

use App\ConfigurationSystemScheduler;
use App\Repository\ErrorLogRepository;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;

class ClearLaravelLog extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'core:clear_laravel_log {config_id?}';
    protected $error;

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear Laravel Error Log';

    /**
     * Create a new command instance.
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
        $file = new Filesystem();
        $file->cleanDirectory('storage/logs');

        cms_activity('Clear Laravel Error Log', 'scheduler');

        if ($this->argument('config_id')) {
            ConfigurationSystemScheduler::findBySlug($this->argument('config_id'))->update(['last_running_time' => Carbon::now()]);
        }
    }
}
