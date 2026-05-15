{{-- Create user modal (expects parent Alpine: createOpen; $hasCreateErrors, $roles) --}}
<div
    x-show="createOpen"
    x-cloak
    class="fixed inset-0 z-50 flex items-end justify-center p-4 sm:items-center"
    role="dialog"
    aria-modal="true"
    aria-labelledby="create-user-title"
>
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="createOpen = false"></div>
    <div
        class="relative max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-xl border border-slate-200 bg-white p-6 shadow-xl dark:border-slate-700 dark:bg-slate-900"
        @click.stop
    >
        <h3 id="create-user-title" class="text-lg font-semibold text-slate-900 dark:text-slate-100">Add user</h3>
        <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Every new user must be assigned a role. Add roles under <span class="font-medium">User role</span> if this list is empty.</p>

        <form method="POST" action="{{ route('users.store') }}" class="mt-6 space-y-5">
            @csrf
            <input type="hidden" name="_context" value="create">

            <div>
                <label for="create_user_name" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Name</label>
                <input
                    id="create_user_name"
                    name="name"
                    type="text"
                    value="{{ $hasCreateErrors ? old('name') : '' }}"
                    required
                    autocomplete="name"
                    class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100"
                >
                @error('name')
                    @if ($hasCreateErrors)
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @endif
                @enderror
            </div>

            <div>
                <label for="create_user_email" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Email</label>
                <input
                    id="create_user_email"
                    name="email"
                    type="email"
                    value="{{ $hasCreateErrors ? old('email') : '' }}"
                    required
                    autocomplete="email"
                    class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100"
                >
                @error('email')
                    @if ($hasCreateErrors)
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @endif
                @enderror
            </div>

            <div>
                <label for="create_user_password" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Password</label>
                <input
                    id="create_user_password"
                    name="password"
                    type="password"
                    required
                    autocomplete="new-password"
                    class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100"
                >
                @error('password')
                    @if ($hasCreateErrors)
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @endif
                @enderror
            </div>

            <div>
                <label for="create_user_role_id" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Role <span class="text-red-600 dark:text-red-400">*</span></label>
                @php
                    $createRoleSelected = $hasCreateErrors && old('role_id') !== null && old('role_id') !== '';
                @endphp
                <select
                    id="create_user_role_id"
                    name="role_id"
                    required
                    class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100"
                >
                    <option value="" disabled @if (! $createRoleSelected) selected @endif>Select a role…</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}" @selected($hasCreateErrors && (string) old('role_id') === (string) $role->id)>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
                @error('role_id')
                    @if ($hasCreateErrors)
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @endif
                @enderror
            </div>

            <div class="flex flex-wrap items-center justify-end gap-3 pt-2">
                <button
                    type="button"
                    class="rounded-lg px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800"
                    @click="createOpen = false"
                >
                    Cancel
                </button>
                <button
                    type="submit"
                    class="inline-flex justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500"
                >
                    Create user
                </button>
            </div>
        </form>
    </div>
</div>
