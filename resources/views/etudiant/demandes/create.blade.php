@extends('layouts.app')

@section('title', 'Nouvelle Demande')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h3 mb-2">Nouvelle Demande de Réclamation</h1>
            <p class="text-muted mb-0">Remplissez soigneusement tous les champs requis</p>
        </div>
        <a href="{{ route('etudiant.demandes.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Retour
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <h5 class="card-title mb-0">
                    <i class="fas fa-edit text-primary me-2"></i>
                    Informations de la demande
                </h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('etudiant.demandes.store') }}" method="POST">
                    @csrf
                    
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="objet" class="form-label fw-semibold">Objet de la réclamation *</label>
                            <input type="text" class="form-control @error('objet') is-invalid @enderror" 
                                   id="objet" name="objet" value="{{ old('objet') }}" 
                                   placeholder="Ex: Demande de révision de note" required>
                            @error('objet')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="matiere_id" class="form-label fw-semibold">Matière concernée *</label>
                            <select class="form-select @error('matiere_id') is-invalid @enderror" 
                                    id="matiere_id" name="matiere_id" required>
                                <option value="">Sélectionnez une matière</option>
                                @foreach($matieres as $matiere)
                                    <option value="{{ $matiere->id }}" {{ old('matiere_id') == $matiere->id ? 'selected' : '' }}>
                                        {{ $matiere->nom }} ({{ $matiere->filiere->nom }})
                                    </option>
                                @endforeach
                            </select>
                            @error('matiere_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="ancienne_note" class="form-label fw-semibold">Ancienne note</label>
                            <div class="input-group">
                                <input type="number" class="form-control @error('ancienne_note') is-invalid @enderror" 
                                       id="ancienne_note" name="ancienne_note" value="{{ old('ancienne_note') }}" 
                                       min="0" max="20" step="0.01" placeholder="0.00">
                                <span class="input-group-text">/20</span>
                            </div>
                            @error('ancienne_note')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Optionnel - Note actuelle si connue</div>
                        </div>

                        <div class="col-12">
                            <label for="motif" class="form-label fw-semibold">Motif de la réclamation *</label>
                            <textarea class="form-control @error('motif') is-invalid @enderror" 
                                      id="motif" name="motif" rows="4" required 
                                      placeholder="Décrivez clairement le motif de votre réclamation...">{{ old('motif') }}</textarea>
                            @error('motif')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="justification" class="form-label fw-semibold">Justification *</label>
                            <textarea class="form-control @error('justification') is-invalid @enderror" 
                                      id="justification" name="justification" rows="4" required
                                      placeholder="Fournissez les éléments qui justifient votre demande...">{{ old('justification') }}</textarea>
                            @error('justification')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-2"></i>Enregistrer en Brouillon
                        </button>
                        <a href="{{ route('etudiant.demandes.index') }}" class="btn btn-outline-secondary px-4">
                            <i class="fas fa-times me-2"></i>Annuler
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
                <h6>Processus de traitement :</h6>
                <ol class="small">
                    <li>Rédaction de la demande</li>
                    <li>Dépôt à la scolarité</li>
                    <li>Vérification par la scolarité</li>
                    <li>Transmission au Directeur Académique</li>
                    <li>Imputation à l'enseignant</li>
                    <li>Traitement par l'enseignant</li>
                    <li>Retour et correction si validée</li>
                </ol>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Conseils</h5>
            </div>
            <div class="card-body">
                <ul class="small">
                    <li>Soyez précis dans votre motif</li>
                    <li>Fournissez des justifications claires</li>
                    <li>Vérifiez vos informations avant dépôt</li>
                    <li>Une fois déposée, la demande ne peut plus être modifiée</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection