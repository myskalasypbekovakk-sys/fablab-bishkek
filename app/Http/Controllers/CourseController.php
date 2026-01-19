<?php

namespace App\Http\Controllers;

use App\Models\Course;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::where('is_active', 1)->orderBy('id')->get();
        return view('pages.courses', compact('courses'));
    }
}
