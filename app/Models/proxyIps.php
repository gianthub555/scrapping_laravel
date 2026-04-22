<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class proxyIps extends Model
{
    use HasFactory;

    protected $fillable = ['url', 'ip', 'port', 'username', 'password'];
}
