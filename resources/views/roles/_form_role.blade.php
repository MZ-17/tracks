@php
    $roleProtege = $role && in_array($role->libelle, [
        'etudiant',
        'enseignant',
        'responsable academique',
        'parent',
    ], true);
    $permissionsChoisies = old(
        'permissions',
        $role?->permissions->pluck('id_permission')->all() ?? [],
    );
@endphp

<div class="mb-3">
    <label class="form-label">Nom du rôle <span class="text-danger">*</span></label>
    <input type="text" name="libelle" class="form-control" maxlength="120" required
        value="{{ old('libelle', $role?->libelle) }}" @readonly($roleProtege)>
    @if ($roleProtege)
        <div class="form-text">Ce rôle est utilisé par le système et ne peut pas être renommé.</div>
    @endif
</div>

<div class="mb-2">
    <label class="form-label">Permissions accordées</label>

    @forelse ($permissions as $permission)
        <div class="form-check">
            <label class="form-check-label">
                <input type="checkbox" class="form-check-input" name="permissions[]"
                    value="{{ $permission->id_permission }}"
                    @checked(in_array($permission->id_permission, (array) $permissionsChoisies))>
                {{ $permission->libelle_permission }}
            </label>
        </div>
    @empty
        <p class="text-muted mb-0">Aucune permission disponible : créez-en une dans l’onglet « Permissions ».</p>
    @endforelse
</div>
