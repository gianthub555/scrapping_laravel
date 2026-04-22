<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = ['handle', 'name', 'email', 'country', 'created', 'changed'];

    public function resources()
    {
        return $this->morphToMany(IpResource::class, 'resource', 'contact_resource')
                    ->orWhereMorphTo(AsnResource::class, 'resource', 'contact_resource');
    }

    public function emailTickets()
    {
        return $this->hasMany(EmailTicket::class);
    }
}
