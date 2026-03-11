<?php

namespace App\Mail;

use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ProjectStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Project $project,
        public string  $event   // 'submitted' | 'approved' | 'rejected'
    ) {}

    public function envelope(): Envelope
    {
        $subjects = [
            'submitted' => '✅ Project Received: ' . $this->project->title,
            'approved'  => '🎉 Your Project Has Been Approved!',
            'rejected'  => '❌ Project Update: ' . $this->project->title,
        ];

        return new Envelope(
            subject: $subjects[$this->event] ?? 'Project Status Update'
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.project-status',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
