<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Show the admin dashboard summary for the current user's position.
     */
    public function dashboard(Request $request): View
    {
        $currentUser = $request->user();

        $summary = [
            'totalUsers' => User::count(),
            'totalAdmins' => User::where('role', 'admin')->count(),
            'newUsersThisWeek' => User::where('created_at', '>=', now()->subWeek())->count(),
            'latestUsers' => User::latest('created_at')->take(5)->get(),
            'currentUser' => $currentUser,
        ];

        if ($currentUser->isDosen()) {
            return view('admin.dashboard-dosen', $summary + [
                'totalMahasiswa' => User::where('role', 'user')->count(),
                'totalDosen' => User::where('jabatan', 'dosen')->count(),
                'latestMahasiswa' => User::where('role', 'user')->latest('created_at')->take(5)->get(),
                'mahasiswaList' => User::where('jabatan', 'mahasiswa')->orderBy('name')->get(['id', 'name', 'email']),
            ]);
        }

        if ($currentUser->isMahasiswa()) {
            return view('admin.dashboard-mahasiswa', $summary);
        }

        return view('admin.dashboard', $summary);
    }

    /**
     * List all registered users.
     */
    public function index(): View
    {
        return view('admin.users', [
            'users' => User::latest('created_at')->paginate(10),
        ]);
    }

    /**
     * Delete the given user.
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is($request->user()), 403, 'You cannot delete your own account.');

        $user->delete();

        return redirect()->route('admin.users')->with('status', 'User berhasil dihapus.');
    }
}
