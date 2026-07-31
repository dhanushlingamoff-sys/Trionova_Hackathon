<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseRegistration extends Model
{
    protected $fillable = [
    'name',
    'email',
    'phone',
    'event',
    'order_id',
    'payment_status',
    'paid_at'
];
}