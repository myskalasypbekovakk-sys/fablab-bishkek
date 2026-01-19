<?php

namespace App\Http\Controllers;

use App\Models\CourseApplication;
use Illuminate\Http\Request;

class AdminApplicationController extends Controller
{
    public function index()
    {
        $applications = CourseApplication::with(['course', 'group'])
            ->orderByDesc('id')
            ->get();

        return view('pages.admin', compact('applications'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => ['required', 'in:new,approved,rejected'],
        ]);

        $app = CourseApplication::findOrFail($id);
        $app->status = $request->status;
        $app->save();

        return back();
    }
}
