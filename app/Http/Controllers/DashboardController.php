<?php

namespace App\Http\Controllers;

use App\Support\DisasterCategoryScope;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $disasterQuery = DB::table('disasters as d')
            ->join('disaster_categories as c', 'c.id', '=', 'd.category_id');
        DisasterCategoryScope::apply($disasterQuery, 'c.name');
        $disasters = $disasterQuery
            ->where('d.verification_status', 'Disetujui')
            ->select('d.id', 'd.title', 'd.location', 'd.occurred_at', 'd.created_at', 'd.photo', 'c.name as category')
            ->orderByRaw('COALESCE(d.created_at, d.occurred_at) DESC')
            ->limit(50)
            ->get();

        $hasProfilePhoto = Auth::check() && DB::table('users')->where('id', Auth::id())->whereNotNull('profile_photo')->exists();

        $scopedStats = DB::table('disasters as d')->join('disaster_categories as c', 'c.id', '=', 'd.category_id');
        DisasterCategoryScope::apply($scopedStats, 'c.name');
        $stats = [
            'active' => (clone $scopedStats)->where('d.verification_status', 'Disetujui')->whereRaw('LOWER(d.status) IN (?, ?)', ['aktif', 'dilaporkan'])->count(),
            'monitored' => (clone $scopedStats)->where('d.verification_status', 'Disetujui')->whereRaw('LOWER(d.status) = ?', ['dipantau'])->count(),
            'areas' => (clone $scopedStats)->where('d.verification_status', 'Disetujui')->whereNotNull('d.location')->distinct()->count('d.location'),
        ];

        $latest = (clone $scopedStats)
            ->where('d.verification_status', 'Disetujui')
            ->selectRaw('MAX(COALESCE(d.created_at, d.occurred_at)) as latest_update')
            ->value('latest_update');
        $stats['latest'] = $latest ? Carbon::parse($latest, 'UTC')->setTimezone('Asia/Jakarta')->locale('id')->translatedFormat('j M Y') : '—';

        $notificationsEnabled = Auth::check()
        ? (bool) DB::table('users')
            ->where('id', Auth::id())
            ->value('notifications_enabled')
        : true;

        $notificationsQuery = DB::table('notifications');
        if (Auth::check()) {
            $notificationsQuery->where(function ($query) {
                $query->whereNull('user_id')->orWhere('user_id', Auth::id());
            });
        } else {
            $notificationsQuery->whereNull('user_id');
        }

        if (! $notificationsEnabled) {
            $notificationsQuery->whereRaw('1 = 0');
        }

        $notifications = (clone $notificationsQuery)->orderByDesc('created_at')->limit(5)->get();

        if (! $notificationsEnabled) {
            $unreadNotifications = 0;
        } elseif (Auth::check()) {
            $hasReadTable = Schema::hasTable('notification_reads');
            $personalUnread = DB::table('notifications')
                ->where('user_id', Auth::id())
                ->where('is_read', false)
                ->count();

            if ($hasReadTable) {
                $globalUnread = DB::table('notifications as n')
                    ->whereNull('n.user_id')
                    ->whereNotExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('notification_reads as nr')
                            ->whereColumn('nr.notification_id', 'n.id')
                            ->where('nr.user_id', Auth::id());
                    })
                    ->count();

                $globalIds = $notifications->whereNull('user_id')->pluck('id')->all();
                $readGlobalIds = empty($globalIds)
                    ? []
                    : DB::table('notification_reads')
                        ->where('user_id', Auth::id())
                        ->whereIn('notification_id', $globalIds)
                        ->pluck('notification_id')
                        ->map(fn ($id) => (int) $id)
                        ->all();
            } else {
                $readGlobalIds = array_map('intval', session('user_read_global_notifications', []));
                $globalUnreadQuery = DB::table('notifications')->whereNull('user_id');
                if (! empty($readGlobalIds)) {
                    $globalUnreadQuery->whereNotIn('id', $readGlobalIds);
                }
                $globalUnread = $globalUnreadQuery->count();
            }

            $unreadNotifications = $personalUnread + $globalUnread;
            $notifications->each(function ($notification) use ($readGlobalIds) {
                $notification->is_read = $notification->user_id === null
                    ? in_array((int) $notification->id, $readGlobalIds, true)
                    : (bool) $notification->is_read;
            });
        } else {
            $unreadNotifications = (clone $notificationsQuery)->where('is_read', false)->count();
            $guestReadIds = array_map('intval', session('guest_read_notifications', []));
            $guestReadUnreadCount = empty($guestReadIds)
                ? 0
                : (clone $notificationsQuery)->where('is_read', false)->whereIn('id', $guestReadIds)->count();

            $unreadNotifications = max(0, $unreadNotifications - $guestReadUnreadCount);
            $notifications->each(function ($notification) use ($guestReadIds) {
                $notification->is_read = (bool) $notification->is_read
                    || in_array((int) $notification->id, $guestReadIds, true);
            });
        }

        // Kejadian lama tanpa baris notifikasi ditampilkan sebagai riwayat yang sudah dibaca.
        $knownMessages = $notifications->pluck('message')->all();
        $historyNotifications = ($notificationsEnabled ? $disasters : collect())
            ->reject(fn ($disaster) => in_array($disaster->category.' dilaporkan di '.$disaster->location.'.', $knownMessages, true))
            ->take(max(0, 5 - $notifications->count()))
            ->map(fn ($disaster) => (object) [
                'title' => $disaster->title,
                'disaster_id' => $disaster->id,
                'message' => $disaster->category.' di '.$disaster->location.'.',
                'is_read' => true,
                'created_at' => $disaster->created_at ?? $disaster->occurred_at,
            ]);

        $notifications = $notifications->concat($historyNotifications)->take(5);

        return view('dashboard', compact('disasters', 'stats', 'notifications', 'unreadNotifications', 'hasProfilePhoto'));
    }
}
