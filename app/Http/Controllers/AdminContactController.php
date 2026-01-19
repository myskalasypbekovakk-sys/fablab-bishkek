<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;

class AdminContactController extends Controller
{
    public function index()
    {
        $messages = ContactMessage::orderByDesc('id')->get();
        return view('pages.admin-contacts', compact('messages'));
    }
}
