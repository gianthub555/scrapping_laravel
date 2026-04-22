<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class leadCollections extends Model
{
    use HasFactory;

    protected $fillable = [
        'talent_id',
        'location',
        'superpowers',
        'public_name',
        'avatar',
        'approved',
        'availability_for_work',
        'external_profiles',
        'role',
        'total_info',
        'joined_date',
        'state_id'
    ];
}
