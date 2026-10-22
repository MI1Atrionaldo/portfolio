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

    public function quizAttempts()
    {
        return $this->hasMany(StudentQuizAttempt::class);
    }

    public function totalStarsEarned(): int
    {
        return (int) $this->quizAttempts()->sum('stars_earned');
    }

    public function dailyAttendances()
    {
        return $this->hasMany(DailyAttendance::class);
    }

    public function todayAttendance()
    {
        return $this->hasOne(DailyAttendance::class)->whereDate('attendance_date', now('Asia/Jakarta')->toDateString());
    }

    public function getQrTokenAttribute(): string
    {
        return 'TPQ-SANTRI:' . $this->nis;
    }

    public function getQrCodeDataUriAttribute(): string
    {
        try {
            $options = new \chillerlan\QRCode\QROptions([
                'outputBase64' => true,
                'scale' => 6,
            ]);
            return (new \chillerlan\QRCode\QRCode($options))->render($this->qr_token);
        } catch (\Throwable $e) {
            return 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode($this->qr_token);
        }
    }

    public function sppPayments()
    {
        return $this->hasMany(SppPayment::class);
    }

    public function isSppPaid(int $month, int $year): bool
    {
        return $this->sppPayments()
            ->where('month', $month)
            ->where('year', $year)
            ->where('status', 'Lunas')
            ->exists();
    }

    public function getSppPayment(int $month, int $year): ?SppPayment
    {
        return $this->sppPayments()
            ->where('month', $month)
            ->where('year', $year)
            ->first();
    }
}
