<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'password', 'field_of_study', 'bio', 'status', 'credits'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Offres publiées (l'utilisateur est l'enseignant)
    public function offers()
    {
        return $this->hasMany(Offer::class);
    }

    // Réservations faites en tant qu'apprenant
    public function bookings()
    {
        return $this->hasMany(Booking::class, 'learner_id');
    }

    // Réservations reçues en tant qu'enseignant (bookings -> offers -> user)
    public function receivedBookings()
    {
        return Booking::whereHas('offer', fn ($query) => $query->where('user_id', $this->id));
    }

    // Avis reçus sur mes offres
    public function receivedReviews()
    {
        return Review::whereHas('booking.offer', fn ($query) => $query->where('user_id', $this->id));
    }

    // Compétences enseignées ou à apprendre (table pivot skill_user)
    public function skills()
    {
        return $this->belongsToMany(Skill::class)->withPivot('type', 'level');
    }

    public function taughtSkills()
    {
        return $this->skills()->wherePivot('type', 'teach');
    }

    public function learnedSkills()
    {
        return $this->skills()->wherePivot('type', 'learn');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function reports()
    {
        return $this->hasMany(Report::class, 'reporter_id');
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    // Initiales pour l'avatar : "Sara Ben Ali" -> "SB"
    public function getInitialsAttribute(): string
    {
        return collect(explode(' ', trim($this->name)))->filter()->take(2)
            ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))->implode('');
    }

    // Couleur d'avatar stable, choisie selon l'identifiant
    public function getColorAttribute(): string
    {
        $colors = ['#5B3DF5', '#12C2B0', '#FF6B8B', '#3B82F6', '#FF8A4C', '#A855F7'];

        return $colors[$this->id % count($colors)];
    }
}
