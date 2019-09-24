<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class BriefEmail extends Mailable
{
    use Queueable, SerializesModels;

    protected $permohonan;
    protected $user;
    protected $message;
    protected $id;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($permohonan, $user, $message, $id)
    {
        $this->permohonan = $permohonan;
        $this->user = $user;
        $this->message = $message;
        $this->id = $id;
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
        $id = $this->id;
        $user->message = $this->message;
        return $this->view('emails.brief', compact('permohonan', 'user', 'id'))
            ->to($this->user->email)
            ->subject('Mission Brief ' . \Carbon\Carbon::parse($permohonan->tarikh_penugasan)->format('Y/m') .'/'. $permohonan->penugasan[0]->kod_penugasan .'/'. ((int)$permohonan->id + 1000));
    }
}
