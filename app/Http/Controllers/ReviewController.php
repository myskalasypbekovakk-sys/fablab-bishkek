<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $approved = \App\Models\Review::with('user')
        ->where('is_approved', true)
        ->orderByDesc('id')
        ->get();

    return view('pages.reviews', compact('approved'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'text' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        Review::create([
            'user_id' => $request->user()->id,
            'text' => $data['text'],
            'is_approved' => false,
        ]);

        return back()->with('ok', 'Отзыв отправлен на модерацию ✅');
    }
}
