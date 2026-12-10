<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['reporter_id', 'handled_by', 'target_type', 'target_id', 'reason', 'description', 'status'])]
class Report extends Model
{
    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function handler()
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    // Élément signalé (offre, avis ou utilisateur) ; null s'il a été supprimé
    public function target(): Offer|Review|User|null
    {
        return match ($this->target_type) {
            'offer' => Offer::find($this->target_id),
            'review' => Review::find($this->target_id),
            'user' => User::find($this->target_id),
            default => null,
        };
    }

    public function getTargetLabelAttribute(): string
    {
        $target = $this->target();

        return match (true) {
            $target instanceof Offer => 'Offre : '.$target->title,
            $target instanceof Review => 'Avis #'.$target->id,
            $target instanceof User => 'Utilisateur : '.$target->name,
            default => 'Élément supprimé',
        };
    }
}
