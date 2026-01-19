<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function show()
    {
        return view('pages.contact');
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'email' => ['nullable', 'email', 'max:191'],
            'phone' => ['nullable', 'string', 'max:50'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        // требуем хотя бы один контакт: email или phone
        if (empty($data['email']) && empty($data['phone'])) {
            return back()
                ->withErrors(['email' => 'Укажи Email или телефон (можно оба).'])
                ->withInput();
        }

        ContactMessage::create($data);

        return redirect()->route('contact.success');
    }

    public function success()
    {
        return view('pages.contact-success');
    }
}
