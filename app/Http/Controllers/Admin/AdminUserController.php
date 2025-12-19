<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

use App\Models\Notification;
use App\Events\NotificationSend;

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
     * Block the specified user.
     * Access: ADM
     */
    public function block(User $user)
    {
        $this->authorize('block', $user);

        $user->is_blocked = true;
        $user->save();

        $notification = Notification::create([
            'user_id' => $user->id,
            'content' => 'You have been blocked by an administrator.',
            'type' => 'General',
            'link' => '#',
            'is_read' => false,
            'created_at' => now(),
        ]);

        event(new NotificationSend($notification));

        return back()->with('success', "User '{$user->username}' has been blocked.");
    }

    /**
     * Unblock the specified user.
     * Access: ADM
     */
    public function unblock(User $user)
    {
        $this->authorize('unblock', $user);

        $user->is_blocked = false;
        $user->save();

        $notification = Notification::create([
            'user_id' => $user->id,
            'content' => 'You have been unblocked by an administrator.',
            'type' => 'General',
            'link' => '#',
            'is_read' => false,
            'created_at' => now(),
        ]);

        event(new NotificationSend($notification));

        return back()->with('success', "User '{$user->username}' has been unblocked.");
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
}
