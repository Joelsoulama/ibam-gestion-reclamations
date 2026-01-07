@extends('layouts.app')

@section('title', 'Statistiques - Administration')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Statistiques Globales</h1>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
</div>

<div class="row">
    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Total Demandes</h5>
                        <h2>{{ $stats['total_demandes'] }}</h2>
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
                        <h2>{{ $stats['demandes_en_cours'] }}</h2>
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
                        <h2>{{ $stats['demandes_validees'] }}</h2>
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
                        <h2>{{ $stats['demandes_rejetees'] }}</h2>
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
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Répartition par Statut</h5>
            </div>
            <div class="card-body">
                @if(isset($stats['par_statut']) && count($stats['par_statut']) > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Statut</th>
                                    <th class="text-end">Nombre</th>
                                    <th class="text-end">%</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($stats['par_statut'] as $statut => $count)
                                <tr>
                                    <td>
                                        @php
                                            $statusClass = match($statut) {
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
                                        <span class="badge bg-{{ $statusClass }}">
                                            {{ ucfirst(str_replace('_', ' ', $statut)) }}
                                        </span>
                                    </td>
                                    <td class="text-end">{{ $count }}</td>
                                    <td class="text-end">
                                        {{ $stats['total_demandes'] > 0 ? round(($count / $stats['total_demandes']) * 100, 1) : 0 }}%
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">Aucune donnée disponible</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Évolution par Mois</h5>
            </div>
            <div class="card-body">
                @if(isset($stats['par_mois']) && $stats['par_mois']->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Mois</th>
                                    <th class="text-end">Demandes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($stats['par_mois'] as $mois)
                                <tr>
                                    <td>
                                        @php
                                            $moisNoms = [
                                                '01' => 'Janvier', '02' => 'Février', '03' => 'Mars',
                                                '04' => 'Avril', '05' => 'Mai', '06' => 'Juin',
                                                '07' => 'Juillet', '08' => 'Août', '09' => 'Septembre',
                                                '10' => 'Octobre', '11' => 'Novembre', '12' => 'Décembre'
                                            ];
                                        @endphp
                                        {{ $moisNoms[$mois->month] ?? $mois->month }} {{ $mois->year }}
                                    </td>
                                    <td class="text-end">{{ $mois->count }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">Aucune donnée disponible</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Taux de Réussite</h5>
            </div>
            <div class="card-body">
                @php
                    $total = $stats['total_demandes'];
                    $validees = $stats['demandes_validees'];
                    $rejetees = $stats['demandes_rejetees'];
                    $tauxReussite = $total > 0 ? round(($validees / $total) * 100, 1) : 0;
                @endphp
                <div class="text-center">
                    <h2 class="text-success">{{ $tauxReussite }}%</h2>
                    <p class="text-muted">des demandes sont validées</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Temps de Traitement</h5>
            </div>
            <div class="card-body">
                <div class="text-center">
                    <h2 class="text-info">~3j</h2>
                    <p class="text-muted">temps moyen estimé</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.demandes.index') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-list"></i> Voir Toutes les Demandes
                    </a>
                    <a href="{{ route('admin.utilisateurs.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-users"></i> Gestion Utilisateurs
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection