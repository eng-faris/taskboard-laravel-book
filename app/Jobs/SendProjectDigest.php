<?php

namespace App\Jobs;

use App\Mail\ProjectDigest;
use App\Models\Project;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendProjectDigest implements ShouldQueue
{
    use Queueable;

    public function __construct(public Project $project) {}

    public function handle(): void
    {
        Mail::to($this->project->owner)->send(new ProjectDigest($this->project));
    }
}
