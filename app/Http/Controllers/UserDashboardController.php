<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function index()
    {
        $reports = Report::with(['department'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

       
    $departments = \App\Models\Department::whereHas('users', function ($q) {
        $q->where('role', 'staff');
    })->get();

        return view('user.dashboard', compact('reports','departments'));
    }
}