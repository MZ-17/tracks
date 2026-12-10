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
            <h1 class="mb-0">Gestion des filières</h1>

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
                        <th>Description</th>
                        <th>Durée</th>
                        <th>Département</th>
                        <th>Créé le</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($filieres as $filiere)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $filiere->nom_filiere }}
                            </td>

                            <td>
                                {{ $filiere->description_filiere ?? '-' }}
                            </td>

                            <td>
                                {{ $filiere->duree_filiere }}
                            </td>

                            <td>
                                {{ $filiere->departement?->nom_departement ?? '-' }}
                            </td>

                            <td>
                                {{ $filiere->created_at?->format('d/m/Y H:i') }}
                            </td>

                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                    data-bs-target="#modalEdition{{ $filiere->code_filiere }}">
                                    <i class="fa-solid fa-pen"></i>
                                </button>

                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                    data-bs-target="#modalSuppression{{ $filiere->code_filiere }}">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Aucun filière enregistré.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Les modals Modifier et Supprimer sont créés pour chaque filière --}}
        @foreach ($filieres as $filiere)
            {{-- Modal de modification --}}
            <div class="modal fade" id="modalEdition{{ $filiere->code_filiere }}" tabindex="-1"
                aria-labelledby="modalEditionLabel{{ $filiere->code_filiere }}" aria-hidden="true">

                <div class="modal-dialog">
                    <form class="modal-content" method="POST" action="{{ route('filieres.update') }}" enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        <input type="hidden" name="code_filiere" value="{{ $filiere->code_filiere }}">

                        <div class="modal-header">
                            <h5 class="modal-title" id="modalEditionLabel{{ $filiere->code_filiere }}">
                                Modifier le filière
                            </h5>

                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer">
                            </button>
                        </div>

                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">
                                    Nom <span class="text-danger">*</span>
                                </label>

                                <input type="text" name="nom_filiere" class="form-control" maxlength="120" required
                                    value="{{ $filiere->nom_filiere }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Description
                                </label>

                                <input type="text" name="description_filiere" class="form-control" maxlength="20"
                                    value="{{ $filiere->description_filiere }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Durée
                                </label>

                                <input type="number" name="duree_filiere" id="duree_filiere" class="form-control"
                                    rows="3" maxlength="255" value="{{ $filiere->duree_filiere }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    département
                                </label>

                                <select class="form-select" name="id_departement" id="id_departement" required>
                                    <option value="">Sélectionner un département</option>
                                    @foreach ($departements as $departement)
                                        <option value="{{ $departement->id_departement }}"
                                            @selected($filiere->id_departement === $departement->id_departement)>
                                            {{ $departement->nom_departement }}
                                        </option>
                                    @endforeach
                                </select>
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
            <div class="modal fade" id="modalSuppression{{ $filiere->code_filiere }}" tabindex="-1"
                aria-labelledby="modalSuppressionLabel{{ $filiere->code_filiere }}" aria-hidden="true">

                <div class="modal-dialog">
                    <form class="modal-content" method="POST" action="{{ route('filieres.destroy') }}">

                        @csrf
                        @method('DELETE')

                        <input type="hidden" name="code_filiere" value="{{ $filiere->code_filiere }}">

                        <div class="modal-header">
                            <h5 class="modal-title" id="modalSuppressionLabel{{ $filiere->code_filiere }}">
                                Confirmer la suppression
                            </h5>

                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer">
                            </button>
                        </div>

                        <div class="modal-body">
                            <p>
                                Voulez-vous vraiment supprimer le filière
                                <strong>{{ $filiere->nom_filiere }}</strong> ?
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
                <form class="modal-content" method="POST" action="{{ route('filieres.store') }}">

                    @csrf

                    <div class="modal-header">
                        <h5 class="modal-title" id="modalCreationLabel">
                            Ajouter une filière
                        </h5>

                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer">
                        </button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="code_filiere" class="form-label">
                                Code de la filière <span class="text-danger">*</span>
                            </label>

                            <input type="text" id="code_filiere" name="code_filiere" class="form-control"
                                maxlength="20" value="{{ old('code_filiere') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="nom_filiere" class="form-label">
                                Nom <span class="text-danger">*</span>
                            </label>

                            <input type="text" id="nom_filiere" name="nom_filiere" class="form-control"
                                maxlength="120" value="{{ old('nom_filiere') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="description_filiere" class="form-label">
                                Description
                            </label>

                            <input type="text" id="description_filiere" name="description_filiere"
                                class="form-control" maxlength="20" value="{{ old('description_filiere') }}">
                        </div>

                        <div class="mb-3">
                            <label for="duree_filiere" class="form-label">
                                Durée
                            </label>

                            <input type="number" name="duree_filiere" id="duree_filiere" class="form-control"
                                rows="3" maxlength="255">
                        </div>

                        <div class="mb-3">
                            <label for="id_departement" class="form-label">
                                Département
                            </label>
                            <select class="form-select" name="id_departement" id="id_departement" required>
                                <option value="">Sélectionner un département</option>
                                @foreach ($departements as $departement)
                                    <option value="{{ $departement->id_departement }}"
                                        @selected((string) old('id_departement') === (string) $departement->id_departement)>
                                        {{ $departement->nom_departement }}
                                    </option>
                                @endforeach
                            </select>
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
