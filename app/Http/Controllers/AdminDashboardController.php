<?php

namespace App\Http\Controllers;

use App\Support\DisasterCategoryScope;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => DB::table('users')->count(),
            'disasters' => DisasterCategoryScope::apply(DB::table('disasters as d')->join('disaster_categories as c', 'c.id', '=', 'd.category_id'), 'c.name')->count(),
            'pending_reports' => DisasterCategoryScope::apply(DB::table('disasters as d')->join('disaster_categories as c', 'c.id', '=', 'd.category_id'), 'c.name')->where('d.verification_status', 'Menunggu')->count(),
            'categories' => DisasterCategoryScope::query()->count(),
            'water_reports_24h' => Schema::hasTable('water_level_reports')
                ? DB::table('water_level_reports')->where('measured_at', '>=', now()->subHours(24))->count()
                : 0,
            'evacuation_points' => Schema::hasTable('evacuation_points')
                ? DB::table('evacuation_points')->where('is_active', true)->count()
                : 0,
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
