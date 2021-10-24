<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class LaporanSiapEmail extends Mailable
{
    use Queueable, SerializesModels;

    protected $permohonan;
    protected $user;
    protected $message;
    protected $id;
    protected $created_by;
    protected $type;
    /**
     * Create a new message instance.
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
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $user = $this->user;
        $permohonan = $this->permohonan;
        $id = $this->id;
        $created_by = $this->created_by;
        $type = $this->type;
        $user->message = $this->message;
        return $this->view('emails.laporan_dibuat', compact('permohonan', 'user', 'id', 'created_by','type'))
            ->to($this->user->email)
            ->subject('Laporan Udara Permohonan Pesawat ' . $permohonan->no_permohonan);
    }
}
