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
    public function getPosterUrlAttribute(): ?string
    {
        if (! $this->poster) {
            return null;
        }

        if (filter_var($this->poster, FILTER_VALIDATE_URL) && in_array(parse_url($this->poster, PHP_URL_SCHEME), ['http', 'https'], true)) {
            return $this->poster;
        }

        if (! Storage::disk('public')->exists($this->poster)) {
            return null;
        }

        return Storage::disk('public')->url($this->poster);
    }
}
