<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ApiResponse;
use App\Http\Resources\SubjectResource;
use App\Models\Subject;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubjectController extends Controller
{
    use ApiResponse;

    private function rules(?int $ignoreId = null): array
    {
        return [
            'subject_name' => ['required', 'string', 'max:255'],
            'subject_code' => ['required', 'string', 'max:50', Rule::unique('subjects', 'subject_code')->ignore($ignoreId)],
            'description'  => ['nullable', 'string'],
        ];
    }

    public function index(): JsonResponse
    {
        return $this->success(SubjectResource::collection(Subject::orderBy('subject_name')->get()), 'Subjects retrieved successfully');
    }

    public function store(Request $request): JsonResponse
    {
        $subject = Subject::create($request->validate($this->rules()));

        return $this->success(new SubjectResource($subject), 'Subject created successfully', 201);
    }

    public function update(Request $request, Subject $subject): JsonResponse
    {
        $subject->update($request->validate($this->rules($subject->id)));

        return $this->success(new SubjectResource($subject), 'Subject updated successfully');
    }

    public function destroy(Subject $subject): JsonResponse
    {
        $subject->delete();

        return $this->success(null, 'Subject deleted successfully');
    }
}
