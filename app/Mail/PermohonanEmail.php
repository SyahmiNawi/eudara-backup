<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class PermohonanEmail extends Mailable
{
    use Queueable, SerializesModels;

    protected $permohonan;
    protected $user;
    protected $message;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($permohonan, $user, $message)
    {
        $this->permohonan = $permohonan;
        $this->user = $user;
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
        $user->message = $this->message;
        return $this->view('emails.permohonan', compact('permohonan', 'user'))
            ->to($this->user->email)
            ->subject('Permohonan Pesawat ' . \Carbon\Carbon::parse($permohonan->tarikh_penugasan)->format('Y/m') .'/'. $permohonan->penugasan[0]->kod_penugasan .'/'. ((int)$permohonan->id + 1000));
    }
}
