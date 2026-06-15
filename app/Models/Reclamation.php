<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reclamation extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre', 'description', 'statut', 'priorite',
        'categorie_id', 'client_id', 'agent_id',
        'note_resolution', 'date_resolution',
    ];

    protected $casts = [
        'date_resolution' => 'datetime',
    ];

    // Labels lisibles
    public static array $statuts = [
        'nouvelle'  => 'Nouvelle',
        'en_cours'  => 'En cours',
        'resolue'   => 'Résolue',
        'fermee'    => 'Fermée',
    ];

    public static array $priorites = [
        'basse'    => 'Basse',
        'normale'  => 'Normale',
        'haute'    => 'Haute',
        'urgente'  => 'Urgente',
    ];

    public static array $statut_colors = [
        'nouvelle'  => 'badge-nouvelle',
        'en_cours'  => 'badge-en-cours',
        'resolue'   => 'badge-resolue',
        'fermee'    => 'badge-fermee',
    ];

    public static array $priorite_colors = [
        'basse'    => 'prio-basse',
        'normale'  => 'prio-normale',
        'haute'    => 'prio-haute',
        'urgente'  => 'prio-urgente',
    ];

    // Relations
    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function commentaires()
    {
        return $this->hasMany(Commentaire::class)->orderBy('created_at');
    }
}
