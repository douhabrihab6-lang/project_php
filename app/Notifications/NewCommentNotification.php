<?php

namespace App\Notifications;

use App\Models\Commentaire;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewCommentNotification extends Notification
{
    use Queueable;

    protected $commentaire;

    public function __construct(Commentaire $commentaire)
    {
        $this->commentaire = $commentaire;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'reclamation_id' => $this->commentaire->reclamation_id,
            'comment_id' => $this->commentaire->id,
            'author_name' => $this->commentaire->user->name,
            'message' => 'Nouveau message de ' . $this->commentaire->user->name . ' sur la réclamation #' . $this->commentaire->reclamation_id,
            'type' => 'new_comment'
        ];
    }
}
