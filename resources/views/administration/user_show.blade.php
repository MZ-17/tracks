@extends('template.template')

@section('content')
    <section>
        <h1 class="mb-4">Détails de l'utilisateur</h1>
        <div class="card">
            <div class="card-body">
                <p><strong>Nom :</strong> {{ $user->name_user }} {{ $user->last_name_user }}</p>
                <p><strong>Email :</strong> {{ $user->email }}</p>
                <p><strong>Matricule :</strong> {{ $user->matricule ?? '-' }}</p>
                <p><strong>Téléphone :</strong> {{ $user->phone_number }}</p>
                <p><strong>Sexe :</strong> {{ $user->sexe }}</p>
                <p><strong>Département :</strong> {{ $user->departement?->nom_departement ?? '-' }}</p>
                <p><strong>Rôles :</strong> {{ $user->roles->pluck('libelle')->join(', ') ?: '-' }}</p>
            </div>
        </div>
        <a href="{{ route('users.index') }}" class="btn btn-secondary mt-3">Retour</a>
    </section>
@endsection
