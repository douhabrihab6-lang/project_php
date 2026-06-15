<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Commentaire extends Model
{
    use HasFactory;

    protected $fillable = ['contenu', 'reclamation_id', 'user_id', 'interne'];

    public function reclamation()
    {
        return $this->belongsTo(Reclamation::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
