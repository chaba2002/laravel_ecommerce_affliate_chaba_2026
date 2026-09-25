<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Notification;

class NotificationController extends Controller
{
    /**
     * Orodha ya notification zote za mtumiaji
     */
    public function index()
    {
        $user = auth()->user();

        // Kuchukua notifications zote na kwa pagination
        $notifications = $user->notifications()->paginate(15);
        $unreadCount = $user->unreadNotifications->count();

        return view('admin.notifications.index', compact('notifications', 'unreadCount'));
    }

    /**
     * Weka notification moja kuwa ishasomwa
     */
    public function markAsRead($id, Request $request)
    {
        $notification = auth()->user()->notifications()->findOrFail($id);
        
        if (is_null($notification->read_at)) {
            $notification->markAsRead();
        }

        if ($request->ajax()) {
            return response()->json(['success' => true, 'unread_count' => auth()->user()->unreadNotifications->count()]);
        }

        return redirect()->back()->with('success', 'Arifa imewekwa kama imesomwa.');
    }

    /**
     * Weka notification zote kuwa zishasomwa
     */
    public function markAllAsRead(Request $request)
    {
        auth()->user()->unreadNotifications->markAsRead();

        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->back()->with('success', 'Arifa zote zimewekwa kama zimesomwa.');
    }

    /**
     * Futa notification moja
     */
    public function destroy($id)
    {
        $notification = auth()->user()->notifications()->findOrFail($id);
        $notification->delete();

        return redirect()->back()->with('success', 'Arifa imefutwa kikamilifu.');
    }

    /**
     * Admin Kutuma Notification kwa Watumiaji (Custom Broadcast)
     */
    public function adminSend(Request $request)
    {
        $request->validate([
            'title'      => 'required|string|max:255',
            'message'    => 'required|string',
            'target'     => 'required|in:all,specific',
            'user_id'    => 'required_if:target,specific|nullable|exists:users,id',
            'type'       => 'required|in:info,warning,success,danger',
        ]);

        $notificationData = [
            'title'   => $request->title,
            'message' => $request->message,
            'type'    => $request->type,
            'link'    => $request->link ?? null,
        ];

        if ($request->target === 'all') {
            $users = User::all();
            foreach ($users as $user) {
                // Hapa unaweza kutumia Custom Database Notification au DB Direct Insertion
                $user->notifications()->create([
                    'id'      => \Illuminate\Support\Str::uuid(),
                    'type'    => 'App\Notifications\AdminBroadcastNotification',
                    'data'    => $notificationData,
                    'read_at' => null,
                ]);
            }
            $msg = 'Arifa imetumwa kwa watumiaji wote!';
        } else {
            $user = User::findOrFail($request->user_id);
            $user->notifications()->create([
                'id'      => \Illuminate\Support\Str::uuid(),
                'type'    => 'App\Notifications\AdminBroadcastNotification',
                'data'    => $notificationData,
                'read_at' => null,
            ]);
            $msg = "Arifa imetumwa kwa {$user->name}.";
        }

        return redirect()->back()->with('success', $msg);
    }
}