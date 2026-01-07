@extends('layouts.app')

@section('title', 'Demande #' . $demande->numero_demande . ' - Scolarité')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Demande #{{ $demande->numero_demande }}</h1>
    <a href="{{ route('scolarite.demandes.index') }}" class="btn btn-outline-secondary">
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
                    <div class="col-sm-9">
                        {{ $demande->etudiant->nom_complet }}
                        <small class="text-muted">({{ $demande->etudiant->numero_etudiant }})</small>
                    </div>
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

                @if($demande->ancienne_note)
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Ancienne note :</strong></div>
                    <div class="col-sm-9">{{ $demande->ancienne_note }}/20</div>
                </div>
                @endif

                @if($demande->commentaire_enseignant)
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Commentaire Enseignant :</strong></div>
                    <div class="col-sm-9">
                        <div class="border p-3 bg-warning bg-opacity-10 rounded">
                            {{ $demande->commentaire_enseignant }}
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        @if($demande->statut === 'deposee')
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Vérification de Recevabilité</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('scolarite.demandes.verifier', $demande) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Décision *</label>
                        <div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="decision" value="recevable" id="recevable" required>
                                <label class="form-check-label text-success" for="recevable">
                                    <i class="fas fa-check"></i> Recevable
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="decision" value="non_recevable" id="non_recevable" required>
                                <label class="form-check-label text-danger" for="non_recevable">
                                    <i class="fas fa-times"></i> Non recevable
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="commentaire" class="form-label">Commentaire</label>
                        <textarea class="form-control" id="commentaire" name="commentaire" rows="3" 
                                  placeholder="Ajoutez un commentaire (optionnel)"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check"></i> Valider la Décision
                    </button>
                </form>
            </div>
        </div>
        @endif

        @if($demande->statut === 'validee')
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Correction de Note</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('scolarite.demandes.corriger-note', $demande) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="nouvelle_note" class="form-label">Nouvelle note *</label>
                        <input type="number" class="form-control" id="nouvelle_note" name="nouvelle_note" 
                               min="0" max="20" step="0.01" required>
                        <div class="form-text">Note sur 20</div>
                    </div>
                    
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-edit"></i> Corriger la Note
                    </button>
                </form>
            </div>
        </div>
        @endif

        @if(in_array($demande->statut, ['note_corrigee', 'non_validee']))
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Finalisation</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('scolarite.demandes.informer', $demande) }}" method="POST">
                    @csrf
                    <p>La demande est prête à être finalisée. L'étudiant sera informé du résultat.</p>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Informer l'Étudiant et Terminer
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
                        'deposee' => 'info',
                        'en_verification' => 'warning',
                        'recevable' => 'primary',
                        'non_recevable' => 'danger',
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
                @if($demande->date_traitement)
                <p><strong>Date de traitement :</strong><br>{{ $demande->date_traitement->format('d/m/Y à H:i') }}</p>
                @endif
            </div>
        </div>

        @if($demande->historiques->count() > 0)
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Historique</h5>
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