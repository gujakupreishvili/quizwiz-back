<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Quiz extends Model
{
    use HasFactory;
	protected $fillable = [
		'user_id',
		'difficulty_id',
		'title',
		'description',
		'image',
		'description',
		'duration',
	];

	protected $casts = [
		'duration' => 'integer',
	];

	public function user(): BelongsTo
	{
		return $this->belongsTo(User::class);
	}

	public function difficulty(): BelongsTo
	{
		return $this->belongsTo(Difficulty::class);
	}

	public function categories(): BelongsToMany
	{
		return $this->belongsToMany(Category::class);
	}

	public function questions(): HasMany
	{
		return $this->hasMany(Question::class);
	}

	public function results(): BelongsToMany
	{
		return $this->belongsToMany(User::class, 'quiz_user')
			->withPivot(['score', 'max_score', 'time_taken', 'completed_at'])
			->withTimestamps();
	}
}
