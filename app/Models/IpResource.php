<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IpResource extends Model
{
   protected $fillable = [
        'rir', 'country_code', 'type', 'prefix', 'ip_count', 'cidr_prefix',
        'allocation_date', 'status', 'bgp_advertised', 'child_prefixes', 'info', 'contact_emails'
    ];

    protected $casts = [
        'child_prefixes' => 'array',
    ];

    public function contacts()
    {
        return $this->morphToMany(Contact::class, 'resource', 'contact_resource');
    }

    public function emailTickets()
    {
        return $this->morphMany(EmailTicket::class, 'resource');
    }
}
