<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Demande extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_demande',
        'objet',
        'motif',
        'justification',
        'statut',
        'etudiant_id',
        'matiere_id',
        'enseignant_id',
        'ancienne_note',
        'nouvelle_note',
        'commentaire_scolarite',
        'commentaire_enseignant',
        'commentaire_da',
        'date_depot',
        'date_traitement',
    ];

    protected function casts(): array
    {
        return [
            'ancienne_note' => 'decimal:2',
            'nouvelle_note' => 'decimal:2',
            'date_depot' => 'datetime',
            'date_traitement' => 'datetime',
        ];
    }

    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class);
    }

    public function matiere()
    {
        return $this->belongsTo(Matiere::class);
    }

    public function enseignant()
    {
        return $this->belongsTo(Enseignant::class);
    }

    public function historiques()
    {
        return $this->hasMany(HistoriqueDemande::class);
    }

    public function changerStatut($nouveauStatut, $user, $commentaire = null)
    {
        $ancienStatut = $this->statut;
        $this->statut = $nouveauStatut;
        $this->save();

        HistoriqueDemande::create([
            'demande_id' => $this->id,
            'user_id' => $user->id,
            'action' => 'Changement de statut',
            'statut_precedent' => $ancienStatut,
            'nouveau_statut' => $nouveauStatut,
            'commentaire' => $commentaire,
        ]);
    }

    public function peutEtreModifiee()
    {
        return in_array($this->statut, ['brouillon', 'non_recevable']);
    }

    public function estTerminee()
    {
        return in_array($this->statut, ['terminee', 'non_recevable']);
    }

    public static function genererNumero()
    {
        $annee = date('Y');
        $dernier = self::whereYear('created_at', $annee)->count() + 1;
        return 'REC-' . $annee . '-' . str_pad($dernier, 4, '0', STR_PAD_LEFT);
    }
}