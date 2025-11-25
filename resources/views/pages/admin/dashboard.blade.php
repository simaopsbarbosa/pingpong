@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div>
            <h2 class="text-3xl font-bold text-gray-800">Admin Dashboard</h2>
            <p class="text-gray-600 mt-1">Welcome, {{ Auth::user()->display_name }}! Manage your PingPong Q&A community.</p>
        </div>

        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-blue-50 border-l-4 border-blue-500 rounded-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-blue-600 font-medium">Total Users</p>
                        <p class="text-3xl font-bold text-blue-900 mt-2">{{ \App\Models\User::count() }}</p>
                    </div>
                    <svg class="w-12 h-12 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                </div>
            </div>

            <div class="bg-yellow-50 border-l-4 border-yellow-500 rounded-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-yellow-600 font-medium">Moderators</p>
                        <p class="text-3xl font-bold text-yellow-900 mt-2">
                            {{ \App\Models\User::where('role', 'Moderator')->count() }}
                        </p>
                    </div>
                    <svg class="w-12 h-12 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                        </path>
                    </svg>
                </div>
            </div>

            <div class="bg-red-50 border-l-4 border-red-500 rounded-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-red-600 font-medium">Administrators</p>
                        <p class="text-3xl font-bold text-red-900 mt-2">
                            {{ \App\Models\User::where('role', 'Admin')->count() }}
                        </p>
                    </div>
                    <svg class="w-12 h-12 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                        </path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Management Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- User Management Card -->
            <div class="bg-white border rounded-lg p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h3 class="text-xl font-semibold text-gray-800">User Management</h3>
                        <p class="text-sm text-gray-600 mt-1">Manage user accounts, roles, and permissions</p>
                    </div>
                    <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                        </path>
                    </svg>
                </div>
                <div class="space-y-2">
                    <a href="{{ route('admin.users.index') }}" class="block text-blue-600 hover:text-blue-800 font-medium">
                        → View All Users
                    </a>
                    <a href="{{ route('admin.users.create') }}" class="block text-blue-600 hover:text-blue-800 font-medium">
                        → Create New User
                    </a>
                    <a href="{{ route('admin.users.index', ['role' => 'moderator']) }}"
                        class="block text-blue-600 hover:text-blue-800 font-medium">
                        → View Moderators
                    </a>
                </div>
            </div>

            <!-- Content Moderation Card -->
            <div class="bg-white border rounded-lg p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h3 class="text-xl font-semibold text-gray-800">Content Moderation</h3>
                        <p class="text-sm text-gray-600 mt-1">Review reports and manage content</p>
                    </div>
                    <svg class="w-8 h-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                        </path>
                    </svg>
                </div>
                <div class="space-y-2">
                    <a href="{{ route('moderator.reports.index') }}"
                        class="block text-blue-600 hover:text-blue-800 font-medium">
                        → View Reports Queue
                    </a>
                </div>
            </div>

            <!-- Tag Management Card (Placeholder) -->
            <div class="bg-white border rounded-lg p-6 hover:shadow-lg transition-shadow opacity-50">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h3 class="text-xl font-semibold text-gray-800">Tag Management</h3>
                        <p class="text-sm text-gray-600 mt-1">Create and manage question tags</p>
                    </div>
                    <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                        </path>
                    </svg>
                </div>
                <p class="text-sm text-gray-500 italic">Coming soon...</p>
            </div>

            <!-- System Settings Card (Placeholder) -->
            <div class="bg-white border rounded-lg p-6 hover:shadow-lg transition-shadow opacity-50">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h3 class="text-xl font-semibold text-gray-800">System Settings</h3>
                        <p class="text-sm text-gray-600 mt-1">Configure system-wide settings</p>
                    </div>
                    <svg class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                        </path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
                <p class="text-sm text-gray-500 italic">Coming soon...</p>
            </div>
        </div>

        <!-- Recent Activity (Placeholder) -->
        <div class="bg-white border rounded-lg p-6">
            <h3 class="text-xl font-semibold text-gray-800 mb-4">Recent Admin Activity</h3>
            <div class="text-center py-8">
                <svg class="mx-auto w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                    </path>
                </svg>
                <p class="text-gray-500 italic">Activity logging coming soon...</p>
            </div>
        </div>
    </div>

    <!-- Management Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- User Management Card -->
        <div class="bg-white border rounded-lg p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <h3 class="text-xl font-semibold text-gray-800">User Management</h3>
                    <p class="text-sm text-gray-600 mt-1">Manage user accounts, roles, and permissions</p>
                </div>
                <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </div>
            <div class="space-y-2">
                <a href="{{ route('admin.users.index') }}" 
                   class="block text-blue-600 hover:text-blue-800 font-medium">
                    → View All Users
                </a>
                <a href="{{ route('admin.users.create') }}" 
                   class="block text-blue-600 hover:text-blue-800 font-medium">
                    → Create New User
                </a>
                <a href="{{ route('admin.users.index', ['role' => 'moderator']) }}" 
                   class="block text-blue-600 hover:text-blue-800 font-medium">
                    → View Moderators
                </a>
            </div>
        </div>

        <!-- Content Moderation Card (Placeholder) -->
        <div class="bg-white border rounded-lg p-6 hover:shadow-lg transition-shadow opacity-50">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <h3 class="text-xl font-semibold text-gray-800">Content Moderation</h3>
                    <p class="text-sm text-gray-600 mt-1">Review reports and manage content</p>
                </div>
                <svg class="w-8 h-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
            <p class="text-sm text-gray-500 italic">Coming soon...</p>
        </div>

        <!-- Tag Management Card -->
        <div class="bg-white border rounded-lg p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <h3 class="text-xl font-semibold text-gray-800">Tag Management</h3>
                    <p class="text-sm text-gray-600 mt-1">Create and manage question tags</p>
                </div>
                <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                </svg>
            </div>
            <div class="space-y-2">
                <a href="{{ route('admin.tags.index') }}" 
                   class="block text-green-600 hover:text-green-800 font-medium">
                    → View All Tags
                </a>
                <a href="{{ route('admin.tags.create') }}" 
                   class="block text-green-600 hover:text-green-800 font-medium">
                    → Create New Tag
                </a>
                <p class="text-sm text-gray-600 mt-2">
                    Total Tags: <strong>{{ \App\Models\Tag::count() }}</strong>
                </p>
            </div>
        </div>

        <!-- System Settings Card (Placeholder) -->
        <div class="bg-white border rounded-lg p-6 hover:shadow-lg transition-shadow opacity-50">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <h3 class="text-xl font-semibold text-gray-800">System Settings</h3>
                    <p class="text-sm text-gray-600 mt-1">Configure system-wide settings</p>
                </div>
                <svg class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
            </div>
            <p class="text-sm text-gray-500 italic">Coming soon...</p>
        </div>
    </div>

    <!-- Recent Activity (Placeholder) -->
    <div class="bg-white border rounded-lg p-6">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">Recent Admin Activity</h3>
        <div class="text-center py-8">
            <svg class="mx-auto w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <p class="text-gray-500 italic">Activity logging coming soon...</p>
        </div>
    </div>
</div>
@endsection
