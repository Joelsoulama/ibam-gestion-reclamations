@extends('layouts.app')

@section('title', 'Dashboard Directeur Académique')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard Directeur Académique</h1>
</div>

<div class="row">
    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Total Demandes</h5>
                        <h2>{{ $totalDemandes ?? 0 }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-file-alt fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">En Cours</h5>
                        <h2>{{ $demandesEnCours ?? 0 }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-clock fa-2x"></i>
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
                        <i class="fas fa-check fa-2x"></i>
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
                        <h5 class="card-title">Rejetées</h5>
                        <h2>{{ $demandesRejetees ?? 0 }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-times fa-2x"></i>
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
                <h5 class="card-title mb-0">Demandes Récentes</h5>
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
                                    <th>Enseignant</th>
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
                                    <td>{{ $demande->enseignant->nom_complet ?? 'Non assigné' }}</td>
                                    <td>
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
                                        <span class="badge bg-{{ $statusClass }}">
                                            {{ ucfirst(str_replace('_', ' ', $demande->statut)) }}
                                        </span>
                                    </td>
                                    <td>{{ $demande->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <a href="{{ route('admin.demandes.show', $demande) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">Aucune demande trouvée.</p>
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
                    <a href="{{ route('admin.demandes.index') }}" class="btn btn-primary">
                        <i class="fas fa-list"></i> Toutes les Demandes
                    </a>
                    <a href="{{ route('admin.utilisateurs.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-users"></i> Gestion Utilisateurs
                    </a>
                    <a href="{{ route('admin.statistiques') }}" class="btn btn-outline-info">
                        <i class="fas fa-chart-bar"></i> Statistiques
                    </a>
                </div>
            </div>
        </div>

        @if(isset($statistiquesStatut))
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Répartition par Statut</h5>
            </div>
            <div class="card-body">
                @foreach($statistiquesStatut as $statut => $count)
                <div class="d-flex justify-content-between mb-2">
                    <span class="small">{{ ucfirst(str_replace('_', ' ', $statut)) }}</span>
                    <span class="badge bg-secondary">{{ $count }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Vue d'Ensemble</h5>
            </div>
            <div class="card-body">
                <p class="small">
                    En tant que Directeur Académique, vous supervisez l'ensemble du processus 
                    de traitement des réclamations. Vous pouvez imputer les demandes aux enseignants 
                    et suivre leur progression.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection