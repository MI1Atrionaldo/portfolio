<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'bulan',
        'hadir',
        'sakit',
        'izin',
        'alpa',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function getTotalPertemuanAttribute(): int
    {
        return $this->hadir + $this->sakit + $this->izin + $this->alpa;
    }

    public function getPersentaseHadirAttribute(): float
    {
        $total = $this->total_pertemuan;
        if ($total <= 0) return 100.0;
        return round(($this->hadir / $total) * 100, 1);
    }
}
