@extends('layouts.app')
@section('content')

    <h2 class="fw-bold mb-4">Tableau de bord Admin</h2>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card text-center shadow-sm border-primary">
                <div class="card-body">
                    <h5 class="text-primary">Etudiants</h5>
                    <p class="display-6 fw-bold">{{ $nbEtudiants }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center shadow-sm border-success">
                <div class="card-body">
                    <h5 class="text-success">Matieres</h5>
                    <p class="display-6 fw-bold">{{ $nbMatieres }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center shadow-sm border-warning">
                <div class="card-body">
                    <h5 class="text-warning">Moyenne generale</h5>
                    <p class="display-6 fw-bold">{{ $moyenneGenerale ?? 'N/A' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header fw-bold bg-dark text-white">
            Liste des etudiants
        </div>
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Notes</th>
                        <th>Moyenne</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($etudiants as $e)
                    <tr>
                        <td>{{ $e->name }}</td>
                        <td>{{ $e->email }}</td>
                        <td>
                            <span class="badge bg-secondary">{{ $e->notes_count }}</span>
                        </td>
                        <td>
                            <span class="badge
                                {{ is_numeric($e->moyenne_calc)
                                   ? ($e->moyenne_calc >= 10 ? 'bg-success' : 'bg-danger')
                                   : 'bg-secondary' }}">
                                {{ $e->moyenne_calc }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">Aucun etudiant.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <a href="{{ route('admin.matieres.index') }}" class="btn btn-outline-primary">
        Gerer les matieres
    </a>

@endsection
