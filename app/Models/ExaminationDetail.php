<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExaminationDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'examination_id',
        'criteria_id',
        'sub_criteria_id',
        'value',
    ];

    public function examination()
    {
        return $this->belongsTo(Examination::class);
    }

    public function criteria()
    {
        return $this->belongsTo(Criteria::class);
    }

    public function subCriteria()
    {
        return $this->belongsTo(SubCriteria::class);
    }
}
