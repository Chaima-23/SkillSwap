<?php

namespace App\Http\Requests;

// Mêmes règles que la création ; le droit de modifier est vérifié par OfferPolicy
class UpdateOfferRequest extends StoreOfferRequest
{
}
