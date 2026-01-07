@extends('layouts.app')

@section('title', 'Demandes - Scolarité')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Gestion des Demandes - Scolarité</h1>
</div>

@if($demandes->count() > 0)
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>N° Demande</th>
                            <th>Étudiant</th>
                            <th>Matière</th>
                            <th>Statut</th>
                            <th>Date Dépôt</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($demandes as $demande)
                        <tr>
                            <td><strong>{{ $demande->numero_demande }}</strong></td>
                            <td>
                                {{ $demande->etudiant->nom_complet }}
                                <small class="text-muted d-block">{{ $demande->etudiant->numero_etudiant }}</small>
                            </td>
                            <td>
                                {{ $demande->matiere->nom }}
                                <small class="text-muted d-block">{{ $demande->matiere->filiere->nom }}</small>
                            </td>
                            <td>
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
                                <span class="badge bg-{{ $statusClass }}">
                                    {{ ucfirst(str_replace('_', ' ', $demande->statut)) }}
                                </span>
                            </td>
                            <td>
                                @if($demande->date_depot)
                                    {{ $demande->date_depot->format('d/m/Y H:i') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('scolarite.demandes.show', $demande) }}" 
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i> Voir
                                </a>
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
            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
            <h5>Aucune demande à traiter</h5>
            <p class="text-muted">Il n'y a actuellement aucune demande nécessitant votre attention.</p>
        </div>
    </div>
@endif
@endsection