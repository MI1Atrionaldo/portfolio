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
        // 8 Mata Pelajaran Kurikulum TPA / Iqro' TPQ Mushalla Al-Muttaqin
        'tilawah_membaca',
        'menulis',
        'hafalan',
        'aqidah_akhlak',
        'fiqih',
        'ski',
        'praktek_ibadah',
        'didikan_subuh',
        // Mata Pelajaran Lanjutan (Tahsin & Tahfidz)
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
        // If TPA/Iqro 8 subjects are populated, calculate average of the 8 subjects
        $tpaScores = [
            $this->tilawah_membaca,
            $this->menulis,
            $this->hafalan,
            $this->aqidah_akhlak,
            $this->fiqih,
            $this->ski,
            $this->praktek_ibadah,
            $this->didikan_subuh,
        ];

        $validTpaScores = array_filter($tpaScores, function ($val) {
            return !is_null($val);
        });

        if (count($validTpaScores) >= 4) {
            return round(array_sum($validTpaScores) / count($validTpaScores), 1);
        }

        // Fallback to Tahsin/Tahfidz subjects
        $otherScores = [
            $this->makharijul_huruf,
            $this->tajwid,
            $this->kelancaran_tartil,
            $this->hafalan_surat,
            $this->adab_akhlak,
        ];

        $validOtherScores = array_filter($otherScores, function ($val) {
            return !is_null($val);
        });

        if (count($validOtherScores) > 0) {
            return round(array_sum($validOtherScores) / count($validOtherScores), 1);
        }

        return 0.0;
    }
}
