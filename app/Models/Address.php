<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Address extends Model
{
    protected $fillable = [
        'candidate_id',
        'village',
        'ward_no',
        'panchayat',
        'post_office',
        'police_station',
        'block',
        'district',
        'state',
        'pin_code'
    ];

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }
}
