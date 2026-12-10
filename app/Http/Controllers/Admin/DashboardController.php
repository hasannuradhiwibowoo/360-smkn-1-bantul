<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'recentUsers' => $this->recentUsers(),
        ]);
    }

    /**
     * @return Collection<int, User>
     */
    private function recentUsers()
    {
        return User::query()
            ->orderByDesc('last_login_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get(['id', 'name', 'email', 'role', 'last_login_at']);
    }
}
