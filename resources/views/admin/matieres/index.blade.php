@extends('layouts.app')
@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Gestion des matieres</h2>

        {{-- Bouton qui ouvre le modal d'ajout --}}
        <button type="button"
                class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#modalAjoutMatiere">
            + Ajouter une matiere
        </button>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-dark">
                    <tr><th>Nom</th><th>Nb notes</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse($matieres as $matiere)
                    <tr>
                        <td>{{ $matiere->nom }}</td>
                        <td>
                            <span class="badge bg-secondary">{{ $matiere->notes_count }}</span>
                        </td>
                        <td>
                            {{-- Bouton Modifier — ouvre le modal de modification --}}
                            <button type="button"
                                    class="btn btn-sm btn-outline-primary me-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalModifier{{ $matiere->id }}">
                                Modifier
                            </button>

                            {{-- Bouton Supprimer — ouvre le modal de confirmation --}}
                            <button type="button"
                                    class="btn btn-sm btn-outline-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalSupprimer{{ $matiere->id }}">
                                Supprimer
                            </button>
                        </td>
                    </tr>

                    {{-- ══ MODAL MODIFICATION — un par matiere ══ --}}
                    <div class="modal fade" id="modalModifier{{ $matiere->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header bg-dark text-white">
                                    <h5 class="modal-title">
                                        Modifier — {{ $matiere->nom }}
                                    </h5>
                                    <button type="button"
                                            class="btn-close btn-close-white"
                                            data-bs-dismiss="modal">
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form method="POST"
                                          action="{{ route('admin.matieres.update', $matiere) }}">
                                        @csrf
                                        @method('PUT')

                                        <div class="mb-3">
                                            <label class="form-label">Nom de la matiere</label>
                                            <input type="text"
                                                   name="nom"
                                                   value="{{ $matiere->nom }}"
                                                   class="form-control"
                                                   placeholder="Ex: Mathematiques"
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

                    {{--  MODAL SUPPRESSION — un par matiere  --}}
                    <div class="modal fade" id="modalSupprimer{{ $matiere->id }}" tabindex="-1">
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
                                    <p class="mb-1">Supprimer la matiere</p>
                                    <p class="fw-bold fs-5 text-danger">
                                        {{ $matiere->nom }}
                                    </p>
                                    @if($matiere->notes_count > 0)
                                        {{-- Avertissement si des notes sont liees --}}
                                        <div class="alert alert-warning py-2 small">
                                            Cette matiere contient
                                            <strong>{{ $matiere->notes_count }} note(s)</strong>
                                            qui seront supprimees aussi.
                                        </div>
                                    @else
                                        <p class="text-muted small">
                                            Cette action est irreversible.
                                        </p>
                                    @endif
                                </div>
                                <div class="modal-footer justify-content-center gap-2">
                                    <button type="button"
                                            class="btn btn-outline-secondary"
                                            data-bs-dismiss="modal">
                                        Annuler
                                    </button>
                                    <form method="POST"
                                          action="{{ route('admin.matieres.destroy', $matiere) }}">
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

                    @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">Aucune matiere.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary mt-3">
        Retour au tableau de bord
    </a>


    {{-- MODAL AJOUT DE MATIERE  --}}
    <div class="modal fade" id="modalAjoutMatiere" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Ajouter une matiere</h5>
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

                    <form method="POST" action="{{ route('admin.matieres.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom de la matiere</label>
                            <input type="text"
                                   name="nom" id="nom"
                                   value="{{ old('nom') }}"
                                   class="form-control @error('nom') is-invalid @enderror"
                                   placeholder="Ex: Mathematiques"
                                   required>
                            @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Creer</button>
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


    {{-- Rouvrir le modal automatiquement si erreur de validation --}}
    @if($errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var modal = new bootstrap.Modal(document.getElementById('modalAjoutMatiere'));
            modal.show();
        });
    </script>
    @endif

@endsection

