<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title', 'Sign in') — {{ config('app.name', 'Laravel') }}</title>

        @fonts

        <script src="https://cdn.tailwindcss.com"></script>

    </head>
    <body class="min-h-screen bg-slate-50 text-slate-900 antialiased dark:bg-slate-950 dark:text-slate-100">
        <div class="flex min-h-screen flex-col items-center justify-center px-4 py-12">
            <a href="{{ route('login') }}" class="mb-8 flex items-center gap-2 text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-slate-100">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-600 text-sm font-bold text-white">UD</span>
                <span class="font-semibold">{{ config('app.name', 'Laravel') }}</span>
            </a>

            @yield('content')

            <p class="mt-8 text-center text-xs text-slate-500 dark:text-slate-400">
                v{{ app()->version() }}
            </p>
        </div>
    </body>
</html>
