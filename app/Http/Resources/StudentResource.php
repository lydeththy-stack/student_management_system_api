<?php

namespace App\Http\Resources;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $data = [
            'id'            => $this->id,
            'student_code'  => $this->student_code,
            'name'          => $this->name,
            'gender'        => $this->gender,
            'date_of_birth' => $this->date_of_birth?->format('Y-m-d'),
            'phone'         => $this->phone,
            'email'         => $this->email,
            'address'       => $this->address,
            'profile_image' => $this->profile_image, // relative path, e.g. profiles/abc.jpg
            'created_at'    => $this->created_at?->toDateTimeString(),
            'updated_at'    => $this->updated_at?->toDateTimeString(),
        ];

        // Academic summary is added only when the scores relation is loaded.
        if ($this->relationLoaded('scores')) {
            $count   = $this->scores->count();
            $total   = (float) $this->scores->sum('score');
            $average = $count > 0 ? round($total / $count, 2) : 0.0;

            $data['scores']        = ScoreResource::collection($this->scores);
            $data['total_score']   = round($total, 2);
            $data['average_score'] = $average;
            $data['performance']   = Student::performanceFor($average, $count);
        }

        return $data;
    }
}
