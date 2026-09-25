<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Support\Str;

class ContactController extends Controller
{
    public function index()
    {
        return view('welcome.contact');
    }

    public function store(Request $request)
    {
        // 1. Hakiki data kutoka kwenye fomu
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'required|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // 2. Hifadhi ujumbe kwenye Database
        $contact = ContactMessage::create($validated);

        // 3. Tuma Notification kwenye Dashboard za Ma-Admin wote
        $admins = User::role('admin')->get(); // Au mtumiaji mwenye admin role

        foreach ($admins as $admin) {
            $admin->notifications()->create([
                'id'      => (string) Str::uuid(),
                'type'    => 'App\Notifications\ContactFormNotification',
                'data'    => [
                    'title'   => 'Ujumbe Mpya wa Mawasiliano',
                    'message' => "Ujumbe kutoka kwa {$contact->name}: " . Str::limit($contact->subject, 30),
                    'type'    => 'info',
                    'link'    => route('admin.contacts.index'),
                ],
                'read_at' => null,
            ]);
        }

        return redirect()->back()->with('success', 'Asante kwa kuwasiliana nasi! Ujumbe wako umepokelewa kikamilifu.');
    }
}