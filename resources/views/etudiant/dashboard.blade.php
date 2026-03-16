@extends('layouts.app')
@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Mes Notes — {{ auth()->user()->name }}</h2>

        {{-- Bouton qui ouvre le modal d'ajout --}}
        <button type="button"
                class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#modalAjoutNote">
            + Ajouter une note
        </button>
    </div>

    {{-- Carte moyenne --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body text-center">
            @if($moyenne !== null)
                <h4 class="text-success">
                    Moyenne generale :
                    <span class="badge{{ $moyenne >= 10 ? 'bg-success' : 'bg-danger' }}">
                        {{ $moyenne }} / 20
                    </span>
                </h4>
            @else
                <p class="text-muted mb-0">Aucune note enregistree pour le moment.</p>
            @endif
        </div>
    </div>

    {{-- Tableau des notes --}}
    @if($notes->count() > 0)
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-striped table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Matiere</th>
                            <th>Note</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($notes as $note)
                        <tr>
                            <td>{{ $note->matiere?->nom ?? 'Inconnue' }}</td>
                            <td>
                                {{-- ce qui fait que le couleur change en fonction de la note --}}
                                <span class="badge {{ $note->note >= 10 ? 'bg-success' : 'bg-danger' }}">
                                    {{ $note->note }} / 20
                                </span>
                            </td>
                            <td>{{ $note->created_at->format('d/m/Y') }}</td>
                            <td>
                                {{-- Bouton Modifier — ouvre le modal de modification --}}
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary me-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalModifier{{ $note->id }}">
                                    Modifier
                                </button>

                                {{-- Bouton Supprimer — ouvre le modal de confirmation --}}
                                <button type="button"
                                        class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalSupprimer{{ $note->id }}">
                                    Supprimer
                                </button>
                            </td>
                        </tr>

                        {{--  MODAL MODIFICATION — un par note  --}}
                        <div class="modal fade" id="modalModifier{{ $note->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title">
                                            Modifier — {{ $note->matiere?->nom }}
                                        </h5>
                                        <button type="button"
                                                class="btn-close btn-close-white"
                                                data-bs-dismiss="modal">
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <form method="POST"
                                              action="{{ route('notes.update', $note) }}">
                                            @csrf
                                            @method('PUT')

                                            <div class="mb-3">
                                                <label class="form-label">Matiere</label>
                                                <select name="matiere_id" class="form-select">
                                                    @foreach($matieres as $matiere)
                                                        <option value="{{ $matiere->id }}"
                                                            {{ $note->matiere_id == $matiere->id
                                                               ? 'selected' : '' }}>
                                                            {{ $matiere->nom }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Note (0 a 20)</label>
                                                <input type="number"
                                                       name="note"
                                                       min="0" max="20" step="0.25"
                                                       value="{{ $note->note }}"
                                                       class="form-control"
                                                       required>
                                            </div>

                                            <div class="d-flex gap-2">
                                                <button type="submit" class="btn btn-primary">
                                                    Enregistrer
                                                </button>
                                                <button type="button"
                                                        class="btn btn-outline-secondary"
                                                        data-bs-dismiss="modal">
                                                    Annuler
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- Fin modal modification --}}

                        {{-- MODAL SUPPRESSION — un par note--}}
                        {{-- C'est juste une confirmation — pas de formulaire complexe --}}
                        <div class="modal fade" id="modalSupprimer{{ $note->id }}" tabindex="-1">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header bg-danger text-white">
                                        <h5 class="modal-title">Confirmer la suppression</h5>
                                        <button type="button"
                                                class="btn-close btn-close-white"
                                                data-bs-dismiss="modal">
                                        </button>
                                    </div>
                                    <div class="modal-body text-center">
                                        <p class="mb-1">Supprimer la note de</p>
                                        <p class="fw-bold fs-5 text-danger">
                                            {{ $note->matiere?->nom }} — {{ $note->note }}/20
                                        </p>
                                        <p class="text-muted small">
                                            Cette action est irreversible.
                                        </p>
                                    </div>
                                    <div class="modal-footer justify-content-center gap-2">
                                        <button type="button"
                                                class="btn btn-outline-secondary"
                                                data-bs-dismiss="modal">
                                            Annuler
                                        </button>

                                        {{-- Le vrai formulaire de suppression --}}
                                        <form method="POST"
                                              action="{{ route('notes.destroy', $note) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">
                                                Oui, supprimer
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- Fin modal suppression --}}

                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="alert alert-info">
            Vous n'avez pas encore de notes.
        </div>
    @endif


    {{-- MODAL AJOUT DE NOTE --}}
    <div class="modal fade" id="modalAjoutNote" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Ajouter une note</h5>
                    <button type="button"
                            class="btn-close btn-close-white"
                            data-bs-dismiss="modal">
                    </button>
                </div>
                <div class="modal-body">

                    @if($errors->any())
                        <div class="alert alert-danger">
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('notes.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="matiere_id" class="form-label">Matiere</label>
                            <select name="matiere_id" id="matiere_id"
                                    class="form-select @error('matiere_id') is-invalid @enderror">
                                <option value="">-- Choisir une matiere --</option>
                                @foreach($matieres as $matiere)
                                    <option value="{{ $matiere->id }}"
                                        {{ old('matiere_id') == $matiere->id ? 'selected' : '' }}>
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
                            <input type="number"
                                   name="note" id="note"
                                   min="0" max="20" step="0.25"
                                   value="{{ old('note') }}"
                                   class="form-control @error('note') is-invalid @enderror"
                                   required>
                            @error('note')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Ajouter</button>
                            <button type="button"
                                    class="btn btn-outline-secondary"
                                    data-bs-dismiss="modal">
                                Annuler
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    {{-- Fin modal ajout --}}


    {{-- Rouvrir automatiquement le modal si erreur de validation --}}
    @if($errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var modal = new bootstrap.Modal(document.getElementById('modalAjoutNote'));
            modal.show();
        });
    </script>
    @endif

@endsection
