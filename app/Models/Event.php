<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
        'start_datetime',
        'end_datetime',
        'status',
    ];

    public function petugas()
    {
        return $this->belongsToMany(User::class, 'event_petugas');
    }

    public function examinations()
    {
        return $this->hasMany(Examination::class);
    }
}
