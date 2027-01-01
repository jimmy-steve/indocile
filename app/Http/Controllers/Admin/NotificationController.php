<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotificationController extends Controller
{
    /**
     * Afficher les notifications de l'administrateur connecté.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $query = $user->notifications();

        if ($request->query('status') === 'unread') {
            $query->whereNull('read_at');
        } elseif ($request->query('status') === 'read') {
            $query->whereNotNull('read_at');
        }

        $notifications = $query
            ->latest()
            ->paginate(25);

        $stats = [
            'total' => $user->notifications()->count(),
            'unread' => $user->unreadNotifications()->count(),
            'read' => $user->readNotifications()->count(),
        ];

        return view('admin.notifications.index', compact(
            'notifications',
            'stats'
        ));
    }

    /**
     * Marquer une notification comme lue.
     */
    public function markAsRead(
        Request $request,
        string $notification
    ): RedirectResponse {
        $item = $request->user()
            ->notifications()
            ->whereKey($notification)
            ->firstOrFail();

        $item->markAsRead();

        $url = $item->data['url'] ?? null;

        if (
            is_string($url) &&
            str_starts_with($url, '/') &&
            !str_starts_with($url, '//')
        ) {
            return redirect($url);
        }

        return back()->with('success', 'Notification marquée comme lue.');
    }

    /**
     * Tout marquer comme lu.
     */
    public function markAllAsRead(Request $request): RedirectResponse
    {
        $request->user()
            ->unreadNotifications()
            ->update(['read_at' => now()]);

        return back()->with(
            'success',
            'Toutes les notifications administratives ont été marquées comme lues.'
        );
    }

    /**
     * Supprimer une notification.
     */
    public function destroy(
        Request $request,
        string $notification
    ): RedirectResponse {
        $request->user()
            ->notifications()
            ->whereKey($notification)
            ->firstOrFail()
            ->delete();

        return back()->with(
            'success',
            'Notification supprimée.'
        );
    }
}
