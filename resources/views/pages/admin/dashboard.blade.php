@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div>
            <h2 class="text-3xl font-bold text-text-primary">Admin Dashboard</h2>
            <p class="text-text-secondary mt-1">Welcome, {{ Auth::user()->display_name }}! Manage your PingPong Q&A
                community.</p>
        </div>

        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-surface border-l-4 border-blue-500 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-blue-500 font-medium">Total Users</p>
                        <p class="text-3xl font-bold text-text-primary mt-2">{{ \App\Models\User::count() }}</p>
                    </div>
                    <svg class="w-12 h-12 text-blue-500/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                </div>
            </div>

            <div class="bg-surface border-l-4 border-yellow-500 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-yellow-500 font-medium">Moderators</p>
                        <p class="text-3xl font-bold text-text-primary mt-2">
                            {{ \App\Models\User::where('role', 'Moderator')->count() }}
                        </p>
                    </div>
                    <svg class="w-12 h-12 text-yellow-500/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                        </path>
                    </svg>
                </div>
            </div>

            <div class="bg-surface border-l-4 border-red-500 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-red-500 font-medium">Administrators</p>
                        <p class="text-3xl font-bold text-text-primary mt-2">
                            {{ \App\Models\User::where('role', 'Admin')->count() }}
                        </p>
                    </div>
                    <svg class="w-12 h-12 text-red-500/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                        </path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Management Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- User Management Card -->
            <div class="bg-surface border border-surface-highlight rounded-lg p-6 hover:border-accent/30 transition-colors">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h3 class="text-xl font-semibold text-text-primary">User Management</h3>
                        <p class="text-sm text-text-secondary mt-1">Manage user accounts, roles, and permissions</p>
                    </div>
                    <svg class="w-8 h-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                        </path>
                    </svg>
                </div>
                <div class="space-y-2">
                    <a href="{{ route('admin.users.index') }}"
                        class="block text-accent hover:text-accent-hover font-medium">
                        → View All Users
                    </a>
                    <a href="{{ route('admin.users.create') }}"
                        class="block text-accent hover:text-accent-hover font-medium">
                        → Create New User
                    </a>
                    <a href="{{ route('admin.users.index', ['role' => 'moderator']) }}"
                        class="block text-accent hover:text-accent-hover font-medium">
                        → View Moderators
                    </a>
                </div>
            </div>

            <!-- Content Moderation Card -->
            <div class="bg-surface border border-surface-highlight rounded-lg p-6 hover:border-accent/30 transition-colors">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h3 class="text-xl font-semibold text-text-primary">Content Moderation</h3>
                        <p class="text-sm text-text-secondary mt-1">Review reports and manage content</p>
                    </div>
                    <svg class="w-8 h-8 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                        </path>
                    </svg>
                </div>
                <div class="space-y-2">
                    <a href="{{ route('moderator.reports.index') }}"
                        class="block text-accent hover:text-accent-hover font-medium">
                        → View Reports Queue
                    </a>
                </div>
            </div>

            <!-- Tag Management Card -->
            <div class="bg-surface border border-surface-highlight rounded-lg p-6 hover:border-accent/30 transition-colors">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h3 class="text-xl font-semibold text-text-primary">Tag Management</h3>
                        <p class="text-sm text-text-secondary mt-1">Create and manage question tags</p>
                    </div>
                    <svg class="w-8 h-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                        </path>
                    </svg>
                </div>
                <div class="space-y-2">
                    <a href="{{ route('admin.tags.index') }}" class="block text-accent hover:text-accent-hover font-medium">
                        → View All Tags
                    </a>
                    <a href="{{ route('admin.tags.create') }}"
                        class="block text-accent hover:text-accent-hover font-medium">
                        → Create New Tag
                    </a>
                    <p class="text-sm text-text-secondary mt-4">
                        Total Tags: <strong>{{ \App\Models\Tag::count() }}</strong>
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection