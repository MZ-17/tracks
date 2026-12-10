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
            <h1 class="mb-0">Gestion des classes</h1>

            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreation">
                <i class="fa-solid fa-plus"></i>
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>N°</th>
                        <th>Nombre d'étudiant</th>
                        <th>Niveau</th>
                        <th>Créé le</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($classes as $classe)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $classe->nb_etudiant ?? '-' }}
                            </td>

                            <td>
                                {{ $classe->niveau?->libelle_niveau ?? '-' }}
                            </td>

                            <td>
                                {{ $classe->created_at?->format('d/m/Y H:i') }}
                            </td>

                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                    data-bs-target="#modalEdition{{ $classe->code_classe }}">
                                    <i class="fa-solid fa-pen"></i>
                                </button>

                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                    data-bs-target="#modalSuppression{{ $classe->code_classe }}">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Aucune classe enregistrée.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Les modals Modifier et Supprimer sont créés pour chaque classe --}}
        @foreach ($classes as $classe)
            {{-- Modal de modification --}}
            <div class="modal fade" id="modalEdition{{ $classe->code_classe }}" tabindex="-1"
                aria-labelledby="modalEditionLabel{{ $classe->code_classe }}" aria-hidden="true">

                <div class="modal-dialog">
                    <form class="modal-content" method="POST" action="{{ route('classes.update') }}" enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        <input type="hidden" name="code_classe" value="{{ $classe->code_classe }}">

                        <div class="modal-header">
                            <h5 class="modal-title" id="modalEditionLabel{{ $classe->code_classe }}">
                                Modifier la classe
                            </h5>

                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer">
                            </button>
                        </div>

                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">
                                    Nombre d'étudiant <span class="text-danger">*</span>
                                </label>

                                <input type="number" name="nb_etudiant" class="form-control" min="0" required
                                    value="{{ $classe->nb_etudiant }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Niveau
                                </label>

                                <select class="form-select" name="id_niveau" id="id_niveau">
                                    <option value="">Sélectionner un niveau</option>
                                    @foreach ($niveaux as $niveau)
                                        <option value="{{ $niveau->id_niveau }}"
                                            @selected($classe->id_niveau === $niveau->id_niveau)>
                                            {{ $niveau->libelle_niveau }}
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
            <div class="modal fade" id="modalSuppression{{ $classe->code_classe }}" tabindex="-1"
                aria-labelledby="modalSuppressionLabel{{ $classe->code_classe }}" aria-hidden="true">

                <div class="modal-dialog">
                    <form class="modal-content" method="POST" action="{{ route('classes.destroy') }}">

                        @csrf
                        @method('DELETE')

                        <input type="hidden" name="code_classe" value="{{ $classe->code_classe }}">

                        <div class="modal-header">
                            <h5 class="modal-title" id="modalSuppressionLabel{{ $classe->code_classe }}">
                                Confirmer la suppression
                            </h5>

                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer">
                            </button>
                        </div>

                        <div class="modal-body">
                            <p>
                                Voulez-vous vraiment supprimer la classe
                                <strong>{{ $classe->nb_etudiant }}</strong> ?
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
                <form class="modal-content" method="POST" action="{{ route('classes.store') }}">

                    @csrf

                    <div class="modal-header">
                        <h5 class="modal-title" id="modalCreationLabel">
                            Ajouter une classe
                        </h5>

                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer">
                        </button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="code_classe" class="form-label">
                                Code de la classe <span class="text-danger">*</span>
                            </label>

                            <input type="text" id="code_classe" name="code_classe" class="form-control"
                                maxlength="255" value="{{ old('code_classe') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="nb_etudiant" class="form-label">
                                Nombre d'étudiant <span class="text-danger">*</span>
                            </label>

                            <input type="number" id="nb_etudiant" name="nb_etudiant" class="form-control"
                                min="0" value="{{ old('nb_etudiant', 25) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="id_niveau" class="form-label">
                                Niveau <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" name="id_niveau" id="id_niveau" required>
                                <option value="">Sélectionner un niveau</option>
                                @foreach ($niveaux as $niveau)
                                    <option value="{{ $niveau->id_niveau }}"
                                        @selected((string) old('id_niveau') === (string) $niveau->id_niveau)>
                                        {{ $niveau->libelle_niveau }}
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
