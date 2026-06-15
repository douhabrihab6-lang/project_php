<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'phone',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Helpers de rôle
    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isAgent(): bool { return $this->role === 'agent'; }
    public function isClient(): bool { return $this->role === 'client'; }

    // Relations
    public function reclamations()
    {
        return $this->hasMany(Reclamation::class, 'client_id');
    }

    public function reclamationsAssignees()
    {
        return $this->hasMany(Reclamation::class, 'agent_id');
    }

    public function commentaires()
    {
        return $this->hasMany(Commentaire::class);
    }
    public function categories()
    {
        return $this->belongsToMany(Categorie::class, 'agent_category', 'user_id', 'category_id');
    }
}
