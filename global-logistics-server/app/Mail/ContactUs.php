<?php

namespace App\Mail;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Http\UploadedFile;

class ContactUs extends Mailable
{
    use Queueable, SerializesModels;

    public $formData;
    public $attachment;

    public function __construct($formData, UploadedFile $attachment = null)
    {
        $this->formData = $formData;
        $this->attachment = $attachment;
    }

    public function build()
    {
        $mail = $this->view('emails.contact')
            ->subject('Contact Form Clients')
            ->with([
                'data' => $this->formData,
            ]);

        if ($this->attachment) {
            $mail->attach(
                $this->attachment->getRealPath(),
                [
                    'as' => $this->attachment->getClientOriginalName(),
                    'mime' => $this->attachment->getClientMimeType(),
                ]
            );
        }

        return $mail;
    }
}