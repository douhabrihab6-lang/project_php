<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Reclamation;
use App\Models\User;

class Categorie extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'description', 'couleur'];

    // categorie -> reclamations
    public function reclamations()
    {
        return $this->hasMany(Reclamation::class);
    }

    // categorie <-> users (agents)
    public function users()
    {
        return $this->belongsToMany(User::class, 'agent_category', 'category_id', 'user_id');
    }
}