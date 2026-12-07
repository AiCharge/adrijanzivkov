<?php

namespace App\Models;

use App\Enums\SupporterOfferStatus;
use Database\Factories\SupporterOfferFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * A company or person who wants to cover something for the competition or the children's packages.
 * It is only an offer to talk: no money is paid through the site.
 */
class SupporterOffer extends Model
{
    /** @use HasFactory<SupporterOfferFactory> */
    use HasFactory;

    protected $attributes = [
        'status' => SupporterOfferStatus::New->value,
    ];

    protected function casts(): array
    {
        return [
            'interests' => 'array',
            'status' => SupporterOfferStatus::class,
        ];
    }
}
