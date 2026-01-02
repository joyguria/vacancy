<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Education extends Model
{
    protected $table = 'educations';
    protected $fillable = [
        'candidate_id',
        'tenth',
        'twelve',
        'graduate',
        'other'
    ];

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

    protected $casts = [
        'tenth' => 'array',
        'twelve' => 'array',
        'graduate' => 'array',
        'other' => 'array',
    ];
}
