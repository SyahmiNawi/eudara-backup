<?php

namespace App\Jobs;

use App\Mail\PenugasanEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class PenugasanEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $permohonan;
    protected $user;
    protected $message;
    protected $status;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($permohonan, $user, $message, $status)
    {
        $this->permohonan = $permohonan;
        $this->user = $user;
        $this->status = $status;
        $this->message = $message;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        Mail::send(new PenugasanEmail(
            $this->permohonan,
            $this->user,
            $this->message,
            $this->status
        ));
    }
}
