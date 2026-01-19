<?php

namespace App\Http\Controllers;

use App\Models\CourseApplication;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $applications = CourseApplication::where('user_id', $request->user()->id)
            ->with(['course', 'group'])
            ->orderByDesc('id')
            ->get();

        return view('dashboard', compact('applications'));
    }
}
