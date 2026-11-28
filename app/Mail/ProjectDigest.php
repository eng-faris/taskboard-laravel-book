<?php

namespace App\Mail;

use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ProjectDigest extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Project $project) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Digest: '.$this->project->name);
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.project-digest',
            with: ['open' => $this->project->tasks()->open()->count()],
        );
    }
}
