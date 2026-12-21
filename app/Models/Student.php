<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = [
        'student_code', 'name', 'gender', 'date_of_birth',
        'phone', 'email', 'address', 'profile_image',
    ];

    protected $casts = [
        'date_of_birth' => 'date:Y-m-d',
    ];

    public function scores(): HasMany
    {
        return $this->hasMany(StudentScore::class)->orderBy('semester');
    }

    /** Text label describing the student's academic performance. */
    public static function performanceFor(float $average, int $count): string
    {
        if ($count === 0) {
            return 'No scores yet';
        }

        return match (true) {
            $average >= 90 => 'Excellent',
            $average >= 80 => 'Very Good',
            $average >= 70 => 'Good',
            $average >= 60 => 'Satisfactory',
            $average >= 50 => 'Pass',
            default        => 'Needs Improvement',
        };
    }
}
