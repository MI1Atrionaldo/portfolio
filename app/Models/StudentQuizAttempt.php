<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentQuizAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'quiz_id',
        'score',
        'stars_earned',
        'correct_answers',
        'total_questions',
        'completed_at',
    ];

    protected $casts = [
        'score' => 'integer',
        'stars_earned' => 'integer',
        'correct_answers' => 'integer',
        'total_questions' => 'integer',
        'completed_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }
}
