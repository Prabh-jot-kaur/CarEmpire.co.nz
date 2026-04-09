<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $fillable = [
        'name', 'phone', 'email', 'car_make', 'car_model', 'car_year', 'car_condition', 'message', 'type'
    ];
}
