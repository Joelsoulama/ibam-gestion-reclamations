<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Demande;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function etudiant()
    {
        $etudiant = Auth::user()->etudiant;
        
        if (!$etudiant) {
            return redirect()->route('login')->with('error', 'Profil étudiant non trouvé.');
        }

        $totalDemandes = $etudiant->demandes()->count();
        $demandesEnCours = $etudiant->demandes()
            ->whereNotIn('statut', ['terminee', 'non_recevable', 'non_validee'])
            ->count();
        $demandesValidees = $etudiant->demandes()
            ->whereIn('statut', ['validee', 'note_corrigee', 'terminee'])
            ->count();
        $demandesRejetees = $etudiant->demandes()
            ->whereIn('statut', ['non_recevable', 'non_validee'])
            ->count();

        $dernieresDemandes = $etudiant->demandes()
            ->with(['matiere.filiere', 'enseignant'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('etudiant.dashboard', compact(
            'totalDemandes',
            'demandesEnCours',
            'demandesValidees',
            'demandesRejetees',
            'dernieresDemandes'
        ));
    }

    public function scolarite()
    {
        $demandesDeposees = Demande::where('statut', 'deposee')->count();
        $demandesEnVerification = Demande::where('statut', 'en_verification')->count();
        $demandesRecevables = Demande::where('statut', 'recevable')->count();
        $demandesATransmettre = Demande::where('statut', 'recevable')->count();

        $dernieresDemandes = Demande::with(['etudiant', 'matiere.filiere'])
            ->whereIn('statut', ['deposee', 'en_verification', 'recevable', 'validee', 'note_corrigee'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('scolarite.dashboard', compact(
            'demandesDeposees',
            'demandesEnVerification',
            'demandesRecevables',
            'demandesATransmettre',
            'dernieresDemandes'
        ));
    }

    public function enseignant()
    {
        $enseignant = Auth::user()->enseignant;
        
        if (!$enseignant) {
            return redirect()->route('login')->with('error', 'Profil enseignant non trouvé.');
        }

        $demandesImputees = $enseignant->demandes()
            ->where('statut', 'imputee_enseignant')
            ->count();
        $demandesTraitees = $enseignant->demandes()
            ->whereIn('statut', ['traitee_enseignant', 'validee', 'non_validee'])
            ->count();
        $demandesValidees = $enseignant->demandes()
            ->whereIn('statut', ['validee', 'note_corrigee', 'terminee'])
            ->count();
        $demandesNonValidees = $enseignant->demandes()
            ->where('statut', 'non_validee')
            ->count();

        $dernieresDemandes = $enseignant->demandes()
            ->with(['etudiant', 'matiere.filiere'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('enseignant.dashboard', compact(
            'demandesImputees',
            'demandesTraitees',
            'demandesValidees',
            'demandesNonValidees',
            'dernieresDemandes'
        ));
    }

    public function admin()
    {
        $totalDemandes = Demande::count();
        $demandesEnCours = Demande::whereNotIn('statut', ['terminee', 'non_recevable', 'non_validee', 'note_corrigee'])->count();
        $demandesValidees = Demande::whereIn('statut', ['validee', 'note_corrigee', 'terminee'])->count();
        $demandesRejetees = Demande::whereIn('statut', ['non_recevable', 'non_validee'])->count();

        // Statistiques par statut
        $statistiquesStatut = Demande::selectRaw('statut, COUNT(*) as count')
            ->groupBy('statut')
            ->pluck('count', 'statut')
            ->toArray();

        // Demandes récentes
        $dernieresDemandes = Demande::with(['etudiant', 'matiere.filiere', 'enseignant'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalDemandes',
            'demandesEnCours',
            'demandesValidees',
            'demandesRejetees',
            'statistiquesStatut',
            'dernieresDemandes'
        ));
    }
}