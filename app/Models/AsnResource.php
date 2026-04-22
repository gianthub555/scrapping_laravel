<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsnResource extends Model
{
    protected $fillable = [
        'rir', 'country_code', 'asn', 'count', 'allocation_date', 'status', 'info','contact_emails','nonips'
    ];

    public function contacts()
    {
        return $this->morphToMany(Contact::class, 'resource', 'contact_resource');
    }
}
