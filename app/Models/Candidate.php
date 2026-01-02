<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    protected $fillable = [
        'regno',
        'name',
        'parent_name',
        'husband',
        'dob',
        'mobile',
        'whatsapp',        
        'email',
        'adhaar_no',
        'marital_status',
        'category',
        'gender'
    ];
}
