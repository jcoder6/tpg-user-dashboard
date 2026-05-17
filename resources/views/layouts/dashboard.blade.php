<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title', 'Dashboard') — {{ config('app.name', 'Laravel') }}</title>

        @fonts

        <script src="https://cdn.tailwindcss.com"></script>
        <style>
            [x-cloak] {
                display: none !important;
            }
        </style>

    </head>
    @php
        $active = match (true) {
            request()->routeIs('dashboard') => 'dashboard',
            request()->routeIs('user-roles.*') => 'user-roles',
            default => 'users',
        };
        $isAdministrator = auth()->user()->isAdministrator();
    @endphp
    <body class="min-h-screen bg-slate-50 text-slate-900 antialiased dark:bg-slate-950 dark:text-slate-100">
        <div class="flex min-h-screen">
            {{-- Sidebar: branding and primary nav --}}
            <aside
                class="hidden w-64 shrink-0 flex-col border-r border-slate-200 bg-white md:flex dark:border-slate-800 dark:bg-slate-900"
            >
                <div class="flex h-16 items-center gap-2 border-b border-slate-200 px-5 dark:border-slate-800">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-600 text-sm font-bold text-white">UD</span>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold">User dashboard</p>
                        <p class="truncate text-xs text-slate-500 dark:text-slate-400">{{ auth()->user()->role?->name ?? 'Account' }}</p>
                    </div>
                </div>

                <nav class="flex flex-1 flex-col gap-1 p-3" aria-label="Main">
                    <a
                        href="{{ route('dashboard') }}"
                        @class([
                            'flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition',
                            'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/50 dark:text-indigo-300' => $active === 'dashboard',
                            'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800' => $active !== 'dashboard',
                        ])
                    >
                        <svg class="h-5 w-5 shrink-0 opacity-80" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                        </svg>
                        Dashboard
                    </a>
                    <a
                        href="{{ route('users.index') }}"
                        @class([
                            'flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition',
                            'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/50 dark:text-indigo-300' => $active === 'users',
                            'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800' => $active !== 'users',
                        ])
                    >
                        <svg class="h-5 w-5 shrink-0 opacity-80" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                        </svg>
                        Users
                    </a>
                    @if ($isAdministrator)
                        <a
                            href="{{ route('user-roles.index') }}"
                            @class([
                                'flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition',
                                'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/50 dark:text-indigo-300' => $active === 'user-roles',
                                'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800' => $active !== 'user-roles',
                            ])
                        >
                            <svg class="h-5 w-5 shrink-0 opacity-80" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Zm0 13.036h.008v.008H12v-.008Z" />
                            </svg>
                            User role
                        </a>
                    @endif
                </nav>

                <div class="border-t border-slate-200 p-3 text-xs text-slate-500 dark:border-slate-800 dark:text-slate-400">
                    v{{ app()->version() }}
                </div>
            </aside>

            {{-- Main column: header, mobile nav, page content --}}
            <div class="flex min-w-0 flex-1 flex-col">
                <header class="sticky top-0 z-10 flex h-16 items-center justify-between gap-4 border-b border-slate-200 bg-white/90 px-4 backdrop-blur dark:border-slate-800 dark:bg-slate-900/90 md:px-8">
                    <div class="flex min-w-0 items-center gap-3">
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-600 text-sm font-bold text-white md:hidden">UD</span>
                        <div class="min-w-0">
                            <h1 class="truncate text-lg font-semibold">
                                @yield('heading')
                            </h1>
                            <p class="hidden truncate text-sm text-slate-500 sm:block dark:text-slate-400">
                                @yield('subheading')
                            </p>
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-2">
                        @if (Route::has('login'))
                            @auth
                                <span class="hidden text-sm text-slate-600 sm:inline dark:text-slate-300">{{ auth()->user()->name ?? 'Signed in' }}</span>
                                @if (Route::has('logout'))
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button
                                            type="submit"
                                            class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                                        >
                                            Log out
                                        </button>
                                    </form>
                                @endif
                            @else
                                <a
                                    href="{{ route('login') }}"
                                    class="rounded-lg px-3 py-1.5 text-sm font-medium text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800"
                                >
                                    Log in
                                </a>
                                @if (Route::has('register'))
                                    <a
                                        href="{{ route('register') }}"
                                        class="rounded-lg bg-indigo-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-indigo-500"
                                    >
                                        Register
                                    </a>
                                @endif
                            @endauth
                        @endif
                    </div>
                </header>

                {{-- Mobile: section tabs --}}
                <nav class="flex gap-2 border-b border-slate-200 bg-white px-3 py-2 md:hidden dark:border-slate-800 dark:bg-slate-900" aria-label="Sections">
                    <a
                        href="{{ route('dashboard') }}"
                        @class([
                            'flex-1 rounded-lg px-3 py-2 text-center text-sm font-medium',
                            'bg-indigo-600 text-white' => $active === 'dashboard',
                            'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200' => $active !== 'dashboard',
                        ])
                    >
                        Dashboard
                    </a>
                    <a
                        href="{{ route('users.index') }}"
                        @class([
                            'flex-1 rounded-lg px-3 py-2 text-center text-sm font-medium',
                            'bg-indigo-600 text-white' => $active === 'users',
                            'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200' => $active !== 'users',
                        ])
                    >
                        Users
                    </a>
                    @if ($isAdministrator)
                        <a
                            href="{{ route('user-roles.index') }}"
                            @class([
                                'flex-1 rounded-lg px-3 py-2 text-center text-sm font-medium',
                                'bg-indigo-600 text-white' => $active === 'user-roles',
                                'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200' => $active !== 'user-roles',
                            ])
                        >
                            User role
                        </a>
                    @endif
                </nav>

                {{-- Flash messages and @yield('content') --}}
                <main class="flex-1 p-4 md:p-8">
                    @if (session('status'))
                        <div
                            class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-200"
                            role="status"
                        >
                            {{ session('status') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div
                            class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-900 dark:bg-red-950/40 dark:text-red-200"
                            role="alert"
                        >
                            {{ session('error') }}
                        </div>
                    @endif
                    @yield('content')
                </main>
            </div>
        </div>
        @stack('scripts')
    </body>
</html>
