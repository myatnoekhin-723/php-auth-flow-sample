<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

// Every route pointing here is behind 'auth' + 'admin' (see routes/web.php),
// so these methods never have to check the role themselves.
class AdminController extends Controller
{
    // GET /admin: list all users.
    public function index()
    {
        $users = User::orderBy('id')->get(); // SELECT * FROM users ORDER BY id

        return view('admin', ['users' => $users]); // $users becomes available in the view
    }

    // PATCH /admin/users/{user}/role: change one user's role.
    // "Route model binding": Laravel sees the {user} placeholder and the User $user
    // parameter, loads User::findOrFail($id) for you, and shows a 404 if it doesn't exist.
    public function updateRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => ['required', 'in:user,admin'], // only these two values are accepted
        ]);

        // Safety rule: an admin can't demote themselves, so there's always at least one admin.
        if ($user->is($request->user()) && $validated['role'] !== 'admin') {
            return back()->with('status', 'You cannot remove your own admin role.');
        }

        // Set the attribute directly: this is allowed even though 'role' is not #[Fillable].
        $user->role = $validated['role'];
        $user->save();

        return back()->with('status', "{$user->name} is now '{$user->role}'.");
    }
}
