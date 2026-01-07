@extends('layouts.app')

@section('title', 'Dashboard Scolarité')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard Scolarité</h1>
</div>

<div class="row">
    <div class="col-md-3">
        <div class="card text-white bg-info mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Demandes Déposées</h5>
                        <h2>{{ $demandesDeposees ?? 0 }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-inbox fa-2x"></i>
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
                        <h5 class="card-title">En Vérification</h5>
                        <h2>{{ $demandesEnVerification ?? 0 }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-search fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Recevables</h5>
                        <h2>{{ $demandesRecevables ?? 0 }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-check fa-2x"></i>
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
                        <h5 class="card-title">À Transmettre</h5>
                        <h2>{{ $demandesATransmettre ?? 0 }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-paper-plane fa-2x"></i>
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
                <h5 class="card-title mb-0">Demandes Récentes à Traiter</h5>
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
                                                'deposee' => 'info',
                                                'en_verification' => 'warning',
                                                'recevable' => 'primary',
                                                default => 'secondary'
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $statusClass }}">
                                            {{ ucfirst(str_replace('_', ' ', $demande->statut)) }}
                                        </span>
                                    </td>
                                    <td>{{ $demande->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <a href="{{ route('scolarite.demandes.show', $demande) }}" class="btn btn-sm btn-outline-primary">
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
                    <a href="{{ route('scolarite.demandes.index') }}" class="btn btn-primary">
                        <i class="fas fa-list"></i> Voir Toutes les Demandes
                    </a>
                    <a href="{{ route('scolarite.demandes.index') }}?statut=deposee" class="btn btn-outline-info">
                        <i class="fas fa-inbox"></i> Demandes Déposées
                    </a>
                    <a href="{{ route('scolarite.demandes.index') }}?statut=recevable" class="btn btn-outline-primary">
                        <i class="fas fa-check"></i> Demandes Recevables
                    </a>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Processus de Vérification</h5>
            </div>
            <div class="card-body">
                <ol class="small">
                    <li>Réception de la demande</li>
                    <li>Vérification de la recevabilité</li>
                    <li>Validation ou rejet</li>
                    <li>Transmission au D.A si recevable</li>
                    <li>Correction de note si validée</li>
                    <li>Information de l'étudiant</li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection