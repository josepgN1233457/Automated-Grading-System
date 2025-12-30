<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use App\Models\SettingModel;

class ContactResolvedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $contact;
    public $setting;

    public function __construct($contact)
    {
        $this->contact = $contact;
        $this->setting = SettingModel::getSingle();
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Issue Has Been Resolved'
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.contact_resolved',
            with: [
                'contact' => $this->contact,
                'setting' => $this->setting,
            ]
        );
    }
}
