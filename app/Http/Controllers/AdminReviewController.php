<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class AdminReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::with('user')->orderByDesc('id')->get();
        return view('pages.admin-reviews', compact('reviews'));
    }

    public function approve($id)
    {
        $r = Review::findOrFail($id);
        $r->is_approved = true;
        $r->save();
        return back();
    }

    public function reject($id)
    {
        $r = Review::findOrFail($id);
        $r->is_approved = false;
        $r->save();
        return back();
    }
}

