<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ApiResponse;
use App\Http\Resources\StudentResource;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    use ApiResponse;

    private function rules(?int $ignoreId = null): array
    {
        return [
            'student_code'  => ['required', 'string', 'max:50', Rule::unique('students', 'student_code')->ignore($ignoreId)],
            'name'          => ['required', 'string', 'max:255'],
            'gender'        => ['required', Rule::in(['Male', 'Female', 'Other'])],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'phone'         => ['required', 'string', 'max:30'],
            'email'         => ['required', 'email', 'max:255'],
            'address'       => ['required', 'string', 'max:500'],
            'profile_image' => ['nullable', 'image', 'max:4096'],
        ];
    }

    public function index(): JsonResponse
    {
        $students = Student::orderBy('name')->get();

        return $this->success(StudentResource::collection($students), 'Students retrieved successfully');
    }

    public function show(Student $student): JsonResponse
    {
        $student->load('scores.subject');

        return $this->success(new StudentResource($student), 'Student retrieved successfully');
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate($this->rules());
        unset($data['profile_image']);

        if ($request->hasFile('profile_image')) {
            $data['profile_image'] = $request->file('profile_image')->store('profiles', 'public');
        }

        $student = Student::create($data);

        return $this->success(new StudentResource($student), 'Student created successfully', 201);
    }

    public function update(Request $request, Student $student): JsonResponse
    {
        $data = $request->validate($this->rules($student->id));
        unset($data['profile_image']);

        if ($request->hasFile('profile_image')) {
            if ($student->profile_image) {
                Storage::disk('public')->delete($student->profile_image);
            }
            $data['profile_image'] = $request->file('profile_image')->store('profiles', 'public');
        }

        $student->update($data);
        $student->load('scores.subject');

        return $this->success(new StudentResource($student), 'Student updated successfully');
    }

    public function destroy(Student $student): JsonResponse
    {
        if ($student->profile_image) {
            Storage::disk('public')->delete($student->profile_image);
        }
        $student->delete(); // scores are removed by the cascade foreign key

        return $this->success(null, 'Student deleted successfully');
    }

    public function search(string $keyword): JsonResponse
    {
        $students = Student::where('name', 'like', "%{$keyword}%")
            ->orWhere('student_code', 'like', "%{$keyword}%")
            ->orderBy('name')
            ->get();

        return $this->success(StudentResource::collection($students), 'Search completed');
    }
}
