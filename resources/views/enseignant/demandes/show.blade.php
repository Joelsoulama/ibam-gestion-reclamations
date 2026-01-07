@extends('layouts.app')

@section('title', 'Traiter Demande #' . $demande->numero_demande)

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Traiter Demande #{{ $demande->numero_demande }}</h1>
    <a href="{{ route('enseignant.demandes.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Détails de la Demande</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Étudiant :</strong></div>
                    <div class="col-sm-9">{{ $demande->etudiant->nom_complet }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Matière :</strong></div>
                    <div class="col-sm-9">{{ $demande->matiere->nom }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Objet :</strong></div>
                    <div class="col-sm-9">{{ $demande->objet }}</div>
                </div>

                @if($demande->ancienne_note)
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Ancienne note :</strong></div>
                    <div class="col-sm-9">{{ $demande->ancienne_note }}/20</div>
                </div>
                @endif

                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Motif :</strong></div>
                    <div class="col-sm-9">
                        <div class="border p-3 bg-light rounded">{{ $demande->motif }}</div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Justification :</strong></div>
                    <div class="col-sm-9">
                        <div class="border p-3 bg-light rounded">{{ $demande->justification }}</div>
                    </div>
                </div>
            </div>
        </div>

        @if($demande->statut === 'imputee_enseignant')
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Traitement de la Demande</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('enseignant.demandes.traiter', $demande) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Décision *</label>
                        <div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="decision" value="validee" id="validee" required>
                                <label class="form-check-label text-success" for="validee">
                                    <i class="fas fa-check"></i> Valider la demande
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="decision" value="non_validee" id="non_validee" required>
                                <label class="form-check-label text-danger" for="non_validee">
                                    <i class="fas fa-times"></i> Rejeter la demande
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="nouvelle_note" class="form-label">Nouvelle note proposée (si validée)</label>
                        <input type="number" class="form-control" id="nouvelle_note" name="nouvelle_note" 
                               min="0" max="20" step="0.01">
                        <div class="form-text">Note sur 20 (optionnel)</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="commentaire" class="form-label">Commentaire *</label>
                        <textarea class="form-control" id="commentaire" name="commentaire" rows="4" required
                                  placeholder="Expliquez votre décision..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check"></i> Valider ma Décision
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Statut</h5>
            </div>
            <div class="card-body">
                @php
                    $statusClass = match($demande->statut) {
                        'imputee_enseignant' => 'warning',
                        'traitee_enseignant' => 'info',
                        'validee' => 'success',
                        'non_validee' => 'danger',
                        default => 'secondary'
                    };
                @endphp
                <span class="badge bg-{{ $statusClass }} fs-6">
                    {{ ucfirst(str_replace('_', ' ', $demande->statut)) }}
                </span>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Informations</h5>
            </div>
            <div class="card-body">
                <p><strong>Date de création :</strong><br>{{ $demande->created_at->format('d/m/Y à H:i') }}</p>
                @if($demande->date_depot)
                <p><strong>Date de dépôt :</strong><br>{{ $demande->date_depot->format('d/m/Y à H:i') }}</p>
                @endif
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Conseils</h5>
            </div>
            <div class="card-body">
                <ul class="small">
                    <li>Analysez attentivement le motif</li>
                    <li>Vérifiez la justification fournie</li>
                    <li>Soyez objectif dans votre décision</li>
                    <li>Expliquez clairement votre choix</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection