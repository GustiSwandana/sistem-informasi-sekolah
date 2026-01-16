<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolProfile extends Model
{
    protected $fillable = [
        'name',
        'npsn',
        'nss',
        'address',
        'city',
        'province',
        'phone',
        'email',
        'principal_name',
    ];
}
