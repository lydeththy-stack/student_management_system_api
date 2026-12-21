<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ApiResponse;
use App\Http\Resources\ScoreResource;
use App\Models\Student;
use App\Models\StudentScore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StudentScoreController extends Controller
{
    use ApiResponse;

    private const DUPLICATE_MESSAGE = 'This student already has a score for this subject in this semester.';

    public function index(int $studentId): JsonResponse
    {
        $student = Student::findOrFail($studentId);
        $scores  = $student->scores()->with('subject')->get();

        return $this->success(ScoreResource::collection($scores), 'Scores retrieved successfully');
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'subject_id' => ['required', 'integer', 'exists:subjects,id'],
            'score'      => ['required', 'numeric', 'between:0,100'],
            'semester'   => ['required', 'string', 'max:50'],
        ]);

        $duplicate = StudentScore::where('student_id', $data['student_id'])
            ->where('subject_id', $data['subject_id'])
            ->where('semester', $data['semester'])
            ->exists();

        if ($duplicate) {
            return $this->error(self::DUPLICATE_MESSAGE, 422);
        }

        $score = StudentScore::create($data);
        $score->load('subject');

        return $this->success(new ScoreResource($score), 'Score added successfully', 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $score = StudentScore::findOrFail($id);

        $data = $request->validate([
            'subject_id' => ['sometimes', 'integer', 'exists:subjects,id'],
            'score'      => ['required', 'numeric', 'between:0,100'],
            'semester'   => ['required', 'string', 'max:50'],
        ]);

        $duplicate = StudentScore::where('student_id', $score->student_id)
            ->where('subject_id', $data['subject_id'] ?? $score->subject_id)
            ->where('semester', $data['semester'])
            ->where('id', '!=', $score->id)
            ->exists();

        if ($duplicate) {
            return $this->error(self::DUPLICATE_MESSAGE, 422);
        }

        $score->update($data);
        $score->load('subject');

        return $this->success(new ScoreResource($score), 'Score updated successfully');
    }

    public function destroy(int $id): JsonResponse
    {
        StudentScore::findOrFail($id)->delete();

        return $this->success(null, 'Score deleted successfully');
    }
}
