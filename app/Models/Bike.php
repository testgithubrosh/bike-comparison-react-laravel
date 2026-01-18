<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bike extends Model
{
    protected $fillable = [
    'name',
    'price',
    'interest_rate',
    'tenure',
    'image'
];
}
