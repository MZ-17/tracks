<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

/**
 * Class User
 *
 * @property int $id_user
 * @property string $name_user
 * @property string|null $last_name_user
 * @property string $email
 * @property string $matricule
 * @property string $phone_number
 * @property Carbon $date_of_birth
 * @property string $sexe
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property int $id_departement
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property Departement $departement
 * @property Collection|Enseigner[] $enseigners
 * @property Collection|Inscription[] $inscriptions
 * @property Collection|Notification[] $notifications
 * @property Collection|Seance[] $seances
 * @property Collection|Role[] $roles
 *
 * @package App\Models
 */
class User extends Authenticatable implements JWTSubject
{
    use HasApiTokens;
	protected $table = 'users';
	protected $primaryKey = 'id_user';

	protected $casts = [
		'date_of_birth' => 'datetime',
		'email_verified_at' => 'datetime',
		'id_departement' => 'int',
        'password' => 'hashed',
	];

	protected $hidden = [
		'password',
		'remember_token'
	];

	protected $fillable = [
		'name_user',
		'last_name_user',
		'email',
		'matricule',
		'phone_number',
		'date_of_birth',
		'sexe',
		'email_verified_at',
		'password',
		'remember_token',
		'id_departement'
	];

	// ----- JWT : méthodes imposées par l'interface JWTSubject -----

	// Valeur placée dans le champ "sub" (sujet) du jeton : l'identifiant de l'utilisateur
	public function getJWTIdentifier()
	{
		return $this->getKey();
	}

	// Informations supplémentaires ajoutées au jeton (lisibles par tous : rien de secret !)
	public function getJWTCustomClaims(): array
	{
		return ['email' => $this->email];
	}

	// ----- Relations (inchangées) -----

	public function departement()
	{
		return $this->belongsTo(Departement::class, 'id_departement');
	}

	public function enseigners()
	{
		return $this->hasMany(Enseigner::class, 'id_user');
	}

	public function inscriptions()
	{
		return $this->hasMany(Inscription::class, 'id_user');
	}

	public function notifications()
	{
		return $this->belongsToMany(Notification::class, 'notification_user', 'id_user', 'id_notif')
					->withTimestamps();
	}

	public function seances()
	{
		return $this->hasMany(Seance::class, 'id_user');
	}

	public function roles()
	{
		return $this->belongsToMany(Role::class, 'users_role', 'id_user', 'id_role')
					->withTimestamps();
	}

	public function enfants()
	{
		return $this->belongsToMany(User::class, 'parent_etudiant', 'id_parent', 'id_etudiant')
					->withTimestamps();
	}

	public function parents()
	{
		return $this->belongsToMany(User::class, 'parent_etudiant', 'id_etudiant', 'id_parent')
					->withTimestamps();
	}
}
