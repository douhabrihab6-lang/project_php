<?php

namespace App\Notifications;

use App\Models\Reclamation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ReclamationStatusUpdatedNotification extends Notification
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
            'statut' => $this->reclamation->statut,
            'message' => 'Le statut de votre réclamation "' . $this->reclamation->titre . '" est passé à : ' . $this->reclamation->statut,
            'type' => 'status_update'
        ];
    }
}
