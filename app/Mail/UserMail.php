<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Http\Request;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UserMail extends Mailable
{
    use Queueable, SerializesModels;

    protected $input;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($input)
    {
        $this->input = $input;
    }

    /**
     * Build the message.
     *
     * @param Request $request
     * @return $this
     */
    public function build()
    {
        $input = $this->input;
        return $this->view('emails.user_invite', compact('input'))
            ->to($input['email'])
            ->subject('Invitation to MyPesara CMS');
    }
}
