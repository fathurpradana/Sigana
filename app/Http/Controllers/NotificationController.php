<?php

namespace App\Http\Controllers;

use App\Support\DisasterCategoryScope;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class NotificationController extends Controller
{
    public function markAllRead(Request $request)
    {
        if (! Auth::check()) {
            $unreadIds = DB::table('notifications')
                ->whereNull('user_id')
                ->where('is_read', false)
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();

            $this->rememberSessionReadIds($request, 'guest_read_notifications', $unreadIds);
        } else {
            DB::table('notifications')
                ->where('user_id', Auth::id())
                ->where('is_read', false)
                ->update(['is_read' => true, 'updated_at' => now()]);

            $globalIds = DB::table('notifications')
                ->whereNull('user_id')
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();

            $this->markGlobalReadForUser($request, $globalIds);
        }

        return $request->expectsJson()
            ? response()->json(['ok' => true])
            : back();
    }

    public function markRead(Request $request, int $id)
    {
        $notification = $this->findAccessibleNotification($id);
        abort_unless($notification, 404);

        $this->markSingleNotificationRead($request, $notification);

        return $request->expectsJson()
            ? response()->json(['ok' => true])
            : back();
    }

    public function open(Request $request, int $id)
    {
        $notification = $this->findAccessibleNotification($id);
        abort_if(! $notification, 404);

        $this->markSingleNotificationRead($request, $notification);

        $disasterId = null;

        if (Schema::hasColumn('notifications', 'disaster_id') && ! empty($notification->disaster_id)) {
            $directQuery = DB::table('disasters as d')
                ->join('disaster_categories as c', 'c.id', '=', 'd.category_id')
                ->where('d.id', (int) $notification->disaster_id)
                ->where('d.verification_status', 'Disetujui');
            DisasterCategoryScope::apply($directQuery, 'c.name');
            $disasterId = $directQuery->value('d.id');
        }

        if (! $disasterId && preg_match('/^(.+?) dilaporkan di (.+)$/u', trim((string) $notification->message), $matches)) {
            $category = trim($matches[1]);
            $location = rtrim(trim($matches[2]), '.');

            $query = DB::table('disasters as d')
                ->join('disaster_categories as c', 'c.id', '=', 'd.category_id')
                ->where('c.name', $category)
                ->where('d.location', $location)
                ->where('d.verification_status', 'Disetujui');
            DisasterCategoryScope::apply($query, 'c.name');

            if ($notification->created_at) {
                $query->where('d.created_at', $notification->created_at);
            }

            $disasterId = $query->orderByDesc('d.id')->value('d.id');

            if (! $disasterId) {
                $fallbackQuery = DB::table('disasters as d')
                    ->join('disaster_categories as c', 'c.id', '=', 'd.category_id')
                    ->where('c.name', $category)
                    ->where('d.location', $location)
                    ->where('d.verification_status', 'Disetujui');
                DisasterCategoryScope::apply($fallbackQuery, 'c.name');
                $disasterId = $fallbackQuery->orderByDesc('d.created_at')->orderByDesc('d.id')->value('d.id');
            }
        }

        return $disasterId
            ? redirect()->route('bencana.detail', $disasterId)
            : redirect()->route('bencana.index');
    }

    private function findAccessibleNotification(int $id): ?object
    {
        $query = DB::table('notifications')->where('id', $id);
        if (Auth::check()) {
            $query->where(function ($scope) {
                $scope->whereNull('user_id')->orWhere('user_id', Auth::id());
            });
        } else {
            $query->whereNull('user_id');
        }

        return $query->first();
    }

    private function markSingleNotificationRead(Request $request, object $notification): void
    {
        if (! Auth::check()) {
            $this->rememberSessionReadIds($request, 'guest_read_notifications', [(int) $notification->id]);

            return;
        }

        if ($notification->user_id !== null) {
            DB::table('notifications')
                ->where('id', $notification->id)
                ->update(['is_read' => true, 'updated_at' => now()]);

            return;
        }

        $this->markGlobalReadForUser($request, [(int) $notification->id]);
    }

    /**
     * @param  array<int, int>  $notificationIds
     */
    private function markGlobalReadForUser(Request $request, array $notificationIds): void
    {
        if (empty($notificationIds)) {
            return;
        }

        if (Schema::hasTable('notification_reads')) {
            $now = now();
            $rows = array_map(fn (int $notificationId) => [
                'notification_id' => $notificationId,
                'user_id' => Auth::id(),
                'read_at' => $now,
            ], $notificationIds);

            DB::table('notification_reads')->insertOrIgnore($rows);

            return;
        }

        $this->rememberSessionReadIds($request, 'user_read_global_notifications', $notificationIds);
    }

    /**
     * @param  array<int, int>  $ids
     */
    private function rememberSessionReadIds(Request $request, string $sessionKey, array $ids): void
    {
        $readIds = array_map('intval', $request->session()->get($sessionKey, []));
        $request->session()->put(
            $sessionKey,
            array_slice(array_values(array_unique(array_merge($readIds, $ids))), -500)
        );
    }
}
