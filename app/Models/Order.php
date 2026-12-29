<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'firstname',
        'email',
        'address',
        'address2',
        'city',
        'postal_code',
        'phone',
        'total',
    ];
}
