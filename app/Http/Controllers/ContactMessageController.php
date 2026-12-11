<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Validation\Rule;

class ContactMessageController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        if ($request->filled('website')) {
            return redirect()
                ->route('home')
                ->with('contact_success', 'Your message has been received. I will get back to you.');
        }
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'enquiry_type' => [
                'required',
                Rule::in(['employment', 'project', 'consultation', 'other']),
            ],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:20', 'max:5000'],
        ]);

        ContactMessage::create($validated);

        return redirect()
            ->route('home')
            ->with('contact_success', 'Your message has been received. I will get back to you.');
    }
}
