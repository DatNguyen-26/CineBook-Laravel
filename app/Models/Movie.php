<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Movie extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['genre_id', 'title', 'description', 'duration', 'poster', 'release_date'];
    protected $casts = ['release_date' => 'date'];

    public function genre(): BelongsTo
    {
        return $this->belongsTo(Genre::class);
    }

    public function showtimes(): HasMany
    {
        return $this->hasMany(Showtime::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // $movie->poster_url
    public function getPosterUrlAttribute(): string
    {
        return $this->poster
            ? Storage::url($this->poster)
            : 'https://placehold.co/300x450/14172b/ffffff?text='.urlencode($this->title);
    }
}
