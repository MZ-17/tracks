@extends('template.template')

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Veuillez corriger les erreurs suivantes :</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    <section>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="mb-0">Gestion des {{ $config['titre'] }}</h1>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreation">
                <i class="fa-solid fa-plus"></i>
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>N°</th>
                        <th>Matricule</th>
                        <th>Nom complet</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        @if ($type === 'etudiants')
                            <th>Classe</th>
                        @elseif ($type === 'parents')
                            <th>Enfants</th>
                        @else
                            <th>Département</th>
                        @endif
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $user->matricule }}</td>
                            <td>{{ $user->name_user }} {{ $user->last_name_user }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->phone_number }}</td>

                            @if ($type === 'etudiants')
                                @php $inscription = $user->inscriptions->sortByDesc('date_inscription')->first(); @endphp
                                <td>
                                    {{ $inscription?->code_classe ?? '-' }}
                                    @if ($inscription?->annee_academique)
                                        <small class="text-muted">
                                            ({{ $inscription->annee_academique->libelle_annee_academique }})
                                        </small>
                                    @endif
                                </td>
                            @elseif ($type === 'parents')
                                <td>
                                    {{ $user->enfants->map(fn ($enfant) => $enfant->name_user . ' ' . $enfant->last_name_user)->join(', ') ?: '-' }}
                                </td>
                            @else
                                <td>{{ $user->departement?->nom_departement ?? '-' }}</td>
                            @endif

                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                    data-bs-target="#modalEdition{{ $user->id_user }}">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                    data-bs-target="#modalSuppression{{ $user->id_user }}">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Aucun {{ $config['singulier'] }} enregistré.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @foreach ($users as $user)
            <div class="modal fade" id="modalEdition{{ $user->id_user }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <form class="modal-content" method="POST" action="{{ route($type . '.update') }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="id_user" value="{{ $user->id_user }}">

                        <div class="modal-header">
                            <h5 class="modal-title">Modifier le {{ $config['singulier'] }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                        </div>

                        <div class="modal-body">
                            @include('utilisateurs._champs', ['user' => $user])
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-warning">Enregistrer</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="modal fade" id="modalSuppression{{ $user->id_user }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form class="modal-content" method="POST" action="{{ route($type . '.destroy') }}">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="id_user" value="{{ $user->id_user }}">

                        <div class="modal-header">
                            <h5 class="modal-title">Confirmer la suppression</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                        </div>

                        <div class="modal-body">
                            <p>
                                Voulez-vous vraiment supprimer le {{ $config['singulier'] }}
                                <strong>{{ $user->name_user }} {{ $user->last_name_user }}</strong> ?
                            </p>
                            <p class="text-danger mb-0">Cette action est irréversible.</p>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-danger">Supprimer</button>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach

        <div class="modal fade" id="modalCreation" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <form class="modal-content" method="POST" action="{{ route($type . '.store') }}">
                    @csrf

                    <div class="modal-header">
                        <h5 class="modal-title">Ajouter un {{ $config['singulier'] }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>

                    <div class="modal-body">
                        @include('utilisateurs._champs', ['user' => null])
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Ajouter</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
