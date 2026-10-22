<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SppPayment extends Model
{
    use HasFactory;

    public const DEFAULT_AMOUNT = 15000;

    public const MONTH_NAMES = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    protected $fillable = [
        'student_id',
        'invoice_number',
        'month',
        'year',
        'amount',
        'status',
        'payment_date',
        'payment_method',
        'receiver_name',
        'notes',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'month' => 'integer',
        'year' => 'integer',
        'amount' => 'integer',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function getMonthNameAttribute(): string
    {
        return self::MONTH_NAMES[$this->month] ?? 'Bulan ' . $this->month;
    }

    public function getPeriodLabelAttribute(): string
    {
        return $this->month_name . ' ' . $this->year;
    }

    public function getFormattedAmountAttribute(): string
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }

    public function isPaid(): bool
    {
        return $this->status === 'Lunas';
    }

    /**
     * Generate Nomor Kuitansi / Invoice Unik.
     * Format: SPP-YYYYMM-[ID SANTRI]-[RANDOM 4 DIGIT]
     */
    public static function generateInvoiceNumber(int $year, int $month, int $studentId): string
    {
        $monthPad = str_pad((string)$month, 2, '0', STR_PAD_LEFT);
        $studentPad = str_pad((string)$studentId, 4, '0', STR_PAD_LEFT);
        $random = strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));

        return "SPP-{$year}{$monthPad}-{$studentPad}-{$random}";
    }

    /**
     * Konversi bilangan bulat menjadi teks terbilang Bahasa Indonesia.
     * Contoh: 15000 -> "Lima Belas Ribu Rupiah"
     */
    public static function terbilang(int $nilai): string
    {
        return trim(self::penyebut($nilai)) . ' Rupiah';
    }

    private static function penyebut(int $nilai): string
    {
        $nilai = abs($nilai);
        $huruf = ['', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 'Sebelas'];
        $hasil = '';

        if ($nilai < 12) {
            $hasil = ' ' . $huruf[$nilai];
        } elseif ($nilai < 20) {
            $hasil = self::penyebut($nilai - 10) . ' Belas';
        } elseif ($nilai < 100) {
            $hasil = self::penyebut((int)($nilai / 10)) . ' Puluh' . self::penyebut($nilai % 10);
        } elseif ($nilai < 200) {
            $hasil = ' Seratus' . self::penyebut($nilai - 100);
        } elseif ($nilai < 1000) {
            $hasil = self::penyebut((int)($nilai / 100)) . ' Ratus' . self::penyebut($nilai % 100);
        } elseif ($nilai < 2000) {
            $hasil = ' Seribu' . self::penyebut($nilai - 1000);
        } elseif ($nilai < 1000000) {
            $hasil = self::penyebut((int)($nilai / 1000)) . ' Ribu' . self::penyebut($nilai % 1000);
        } elseif ($nilai < 1000000000) {
            $hasil = self::penyebut((int)($nilai / 1000000)) . ' Juta' . self::penyebut($nilai % 1000000);
        } elseif ($nilai < 1000000000000) {
            $hasil = self::penyebut((int)($nilai / 1000000000)) . ' Miliar' . self::penyebut(fmod($nilai, 1000000000));
        }

        return $hasil;
    }
}
