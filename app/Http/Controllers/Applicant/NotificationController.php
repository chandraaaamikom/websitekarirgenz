<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = auth()->user()
            ->appNotifications()
            ->latest()
            ->paginate(10);

        return view('applicant.notifications.index', compact('notifications'));
    }

    public function read(AppNotification $notification)
    {
        if ($notification->user_id !== auth()->id()) {
            abort(403);
        }

        $notification->update([
            'read_at' => now(),
        ]);

        return redirect($notification->url ?: route('applicant.notifications.index'));
    }

    public function readAll()
    {
        auth()->user()
            ->appNotifications()
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
            ]);

        return back()->with('success', 'Semua notifikasi sudah dibaca.');
    }
}