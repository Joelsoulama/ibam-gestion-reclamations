<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Demande;
use App\Models\Matiere;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class DemandeController extends Controller
{
    use AuthorizesRequests;
    public function index()
    {
        $demandes = Auth::user()->etudiant->demandes()
            ->with(['matiere.filiere', 'enseignant'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('etudiant.demandes.index', compact('demandes'));
    }

    public function create()
    {
        $matieres = Matiere::with('filiere')
            ->where('is_active', true)
            ->get();
            
        return view('etudiant.demandes.create', compact('matieres'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'objet' => 'required|string|max:255',
            'motif' => 'required|string',
            'justification' => 'required|string',
            'matiere_id' => 'required|exists:matieres,id',
            'ancienne_note' => 'nullable|numeric|min:0|max:20',
        ]);

        $demande = new Demande($request->all());
        $demande->etudiant_id = Auth::user()->etudiant->id;
        $demande->numero_demande = Demande::genererNumero();
        $demande->statut = 'brouillon';
        $demande->save();

        return redirect()->route('etudiant.demandes.show', $demande)
            ->with('success', 'Demande créée avec succès.');
    }

    public function show(Demande $demande)
    {
        $this->authorize('view', $demande);
        
        $demande->load(['matiere.filiere', 'enseignant', 'historiques.user']);
        
        return view('etudiant.demandes.show', compact('demande'));
    }

    public function edit(Demande $demande)
    {
        $this->authorize('update', $demande);
        
        if (!$demande->peutEtreModifiee()) {
            return redirect()->route('etudiant.demandes.show', $demande)
                ->with('error', 'Cette demande ne peut plus être modifiée.');
        }

        $matieres = Matiere::with('filiere')
            ->where('is_active', true)
            ->get();
            
        return view('etudiant.demandes.edit', compact('demande', 'matieres'));
    }

    public function update(Request $request, Demande $demande)
    {
        $this->authorize('update', $demande);
        
        if (!$demande->peutEtreModifiee()) {
            return redirect()->route('etudiant.demandes.show', $demande)
                ->with('error', 'Cette demande ne peut plus être modifiée.');
        }

        $request->validate([
            'objet' => 'required|string|max:255',
            'motif' => 'required|string',
            'justification' => 'required|string',
            'matiere_id' => 'required|exists:matieres,id',
            'ancienne_note' => 'nullable|numeric|min:0|max:20',
        ]);

        $demande->update($request->all());

        return redirect()->route('etudiant.demandes.show', $demande)
            ->with('success', 'Demande modifiée avec succès.');
    }

    public function deposer(Demande $demande)
    {
        $this->authorize('update', $demande);
        
        if ($demande->statut !== 'brouillon') {
            return redirect()->route('etudiant.demandes.show', $demande)
                ->with('error', 'Cette demande a déjà été déposée.');
        }

        $demande->changerStatut('deposee', Auth::user(), 'Demande déposée par l\'étudiant');
        $demande->date_depot = now();
        $demande->save();

        return redirect()->route('etudiant.demandes.show', $demande)
            ->with('success', 'Demande déposée avec succès.');
    }
}