<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['booking_id', 'rating', 'comment', 'is_visible'])]
class Review extends Model
{
    protected function casts(): array
    {
        return ['is_visible' => 'boolean'];
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}