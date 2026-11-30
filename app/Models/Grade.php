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
        // Publikasi & Penilaian Sikap Rapor
        'is_published',
        'published_at',
        'kelakuan',
        'kerajinan',
        'kebersihan',
        'wali_kelas',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Hitung total akumulasi nilai (Jumlah Nilai).
     */
    public function getJumlahAttribute(): int
    {
        $scores = [
            $this->tilawah_membaca ?? $this->makharijul_huruf ?? 0,
            $this->menulis ?? 0,
            $this->hafalan ?? $this->hafalan_surat ?? 0,
            $this->aqidah_akhlak ?? $this->adab_akhlak ?? 0,
            $this->fiqih ?? 0,
            $this->ski ?? 0,
            $this->praktek_ibadah ?? 0,
            $this->didikan_subuh ?? 0,
        ];

        return (int) array_sum($scores);
    }

    /**
     * Hitung nilai rata-rata.
     */
    public function getRataRataAttribute(): float
    {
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

    /**
     * Konversi angka ke ucapan digit per digit (seperti pada format rapor resmi TPQ).
     * Contoh: 95 -> "Sembilan Lima", 80 -> "Delapan Nol", 673 -> "Enam Tujuh Tiga", 84 -> "Delapan Empat".
     */
    public static function terbilangDigit($number): string
    {
        if ($number === null || $number === '') {
            return '-';
        }

        $digitMap = [
            '0' => 'Nol',
            '1' => 'Satu',
            '2' => 'Dua',
            '3' => 'Tiga',
            '4' => 'Empat',
            '5' => 'Lima',
            '6' => 'Enam',
            '7' => 'Tujuh',
            '8' => 'Delapan',
            '9' => 'Sembilan',
            '.' => 'Koma',
            ',' => 'Koma',
        ];

        $str = (string) $number;
        $words = [];
        for ($i = 0; $i < strlen($str); $i++) {
            $char = $str[$i];
            if (isset($digitMap[$char])) {
                $words[] = $digitMap[$char];
            }
        }

        return count($words) > 0 ? implode(' ', $words) : '-';
    }

    /**
     * Konversi angka ke kalimat terbilang formal bahasa Indonesia.
     * Contoh: 95 -> "Sembilan Puluh Lima", 100 -> "Seratus".
     */
    public static function terbilangFormal($number): string
    {
        $number = (int) $number;
        $huruf = ['', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 'Sebelas'];

        if ($number < 12) {
            return $huruf[$number];
        } elseif ($number < 20) {
            return self::terbilangFormal($number - 10) . ' Belas';
        } elseif ($number < 100) {
            return self::terbilangFormal((int) ($number / 10)) . ' Puluh' . ($number % 10 > 0 ? ' ' . $huruf[$number % 10] : '');
        } elseif ($number < 200) {
            return 'Seratus' . ($number - 100 > 0 ? ' ' . self::terbilangFormal($number - 100) : '');
        } elseif ($number < 1000) {
            return $huruf[(int) ($number / 100)] . ' Ratus' . ($number % 100 > 0 ? ' ' . self::terbilangFormal($number % 100) : '');
        }

        return (string) $number;
    }

    /**
     * Konversi nilai angka mata pelajaran ke Catatan predikat resmi TPQ:
     * - Nilai 0 s/d 70         : Cukup
     * - Nilai di atas 70 s/d 80 : Baik
     * - Nilai 81 s/d 100       : Baik Sekali
     */
    public static function getCatatanPredikat($score): string
    {
        if ($score === null || $score === '' || $score === '-' || (float) $score <= 0) {
            return '-';
        }

        $val = (float) $score;

        if ($val > 80) {
            return 'Baik Sekali';
        } elseif ($val > 70) {
            return 'Baik';
        } else {
            return 'Cukup';
        }
    }

    /**
     * Konversi nilai rata-rata ke Catatan predikat dan huruf mutu rapor:
     * Contoh: 'Baik Sekali (A)', 'Baik (B)', 'Cukup (C)'.
     */
    public static function getCatatanRataRata($rataRata): string
    {
        if ($rataRata === null || $rataRata === '' || $rataRata === '-' || (float) $rataRata <= 0) {
            return '-';
        }

        $val = (float) $rataRata;

        if ($val > 80) {
            return 'Baik Sekali (A)';
        } elseif ($val > 70) {
            return 'Baik (B)';
        } else {
            return 'Cukup (C)';
        }
    }
}

