<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donor extends Model
{
    use HasFactory;

    protected $fillable = [
        'nik',
        'name',
        'blood_type',
        'rhesus',
        'birth_date',
        'gender',
        'address',
        'phone_number',
    ];

    public function examinations()
    {
        return $this->hasMany(Examination::class);
    }
}
