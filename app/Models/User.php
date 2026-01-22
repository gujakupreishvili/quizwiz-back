<?php

namespace App\Models;

use App\Notifications\ResetPasswordNotification;
use App\Notifications\VerifyEmailNotification;
use Filament\Tables\Columns\Layout\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
	/** @use HasFactory<\Database\Factories\UserFactory> */
	use HasApiTokens, HasFactory, Notifiable;

	/**
	 * The attributes that are mass assignable.
	 *
	 * @var list<string>
	 */
	protected $fillable = [
		'name',
		'email',
		'password',
	];

	/**
	 * The attributes that should be hidden for serialization.
	 *
	 * @var list<string>
	 */
	protected $hidden = [
		'password',
		'remember_token',
	];

	/**
	 * Get the attributes that should be cast.
	 *
	 * @return array<string, string>
	 */
	protected function casts(): array
	{
		return [
			'email_verified_at' => 'datetime',
			'password'          => 'hashed',
		];
	}

	public function sendEmailVerificationNotification(): void
	{
		$this->notify(new VerifyEmailNotification());
	}

	public function sendPasswordResetNotification($token): void
	{
		$this->notify(new ResetPasswordNotification($token));
	}

	public function canAccessPanel(Panel $panel): bool
	{
		return true;
	}

	public function quizResults(): BelongsToMany
	{
		return $this->belongsToMany(Quiz::class, 'quiz_user')
			->withPivot(['score', 'max_score', 'time_taken', 'completed_at'])
			->withTimestamps();
	}
}
