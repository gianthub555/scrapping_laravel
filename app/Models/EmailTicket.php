<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailTicket extends Model
{
    protected $fillable = ['contact_id', 'resource_id', 'resource_type', 'status', 'sent_at', 'responded_at', 'response','contact_email', 'content'];

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

    public function resource()
    {
        return $this->morphTo();
    }
}
