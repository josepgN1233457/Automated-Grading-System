<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\SettingModel;

class ForgotPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $setting;

    public function __construct($user)
    {
        $this->user = $user;
        $this->setting = SettingModel::getSingle(); // ✅ load setting
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Reset Your Password',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.forgot',
            with: [
                'user' => $this->user,
                'setting' => $this->setting, // ✅ MUST PASS THIS
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
