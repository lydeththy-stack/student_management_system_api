<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentScore extends Model
{
    // "grade" is intentionally NOT fillable: it is always calculated from the score.
    protected $fillable = ['student_id', 'subject_id', 'score', 'semester'];

    protected $casts = [
        'score' => 'float',
    ];

    protected static function booted(): void
    {
        // Automatically calculate the grade every time a score is created or updated.
        static::saving(function (StudentScore $score) {
            $score->grade = self::calculateGrade((float) $score->score);
        });
    }

    public static function calculateGrade(float $score): string
    {
        return match (true) {
            $score >= 90 => 'A',
            $score >= 80 => 'B',
            $score >= 70 => 'C',
            $score >= 60 => 'D',
            $score >= 50 => 'E',
            default      => 'F',
        };
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }
}
