<?php
namespace App\Notifications;

use App\Models\CaseManagement;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class CaseUpdate extends Notification
{
    use Queueable;

    protected CaseManagement $case;

    public function __construct(CaseManagement $case)
    {
        $this->case = $case;
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'title' => 'Case Update',
            'message' => 'Case #' . $this->case->case_number
                . ' (' . $this->case->case_type . ') has been updated to: '
                . ucfirst(str_replace('_', ' ', $this->case->status))
                . '. Current progress: ' . $this->case->progress_percentage . '%',
            'action_url' => route('admin.cases.show', $this->case),
        ];
    }
}
