<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Formations extends Model
{
    use HasFactory;

    protected $table = 'formations';

    protected $fillable = [
        'slug',
        'title',
        'price',
        'excerpt',
        'description',
        'category',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'description' => 'array',
            'price' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_formations', 'formation_id', 'user_id')
            ->withTimestamps();
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    public function getFormattedPriceAttribute(): string
    {
        return number_format($this->price, 0, ',', ' ').' €';
    }
}
