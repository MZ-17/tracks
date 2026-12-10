<div class="mb-3">
    <label class="form-label">Prénom</label>
    <input type="text" name="name_user" class="form-control" maxlength="255"
        value="{{ $prefix === 'edition' ? $user->name_user : old('name_user') }}" required>
    @error('name_user', $prefix)<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Nom</label>
    <input type="text" name="last_name_user" class="form-control" maxlength="255"
        value="{{ $prefix === 'edition' ? $user->last_name_user : old('last_name_user') }}">
    @error('last_name_user', $prefix)<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" maxlength="255"
        value="{{ $prefix === 'edition' ? $user->email : old('email') }}" required>
    @error('email', $prefix)<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Matricule</label>
    <input type="text" name="matricule" class="form-control" maxlength="255"
        value="{{ $prefix === 'edition' ? $user->matricule : old('matricule') }}">
    @error('matricule', $prefix)<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Téléphone</label>
    <input type="text" name="phone_number" class="form-control" maxlength="30"
        value="{{ $prefix === 'edition' ? $user->phone_number : old('phone_number') }}" required>
    @error('phone_number', $prefix)<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Date de naissance</label>
    <input type="date" name="date_of_birth" class="form-control"
        value="{{ $prefix === 'edition' ? $user->date_of_birth?->format('Y-m-d') : old('date_of_birth') }}" required>
    @error('date_of_birth', $prefix)<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Sexe</label>
    <select name="sexe" class="form-select" required>
        @foreach (['M' => 'Masculin', 'F' => 'Féminin'] as $value => $label)
            <option value="{{ $value }}"
                @selected(($prefix === 'edition' ? $user->sexe : old('sexe')) === $value)>
                {{ $label }}
            </option>
        @endforeach
    </select>
    @error('sexe', $prefix)<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Département</label>
    <select name="id_departement" class="form-select">
        <option value="">Aucun</option>
        @foreach ($departements as $departement)
            <option value="{{ $departement->id_departement }}"
                @selected(($prefix === 'edition' ? $user->id_departement : old('id_departement')) == $departement->id_departement)>
                {{ $departement->nom_departement }}
            </option>
        @endforeach
    </select>
    @error('id_departement', $prefix)<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Rôles</label>
    <select name="roles[]" class="form-select" multiple>
        @foreach ($roles as $role)
            <option value="{{ $role->id_role }}"
                @selected($prefix === 'edition'
                    ? $user->roles->contains('id_role', $role->id_role)
                    : in_array($role->id_role, old('roles', [])))>
                {{ $role->libelle }}
            </option>
        @endforeach
    </select>
    @error('roles', $prefix)<div class="text-danger">{{ $message }}</div>@enderror
</div>
