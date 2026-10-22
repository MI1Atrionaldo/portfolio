<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'nis',
        'name',
        'gender',
        'birthdate',
        'join_date',
        'level',
        'class',
        'guardian_name',
        'phone',
        'address',
        'status',
        'photo',
    ];

    protected $casts = [
        'birthdate' => 'date',
        'join_date' => 'date',
    ];

    /**
     * Get the student's photo URL or null.
     */
    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? asset('storage/' . $this->photo) : null;
    }

    public function user()
    {
        return $this->hasOne(User::class);
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    public function latestGrade()
    {
        return $this->hasOne(Grade::class)->latestOfMany();
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function latestAttendance()
    {
        return $this->hasOne(Attendance::class)->latestOfMany();
    }
}
