<?php
namespace App\Notifications;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ApplicationSubmitted extends Notification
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
            'title' => 'New Application Submitted',
            'message' => 'A new application has been submitted by '
                . $this->application->beneficiary->user->name
                . ' for the program: ' . $this->application->program->name
                . ' (Ref: ' . $this->application->application_number . ')',
            'action_url' => route('admin.applications.show', $this->application),
        ];
    }
}
