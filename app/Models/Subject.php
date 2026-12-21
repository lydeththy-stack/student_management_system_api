<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model
{
    protected $fillable = ['subject_name', 'subject_code', 'description'];

    public function scores(): HasMany
    {
        return $this->hasMany(StudentScore::class);
    }
}
