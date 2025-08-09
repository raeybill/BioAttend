<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
    'name',
    'matric_number',
    'department',
    'level',
    'fingerprint_data',
    ];


    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
    
    public function checkIns()
    {
        return $this->hasMany(CheckIn::class);
    }

}
