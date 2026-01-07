<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoriqueDemande extends Model
{
    use HasFactory;

    protected $fillable = [
        'demande_id',
        'user_id',
        'action',
        'statut_precedent',
        'nouveau_statut',
        'commentaire',
        'donnees_modifiees',
    ];

    protected function casts(): array
    {
        return [
            'donnees_modifiees' => 'array',
        ];
    }

    public function demande()
    {
        return $this->belongsTo(Demande::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}