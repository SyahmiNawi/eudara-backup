<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class PenugasanEmail extends Mailable
{
    use Queueable, SerializesModels;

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
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $user = $this->user;
        $permohonan = $this->permohonan;
        $status = $this->status;
        $user->message = $this->message;
        return $this->view('emails.penugasan', compact('permohonan', 'user', 'status'))
            ->to($this->user->email)
            ->subject('Penugasan Pesawat ' . \Carbon\Carbon::parse($permohonan->tarikh_penugasan)->format('Y/m') .'/'. $permohonan->penugasan[0]->kod_penugasan .'/'. ((int)$permohonan->id + 1000));
    }
}
