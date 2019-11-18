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
    protected $type;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($permohonan, $user, $message, $id, $type)
    {
        $this->permohonan = $permohonan;
        $this->user = $user;
        $this->message = $message;
        $this->id = $id;
        $this->type = $type;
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
        $type = $this->type;
        $user->message = $this->message;
        \Log::info($this->user->email);
        return $this->view('emails.laporan', compact('permohonan', 'user', 'id', 'type'))
            ->to($this->user->email)
            ->subject('Laporan Permohonan Pesawat ' . $permohonan->no_permohonan);
    }
}
