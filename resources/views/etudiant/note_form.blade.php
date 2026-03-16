@extends('layouts.app')
@section('content')

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white fw-bold">
                    {{ isset($note) ? 'Modifier la note' : 'Ajouter une note' }}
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
                          action="{{ isset($note)
                                     ? route('notes.update', $note)
                                     : route('notes.store') }}">
                        @csrf
                        @if(isset($note))
                            @method('PUT')
                        @endif

                        <div class="mb-3">
                            <label for="matiere_id" class="form-label">Matiere</label>
                            <select name="matiere_id" id="matiere_id"
                                    class="form-select @error('matiere_id') is-invalid @enderror">
                                <option value="">-- Choisir une matiere --</option>
                                @foreach($matieres as $matiere)
                                    <option value="{{ $matiere->id }}"
                                        {{ (isset($note) && $note->matiere_id == $matiere->id)
                                           ? 'selected' : '' }}>
                                        {{ $matiere->nom }}
                                    </option>
                                @endforeach
                            </select>
                            @error('matiere_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="note" class="form-label">Note (0 a 20)</label>
                            <input type="number" name="note" id="note"
                                   min="0" max="20" step="0.25"
                                   value="{{ isset($note) ? $note->note : old('note') }}"
                                   class="form-control @error('note') is-invalid @enderror">
                            @error('note')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                {{ isset($note) ? 'Enregistrer' : 'Ajouter' }}
                            </button>
                            <a href="{{ route('dashboard') }}"
                               class="btn btn-outline-secondary">Annuler</a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
