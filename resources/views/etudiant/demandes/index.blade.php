@extends('layouts.app')

@section('title', 'Mes Demandes')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Mes Demandes de Réclamation</h1>
    <a href="{{ route('etudiant.demandes.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nouvelle Demande
    </a>
</div>

@if($demandes->count() > 0)
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>N° Demande</th>
                            <th>Objet</th>
                            <th>Matière</th>
                            <th>Statut</th>
                            <th>Date Création</th>
                            <th>Date Dépôt</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($demandes as $demande)
                        <tr>
                            <td>
                                <strong>{{ $demande->numero_demande }}</strong>
                            </td>
                            <td>{{ Str::limit($demande->objet, 50) }}</td>
                            <td>
                                {{ $demande->matiere->nom }}
                                <small class="text-muted d-block">{{ $demande->matiere->filiere->nom }}</small>
                            </td>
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
                            <td>{{ $demande->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($demande->date_depot)
                                    {{ $demande->date_depot->format('d/m/Y H:i') }}
                                @else
                                    <span class="text-muted">Non déposée</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('etudiant.demandes.show', $demande) }}" 
                                       class="btn btn-sm btn-outline-primary" title="Voir">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    @if($demande->peutEtreModifiee())
                                        <a href="{{ route('etudiant.demandes.edit', $demande) }}" 
                                           class="btn btn-sm btn-outline-warning" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    @endif
                                    
                                    @if($demande->statut === 'brouillon')
                                        <form action="{{ route('etudiant.demandes.deposer', $demande) }}" 
                                              method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-success" 
                                                    title="Déposer" 
                                                    onclick="return confirm('Êtes-vous sûr de vouloir déposer cette demande ? Elle ne pourra plus être modifiée.')">
                                                <i class="fas fa-paper-plane"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-3">
        {{ $demandes->links() }}
    </div>
@else
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
            <h5>Aucune demande trouvée</h5>
            <p class="text-muted">Vous n'avez pas encore créé de demande de réclamation.</p>
            <a href="{{ route('etudiant.demandes.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Créer ma première demande
            </a>
        </div>
    </div>
@endif

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Légende des Statuts</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6">
                        <span class="badge bg-secondary">Brouillon</span> - En cours de rédaction<br>
                        <span class="badge bg-info">Déposée</span> - Envoyée à la scolarité<br>
                        <span class="badge bg-warning">En vérification</span> - Vérifiée par la scolarité<br>
                        <span class="badge bg-primary">Recevable</span> - Acceptée par la scolarité<br>
                        <span class="badge bg-danger">Non recevable</span> - Rejetée par la scolarité
                    </div>
                    <div class="col-6">
                        <span class="badge bg-warning">Imputée enseignant</span> - Envoyée à l'enseignant<br>
                        <span class="badge bg-info">Traitée enseignant</span> - Traitée par l'enseignant<br>
                        <span class="badge bg-success">Validée</span> - Acceptée par l'enseignant<br>
                        <span class="badge bg-danger">Non validée</span> - Rejetée par l'enseignant<br>
                        <span class="badge bg-success">Terminée</span> - Note corrigée
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Statistiques</h5>
            </div>
            <div class="card-body">
                @php
                    $total = $demandes->total();
                    $brouillons = $demandes->where('statut', 'brouillon')->count();
                    $enCours = $demandes->whereNotIn('statut', ['terminee', 'non_recevable', 'non_validee', 'brouillon'])->count();
                    $terminees = $demandes->where('statut', 'terminee')->count();
                @endphp
                <p><strong>Total :</strong> {{ $total }} demandes</p>
                <p><strong>Brouillons :</strong> {{ $brouillons }}</p>
                <p><strong>En cours :</strong> {{ $enCours }}</p>
                <p><strong>Terminées :</strong> {{ $terminees }}</p>
            </div>
        </div>
    </div>
</div>
@endsection