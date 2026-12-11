<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Notifications\NewContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Notification;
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

        $contactMessage = ContactMessage::create($validated);

        $adminEmail = config('portfolio.admin_email');

        if (is_string($adminEmail) && $adminEmail !== '') {
            Notification::route('mail', $adminEmail)
                ->notify(new NewContactMessage($contactMessage));
        }

        return redirect()
            ->route('home')
            ->with('contact_success', 'Your message has been received. I will get back to you.');
    }
}
