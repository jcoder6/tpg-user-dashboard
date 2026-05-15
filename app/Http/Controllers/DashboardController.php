<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $userCount = User::query()->count();
        $roleCount = Role::query()->count();

        $roles = Role::query()
            ->withCount('users')
            ->orderBy('name')
            ->get();

        $recentUsers = User::query()
            ->with('role')
            ->latest('id')
            ->limit(8)
            ->get();

        return view('dashboard.index', compact('userCount', 'roleCount', 'roles', 'recentUsers'));
    }
}
