@extends('layouts.app')

@section('title', 'Gestion Utilisateurs - Administration')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Gestion des Utilisateurs</h1>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
</div>

@if($users->count() > 0)
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Type</th>
                            <th>Informations</th>
                            <th>Statut</th>
                            <th>Créé le</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td><strong>{{ $user->name }}</strong></td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @php
                                    $typeClass = match($user->type) {
                                        'etudiant' => 'primary',
                                        'enseignant' => 'success',
                                        'scolarite' => 'info',
                                        'directeur_academique' => 'warning',
                                        default => 'secondary'
                                    };
                                @endphp
                                <span class="badge bg-{{ $typeClass }}">
                                    {{ ucfirst(str_replace('_', ' ', $user->type)) }}
                                </span>
                            </td>
                            <td>
                                @if($user->etudiant)
                                    <small>
                                        N° {{ $user->etudiant->numero_etudiant }}<br>
                                        {{ $user->etudiant->filiere->nom ?? 'N/A' }} - {{ $user->etudiant->niveau }}
                                    </small>
                                @elseif($user->enseignant)
                                    <small>
                                        N° {{ $user->enseignant->numero_enseignant }}<br>
                                        {{ $user->enseignant->grade }} - {{ $user->enseignant->specialite }}
                                    </small>
                                @else
                                    <small class="text-muted">-</small>
                                @endif
                            </td>
                            <td>
                                @if($user->is_active)
                                    <span class="badge bg-success">Actif</span>
                                @else
                                    <span class="badge bg-danger">Inactif</span>
                                @endif
                            </td>
                            <td>{{ $user->created_at->format('d/m/Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-3">
        {{ $users->links() }}
    </div>
@else
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="fas fa-users fa-3x text-muted mb-3"></i>
            <h5>Aucun utilisateur trouvé</h5>
        </div>
    </div>
@endif

<div class="row mt-4">
    <div class="col-md-3">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Statistiques</h5>
            </div>
            <div class="card-body">
                @php
                    $totalUsers = $users->total();
                    $etudiants = $users->where('type', 'etudiant')->count();
                    $enseignants = $users->where('type', 'enseignant')->count();
                    $scolarite = $users->where('type', 'scolarite')->count();
                    $da = $users->where('type', 'directeur_academique')->count();
                @endphp
                <p><strong>Total :</strong> {{ $totalUsers }}</p>
                <p><strong>Étudiants :</strong> {{ $etudiants }}</p>
                <p><strong>Enseignants :</strong> {{ $enseignants }}</p>
                <p><strong>Scolarité :</strong> {{ $scolarite }}</p>
                <p><strong>D.A :</strong> {{ $da }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-9">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Actions Disponibles</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    <strong>Note :</strong> La gestion complète des utilisateurs (création, modification, suppression) 
                    sera implémentée dans une version future. Actuellement, vous pouvez consulter la liste des utilisateurs existants.
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <h6>Fonctionnalités à venir :</h6>
                        <ul class="small">
                            <li>Création de nouveaux utilisateurs</li>
                            <li>Modification des profils</li>
                            <li>Activation/Désactivation des comptes</li>
                            <li>Réinitialisation des mots de passe</li>
                            <li>Gestion des rôles et permissions</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6>Actions actuelles :</h6>
                        <ul class="small">
                            <li>Consultation de la liste complète</li>
                            <li>Filtrage par type d'utilisateur</li>
                            <li>Visualisation des informations de profil</li>
                            <li>Suivi du statut des comptes</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection