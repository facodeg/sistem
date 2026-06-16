<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendEmail extends Mailable
{
    use Queueable, SerializesModels;
    public $data;
    public $topik;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($data,$topik)
    {
        $this->data = $data;
        $this->topik = $topik;
    }

    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
    public function envelope()
    {
        return new Envelope(
            subject: 'simDiklat - RSUD R.Moh.Noh.Nor',
        );
    }

    /**
     * Get the message content definition.
     *
     * @return \Illuminate\Mail\Mailables\Content
     */
    public function content()
    {
        if($this->topik==='Registrasi'){
            return new Content(
            view: 'SendMail.sendEmailOtp',
            with: ['data' => $this->data],
            );
        }
        if($this->topik==='Forgot'){
            return new Content(
            view: 'SendMail.sendEmailOtpForgot',
            with: ['data' => $this->data],
            );
        }

        if($this->topik==='Daftar Diklat'){
            return new Content(
            view: 'SendMail.sendEmailDaftarDiklat',
            with: ['data' => $this->data],
            );
        }

        if($this->topik==='Informasi Diklat'){
            return new Content(
            view: 'SendMail.sendEmailInformasiDiklat',
            with: ['data' => $this->data],
            );
        }

        if($this->topik==='Daftar Simdiklat'){
            return new Content(
            view: 'SendMail.sendEmailDaftarAkun',
            with: ['data' => $this->data],
            );
        }

    }

    /**
     * Get the attachments for the message.
     *
     * @return array
     */
    public function attachments()
    {
        return [];
    }
}
