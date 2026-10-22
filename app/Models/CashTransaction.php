<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashTransaction extends Model
{
    use HasFactory;

    public const TYPE_IN = 'masuk';
    public const TYPE_OUT = 'keluar';

    public const INCOME_CATEGORIES = [
        'Saldo Awal Kas' => 'Saldo Awal Kas',
        'Infaq / Sedekah Jamaah' => 'Infaq / Sedekah Jamaah',
        'Donasi / Wakaf' => 'Donasi / Wakaf',
        'Bantuan Mushalla / Yayasan' => 'Bantuan Mushalla / Yayasan',
        'Pemasukan Kegiatan Santri' => 'Pemasukan Kegiatan Santri',
        'Pemasukan Lainnya' => 'Pemasukan Lainnya',
    ];

    public const EXPENSE_CATEGORIES = [
        'Beli Buku & Al-Qur\'an' => 'Beli Buku & Al-Qur\'an',
        'ATK & Kebutuhan Mengajar' => 'ATK & Kebutuhan Mengajar',
        'Perlengkapan & Sarana TPQ' => 'Perlengkapan & Sarana TPQ',
        'Honor / Bisyarah Ustadz' => 'Honor / Bisyarah Ustadz',
        'Operasional & Kebersihan' => 'Operasional & Kebersihan',
        'Konsumsi & Kegiatan' => 'Konsumsi & Kegiatan',
        'Perbaikan & Renovasi' => 'Perbaikan & Renovasi',
        'Pengeluaran Lainnya' => 'Pengeluaran Lainnya',
    ];

    protected $fillable = [
        'transaction_code',
        'type',
        'category',
        'amount',
        'transaction_date',
        'description',
        'receipt_photo',
        'pic_name',
        'recorded_by',
        'notes',
    ];

    protected $casts = [
        'transaction_date' => 'date',
        'amount' => 'integer',
    ];

    public function isIncome(): bool
    {
        return $this->type === self::TYPE_IN;
    }

    public function isExpense(): bool
    {
        return $this->type === self::TYPE_OUT;
    }

    public function getFormattedAmountAttribute(): string
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }

    public function getReceiptPhotoUrlAttribute(): ?string
    {
        return $this->receipt_photo ? asset('storage/' . $this->receipt_photo) : null;
    }

    public function scopeIncome($query)
    {
        return $query->where('type', self::TYPE_IN);
    }

    public function scopeExpense($query)
    {
        return $query->where('type', self::TYPE_OUT);
    }

    /**
     * Generate unique transaction code.
     * Format: KAS-IN-YYYYMM-XXXX atau KAS-OUT-YYYYMM-XXXX
     */
    public static function generateCode(string $type, ?string $date = null): string
    {
        $d = $date ? \Carbon\Carbon::parse($date) : now('Asia/Jakarta');
        $prefix = ($type === self::TYPE_IN) ? 'KAS-IN' : 'KAS-OUT';
        $period = $d->format('Ym');
        $random = strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));

        return "{$prefix}-{$period}-{$random}";
    }

    /**
     * Hitung total kas masuk dari iuran SPP santri (yang sudah berstatus Lunas).
     */
    public static function sppTotalIncome(?int $year = null, ?int $month = null): int
    {
        $query = SppPayment::where('status', 'Lunas');
        if ($year !== null) {
            $query->where('year', $year);
        }
        if ($month !== null) {
            $query->where('month', $month);
        }
        return (int) $query->sum('amount');
    }

    /**
     * Hitung total kas masuk dari Kas Umum (Infaq, Saldo Awal, Donasi, Bantuan).
     */
    public static function generalTotalIncome(?int $year = null, ?int $month = null): int
    {
        $query = self::where('type', self::TYPE_IN);
        if ($year !== null) {
            $query->whereYear('transaction_date', $year);
        }
        if ($month !== null) {
            $query->whereMonth('transaction_date', $month);
        }
        return (int) $query->sum('amount');
    }

    /**
     * Hitung total pengeluaran operasional TPQ (Beli barang, ATK, honor, dll).
     */
    public static function generalTotalExpense(?int $year = null, ?int $month = null): int
    {
        $query = self::where('type', self::TYPE_OUT);
        if ($year !== null) {
            $query->whereYear('transaction_date', $year);
        }
        if ($month !== null) {
            $query->whereMonth('transaction_date', $month);
        }
        return (int) $query->sum('amount');
    }

    /**
     * Hitung Total Saldo Kas Riil TPQ Keseluruhan:
     * Saldo = (Kas Masuk Umum + Iuran SPP Santri Lunas) - Kas Keluar Pengeluaran
     */
    public static function currentBalance(): int
    {
        $generalIn = (int) self::where('type', self::TYPE_IN)->sum('amount');
        $sppIn = (int) SppPayment::where('status', 'Lunas')->sum('amount');
        $generalOut = (int) self::where('type', self::TYPE_OUT)->sum('amount');

        return ($generalIn + $sppIn) - $generalOut;
    }
}
