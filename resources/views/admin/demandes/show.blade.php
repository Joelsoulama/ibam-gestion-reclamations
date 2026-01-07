@extends('layouts.app')

@section('title', 'Demande #' . $demande->numero_demande . ' - Administration')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Demande #{{ $demande->numero_demande }}</h1>
    <a href="{{ route('admin.demandes.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Détails Complets</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Étudiant :</strong></div>
                    <div class="col-sm-9">{{ $demande->etudiant->nom_complet }} ({{ $demande->etudiant->numero_etudiant }})</div>
                </div>

                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Filière :</strong></div>
                    <div class="col-sm-9">{{ $demande->etudiant->filiere->nom }} - {{ $demande->etudiant->niveau }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Matière :</strong></div>
                    <div class="col-sm-9">{{ $demande->matiere->nom }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Objet :</strong></div>
                    <div class="col-sm-9">{{ $demande->objet }}</div>
                </div>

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

                @if($demande->enseignant)
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Enseignant assigné :</strong></div>
                    <div class="col-sm-9">{{ $demande->enseignant->nom_complet }}</div>
                </div>
                @endif

                @if($demande->commentaire_scolarite)
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Commentaire Scolarité :</strong></div>
                    <div class="col-sm-9">
                        <div class="border p-3 bg-info bg-opacity-10 rounded">{{ $demande->commentaire_scolarite }}</div>
                    </div>
                </div>
                @endif

                @if($demande->commentaire_enseignant)
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Commentaire Enseignant :</strong></div>
                    <div class="col-sm-9">
                        <div class="border p-3 bg-warning bg-opacity-10 rounded">{{ $demande->commentaire_enseignant }}</div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        @if($demande->statut === 'recevable' && !$demande->enseignant_id)
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Imputation à un Enseignant</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.demandes.imputer', $demande) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="enseignant_id" class="form-label">Enseignant *</label>
                        <select class="form-select" id="enseignant_id" name="enseignant_id" required>
                            <option value="">Sélectionnez un enseignant</option>
                            @foreach($enseignants as $enseignant)
                                <option value="{{ $enseignant->id }}">
                                    {{ $enseignant->nom_complet }} - {{ $enseignant->specialite }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="commentaire" class="form-label">Commentaire</label>
                        <textarea class="form-control" id="commentaire" name="commentaire" rows="3" 
                                  placeholder="Commentaire pour l'imputation (optionnel)"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Imputer à l'Enseignant
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Statut Actuel</h5>
            </div>
            <div class="card-body">
                @php
                    $statusClass = match($demande->statut) {
                        'brouillon' => 'secondary',
                        'deposee' => 'info',
                        'recevable' => 'primary',
                        'non_recevable' => 'danger',
                        'imputee_enseignant' => 'warning',
                        'validee' => 'success',
                        'non_validee' => 'danger',
                        'terminee' => 'success',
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
                <h5 class="card-title mb-0">Chronologie</h5>
            </div>
            <div class="card-body">
                <p><strong>Créée :</strong><br>{{ $demande->created_at->format('d/m/Y à H:i') }}</p>
                @if($demande->date_depot)
                <p><strong>Déposée :</strong><br>{{ $demande->date_depot->format('d/m/Y à H:i') }}</p>
                @endif
                @if($demande->date_traitement)
                <p><strong>Traitée :</strong><br>{{ $demande->date_traitement->format('d/m/Y à H:i') }}</p>
                @endif
            </div>
        </div>

        @if($demande->historiques->count() > 0)
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Historique Complet</h5>
            </div>
            <div class="card-body">
                @foreach($demande->historiques->sortByDesc('created_at') as $historique)
                <div class="mb-3">
                    <h6 class="mb-1">{{ $historique->action }}</h6>
                    <p class="mb-1 small text-muted">Par {{ $historique->user->name }}</p>
                    @if($historique->commentaire)
                    <p class="mb-1 small">{{ $historique->commentaire }}</p>
                    @endif
                    <small class="text-muted">{{ $historique->created_at->format('d/m/Y à H:i') }}</small>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection