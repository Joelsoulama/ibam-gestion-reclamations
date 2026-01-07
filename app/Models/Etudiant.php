<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'numero_etudiant',
        'prenom',
        'nom',
        'date_naissance',
        'lieu_naissance',
        'niveau',
        'filiere_id',
        'annee_academique',
    ];

    protected function casts(): array
    {
        return [
            'date_naissance' => 'date',
            'annee_academique' => 'integer',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function filiere()
    {
        return $this->belongsTo(Filiere::class);
    }

    public function demandes()
    {
        return $this->hasMany(Demande::class);
    }

    public function getNomCompletAttribute()
    {
        return $this->prenom . ' ' . $this->nom;
    }
}