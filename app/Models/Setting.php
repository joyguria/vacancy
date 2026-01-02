<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Setting extends Model
{
    protected $fillable = [
        'candidate_id',
        'exam_medium',
        'exam_subject',
        'exam_center',
        'exam_level',
        'teaching_class',
        'institute',
        'exam_fee'
    ];

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }
}
