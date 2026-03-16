@extends('layouts.app')
@section('content')
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white fw-bold">
                     {{ isset($matiere) ? 'Modifier la matiere' : 'Ajouter une matiere' }}
                    </div>

                    <div class="card-body">
                        @if($errors->any())
                            <div class="alert alert-danger">
                                @foreach($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        @endif

                        <form method="POST"
                            action="{{ isset($matiere)
                            ? route('admin.matieres.update', $matiere)
                            : route('admin.matieres.store') }}">
                            @csrf
                            @if(isset($matiere)) @method('PUT') @endif
                            <div class="mb-3">
                                <label for="nom" class="form-label">Nom de la matiere</label>
                                <input type="text" name="nom" id="nom"
                                value="{{ isset($matiere) ? $matiere->nom : old('nom') }}"
                                class="form-control @error('nom') is-invalid @enderror"
                                placeholder="Ex: Mathematiques">
                                @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                            {{ isset($matiere) ? 'Enregistrer' : 'Creer' }}
                            </button>
                            <a href="{{ route('admin.matieres.index') }}"
                            class="btn btn-outline-secondary">Annuler</a>
                            </div>
                        </form>
                        </div>
                </div>
            </div>
        </div>
@endsection
