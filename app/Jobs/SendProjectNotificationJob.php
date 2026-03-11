<?php

namespace App\Jobs;

use App\Mail\ProjectStatusMail;
use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendProjectNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 60;

    public function __construct(
        public Project $project,
        public string  $event   // 'submitted' | 'approved' | 'rejected'
    ) {}

    public function handle(): void
    {
        $submitter = $this->project->user;

        Mail::to($submitter->email)
            ->send(new ProjectStatusMail($this->project, $this->event));
    }

    public function failed(\Throwable $exception): void
    {
        \Log::error("ProjectNotificationJob failed for project #{$this->project->id}: " . $exception->getMessage());
    }
}
