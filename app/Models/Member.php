<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    // Fields you can mass assign
    protected $fillable = [
        'team_id',
        'name',
        'phone',
        'email',
        'department',
    ];

    // Relation to Team
    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}

