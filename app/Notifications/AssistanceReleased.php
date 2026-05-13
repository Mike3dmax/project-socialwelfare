<?php
namespace App\Notifications;

use App\Models\AssistanceDistribution;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AssistanceReleased extends Notification
{
    use Queueable;

    protected AssistanceDistribution $distribution;

    public function __construct(AssistanceDistribution $distribution)
    {
        $this->distribution = $distribution;
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'title' => 'Assistance Released',
            'message' => 'Your assistance under ' . $this->distribution->application->program->name
                . ' has been released! Amount: ₱' . number_format($this->distribution->amount, 2)
                . ' released on ' . $this->distribution->release_date->format('F d, Y')
                . ' via ' . ucfirst(str_replace('_', ' ', $this->distribution->distribution_method)),
            'action_url' => route('beneficiary.distributions.show', $this->distribution),
        ];
    }
}
