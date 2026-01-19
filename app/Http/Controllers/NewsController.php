<?php

namespace App\Http\Controllers;

use App\Models\NewsPost;

class NewsController extends Controller
{
    public function index()
    {
        $posts = NewsPost::orderBy('published_at', 'desc')->get();

        return view('pages.news', compact('posts'));
    }

    public function show($slug)
    {
        $post = NewsPost::where('slug', $slug)->firstOrFail();

        return view('pages.news-show', compact('post'));
    }
}
