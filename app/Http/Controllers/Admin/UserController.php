<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function index(): Response
    {
        $users = User::query()
            ->orderByDesc('is_admin')
            ->orderBy('name')
            ->paginate(15)
            ->through(fn ($user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'is_admin' => $user->is_admin,
                'created_at' => $user->created_at->toDateTimeString(),
            ]);
        return Inertia::render('admin/users/index', [
            'users' => $users,
        ]);
    }


    public function update(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'is_admin' => 'required|boolean',
        ]);

        if ($user->id === auth()->id()) {
            return back()
            ->with('error', 'You cannot change your own role.');
        }
        $user->update([
            'is_admin' => $validated['is_admin'],
        ]);

        return back()->with('success', 'User role has been updated successfully.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if($user->id === auth()->id()) {
            return back()
                ->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return back()->with('success', 'User has been deleted successfully.');
    }

    
}