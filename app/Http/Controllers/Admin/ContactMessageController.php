<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    private function authorizeAdmin(): void
    {
        $adminEmail = config('portfolio.admin_email');

        abort_unless(
            $adminEmail &&
            Auth::check() &&
            strcasecmp(Auth::user()->email, $adminEmail) === 0,
            403
        );
    }

    public function index(Request $request): View
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'type' => ['nullable', 'in:employment,project,consultation,other'],
            'status' => ['nullable', 'in:read,unread'],
        ]);

        $messages = ContactMessage::query()
            ->when(
                $validated['type'] ?? null,
                fn ($query, $type) => $query->where('enquiry_type', $type)
            )
            ->when(
                $validated['status'] ?? null,
                fn ($query, $status) => $query->where(
                    'is_read',
                    $status === 'read'
                )
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.contact-messages.index', [
            'messages' => $messages,
            'unreadCount' => ContactMessage::where('is_read', false)->count(),
        ]);
    }

    public function show(ContactMessage $contactMessage): View
    {
        $this->authorizeAdmin();

        return view('admin.contact-messages.show', [
            'message' => $contactMessage,
        ]);
    }

    public function toggleRead(ContactMessage $contactMessage): RedirectResponse
    {
        $this->authorizeAdmin();

        $contactMessage->update([
            'is_read' => ! $contactMessage->is_read,
        ]);

        return back()->with('success', 'Message status updated.');
    }

    public function destroy(ContactMessage $contactMessage): RedirectResponse
    {
        $this->authorizeAdmin();

        $contactMessage->delete();

        return redirect()
            ->route('admin.contact-messages.index')
            ->with('success', 'Message deleted.');
    }
}
