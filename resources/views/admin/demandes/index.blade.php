@extends('layouts.app')

@section('title', 'Toutes les Demandes - Administration')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Gestion des Demandes - Administration</h1>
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
                            <th>Enseignant</th>
                            <th>Statut</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($demandes as $demande)
                        <tr>
                            <td><strong>{{ $demande->numero_demande }}</strong></td>
                            <td>{{ $demande->etudiant->nom_complet }}</td>
                            <td>{{ $demande->matiere->nom }}</td>
                            <td>{{ $demande->enseignant->nom_complet ?? 'Non assigné' }}</td>
                            <td>
                                @php
                                    $statusClass = match($demande->statut) {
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
                                    {{ ucfirst(str_replace('_', ' ', $demande->statut)) }}
                                </span>
                            </td>
                            <td>{{ $demande->created_at->format('d/m/Y') }}</td>
                            <td>
                                <a href="{{ route('admin.demandes.show', $demande) }}" 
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
            <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
            <h5>Aucune demande trouvée</h5>
        </div>
    </div>
@endif
@endsection