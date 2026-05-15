@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('heading', 'Dashboard')

@section('subheading', 'Overview of users and roles')

@section('content')
    <div class="space-y-8">
        // A component for displaying the total number of users and roles
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Total users</p>
                <p class="mt-2 text-3xl font-semibold tabular-nums text-slate-900 dark:text-slate-100">{{ $userCount }}</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Roles defined</p>
                <p class="mt-2 text-3xl font-semibold tabular-nums text-slate-900 dark:text-slate-100">{{ $roleCount }}</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:col-span-2 dark:border-slate-800 dark:bg-slate-900">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Signed in as</p>
                <p class="mt-2 truncate text-lg font-semibold text-slate-900 dark:text-slate-100">{{ auth()->user()->name }}</p>
                <p class="mt-1 truncate text-sm text-slate-600 dark:text-slate-400">{{ auth()->user()->email }}</p>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">
                    Role: <span class="font-medium text-slate-900 dark:text-slate-200">{{ auth()->user()->role?->name ?? '—' }}</span>
                </p>
            </div>
        </div>

        // A component for displaying the roles and member counts
        <div class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-base font-semibold text-slate-900 dark:text-slate-100">Roles &amp; member counts</h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">How many users are assigned to each role.</p>
                <ul class="mt-4 divide-y divide-slate-200 dark:divide-slate-700" role="list">
                    @forelse ($roles as $role)
                        <li class="flex flex-wrap items-center justify-between gap-2 py-3 text-sm first:pt-0 last:pb-0">
                            <div>
                                <p class="font-medium text-slate-900 dark:text-slate-100">{{ $role->name }}</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">{{ $role->slug }}</p>
                            </div>
                            <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium tabular-nums text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                @choice(':count user|:count users', $role->users_count)
                            </span>
                        </li>
                    @empty
                        <li class="py-6 text-center text-sm text-slate-500 dark:text-slate-400">No roles yet. Run migrations and seeders.</li>
                    @endforelse
                </ul>
            </div>

            // A component for displaying the recent users
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-base font-semibold text-slate-900 dark:text-slate-100">Recent users</h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Latest accounts in the system.</p>
                <div class="mt-4 overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-700">
                        <thead class="bg-slate-50 dark:bg-slate-800/50">
                            <tr>
                                <th scope="col" class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Name</th>
                                <th scope="col" class="hidden px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 sm:table-cell dark:text-slate-400">Role</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white dark:divide-slate-700 dark:bg-slate-900">
                            @forelse ($recentUsers as $u)
                                <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/30">
                                    <td class="whitespace-nowrap px-3 py-2.5">
                                        <span class="font-medium text-slate-900 dark:text-slate-100">{{ $u->name }}</span>
                                        <p class="text-xs text-slate-500 sm:hidden dark:text-slate-400">{{ $u->role?->name ?? '—' }}</p>
                                    </td>
                                    <td class="hidden whitespace-nowrap px-3 py-2.5 text-slate-600 sm:table-cell dark:text-slate-400">
                                        {{ $u->role?->name ?? '—' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="px-3 py-8 text-center text-slate-500 dark:text-slate-400">No users yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <p class="mt-4 text-right text-sm">
                    <a href="{{ route('users.index') }}" class="font-medium text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">View all users →</a>
                </p>
            </div>
        </div>
    </div>
@endsection
