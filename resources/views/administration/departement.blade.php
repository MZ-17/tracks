@extends('template.template')

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer">
            </button>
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

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer">
            </button>
        </div>
    @endif

    <section>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="mb-0">Gestion des départements</h1>

            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreation">
                <i class="fa-solid fa-plus"></i>
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>N°</th>
                        <th>Nom</th>
                        <th>Sigle</th>
                        <th>Description</th>
                        <th>Logo</th>
                        <th>Créé le</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($departements as $departement)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $departement->nom_departement }}
                            </td>

                            <td>
                                {{ $departement->sigle_departement ?? '-' }}
                            </td>

                            <td>
                                {{ $departement->description_departement ?? '-' }}
                            </td>

                            <td>
                                @if ($departement->logo_departement)
                                    <img src="{{ $departement->logo_departement }}"
                                        alt="{{ $departement->nom_departement }}"
                                        style="width: 50px; height: 50px; object-fit: contain;">
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                {{ $departement->created_at?->format('d/m/Y H:i') }}
                            </td>

                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                    data-bs-target="#modalEdition{{ $departement->id_departement }}">
                                    <i class="fa-solid fa-pen"></i>
                                </button>

                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                    data-bs-target="#modalSuppression{{ $departement->id_departement }}">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Aucun département enregistré.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Les modals Modifier et Supprimer sont créés pour chaque département --}}
        @foreach ($departements as $departement)
            {{-- Modal de modification --}}
            <div class="modal fade" id="modalEdition{{ $departement->id_departement }}" tabindex="-1"
                aria-labelledby="modalEditionLabel{{ $departement->id_departement }}" aria-hidden="true">

                <div class="modal-dialog">
                    <form class="modal-content" method="POST" action="{{ route('departements.update') }}">

                        @csrf
                        @method('PUT')

                        <input type="hidden" name="id_departement" value="{{ $departement->id_departement }}">

                        <div class="modal-header">
                            <h5 class="modal-title" id="modalEditionLabel{{ $departement->id_departement }}">
                                Modifier le département
                            </h5>

                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer">
                            </button>
                        </div>

                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">
                                    Nom <span class="text-danger">*</span>
                                </label>

                                <input type="text" name="nom_departement" class="form-control" maxlength="120" required
                                    value="{{ $departement->nom_departement }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Sigle
                                </label>

                                <input type="text" name="sigle_departement" class="form-control" maxlength="20"
                                    value="{{ $departement->sigle_departement }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Description
                                </label>

                                <textarea name="description_departement" class="form-control" rows="3" maxlength="255">{{ $departement->description_departement }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Logo
                                </label>

                                <input type="text" name="logo_departement" class="form-control" maxlength="255"
                                    value="{{ $departement->logo_departement }}" placeholder="URL du logo">
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                Annuler
                            </button>

                            <button type="submit" class="btn btn-warning">
                                Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Modal de suppression --}}
            <div class="modal fade" id="modalSuppression{{ $departement->id_departement }}" tabindex="-1"
                aria-labelledby="modalSuppressionLabel{{ $departement->id_departement }}" aria-hidden="true">

                <div class="modal-dialog">
                    <form class="modal-content" method="POST" action="{{ route('departements.destroy') }}">

                        @csrf
                        @method('DELETE')

                        <input type="hidden" name="id_departement" value="{{ $departement->id_departement }}">

                        <div class="modal-header">
                            <h5 class="modal-title" id="modalSuppressionLabel{{ $departement->id_departement }}">
                                Confirmer la suppression
                            </h5>

                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer">
                            </button>
                        </div>

                        <div class="modal-body">
                            <p>
                                Voulez-vous vraiment supprimer le département
                                <strong>{{ $departement->nom_departement }}</strong> ?
                            </p>

                            <p class="text-danger mb-0">
                                Cette action est irréversible.
                            </p>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                Annuler
                            </button>

                            <button type="submit" class="btn btn-danger">
                                Supprimer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach

        {{-- Modal de création --}}
        <div class="modal fade" id="modalCreation" tabindex="-1" aria-labelledby="modalCreationLabel"
            aria-hidden="true">

            <div class="modal-dialog">
                <form class="modal-content" method="POST" action="{{ route('departements.store') }}">

                    @csrf

                    <div class="modal-header">
                        <h5 class="modal-title" id="modalCreationLabel">
                            Ajouter un département
                        </h5>

                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer">
                        </button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="creation_nom_departement" class="form-label">
                                Nom <span class="text-danger">*</span>
                            </label>

                            <input type="text" id="creation_nom_departement" name="nom_departement"
                                class="form-control" maxlength="120" value="{{ old('nom_departement') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="creation_sigle_departement" class="form-label">
                                Sigle
                            </label>

                            <input type="text" id="creation_sigle_departement" name="sigle_departement"
                                class="form-control" maxlength="20" value="{{ old('sigle_departement') }}">
                        </div>

                        <div class="mb-3">
                            <label for="creation_description_departement" class="form-label">
                                Description
                            </label>

                            <textarea id="creation_description_departement" name="description_departement" class="form-control" rows="3"
                                maxlength="255">{{ old('description_departement') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="creation_logo_departement" class="form-label">
                                Logo
                            </label>

                            <input type="text" id="creation_logo_departement" name="logo_departement"
                                class="form-control" maxlength="255" value="{{ old('logo_departement') }}"
                                placeholder="URL du logo">
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Annuler
                        </button>

                        <button type="submit" class="btn btn-primary">
                            Ajouter
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
