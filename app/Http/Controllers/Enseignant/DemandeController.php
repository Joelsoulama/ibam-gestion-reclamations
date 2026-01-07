<?php

namespace App\Http\Controllers\Enseignant;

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
        $enseignant = Auth::user()->enseignant;
        
        if (!$enseignant) {
            return redirect()->route('login')->with('error', 'Profil enseignant non trouvé.');
        }

        $demandes = $enseignant->demandes()
            ->with(['etudiant', 'matiere.filiere'])
            ->whereIn('statut', ['imputee_enseignant', 'traitee_enseignant'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('enseignant.demandes.index', compact('demandes'));
    }

    public function show(Demande $demande)
    {
        $this->authorize('view', $demande);
        
        $demande->load(['etudiant', 'matiere.filiere', 'enseignant', 'historiques.user']);
        
        return view('enseignant.demandes.show', compact('demande'));
    }

    public function traiter(Request $request, Demande $demande)
    {
        $this->authorize('traiter', $demande);

        $request->validate([
            'decision' => 'required|in:validee,non_validee',
            'commentaire' => 'required|string|max:1000',
            'nouvelle_note' => 'nullable|numeric|min:0|max:20',
        ]);

        // Enregistrer le commentaire de l'enseignant
        $demande->commentaire_enseignant = $request->commentaire;

        // Si la demande est validée et qu'une nouvelle note est proposée
        if ($request->decision === 'validee' && $request->nouvelle_note) {
            $demande->nouvelle_note = $request->nouvelle_note;
        }

        // Changer le statut d'abord à traitee_enseignant puis à la décision finale
        $demande->changerStatut('traitee_enseignant', Auth::user(), 'Demande traitée par l\'enseignant');
        $demande->changerStatut($request->decision, Auth::user(), $request->commentaire);
        $demande->date_traitement = now();
        $demande->save();

        $message = $request->decision === 'validee' 
            ? 'Demande validée avec succès.' 
            : 'Demande rejetée.';

        return redirect()->route('enseignant.demandes.show', $demande)
            ->with('success', $message);
    }
}