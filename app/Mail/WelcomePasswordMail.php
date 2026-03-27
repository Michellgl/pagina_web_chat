<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WelcomePasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    // Creamos esta variable para guardar la contraseña generada
    public $password; 

    public function __construct($password)
    {
        $this->password = $password;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Tu contraseña de acceso al Chat', // El asunto del correo
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.welcome', // Aquí le decimos qué plantilla HTML va a usar
        );
    }

    public function attachments(): array
    {
        return [];
    }
}