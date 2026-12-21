<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ScoreResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'student_id'   => $this->student_id,
            'subject_id'   => $this->subject_id,
            'subject_name' => $this->whenLoaded('subject', fn () => $this->subject->subject_name),
            'subject_code' => $this->whenLoaded('subject', fn () => $this->subject->subject_code),
            'score'        => (float) $this->score,
            'grade'        => $this->grade,
            'semester'     => $this->semester,
            'created_at'   => $this->created_at?->toDateTimeString(),
            'updated_at'   => $this->updated_at?->toDateTimeString(),
        ];
    }
}
