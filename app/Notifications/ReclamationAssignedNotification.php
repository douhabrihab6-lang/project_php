<?php

namespace App\Notifications;

use App\Models\Reclamation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ReclamationAssignedNotification extends Notification
{
    use Queueable;

    protected $reclamation;

    public function __construct(Reclamation $reclamation)
    {
        $this->reclamation = $reclamation;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'reclamation_id' => $this->reclamation->id,
            'titre' => $this->reclamation->titre,
            'message' => 'Une nouvelle réclamation vous a été assignée : ' . $this->reclamation->titre,
            'type' => 'assignment'
        ];
    }
}
