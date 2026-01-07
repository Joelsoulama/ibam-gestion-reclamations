<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Demande;
use App\Models\Enseignant;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class DemandeController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $demandes = Demande::with(['etudiant', 'matiere.filiere', 'enseignant'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.demandes.index', compact('demandes'));
    }

    public function show(Demande $demande)
    {
        $this->authorize('view', $demande);
        
        $demande->load(['etudiant', 'matiere.filiere', 'enseignant', 'historiques.user']);
        $enseignants = Enseignant::with('user')->get();
        
        return view('admin.demandes.show', compact('demande', 'enseignants'));
    }

    public function imputer(Request $request, Demande $demande)
    {
        $this->authorize('imputer', $demande);

        $request->validate([
            'enseignant_id' => 'required|exists:enseignants,id',
            'commentaire' => 'nullable|string|max:1000',
        ]);

        $demande->enseignant_id = $request->enseignant_id;
        if ($request->commentaire) {
            $demande->commentaire_da = $request->commentaire;
        }

        $demande->changerStatut('imputee_enseignant', Auth::user(), 
            'Demande imputée à l\'enseignant ' . $demande->enseignant->nom_complet);
        $demande->save();

        return redirect()->route('admin.demandes.show', $demande)
            ->with('success', 'Demande imputée à l\'enseignant avec succès.');
    }

    public function valider(Request $request, Demande $demande)
    {
        $request->validate([
            'action' => 'required|in:approuver,rejeter',
            'commentaire' => 'nullable|string|max:1000',
        ]);

        if ($request->commentaire) {
            $demande->commentaire_da = $request->commentaire;
        }

        if ($request->action === 'approuver') {
            // Logique d'approbation si nécessaire
            $message = 'Demande approuvée par le Directeur Académique.';
        } else {
            $demande->changerStatut('non_recevable', Auth::user(), $request->commentaire);
            $message = 'Demande rejetée par le Directeur Académique.';
        }

        $demande->save();

        return redirect()->route('admin.demandes.show', $demande)
            ->with('success', $message);
    }

    public function utilisateurs()
    {
        $users = User::with(['etudiant.filiere', 'enseignant'])
            ->orderBy('type')
            ->orderBy('name')
            ->paginate(20);

        return view('admin.utilisateurs.index', compact('users'));
    }

    public function statistiques()
    {
        $stats = [
            'total_demandes' => Demande::count(),
            'demandes_en_cours' => Demande::whereNotIn('statut', ['terminee', 'non_recevable', 'non_validee'])->count(),
            'demandes_validees' => Demande::where('statut', 'terminee')->count(),
            'demandes_rejetees' => Demande::whereIn('statut', ['non_recevable', 'non_validee'])->count(),
            'par_statut' => Demande::selectRaw('statut, COUNT(*) as count')
                ->groupBy('statut')
                ->pluck('count', 'statut')
                ->toArray(),
            'par_mois' => Demande::selectRaw('strftime("%Y", created_at) as year, strftime("%m", created_at) as month, COUNT(*) as count')
                ->groupBy('year', 'month')
                ->orderBy('year', 'desc')
                ->orderBy('month', 'desc')
                ->limit(12)
                ->get(),
        ];

        return view('admin.statistiques', compact('stats'));
    }
}