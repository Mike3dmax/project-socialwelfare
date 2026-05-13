<?php
namespace App\Notifications;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class InterviewScheduled extends Notification
{
    use Queueable;

    protected Application $application;

    public function __construct(Application $application)
    {
        $this->application = $application;
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'title' => 'Interview Scheduled',
            'message' => 'An interview for your ' . $this->application->program->name
                . ' application has been scheduled on '
                . $this->application->interview_date->format('F d, Y \a\t h:i A')
                . '. Please be present at the scheduled time.',
            'action_url' => route('beneficiary.applications.show', $this->application),
        ];
    }
}
