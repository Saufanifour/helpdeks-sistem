<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $query = Report::query();

        // STAFF cuma lihat department dia
        if ($user->role == 'staff') {
            $query->where('department_id', $user->department_id);
        }

        $today = (clone $query)
            ->whereDate('created_at', Carbon::today())
            ->count();

        $pending = (clone $query)
            ->where('status', 'pending')
            ->count();

        $process = (clone $query)
            ->where('status', 'process')
            ->count();

        $done = (clone $query)
            ->where('status', 'done')
            ->count();

        $recentTickets = (clone $query)
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'today',
            'pending',
            'process',
            'done',
            'recentTickets'
        ));
    }
}