<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Kuonyesha jumbe zote kwenye Dashboard ya Admin
     */
    public function index()
    {
        $messages = ContactMessage::latest()->paginate(15);
        return view('admin.contacts.index', compact('messages'));
    }

    /**
     * Kusoma ujumbe mmoja maalum
     */
    public function show($id)
    {
        $message = ContactMessage::findOrFail($id);
        
        // Weka kama umesomwa
        if (!$message->is_read) {
            $message->update(['is_read' => true]);
        }

        return view('admin.contacts.show', compact('message'));
    }

    /**
     * Kufuta ujumbe
     */
    public function destroy($id)
    {
        $message = ContactMessage::findOrFail($id);
        $message->delete();

        return redirect()->route('admin.contacts.index')->with('success', 'Ujumbe umefutwa kikamilifu.');
    }
}