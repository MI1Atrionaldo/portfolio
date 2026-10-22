<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'learning_material_id',
        'title',
        'description',
        'level',
        'reward_stars',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'reward_stars' => 'integer',
    ];

    public function material()
    {
        return $this->belongsTo(LearningMaterial::class, 'learning_material_id');
    }

    public function questions()
    {
        return $this->hasMany(QuizQuestion::class)->orderBy('order_num');
    }

    public function attempts()
    {
        return $this->hasMany(StudentQuizAttempt::class);
    }
}
