@php
    $valeur = fn ($champ) => old($champ, $user?->getAttribute($champ));
    $inscription = $user?->inscriptions->sortByDesc('date_inscription')->first();
    $enfantsChoisis = old('enfants', $user?->enfants->pluck('id_user')->all() ?? []);
    $departementObligatoire = in_array($type, ['enseignants', 'responsables'], true);
@endphp

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Nom </label>
        <input type="text" name="name_user" class="form-control" maxlength="255" required
            value="{{ $valeur('name_user') }}">
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Prénom</label>
        <input type="text" name="last_name_user" class="form-control" maxlength="255"
            value="{{ $valeur('last_name_user') }}">
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required value="{{ $valeur('email') }}">
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Téléphone </label>
        <input type="text" name="phone_number" class="form-control" maxlength="30" required
            value="{{ $valeur('phone_number') }}">
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Date de naissance </label>
        <input type="date" name="date_of_birth" class="form-control" required
            value="{{ old('date_of_birth', $user?->date_of_birth?->format('Y-m-d')) }}">
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Sexe </label>
        <select name="sexe" class="form-select" required>
            <option value="">Sélectionner</option>
            <option value="M" @selected($valeur('sexe') === 'M')>Masculin</option>
            <option value="F" @selected($valeur('sexe') === 'F')>Féminin</option>
        </select>
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Matricule</label>
        <input type="text" name="matricule" class="form-control" maxlength="255"
            placeholder="" value="{{ $valeur('matricule') }}">
    </div>
</div>

<div class="mb-3">
    <label class="form-label">
        Mot de passe
        @if (!$user)

        @endif
    </label>
    <input type="password" name="password" class="form-control" minlength="8" autocomplete="new-password"
        @required(!$user)
        placeholder="{{ $user ? 'Laisser vide pour ne pas changer' : '8 caractères minimum' }}">
</div>

<div class="mb-3">
    <label class="form-label">
        Département
        @if ($departementObligatoire)

        @endif
    </label>
    <select name="id_departement" class="form-select" @required($departementObligatoire)>
        <option value="">Sélectionner un département</option>
        @foreach ($departements as $departement)
            <option value="{{ $departement->id_departement }}"
                @selected((string) $valeur('id_departement') === (string) $departement->id_departement)>
                {{ $departement->nom_departement }}
            </option>
        @endforeach
    </select>
</div>

@if ($type === 'etudiants')
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Classe </label>
            <select name="code_classe" class="form-select" required>
                <option value="">Sélectionner une classe</option>
                @foreach ($classes as $classe)
                    <option value="{{ $classe->code_classe }}"
                        @selected((string) ($inscription?->code_classe ?? old('code_classe')) === (string) $classe->code_classe)>
                        {{ $classe->code_classe }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Année académique </label>
            <select name="id_annee" class="form-select" required>
                <option value="">Sélectionner une année</option>
                @foreach ($annees as $annee)
                    <option value="{{ $annee->id_annee }}"
                        @selected($inscription
                            ? (string) $inscription->id_annee === (string) $annee->id_annee
                            : (string) old('id_annee', $annee->statut === 'actif' ? $annee->id_annee : '') === (string) $annee->id_annee)>
                        {{ $annee->libelle_annee_academique }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
@endif

@if ($type === 'parents')
    <div class="mb-3">
        <label class="form-label">Enfants (étudiants)</label>
        <select name="enfants[]" class="form-select" multiple size="5">
            @foreach ($etudiants as $etudiant)
                <option value="{{ $etudiant->id_user }}"
                    @selected(in_array($etudiant->id_user, (array) $enfantsChoisis))>
                    {{ $etudiant->name_user }} {{ $etudiant->last_name_user }} ({{ $etudiant->matricule }})
                </option>
            @endforeach
        </select>
        <div class="form-text">Ctrl + clic pour en sélectionner plusieurs.</div>
    </div>
@endif
