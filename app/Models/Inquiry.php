<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'location',
        'destination',
        'purpose',
        'start_date',
        'end_date',
        'travelers',
        'traveler_type',
        'accommodation',
        'services',
        'medical',
        'budget',
        'comments',
        'referral',
        'agree',
        'social_handle',
        'social_platform',
    ];

    protected $casts = [
        'purpose' => 'array',
        'services' => 'array',
        'agree' => 'boolean',
    ];
}
