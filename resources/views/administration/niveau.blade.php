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
            <h1 class="mb-0">Gestion des niveaux</h1>

            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreation">
                <i class="fa-solid fa-plus"></i>
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>N°</th>
                        <th>libellé</th>
                        <th>Créé le</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($niveaux as $niveau)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $niveau->libelle_niveau }}
                            </td>

                            <td>
                                {{ $niveau->created_at?->format('d/m/Y H:i') }}
                            </td>

                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                    data-bs-target="#modalEdition{{ $niveau->id_niveau }}">
                                    <i class="fa-solid fa-pen"></i>
                                </button>

                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                    data-bs-target="#modalSuppression{{ $niveau->id_niveau }}">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Aucun niveau enregistré.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Les modals Modifier et Supprimer sont créés pour chaque niveau --}}
        @foreach ($niveaux as $niveau)
            {{-- Modal de modification --}}
            <div class="modal fade" id="modalEdition{{ $niveau->id_niveau }}" tabindex="-1"
                aria-labelledby="modalEditionLabel{{ $niveau->id_niveau }}" aria-hidden="true">

                <div class="modal-dialog">
                    <form class="modal-content" method="POST" action="{{ route('niveaux.update') }}">

                        @csrf
                        @method('PUT')

                        <input type="hidden" name="id_niveau" value="{{ $niveau->id_niveau }}">

                        <div class="modal-header">
                            <h5 class="modal-title" id="modalEditionLabel{{ $niveau->id_niveau }}">
                                Modifier le niveau
                            </h5>

                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer">
                            </button>
                        </div>

                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">
                                    Libellé <span class="text-danger">*</span>
                                </label>

                                <input type="text" name="libelle_niveau" class="form-control" maxlength="120" required
                                    value="{{ $niveau->libelle_niveau }}">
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
            <div class="modal fade" id="modalSuppression{{ $niveau->id_niveau }}" tabindex="-1"
                aria-labelledby="modalSuppressionLabel{{ $niveau->id_niveau }}" aria-hidden="true">

                <div class="modal-dialog">
                    <form class="modal-content" method="POST" action="{{ route('niveaux.destroy') }}">

                        @csrf
                        @method('DELETE')

                        <input type="hidden" name="id_niveau" value="{{ $niveau->id_niveau }}">

                        <div class="modal-header">
                            <h5 class="modal-title" id="modalSuppressionLabel{{ $niveau->id_niveau }}">
                                Confirmer la suppression
                            </h5>

                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer">
                            </button>
                        </div>

                        <div class="modal-body">
                            <p>
                                Voulez-vous vraiment supprimer le niveau
                                <strong>{{ $niveau->libelle_niveau }}</strong> ?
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
                <form class="modal-content" method="POST" action="{{ route('niveaux.store') }}">

                    @csrf

                    <div class="modal-header">
                        <h5 class="modal-title" id="modalCreationLabel">
                            Ajouter un niveau
                        </h5>

                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer">
                        </button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="creation_libelle_niveau" class="form-label">
                                Libellé <span class="text-danger">*</span>
                            </label>

                            <input type="text" id="creation_libelle_niveau" name="libelle_niveau"
                                class="form-control" maxlength="120" value="{{ old('libelle_niveau') }}" required>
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
