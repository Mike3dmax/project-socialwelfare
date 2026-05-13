<?php
namespace App\Notifications;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ApplicationRejected extends Notification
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
            'title' => 'Application Rejected',
            'message' => 'Your application for ' . $this->application->program->name
                . ' has been rejected.'
                . ($this->application->rejection_reason
                    ? ' Reason: ' . $this->application->rejection_reason
                    : ''),
            'action_url' => route('beneficiary.applications.show', $this->application),
        ];
    }
}
