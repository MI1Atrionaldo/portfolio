<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyAttendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'attendance_date',
        'scanned_at',
        'status',
        'method',
        'notes',
    ];

    protected $casts = [
        'attendance_date' => 'date',
        'scanned_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('attendance_date', now('Asia/Jakarta')->toDateString());
    }

    public function getFormattedTimeAttribute(): string
    {
        return $this->scanned_at ? $this->scanned_at->timezone('Asia/Jakarta')->format('H:i') . ' WIB' : '-';
    }
}
