@extends('layouts.app')

@section('title', 'Modifier Demande #' . $demande->numero_demande)

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Modifier Demande #{{ $demande->numero_demande }}</h1>
    <a href="{{ route('etudiant.demandes.show', $demande) }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('etudiant.demandes.update', $demande) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="objet" class="form-label">Objet de la réclamation *</label>
                        <input type="text" class="form-control @error('objet') is-invalid @enderror" 
                               id="objet" name="objet" value="{{ old('objet', $demande->objet) }}" required>
                        @error('objet')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="matiere_id" class="form-label">Matière concernée *</label>
                        <select class="form-select @error('matiere_id') is-invalid @enderror" 
                                id="matiere_id" name="matiere_id" required>
                            <option value="">Sélectionnez une matière</option>
                            @foreach($matieres as $matiere)
                                <option value="{{ $matiere->id }}" 
                                        {{ old('matiere_id', $demande->matiere_id) == $matiere->id ? 'selected' : '' }}>
                                    {{ $matiere->nom }} ({{ $matiere->filiere->nom }})
                                </option>
                            @endforeach
                        </select>
                        @error('matiere_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="ancienne_note" class="form-label">Ancienne note (optionnel)</label>
                        <input type="number" class="form-control @error('ancienne_note') is-invalid @enderror" 
                               id="ancienne_note" name="ancienne_note" 
                               value="{{ old('ancienne_note', $demande->ancienne_note) }}" 
                               min="0" max="20" step="0.01">
                        @error('ancienne_note')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Note sur 20</div>
                    </div>

                    <div class="mb-3">
                        <label for="motif" class="form-label">Motif de la réclamation *</label>
                        <textarea class="form-control @error('motif') is-invalid @enderror" 
                                  id="motif" name="motif" rows="4" required>{{ old('motif', $demande->motif) }}</textarea>
                        @error('motif')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Expliquez clairement le motif de votre réclamation</div>
                    </div>

                    <div class="mb-3">
                        <label for="justification" class="form-label">Justification *</label>
                        <textarea class="form-control @error('justification') is-invalid @enderror" 
                                  id="justification" name="justification" rows="4" required>{{ old('justification', $demande->justification) }}</textarea>
                        @error('justification')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Fournissez les éléments qui justifient votre demande</div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Enregistrer les Modifications
                        </button>
                        <a href="{{ route('etudiant.demandes.show', $demande) }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Informations</h5>
            </div>
            <div class="card-body">
                <p><strong>Numéro :</strong> {{ $demande->numero_demande }}</p>
                <p><strong>Statut :</strong> 
                   <span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $demande->statut)) }}</span>
                </p>
                <p><strong>Créée le :</strong> {{ $demande->created_at->format('d/m/Y à H:i') }}</p>
                <p><strong>Modifiée le :</strong> {{ $demande->updated_at->format('d/m/Y à H:i') }}</p>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Attention</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Important :</strong> Une fois que vous déposerez cette demande, 
                    vous ne pourrez plus la modifier.
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Conseils</h5>
            </div>
            <div class="card-body">
                <ul class="small">
                    <li>Vérifiez bien toutes les informations</li>
                    <li>Soyez précis dans votre motif</li>
                    <li>Fournissez des justifications claires</li>
                    <li>Assurez-vous que la matière est correcte</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection