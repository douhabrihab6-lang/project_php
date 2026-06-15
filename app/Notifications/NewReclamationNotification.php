<?php

namespace App\Notifications;

use App\Models\Reclamation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewReclamationNotification extends Notification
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
            'client_name' => $this->reclamation->client->name,
            'message' => 'Nouvelle réclamation soumise : ' . $this->reclamation->titre,
            'type' => 'new_reclamation'
        ];
    }
}
