<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Permohonan;
use App\Jobs\LaporanEmailJob;
use Illuminate\Console\Command;
use App\ConfigurationSystemScheduler;
use Illuminate\Filesystem\Filesystem;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

class CheckLaporan extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'eudara:check_laporan';
    protected $error;

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check Laporan Udara & Khas';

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
        $today = \Carbon\Carbon::today()->toDateString();
        $week_ago = \Carbon\Carbon::today()->subDays(7)->toDateString();

        $permohonan = Permohonan::with('penugasan_pesawat.pesawat.brief.laporan_udara',
        'laporan_darat','penugasan_pesawat.pesawat.pegawai')->whereDate('tarikh_penugasan','<',$today)->whereDate('tarikh_penugasan','>=',$week_ago)->where('status',4)->get();

        foreach ($permohonan as $key => $data) {
            if(isset($data->penugasan_pesawat))
            {
                foreach ($data->penugasan_pesawat->pesawat as $key => $pesawat) {
                    if(isset($pesawat->brief) && !isset($pesawat->brief->laporan_udara))
                    {
                        //hantar email untuk notify isi laporan udara kepada pegawai terlibat
                        LaporanEmailJob::dispatch($data, $pesawat->pegawai, 'Permohonan '. $data->no_permohonan .' selesai', $pesawat->brief->id, 1);
                    }
                }
            }

            if(isset($data->penugasan_pesawat) && $data->penugasan_pesawat->laporan_darat == 1)
            {
                if(!isset($data->laporan_darat))
                {
                    $penyelia = User::withRole('penyelia_paskub')->get();
                    foreach ($penyelia as $key => $value) {
                        LaporanEmailJob::dispatch($data, $value, 'Permohonan '. $data->no_permohonan .' selesai', $data->id, 2);
                    }
                    //hantar email untuk notify isi laporan khas udara kepada pegawai terlibat
                }
            }
        }
    }
}
