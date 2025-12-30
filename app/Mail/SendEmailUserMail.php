<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use App\Models\SettingModel;

class SendEmailUserMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $setting;
    public $eventImagePath;
    public $tableImagePath;

    public function __construct($user)
    {
        $this->user = $user;
        $this->setting = SettingModel::getSingle();

        // ✅ ABSOLUTE FILE PATH (THIS IS THE KEY)
        $this->eventImagePath = !empty($user->event_image)
            ? public_path('upload/email/'.$user->event_image)
            : null;

        $this->tableImagePath = !empty($user->table_image)
            ? public_path('upload/email/'.$user->table_image)
            : null;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->user->send_subject
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.send_mail',
            with: [
                'user' => $this->user,
                'setting' => $this->setting,
                'eventImagePath' => $this->eventImagePath,
                'tableImagePath' => $this->tableImagePath,
            ]
        );
    }
}
