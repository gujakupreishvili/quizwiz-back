<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class Quiz extends Model
{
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

    protected static function booted(): void
    {
        parent::boot();

        static::addGlobalScope('user', function (Builder $builder) {
            $user = Auth::user();
            if ($user) {
                $builder->where('user_id', $user->id);
            }
        });
    }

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
}