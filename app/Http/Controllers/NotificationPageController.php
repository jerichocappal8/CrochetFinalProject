<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class NotificationPageController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // unread first, then read, latest on top
        $notifications = $user->notifications()
            ->orderByRaw('CASE WHEN read_at IS NULL THEN 0 ELSE 1 END')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $unreadCount = $user->unreadNotifications()->count();

        return view('notifications.index', compact('notifications', 'unreadCount'));
    }

    /**
     * Mark a single notification as read, or all if $id is null.
     * If `redirect` is provided or notification has `data['url']`,
     * redirect there after marking as read.
     */
    public function markAsRead(Request $request, $id = null): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        $user = $request->user();
        $redirectUrl = $request->input('redirect'); // optional

        if ($id) {
            $notification = $user->notifications()->where('id', $id)->first();

            if ($notification && is_null($notification->read_at)) {
                $notification->markAsRead();

                // Use URL stored in notification data if no redirect passed
                if (!$redirectUrl && isset($notification->data['url'])) {
                    $redirectUrl = $notification->data['url'];
                }
            }
        } else {
            // mark all unread as read
            foreach ($user->unreadNotifications as $n) {
                $n->markAsRead();
            }
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['status' => 'ok']);
        }

        if ($redirectUrl) {
            return redirect()->to($redirectUrl);
        }

        return redirect()->route('notifications.index');
    }
}
