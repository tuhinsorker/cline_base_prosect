<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    public function index()
    {
        $summary = [
            'totalUsers'     => User::count(),
            'activeUsers'    => User::where('is_active', 1)->count(),
            'totalRoles'     => Role::count(),
            'todayNewUsers'  => User::whereDate('created_at', today())->count(),
        ];

        return view('backend.layouts.home', compact('summary'));
    }

    /** New users per day for the last 15 days, for the dashboard chart. */
    public function userregistrationcount()
    {
        $startDate = now()->subDays(14)->startOfDay();
        $endDate = now()->endOfDay();

        $registrations = DB::table('users')
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->whereNull('deleted_at')
            ->groupBy(DB::raw('DATE(created_at)'))
            ->pluck('total', 'day');

        $data = [['Day', 'Registration']];
        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            $data[] = [$date->format('d-m-Y'), (int) ($registrations[$date->toDateString()] ?? 0)];
        }

        return response()->json($data);
    }

    public function staffHome()
    {
        return redirect()->route('myProfile');
    }

    public function allClear()
    {
        Artisan::call('optimize:clear');
        Artisan::call('storage:link');

        return back()->with('success', __('Cache cleared'));
    }

    public function myProfile()
    {
        return view('auth.profile-info');
    }

    public function editMyProfile()
    {
        return redirect()->route('myProfile', ['edit' => 1]);
    }
}
