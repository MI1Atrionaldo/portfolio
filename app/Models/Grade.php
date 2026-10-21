<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'semester',
        'makharijul_huruf',
        'tajwid',
        'kelancaran_tartil',
        'hafalan_surat',
        'adab_akhlak',
        'capaian_hafalan',
        'catatan_ustadz',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function getRataRataAttribute(): float
    {
        return round(($this->makharijul_huruf + $this->tajwid + $this->kelancaran_tartil + $this->hafalan_surat + $this->adab_akhlak) / 5, 1);
    }
}
