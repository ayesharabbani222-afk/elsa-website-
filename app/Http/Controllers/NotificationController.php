<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class NotificationController extends Controller
{
    protected function user()
    {
        return Auth::guard('web')->user();
    }

    protected function isSuperAdmin($user)
    {
        return $user && method_exists($user, 'hasRole') && $user->hasRole('Super Admin') || $user->hasRole('Admin');
    }

    public function index()
    {
        $user = $this->user();

        if ($this->isSuperAdmin($user)) {
            $notifications = DB::table('notifications')
                ->orderBy('created_at', 'DESC')
                ->paginate(20);
        } else {
            $notifications = $user->notifications()
                ->orderBy('created_at', 'DESC')
                ->paginate(20);
        }

        return view('admin.notifications.index', compact('notifications'));
    }

    public function fetch()
    {
        $user = $this->user();

        if ($this->isSuperAdmin($user)) {
            $notifications = DB::table('notifications')
                ->whereNull('read_at')
                ->orderBy('created_at', 'DESC')
                ->limit(40)
                ->get()
                ->map(function ($notification) {
                    return [
                        'id' => $notification->id,
                        'data' => json_decode($notification->data, true),
                        'created_at' => \Carbon\Carbon::parse($notification->created_at)->toIso8601String(),
                        'read_at' => $notification->read_at,
                    ];
                });
        } else {
            $notifications = $user->unreadNotifications()
                ->latest()
                ->take(40)
                ->get()
                ->map(function ($notification) {
                    return [
                        'id' => $notification->id,
                        'data' => $notification->data,
                        'created_at' => $notification->created_at->toIso8601String(),
                        'read_at' => $notification->read_at,
                    ];
                });
        }

        return response()->json([
            'notifications' => $notifications,
        ]);
    }

    public function markAsRead(Request $request)
    {
        $user = $this->user();
        $id = $request->input('id');

        if ($this->isSuperAdmin($user)) {
            $query = DB::table('notifications')->whereNull('read_at');

            if ($id) {
                $query->where('id', $id);
            }

            $query->update(['read_at' => now()]);

            return response()->json(['success' => true]);
        }

        $query = $user->unreadNotifications();

        if ($id) {
            $query->where('id', $id);
        }

        $query->update(['read_at' => now()]);

        return response()->json(['success' => true]);
    }

    public function markAsReadSingle(Request $request, $id)
    {
        $user = $this->user();

        if ($this->isSuperAdmin($user)) {
            DB::table('notifications')
                ->where('id', $id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);
        } else {
            $user->unreadNotifications()
                ->where('id', $id)
                ->update(['read_at' => now()]);
        }

        return redirect()->back()->with('success', 'Notification marked as read.');
    }

    public function markAllAsRead()
    {
        $user = $this->user();

        if ($this->isSuperAdmin($user)) {
            DB::table('notifications')
                ->whereNull('read_at')
                ->update(['read_at' => now()]);
        } else {
            $user->unreadNotifications()
                ->update(['read_at' => now()]);
        }

        return redirect()
            ->route('cfadmin.notifications.index')
            ->with('success', 'All notifications marked as read');
    }
}
