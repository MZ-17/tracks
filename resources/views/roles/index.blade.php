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
        <h1 class="mb-4">Rôles et permissions</h1>

        <ul class="nav nav-tabs mb-4" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#onglet-roles" type="button"
                    role="tab">
                    Rôles
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#onglet-permissions" type="button"
                    role="tab">
                    Permissions
                </button>
            </li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="onglet-roles" role="tabpanel">
                <div class="d-flex justify-content-end mb-3">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                        data-bs-target="#modalCreationRole">
                        <i class="fa-solid fa-plus"></i> Nouveau rôle
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>N°</th>
                                <th>Rôle</th>
                                <th>Permissions</th>
                                <th>Utilisateurs</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($roles as $role)
                                @php
                                    $roleProtege = in_array($role->libelle, [
                                        'etudiant',
                                        'enseignant',
                                        'responsable academique',
                                        'parent',
                                    ], true);
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $role->libelle }}</td>
                                    <td>
                                        @forelse ($role->permissions as $permission)
                                            <span class="badge text-bg-secondary">{{ $permission->libelle_permission }}</span>
                                        @empty
                                            <span class="text-muted">-</span>
                                        @endforelse
                                    </td>
                                    <td>{{ $role->users_count }}</td>
                                    <td class="text-end text-nowrap">
                                        <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                            data-bs-target="#modalEditionRole{{ $role->id_role }}">
                                            <i class="fa-solid fa-pen"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                            data-bs-target="#modalSuppressionRole{{ $role->id_role }}"
                                            @disabled($roleProtege)
                                            title="{{ $roleProtege ? 'Ce rôle système ne peut pas être supprimé' : 'Supprimer le rôle' }}">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Aucun rôle enregistré.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @foreach ($roles as $role)
                    @php
                        $roleProtege = in_array($role->libelle, [
                            'etudiant',
                            'enseignant',
                            'responsable academique',
                            'parent',
                        ], true);
                    @endphp
                    <div class="modal fade" id="modalEditionRole{{ $role->id_role }}" tabindex="-1"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <form class="modal-content" method="POST" action="{{ route('roles.update') }}">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="id_role" value="{{ $role->id_role }}">

                                <div class="modal-header">
                                    <h5 class="modal-title">Modifier le rôle</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Fermer"></button>
                                </div>
                                <div class="modal-body">
                                    @include('roles._form_role', ['role' => $role])
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Annuler</button>
                                    <button type="submit" class="btn btn-warning">Enregistrer</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    @if (!$roleProtege)
                        <div class="modal fade" id="modalSuppressionRole{{ $role->id_role }}" tabindex="-1"
                            aria-hidden="true">
                            <div class="modal-dialog">
                                <form class="modal-content" method="POST" action="{{ route('roles.destroy') }}">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="id_role" value="{{ $role->id_role }}">

                                    <div class="modal-header">
                                        <h5 class="modal-title">Confirmer la suppression</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Fermer"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p>Voulez-vous vraiment supprimer le rôle <strong>{{ $role->libelle }}</strong> ?</p>
                                        <p class="text-danger mb-0">Cette action est irréversible.</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Annuler</button>
                                        <button type="submit" class="btn btn-danger">Supprimer</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif
                @endforeach

                <div class="modal fade" id="modalCreationRole" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <form class="modal-content" method="POST" action="{{ route('roles.store') }}">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title">Ajouter un rôle</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Fermer"></button>
                            </div>
                            <div class="modal-body">
                                @include('roles._form_role', ['role' => null])
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary"
                                    data-bs-dismiss="modal">Annuler</button>
                                <button type="submit" class="btn btn-primary">Ajouter</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="onglet-permissions" role="tabpanel">
                <div class="d-flex justify-content-end mb-3">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                        data-bs-target="#modalCreationPermission">
                        <i class="fa-solid fa-plus"></i> Nouvelle permission
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>N°</th>
                                <th>Permission</th>
                                <th>Nombre de rôles</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($permissions as $permission)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $permission->libelle_permission }}</td>
                                    <td>{{ $permission->roles_count }}</td>
                                    <td class="text-end text-nowrap">
                                        <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                            data-bs-target="#modalEditionPermission{{ $permission->id_permission }}">
                                            <i class="fa-solid fa-pen"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                            data-bs-target="#modalSuppressionPermission{{ $permission->id_permission }}">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Aucune permission enregistrée.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @foreach ($permissions as $permission)
                    <div class="modal fade" id="modalEditionPermission{{ $permission->id_permission }}" tabindex="-1"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <form class="modal-content" method="POST"
                                action="{{ route('roles.permissions.update') }}">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="id_permission" value="{{ $permission->id_permission }}">

                                <div class="modal-header">
                                    <h5 class="modal-title">Modifier la permission</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Fermer"></button>
                                </div>
                                <div class="modal-body">
                                    <label class="form-label">Nom de la permission <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="libelle_permission" class="form-control"
                                        maxlength="120" required value="{{ $permission->libelle_permission }}">
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Annuler</button>
                                    <button type="submit" class="btn btn-warning">Enregistrer</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="modal fade" id="modalSuppressionPermission{{ $permission->id_permission }}"
                        tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <form class="modal-content" method="POST"
                                action="{{ route('roles.permissions.destroy') }}">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="id_permission" value="{{ $permission->id_permission }}">

                                <div class="modal-header">
                                    <h5 class="modal-title">Confirmer la suppression</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Fermer"></button>
                                </div>
                                <div class="modal-body">
                                    <p>Voulez-vous vraiment supprimer la permission
                                        <strong>{{ $permission->libelle_permission }}</strong> ?
                                    </p>
                                    <p class="text-danger mb-0">Elle sera retirée de tous les rôles qui la possèdent.</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Annuler</button>
                                    <button type="submit" class="btn btn-danger">Supprimer</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endforeach

                <div class="modal fade" id="modalCreationPermission" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <form class="modal-content" method="POST"
                            action="{{ route('roles.permissions.store') }}">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title">Ajouter une permission</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Fermer"></button>
                            </div>
                            <div class="modal-body">
                                <label class="form-label">Nom de la permission <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="libelle_permission" class="form-control"
                                    maxlength="120" required placeholder="ex : gerer_utilisateurs"
                                    value="{{ old('libelle_permission') }}">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary"
                                    data-bs-dismiss="modal">Annuler</button>
                                <button type="submit" class="btn btn-primary">Ajouter</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
