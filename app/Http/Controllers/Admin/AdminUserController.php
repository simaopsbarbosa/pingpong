<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of users with optional search and filtering.
     * Access: ADM (via middleware)
     */
    public function index(Request $request)
    {
        $query = User::query();

        // Search by username or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('username', 'ILIKE', "%{$search}%")
                    ->orWhere('email', 'ILIKE', "%{$search}%")
                    ->orWhere('display_name', 'ILIKE', "%{$search}%");
            });
        }

        // Filter by role
        if ($request->filled('role')) {
            $query->where('role', ucfirst($request->role));
        }

        // Order by ID descending (newest first)
        $users = $query->orderBy('id', 'desc')->paginate(20);

        return view('pages.admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     * Access: ADM
     */
    public function create()
    {
        $this->authorize('create', User::class);

        return view('pages.admin.users.create');
    }

    /**
     * Store a newly created user in storage.
     * Access: ADM
     */
    public function store(Request $request)
    {
        $this->authorize('create', User::class);

        $validated = $request->validate([
            'username' => 'required|string|max:250|unique:users',
            'email' => 'required|email|max:250|unique:users',
            'display_name' => 'nullable|string|max:250',
            'role' => ['required', Rule::in(['Member', 'Moderator', 'Admin'])],
            'password' => 'required|string|min:6',
            'bio' => 'nullable|string',
        ]);

        $user = User::create([
            'username' => $validated['username'],
            'email' => $validated['email'],
            'display_name' => $validated['display_name'] ?? $validated['username'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'bio' => $validated['bio'] ?? null,
            'reputation' => 0,
        ]);

        return redirect()
            ->route('admin.users.show', $user)
            ->with('success', "User '{$user->username}' created successfully.");
    }

    /**
     * Display the specified user.
     * Access: ADM
     */
    public function show(User $user)
    {
        $this->authorize('view', $user);

        // Load relationships for comprehensive view
        $user->load(['notifications' => function ($query) {
            $query->orderBy('created_at', 'desc')->limit(10);
        }]);

        // Get user statistics
        $stats = [
            'total_notifications' => $user->notifications()->count(),
            'unread_notifications' => $user->notifications()->where('is_read', false)->count(),
        ];

        return view('pages.admin.users.show', compact('user', 'stats'));
    }

    /**
     * Show the form for editing the specified user.
     * Access: ADM
     */
    public function edit(User $user)
    {
        $this->authorize('update', $user);

        return view('pages.admin.users.edit', compact('user'));
    }

    /**
     * Update the specified user in storage.
     * Access: ADM
     */
    public function update(Request $request, User $user)
    {
        $this->authorize('update', $user);

        $validated = $request->validate([
            'username' => ['required', 'string', 'max:250', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'email', 'max:250', Rule::unique('users')->ignore($user->id)],
            'display_name' => 'nullable|string|max:250',
            'role' => ['required', Rule::in(['Member', 'Moderator', 'Admin'])],
            'bio' => 'nullable|string',
            'reputation' => 'nullable|integer|min:0',
            'password' => 'nullable|string|min:6',
        ]);

        // Check role change authorization
        if ($validated['role'] !== $user->role) {
            $this->authorize('updateRole', $user);
        }

        // Update user fields
        $user->username = $validated['username'];
        $user->email = $validated['email'];
        $user->display_name = $validated['display_name'] ?? $user->username;
        $user->role = $validated['role'];
        $user->bio = $validated['bio'] ?? $user->bio;

        if (isset($validated['reputation'])) {
            $user->reputation = $validated['reputation'];
        }

        // Update password if provided
        if ($request->filled('password')) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()
            ->route('admin.users.show', $user)
            ->with('success', "User '{$user->username}' updated successfully.");
    }

    /**
     * Remove the specified user from storage.
     * Access: ADM
     */
    public function destroy(User $user)
    {
        $this->authorize('delete', $user);

        $username = $user->username;
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', "User '{$username}' has been deleted.");
    }

    /**
     * Show the admin permissions management page.
     * Lists all admins and moderators with management controls.
     * Access: ADM
     */
    public function permissions()
    {
        $this->authorize('viewAny', User::class);

        $admins = User::where('role', 'Admin')->orderBy('username')->get();
        $moderators = User::where('role', 'Moderator')->orderBy('username')->get();

        return view('pages.admin.users.permissions', compact('admins', 'moderators'));
    }

    /**
     * Promote a user to a specific role.
     * Access: ADM
     */
    public function promote(Request $request, User $user)
    {
        $this->authorize('updateRole', $user);

        $validated = $request->validate([
            'role' => ['required', Rule::in(['Moderator', 'Admin'])],
        ]);

        $oldRole = $user->role;
        $user->role = $validated['role'];
        $user->save();

        return redirect()
            ->back()
            ->with('success', "User '{$user->username}' has been promoted from {$oldRole} to {$validated['role']}.");
    }

    /**
     * Demote a user to Member role.
     * Access: ADM
     */
    public function demote(User $user)
    {
        $this->authorize('updateRole', $user);

        $oldRole = $user->role;
        $user->role = 'Member';
        $user->save();

        return redirect()
            ->back()
            ->with('success', "User '{$user->username}' has been demoted from {$oldRole} to Member.");
    }
}
