<?php

namespace App\Http\Controllers;

use App\Support\DisasterCategoryScope;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MapController extends Controller
{
    public function index(Request $request)
    {
        $focusDisasterId = $request->integer('disaster') ?: null;
        $query = DB::table('disasters as d')
            ->join('disaster_categories as c', 'c.id', '=', 'd.category_id');
        DisasterCategoryScope::apply($query, 'c.name');

        $cutoff = Carbon::now('UTC')->subDays(7);
        $disasters = $query
            ->where('d.verification_status', 'Disetujui')
            ->whereNotNull('d.latitude')
            ->whereNotNull('d.longitude')
            ->whereNotNull('d.approved_at')
            ->where(function ($query) use ($cutoff, $focusDisasterId) {
                $query->where('d.approved_at', '>=', $cutoff);

                if ($focusDisasterId) {
                    $query->orWhere('d.id', $focusDisasterId);
                }
            })
            ->select('d.id', 'd.title', 'd.location', 'd.latitude', 'd.longitude', 'd.occurred_at', 'd.created_at', 'd.approved_at', 'd.status', 'd.photo', 'c.name as category')
            ->orderByDesc('d.approved_at')
            ->get()
            ->map(fn ($disaster) => [
                'id' => $disaster->id,
                'title' => $disaster->title,
                'category' => $disaster->category,
                'location' => $disaster->location,
                'status' => $disaster->status,
                'occurred_at' => $disaster->occurred_at
                    ? Carbon::parse($disaster->occurred_at, 'UTC')->setTimezone('Asia/Jakarta')->locale('id')->translatedFormat('j M Y · H.i').' WIB'
                    : null,
                'uploaded_at' => $disaster->created_at
                    ? Carbon::parse($disaster->created_at, 'UTC')->setTimezone('Asia/Jakarta')->locale('id')->translatedFormat('j M Y · H.i').' WIB'
                    : null,
                'verified_at' => $disaster->approved_at
                    ? Carbon::parse($disaster->approved_at, 'UTC')->setTimezone('Asia/Jakarta')->locale('id')->translatedFormat('j M Y · H.i').' WIB'
                    : null,
                'photo_url' => $disaster->photo ? asset('storage/'.ltrim($disaster->photo, '/')) : null,
                'latitude' => (float) $disaster->latitude,
                'longitude' => (float) $disaster->longitude,
                'url' => route('bencana.detail', $disaster->id),
                'evacuation_url' => route('peta.index', ['disaster' => $disaster->id, 'plan' => 'evacuation']),
            ])
            ->values();

        $evacuationPoints = Schema::hasTable('evacuation_points') && Schema::hasColumn('evacuation_points', 'disaster_id')
            ? DB::table('evacuation_points')
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'address', 'latitude', 'longitude', 'capacity', 'hazard_type', 'source', 'verified_at', 'disaster_id'])
                ->map(fn ($point) => [
                    'id' => $point->id,
                    'disaster_id' => $point->disaster_id,
                    'name' => $point->name,
                    'address' => $point->address,
                    'latitude' => (float) $point->latitude,
                    'longitude' => (float) $point->longitude,
                    'capacity' => $point->capacity,
                    'hazard_type' => $point->hazard_type,
                    'source' => $point->source,
                    'verified_at' => $point->verified_at,
                ])
                ->values()
            : collect();

        return view('peta.index', compact('disasters', 'focusDisasterId', 'evacuationPoints'));
    }
}
