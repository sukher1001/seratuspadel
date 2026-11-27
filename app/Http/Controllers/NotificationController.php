<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(): View
    {
        return view('notifications.index', [
            'notifications' => Notification::latest()->paginate(15),
            'unreadCount' => Notification::unread()->count(),
        ]);
    }

    public function markRead(Notification $notification): JsonResponse
    {
        $notification->markAsRead();

        return response()->json([
            'ok' => true,
            'unread' => Notification::unread()->count(),
        ]);
    }

    public function readAll(): JsonResponse
    {
        Notification::unread()->update(['is_read' => true]);

        return response()->json(['ok' => true, 'unread' => 0]);
    }
}
