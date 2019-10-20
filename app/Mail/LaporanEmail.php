<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class LaporanEmail extends Mailable
{
    use Queueable, SerializesModels;

    protected $permohonan;
    protected $user;
    protected $message;
    protected $id;
    /**
     * Create a new message instance.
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
        return $this->view('emails.laporan', compact('permohonan', 'user', 'id'))
            ->to($this->user->email)
            ->subject('Laporan Permohonan Pesawat ' . $permohonan->no_permohonan);
    }
}
