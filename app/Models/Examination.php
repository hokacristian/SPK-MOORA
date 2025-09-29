<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Examination extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'donor_id',
        'petugas_id',
        'examination_date',
        'status',
        'final_score',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function donor()
    {
        return $this->belongsTo(Donor::class);
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function details()
    {
        return $this->hasMany(ExaminationDetail::class);
    }
}
