@extends('layouts.app')

@section('title', 'Demande #' . $demande->numero_demande)

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Demande #{{ $demande->numero_demande }}</h1>
    <div>
        @if($demande->peutEtreModifiee())
            <a href="{{ route('etudiant.demandes.edit', $demande) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Modifier
            </a>
        @endif
        
        @if($demande->statut === 'brouillon')
            <form action="{{ route('etudiant.demandes.deposer', $demande) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-success" 
                        onclick="return confirm('Êtes-vous sûr de vouloir déposer cette demande ? Elle ne pourra plus être modifiée.')">
                    <i class="fas fa-paper-plane"></i> Déposer
                </button>
            </form>
        @endif
        
        <a href="{{ route('etudiant.demandes.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Détails de la Demande</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Numéro :</strong></div>
                    <div class="col-sm-9">{{ $demande->numero_demande }}</div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Statut :</strong></div>
                    <div class="col-sm-9">
                        @php
                            $statusClass = match($demande->statut) {
                                'brouillon' => 'secondary',
                                'deposee' => 'info',
                                'en_verification' => 'warning',
                                'recevable' => 'primary',
                                'non_recevable' => 'danger',
                                'imputee_enseignant' => 'warning',
                                'traitee_enseignant' => 'info',
                                'validee' => 'success',
                                'non_validee' => 'danger',
                                'note_corrigee' => 'success',
                                'terminee' => 'success',
                                default => 'secondary'
                            };
                        @endphp
                        <span class="badge bg-{{ $statusClass }} fs-6">
                            {{ ucfirst(str_replace('_', ' ', $demande->statut)) }}
                        </span>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Objet :</strong></div>
                    <div class="col-sm-9">{{ $demande->objet }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Matière :</strong></div>
                    <div class="col-sm-9">
                        {{ $demande->matiere->nom }}
                        <small class="text-muted">({{ $demande->matiere->filiere->nom }})</small>
                    </div>
                </div>

                @if($demande->ancienne_note)
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Ancienne note :</strong></div>
                    <div class="col-sm-9">{{ $demande->ancienne_note }}/20</div>
                </div>
                @endif

                @if($demande->nouvelle_note)
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Nouvelle note :</strong></div>
                    <div class="col-sm-9">
                        <span class="text-success fw-bold">{{ $demande->nouvelle_note }}/20</span>
                    </div>
                </div>
                @endif

                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Motif :</strong></div>
                    <div class="col-sm-9">
                        <div class="border p-3 bg-light rounded">
                            {{ $demande->motif }}
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Justification :</strong></div>
                    <div class="col-sm-9">
                        <div class="border p-3 bg-light rounded">
                            {{ $demande->justification }}
                        </div>
                    </div>
                </div>

                @if($demande->enseignant)
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Enseignant :</strong></div>
                    <div class="col-sm-9">{{ $demande->enseignant->nom_complet }}</div>
                </div>
                @endif

                @if($demande->commentaire_scolarite)
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Commentaire Scolarité :</strong></div>
                    <div class="col-sm-9">
                        <div class="border p-3 bg-info bg-opacity-10 rounded">
                            {{ $demande->commentaire_scolarite }}
                        </div>
                    </div>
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

                @if($demande->commentaire_da)
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Commentaire D.A :</strong></div>
                    <div class="col-sm-9">
                        <div class="border p-3 bg-primary bg-opacity-10 rounded">
                            {{ $demande->commentaire_da }}
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Informations</h5>
            </div>
            <div class="card-body">
                <p><strong>Date de création :</strong><br>
                   {{ $demande->created_at->format('d/m/Y à H:i') }}</p>
                
                @if($demande->date_depot)
                <p><strong>Date de dépôt :</strong><br>
                   {{ $demande->date_depot->format('d/m/Y à H:i') }}</p>
                @endif

                @if($demande->date_traitement)
                <p><strong>Date de traitement :</strong><br>
                   {{ $demande->date_traitement->format('d/m/Y à H:i') }}</p>
                @endif

                <p><strong>Dernière modification :</strong><br>
                   {{ $demande->updated_at->format('d/m/Y à H:i') }}</p>
            </div>
        </div>

        @if($demande->historiques->count() > 0)
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Historique</h5>
            </div>
            <div class="card-body">
                <div class="timeline">
                    @foreach($demande->historiques->sortByDesc('created_at') as $historique)
                    <div class="timeline-item mb-3">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-circle text-primary" style="font-size: 0.5rem;"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-1">{{ $historique->action }}</h6>
                                <p class="mb-1 small text-muted">
                                    Par {{ $historique->user->name }}
                                </p>
                                @if($historique->commentaire)
                                <p class="mb-1 small">{{ $historique->commentaire }}</p>
                                @endif
                                <small class="text-muted">
                                    {{ $historique->created_at->format('d/m/Y à H:i') }}
                                </small>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Actions Possibles</h5>
            </div>
            <div class="card-body">
                @if($demande->statut === 'brouillon')
                    <p class="text-info">
                        <i class="fas fa-info-circle"></i>
                        Vous pouvez encore modifier cette demande avant de la déposer.
                    </p>
                @elseif($demande->statut === 'deposee')
                    <p class="text-warning">
                        <i class="fas fa-clock"></i>
                        Votre demande est en attente de vérification par la scolarité.
                    </p>
                @elseif($demande->statut === 'en_verification')
                    <p class="text-info">
                        <i class="fas fa-search"></i>
                        Votre demande est en cours de vérification.
                    </p>
                @elseif($demande->statut === 'non_recevable')
                    <p class="text-danger">
                        <i class="fas fa-times-circle"></i>
                        Votre demande a été rejetée par la scolarité.
                    </p>
                @elseif(in_array($demande->statut, ['recevable', 'imputee_enseignant', 'traitee_enseignant']))
                    <p class="text-primary">
                        <i class="fas fa-cog"></i>
                        Votre demande est en cours de traitement.
                    </p>
                @elseif($demande->statut === 'validee')
                    <p class="text-success">
                        <i class="fas fa-check-circle"></i>
                        Votre demande a été validée ! La note sera corrigée.
                    </p>
                @elseif($demande->statut === 'non_validee')
                    <p class="text-danger">
                        <i class="fas fa-times-circle"></i>
                        Votre demande a été rejetée par l'enseignant.
                    </p>
                @elseif($demande->statut === 'terminee')
                    <p class="text-success">
                        <i class="fas fa-check-double"></i>
                        Processus terminé. Votre note a été corrigée.
                    </p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<style>
.timeline-item:not(:last-child)::before {
    content: '';
    position: absolute;
    left: 0.25rem;
    top: 1.5rem;
    bottom: -1rem;
    width: 2px;
    background-color: #dee2e6;
}
.timeline {
    position: relative;
}
</style>
@endsection