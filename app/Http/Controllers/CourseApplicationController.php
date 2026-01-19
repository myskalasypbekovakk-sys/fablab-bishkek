<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseApplication;
use Illuminate\Http\Request;

class CourseApplicationController extends Controller
{
    public function create(Request $request)
    {
        $courseId = (int) $request->query('course');
        $course = Course::where('is_active', 1)->findOrFail($courseId);

        // активные группы/потоки этого курса
        $groups = $course->groups()->where('is_active', 1)->orderBy('start_date')->get();

        return view('pages.apply', compact('course', 'groups'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'course_id' => ['required','integer','exists:courses,id'],
            'course_group_id' => ['required','integer','exists:course_groups,id'],
            'full_name' => ['required','string','max:255'],
            'email' => ['required','email','max:255'],
            'phone' => ['required','string','max:50'],
            'age' => ['nullable','integer','min:7','max:100'],
        ]);

        $data['user_id'] = auth()->id();
        $data['status'] = 'pending';

        CourseApplication::create($data);

        return redirect('/application-success');
    }
}
