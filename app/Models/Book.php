<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Book extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_READING = 'reading';
    public const STATUS_READ = 'read';
    public const STATUS_ABANDONED = 'abandoned';

    protected $fillable = [
        'genre_id',
        'title',
        'author',
        'publication_year',
        'publisher',
        'status',
        'rating',
        'review',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'publication_year' => 'integer',
            'rating' => 'integer',
            'read_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function genre(): BelongsTo
    {
        return $this->belongsTo(Genre::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function scopeFilter(
        Builder $query,
        array $filters
    ): Builder {

        $search = trim($filters['search'] ?? '');

        if ($search !== '') {

            $query->where(function (Builder $subQuery) use ($search) {

                $subQuery
                    ->where('title', 'like', '%' . $search . '%')
                    ->orWhere('author', 'like', '%' . $search . '%');

            });
        }

        if (!empty($filters['genre_id'])) {
            $query->where('genre_id', $filters['genre_id']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['rating'])) {
            $query->where('rating', $filters['rating']);
        }

        return $query;
    }

}
