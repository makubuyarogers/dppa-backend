<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $code;

    public function __construct($code)
    {
        $this->code = $code;
    }

    public function build()
    {
        try {
            return $this->subject('Your Verification Code')
                    ->view('emails.send_code')
                    ->with('code', $this->code);
        } catch (\Throwable $th) {
            return back()->with('fail','Failed, Something went wrong');
        }
    }
}
