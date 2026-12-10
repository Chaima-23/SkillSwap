<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'skill_id', 'title', 'description', 'level', 'duration', 'is_visible'])]
class Offer extends Model
{
    protected function casts(): array
    {
        return ['is_visible' => 'boolean'];
    }

    // L'enseignant
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function skill()
    {
        return $this->belongsTo(Skill::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // Avis reçus : offers -> bookings -> reviews
    public function reviews()
    {
        return $this->hasManyThrough(Review::class, Booking::class);
    }

    // Offres visibles (non masquées par l'administrateur)
    public function scopeVisible(Builder $query): void
    {
        $query->where('is_visible', true);
    }

    // Ajoute reviews_count et reviews_avg_rating (avis visibles uniquement)
    public function scopeWithRating(Builder $query): void
    {
        $visible = fn ($reviews) => $reviews->where('reviews.is_visible', true);

        $query->withCount(['reviews' => $visible])->withAvg(['reviews' => $visible], 'rating');
    }

    public function getColorAttribute(): string
    {
        return $this->skill?->category?->color ?? '#5B3DF5';
    }

    public function getCategoryNameAttribute(): string
    {
        return $this->skill?->category?->name ?? 'Autre';
    }
}
