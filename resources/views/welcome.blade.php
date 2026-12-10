@extends('template.template')

@section('content')
    <section>
        <div>
            <h1>Bienvenue sur TrackS</h1>
            <p>TrackS est une application de gestion des emplois du temps et des cours pour les étudiants et les enseignants.</p>
            <p>Vous pouvez vous connecter pour accéder à votre espace personnel et gérer vos cours et emplois du temps.</p>
        </div>
        <div>
            <h2>Liste des départements</h2>
            <ul>
                @foreach ($departement as $departement)
                    <li>{{ $departement->nom_departement }}</li>
                @endforeach
            </ul>
        </div>
        <div>
            <h2>Liste des filières</h2>
            <ul>
                @foreach ($filiere as $filiere)
                    <li>{{ $filiere->nom_filiere }}</li>
                @endforeach
            </ul>
        </div>
    </section>
@endsection
