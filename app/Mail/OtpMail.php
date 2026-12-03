<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $otpCode;
    public string $purpose;

    /**
     * Create a new message instance.
     *
     * @param string $otpCode
     * @param string $purpose
     */
    public function __construct(string $otpCode, string $purpose)
    {
        $this->otpCode = $otpCode;
        $this->purpose = $purpose;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject($this->purpose)
                    ->view('emails.otp');
    }
}
