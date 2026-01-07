<?php

namespace App\Policies;

use App\Models\Demande;
use App\Models\User;

class DemandePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Demande $demande): bool
    {
        // L'étudiant peut voir ses propres demandes
        if ($user->isEtudiant() && $user->etudiant && $demande->etudiant_id === $user->etudiant->id) {
            return true;
        }

        // L'enseignant peut voir les demandes qui lui sont imputées
        if ($user->isEnseignant() && $user->enseignant && $demande->enseignant_id === $user->enseignant->id) {
            return true;
        }

        // La scolarité et le DA peuvent voir toutes les demandes
        if ($user->isScolarite() || $user->isDirecteurAcademique()) {
            return true;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isEtudiant() && $user->etudiant;
    }

    public function update(User $user, Demande $demande): bool
    {
        // Seul l'étudiant propriétaire peut modifier sa demande
        if ($user->isEtudiant() && $user->etudiant && $demande->etudiant_id === $user->etudiant->id) {
            return $demande->peutEtreModifiee();
        }

        return false;
    }

    public function delete(User $user, Demande $demande): bool
    {
        // Seul l'étudiant propriétaire peut supprimer sa demande en brouillon
        if ($user->isEtudiant() && $user->etudiant && $demande->etudiant_id === $user->etudiant->id) {
            return $demande->statut === 'brouillon';
        }

        return false;
    }

    public function traiter(User $user, Demande $demande): bool
    {
        // L'enseignant peut traiter les demandes qui lui sont imputées
        if ($user->isEnseignant() && $user->enseignant && $demande->enseignant_id === $user->enseignant->id) {
            return $demande->statut === 'imputee_enseignant';
        }

        return false;
    }

    public function verifier(User $user, Demande $demande): bool
    {
        // La scolarité peut vérifier les demandes déposées
        return $user->isScolarite() && $demande->statut === 'deposee';
    }

    public function imputer(User $user, Demande $demande): bool
    {
        // Le DA peut imputer les demandes recevables
        return $user->isDirecteurAcademique() && $demande->statut === 'recevable';
    }
}