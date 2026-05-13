<?php
namespace App\Notifications;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ApplicationApproved extends Notification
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
            'title' => 'Application Approved',
            'message' => 'Your application for ' . $this->application->program->name
                . ' has been approved! Approved amount: ₱' . number_format($this->application->approved_amount, 2),
            'action_url' => route('beneficiary.applications.show', $this->application),
        ];
    }
}
