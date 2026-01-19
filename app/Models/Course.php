<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\CourseGroup;

class Course extends Model
{
    use HasFactory;

    // если у тебя есть fillable — оставь как есть

    public function groups(): HasMany
    {
    return $this->hasMany(CourseGroup::class);
    }
}
