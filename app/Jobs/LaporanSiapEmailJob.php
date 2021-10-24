<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use App\Mail\LaporanSiapEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class LaporanSiapEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $permohonan;
    protected $user;
    protected $message;
    protected $id;
    protected $created_by;
    protected $type;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($permohonan, $user, $message, $id, $created_by, $type)
    {
        $this->permohonan = $permohonan;
        $this->user = $user;
        $this->message = $message;
        $this->id = $id;
        $this->created_by = $created_by;
        $this->type = $type;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        Mail::send(new LaporanSiapEmail(
            $this->permohonan,
            $this->user,
            $this->message,
            $this->id,
            $this->created_by,
            $this->type
        ));
    }
}
