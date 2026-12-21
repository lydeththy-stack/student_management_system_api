<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ApiResponse;
use App\Http\Resources\StudentResource;
use App\Models\Student;
use App\Models\StudentScore;
use App\Models\Subject;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    use ApiResponse;

    /** A student passes when their average score is 50 or higher. */
    private const PASS_MARK = 50;

    public function index(): JsonResponse
    {
        $scored = Student::withAvg('scores', 'score')
            ->withCount('scores')
            ->get()
            ->filter(fn ($s) => $s->scores_count > 0);

        $passed = $scored->filter(fn ($s) => $s->scores_avg_score >= self::PASS_MARK)->count();
        $failed = $scored->count() - $passed;

        $recent = Student::orderByDesc('id')->take(5)->get();

        return $this->success([
            'total_students'  => Student::count(),
            'total_subjects'  => Subject::count(),
            'average_score'   => round((float) StudentScore::avg('score'), 2),
            'passed_students' => $passed,
            'failed_students' => $failed,
            'recent_students' => StudentResource::collection($recent),
        ], 'Dashboard retrieved successfully');
    }
}
