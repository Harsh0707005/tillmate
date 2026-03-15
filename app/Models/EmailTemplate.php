<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailTemplate extends Model
{
    protected $connection = 'saleprosaas_landlord';
    
    protected $fillable = [
        'key',
        'name',
        'subject',
        'body',
        'is_active',
    ];
}


