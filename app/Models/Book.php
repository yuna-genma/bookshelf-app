<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'author',
        'isbn',
        'published_date',
        'description',
        'image_url'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);

    }

    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class, 'book_genre')->withTimestamps();
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function favoritedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    public function createWithGenres(User $user, array $data): self
    {
        return DB::transaction(function () use ($user, $data) {
            $book = $user->books()->create($data);

            if (!empty($data['genres'])) {
                $book->genres()->attach($data['genres']);
            }

            return $book;
        });
    }

    public function updateWithGenres(array $data): self
    {
        return DB::transaction(function () use ($data) {
            $this->update($data);

            if (array_key_exists('genres', $data)) {
                $this->genres()->sync($data['genres'] ?? []);
            }

            return $this;
        });
    }
}