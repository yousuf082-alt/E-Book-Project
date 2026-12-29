<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    /** Public page — guests welcome. */
    public function show()
    {
        return view('contact.index');
    }

    public function store(Request $request)
    {
        // Honeypot: bots fill it, people never see it. Pretend success.
        if ($request->filled('company_website')) {
            return redirect()->route('contact.show')
                ->with('toast', 'Your note is on the desk — we reply within two working days.');
        }

        $data = $request->validate([
            'name'    => ['required', 'string', 'min:2', 'max:120'],
            'email'   => ['required', 'email', 'max:150'],
            'phone'   => ['nullable', 'string', 'max:30', 'regex:/^[0-9()+\s-]{5,30}$/'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        ContactMessage::create([
            'name'    => $data['name'],
            'email'   => $data['email'],
            'phone'   => $data['phone'] ?? null,
            'message' => $data['message'],
        ]);

        return redirect()->route('contact.show')
            ->with('toast', 'Your note is on the desk — we reply within two working days.');
    }

    /** Membership enquiries for publishers & creators — public. */
    public function showMembership(Request $request)
    {
        $type = in_array($request->query('type'), ['publisher', 'creator'], true) ? $request->query('type') : null;

        return view('membership.contact', ['selectedType' => old('account_type', $type)]);
    }

    public function storeMembership(Request $request)
    {
        // Honeypot (same as the main contact form)
        if ($request->filled('company_website')) {
            return redirect()->route('membership.contact')
                ->with('toast', 'Thank you — our membership team will reply within two working days.');
        }

        $data = $request->validate([
            'account_type' => ['required', 'in:publisher,creator'],
            'name'         => ['required', 'string', 'min:2', 'max:120'],
            'organisation' => ['nullable', 'string', 'max:150'],
            'email'        => ['required', 'email', 'max:150'],
            'phone'        => ['nullable', 'string', 'max:30', 'regex:/^[0-9()+\s-]{5,30}$/'],
            'website'      => ['nullable', 'string', 'max:200'],
            'message'      => ['required', 'string', 'min:10', 'max:1500'],
        ]);

        // Stored in the existing contact_messages table so it appears in the admin inbox.
        $body = "MEMBERSHIP ENQUIRY — ".ucfirst($data['account_type'])."\n"
            .(! empty($data['organisation']) ? "Organisation: {$data['organisation']}\n" : '')
            .(! empty($data['website']) ? "Website / portfolio: {$data['website']}\n" : '')
            ."\n".$data['message'];

        ContactMessage::create([
            'name'    => $data['name'],
            'email'   => $data['email'],
            'phone'   => $data['phone'] ?? null,
            'message' => $body,
        ]);

        return redirect()->route('membership.contact')
            ->with('toast', 'Thank you — our membership team will reply within two working days.');
    }

    /** Admin inbox — every enquiry, newest first. */
    public function index()
    {
        $messages = ContactMessage::orderByDesc('created_at')->get();

        return view('contact.messages', compact('messages'));
    }

    public function markRead(ContactMessage $message)
    {
        $message->update(['is_read' => true]);

        return back()->with('toast', 'Marked as handled.');
    }
}