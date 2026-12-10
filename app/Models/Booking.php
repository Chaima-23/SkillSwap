<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['offer_id', 'learner_id', 'scheduled_at', 'mode', 'zoom_link', 'document_title', 'document_path', 'message', 'status'])]
class Booking extends Model
{
    protected function casts(): array
    {
        return ['scheduled_at' => 'datetime'];
    }

    public function offer()
    {
        return $this->belongsTo(Offer::class);
    }

    // L'apprenant (l'enseignant se retrouve par offer->user)
    public function learner()
    {
        return $this->belongsTo(User::class, 'learner_id');
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    // L'autre personne de la séance, vue par $user (l'enseignant ou l'apprenant)
    public function personFor(User $user): User
    {
        return $user->id === $this->learner_id ? $this->offer->user : $this->learner;
    }
}
