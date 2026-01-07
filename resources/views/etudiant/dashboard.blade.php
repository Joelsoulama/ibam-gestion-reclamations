@extends('layouts.app')

@section('title', 'Dashboard Étudiant')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h3 mb-2 text-gray-800">Tableau de Bord Étudiant</h1>
            <p class="text-muted mb-0">Bienvenue {{ auth()->user()->etudiant->prenom ?? auth()->user()->name }}, voici un aperçu de vos demandes</p>
        </div>
        <div>
            <a href="{{ route('etudiant.demandes.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Nouvelle Demande
            </a>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-file-alt text-primary fa-2x"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="text-muted small">Total Demandes</div>
                        <div class="h4 mb-0 fw-bold">{{ $totalDemandes ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-clock text-warning fa-2x"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="text-muted small">En Cours</div>
                        <div class="h4 mb-0 fw-bold">{{ $demandesEnCours ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-success bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-check text-success fa-2x"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="text-muted small">Validées</div>
                        <div class="h4 mb-0 fw-bold">{{ $demandesValidees ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-danger bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-times text-danger fa-2x"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="text-muted small">Rejetées</div>
                        <div class="h4 mb-0 fw-bold">{{ $demandesRejetees ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pb-0">
                <div class="d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0">Mes Dernières Demandes</h5>
                    <a href="{{ route('etudiant.demandes.index') }}" class="btn btn-outline-primary btn-sm">
                        Voir tout <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if(isset($dernieresDemandes) && $dernieresDemandes->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th class="border-0">N° Demande</th>
                                    <th class="border-0">Matière</th>
                                    <th class="border-0">Statut</th>
                                    <th class="border-0">Date</th>
                                    <th class="border-0">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($dernieresDemandes as $demande)
                                <tr>
                                    <td>
                                        <span class="fw-semibold text-primary">{{ $demande->numero_demande }}</span>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="fw-medium">{{ $demande->matiere->nom }}</div>
                                            <small class="text-muted">{{ $demande->matiere->filiere->nom }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $demande->statut === 'validee' ? 'success' : ($demande->statut === 'non_validee' ? 'danger' : 'warning') }} status-badge">
                                            {{ ucfirst(str_replace('_', ' ', $demande->statut)) }}
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $demande->created_at->format('d/m/Y') }}</small>
                                    </td>
                                    <td>
                                        <a href="{{ route('etudiant.demandes.show', $demande) }}" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                        <h6 class="text-muted">Aucune demande trouvée</h6>
                        <p class="text-muted small">Commencez par créer votre première demande</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0">
                <h5 class="card-title mb-0">Actions Rapides</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-3">
                    <a href="{{ route('etudiant.demandes.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i> Nouvelle Demande
                    </a>
                    <a href="{{ route('etudiant.demandes.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-list me-2"></i> Mes Demandes
                    </a>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <h5 class="card-title mb-0">Mon Profil</h5>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                        <i class="fas fa-user text-primary"></i>
                    </div>
                    <div>
                        <div class="fw-semibold">{{ auth()->user()->etudiant->nom_complet ?? 'N/A' }}</div>
                        <small class="text-muted">{{ auth()->user()->etudiant->numero_etudiant ?? 'N/A' }}</small>
                    </div>
                </div>
                <hr>
                <div class="row g-2 small">
                    <div class="col-6">
                        <div class="text-muted">Filière</div>
                        <div class="fw-medium">{{ auth()->user()->etudiant->filiere->nom ?? 'N/A' }}</div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted">Niveau</div>
                        <div class="fw-medium">{{ auth()->user()->etudiant->niveau ?? 'N/A' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection