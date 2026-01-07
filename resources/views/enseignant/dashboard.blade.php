@extends('layouts.app')

@section('title', 'Dashboard Enseignant')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard Enseignant</h1>
</div>

<div class="row">
    <div class="col-md-3">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Demandes Imputées</h5>
                        <h2>{{ $demandesImputees ?? 0 }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-tasks fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-info mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Traitées</h5>
                        <h2>{{ $demandesTraitees ?? 0 }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Validées</h5>
                        <h2>{{ $demandesValidees ?? 0 }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-thumbs-up fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-danger mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Non Validées</h5>
                        <h2>{{ $demandesNonValidees ?? 0 }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-thumbs-down fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Demandes à Traiter</h5>
            </div>
            <div class="card-body">
                @if(isset($dernieresDemandes) && $dernieresDemandes->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>N° Demande</th>
                                    <th>Étudiant</th>
                                    <th>Matière</th>
                                    <th>Statut</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($dernieresDemandes as $demande)
                                <tr>
                                    <td>{{ $demande->numero_demande }}</td>
                                    <td>{{ $demande->etudiant->nom_complet }}</td>
                                    <td>{{ $demande->matiere->nom }}</td>
                                    <td>
                                        @php
                                            $statusClass = match($demande->statut) {
                                                'imputee_enseignant' => 'warning',
                                                'traitee_enseignant' => 'info',
                                                'validee' => 'success',
                                                'non_validee' => 'danger',
                                                default => 'secondary'
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $statusClass }}">
                                            {{ ucfirst(str_replace('_', ' ', $demande->statut)) }}
                                        </span>
                                    </td>
                                    <td>{{ $demande->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <a href="{{ route('enseignant.demandes.show', $demande) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">Aucune demande à traiter.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Actions Rapides</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('enseignant.demandes.index') }}" class="btn btn-primary">
                        <i class="fas fa-list"></i> Voir Toutes mes Demandes
                    </a>
                    <a href="{{ route('enseignant.demandes.index') }}?statut=imputee_enseignant" class="btn btn-outline-warning">
                        <i class="fas fa-tasks"></i> Demandes à Traiter
                    </a>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Informations</h5>
            </div>
            <div class="card-body">
                <p><strong>Nom :</strong> {{ auth()->user()->enseignant->nom_complet ?? 'N/A' }}</p>
                <p><strong>N° Enseignant :</strong> {{ auth()->user()->enseignant->numero_enseignant ?? 'N/A' }}</p>
                <p><strong>Grade :</strong> {{ auth()->user()->enseignant->grade ?? 'N/A' }}</p>
                <p><strong>Spécialité :</strong> {{ auth()->user()->enseignant->specialite ?? 'N/A' }}</p>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Processus de Traitement</h5>
            </div>
            <div class="card-body">
                <ol class="small">
                    <li>Réception de la demande imputée</li>
                    <li>Analyse du motif et justification</li>
                    <li>Vérification des éléments</li>
                    <li>Décision : valider ou rejeter</li>
                    <li>Ajout d'un commentaire</li>
                    <li>Retour vers la scolarité</li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection