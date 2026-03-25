<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    protected $fillable = ['name', 'table_name', 'fields' , 'route_name'];

    protected $casts = [
        'fields' => 'array',
    ];
}
