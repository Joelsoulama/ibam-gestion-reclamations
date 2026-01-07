<?php

namespace App\Http\Controllers\Scolarite;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Demande;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class DemandeController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $demandes = Demande::with(['etudiant', 'matiere.filiere', 'enseignant'])
            ->whereIn('statut', ['deposee', 'en_verification', 'recevable', 'traitee_enseignant', 'validee', 'non_validee', 'note_corrigee'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('scolarite.demandes.index', compact('demandes'));
    }

    public function show(Demande $demande)
    {
        $this->authorize('view', $demande);
        
        $demande->load(['etudiant', 'matiere.filiere', 'enseignant', 'historiques.user']);
        
        return view('scolarite.demandes.show', compact('demande'));
    }

    public function verifier(Request $request, Demande $demande)
    {
        $this->authorize('verifier', $demande);

        $request->validate([
            'decision' => 'required|in:recevable,non_recevable',
            'commentaire' => 'nullable|string|max:1000',
        ]);

        if ($request->decision === 'recevable') {
            $demande->changerStatut('recevable', Auth::user(), $request->commentaire);
        } else {
            $demande->changerStatut('non_recevable', Auth::user(), $request->commentaire);
        }

        if ($request->commentaire) {
            $demande->commentaire_scolarite = $request->commentaire;
            $demande->save();
        }

        $message = $request->decision === 'recevable' 
            ? 'Demande marquée comme recevable.' 
            : 'Demande rejetée comme non recevable.';

        return redirect()->route('scolarite.demandes.show', $demande)
            ->with('success', $message);
    }

    public function transmettre(Demande $demande)
    {
        $this->authorize('verifier', $demande);

        if ($demande->statut !== 'recevable') {
            return redirect()->route('scolarite.demandes.show', $demande)
                ->with('error', 'Seules les demandes recevables peuvent être transmises.');
        }

        // La transmission se fait automatiquement quand le statut passe à "recevable"
        // Le D.A. pourra voir toutes les demandes recevables

        return redirect()->route('scolarite.demandes.show', $demande)
            ->with('success', 'Demande transmise au Directeur Académique.');
    }

    public function corrigerNote(Request $request, Demande $demande)
    {
        $request->validate([
            'nouvelle_note' => 'required|numeric|min:0|max:20',
        ]);

        if ($demande->statut !== 'validee') {
            return redirect()->route('scolarite.demandes.show', $demande)
                ->with('error', 'Seules les demandes validées peuvent avoir leur note corrigée.');
        }

        $demande->nouvelle_note = $request->nouvelle_note;
        $demande->changerStatut('note_corrigee', Auth::user(), 'Note corrigée par la scolarité');

        return redirect()->route('scolarite.demandes.show', $demande)
            ->with('success', 'Note corrigée avec succès.');
    }

    public function informer(Demande $demande)
    {
        if (!in_array($demande->statut, ['note_corrigee', 'non_validee'])) {
            return redirect()->route('scolarite.demandes.show', $demande)
                ->with('error', 'Cette demande n\'est pas prête à être finalisée.');
        }

        $demande->changerStatut('terminee', Auth::user(), 'Étudiant informé du résultat');

        return redirect()->route('scolarite.demandes.show', $demande)
            ->with('success', 'Étudiant informé. Demande terminée.');
    }
}