<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'name_ar',
        'role_ar',
        'quote_ar',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];
}
