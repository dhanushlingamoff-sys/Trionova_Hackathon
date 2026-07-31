<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = [
        'team_name',
        'college_name',
        'team_size',
        'order_id',
        'payment_status',
        'paid_at',
    ];

    public function members()
    {
        return $this->hasMany(Member::class);
    }
}

