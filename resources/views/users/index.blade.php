@extends('layouts.dashboard')

@php
    $hasCreateErrors = $errors->any() && old('_context') === 'create';
    $hasEditErrors = $errors->any() && old('_context') === 'edit';
    $oldEditPayload = $hasEditErrors
        ? [
            'id' => (int) old('user_id'),
            'name' => old('name', ''),
            'email' => old('email', ''),
            'role_id' => old('role_id') !== null && old('role_id') !== '' ? (string) old('role_id') : '',
        ]
        : null;
    $isAdministrator = auth()->user()->isAdministrator();
@endphp

@section('title', 'Users')

@section('heading', 'Users')

@section('subheading')
    @if ($isAdministrator)
        Manage accounts and access
    @else
        View directory (read-only)
    @endif
@endsection

@section('content')
    <div
        class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900"
        @if ($isAdministrator)
            x-data="{
                createOpen: {{ $hasCreateErrors ? 'true' : 'false' }},
                editOpen: {{ $hasEditErrors ? 'true' : 'false' }},
                deleteOpen: false,
                deleteTarget: { name: '', email: '', url: '' },
                editing: {{ \Illuminate\Support\Js::from($oldEditPayload ?? ['id' => null, 'name' => '', 'email' => '', 'role_id' => '']) }},
                openEdit(user) {
                    this.editing = {
                        id: user.id,
                        name: user.name,
                        email: user.email,
                        role_id: user.role_id !== null && user.role_id !== undefined ? String(user.role_id) : '',
                    };
                    this.editOpen = true;
                },
                openDelete(payload) {
                    this.deleteTarget = {
                        name: payload.name,
                        email: payload.email,
                        url: payload.url,
                    };
                    this.deleteOpen = true;
                },
            }"
            @keydown.escape.window="createOpen = false; editOpen = false; deleteOpen = false"
        @endif
    >
        <div class="flex flex-wrap items-start justify-between gap-4">
            // A component for displaying the users heading and description
            <div>
                <h2 class="text-base font-semibold">All users</h2>
                <p class="mt-1 max-w-xl text-sm text-slate-600 dark:text-slate-400">
                    @if ($isAdministrator)
                        Create and manage users. Every user must have a role on create and on update.
                    @else
                        You can view users and roles in the directory. Only administrators can add, edit, or remove accounts.
                    @endif
                </p>
            </div>
            @if ($isAdministrator)
                // A component for displaying the add user button
                <button
                    type="button"
                    class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-500"
                    @click="createOpen = true"
                >
                    Add user
                </button>
            @endif
        </div>

        // A component for displaying the users table
        <div class="mt-8 overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
            <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700">
                <thead class="bg-slate-50 dark:bg-slate-800/50">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                            Name
                        </th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                            Email
                        </th>
                        <th scope="col" class="hidden px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 md:table-cell dark:text-slate-400">
                            Role
                        </th>
                        @if ($isAdministrator)
                            <th scope="col" class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                Actions
                            </th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white dark:divide-slate-700 dark:bg-slate-900">
                    @forelse ($users as $userRow)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/30">
                            <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-slate-900 dark:text-slate-100">
                                {{ $userRow->name }}
                                @if ($userRow->id === auth()->id())
                                    <span class="ml-2 rounded bg-slate-200 px-1.5 py-0.5 text-xs font-normal text-slate-600 dark:bg-slate-700 dark:text-slate-300">You</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-sm text-slate-600 dark:text-slate-400">
                                {{ $userRow->email }}
                            </td>
                            <td class="hidden whitespace-nowrap px-4 py-3 text-sm text-slate-600 md:table-cell dark:text-slate-400">
                                {{ $userRow->role?->name ?? '—' }}
                            </td>
                            @if ($isAdministrator)
                                <td class="whitespace-nowrap px-4 py-3 text-right text-sm">
                                    <div class="flex items-center justify-end gap-2">
                                        <button
                                            type="button"
                                            class="rounded-lg px-2 py-1 font-medium text-indigo-600 hover:bg-indigo-50 dark:text-indigo-400 dark:hover:bg-indigo-950/40"
                                            @click="openEdit(@js($userRow->only(['id', 'name', 'email', 'role_id'])))"
                                        >
                                            Edit
                                        </button>
                                        @if ($userRow->id !== auth()->id())
                                            <button
                                                type="button"
                                                class="rounded-lg px-2 py-1 font-medium text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/30"
                                                @click="openDelete(@js(['name' => $userRow->name, 'email' => $userRow->email, 'url' => route('users.destroy', $userRow)]))"
                                            >
                                                Delete
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isAdministrator ? 4 : 3}}" class="px-4 py-12 text-center text-sm text-slate-500 dark:text-slate-400">
                                @if ($isAdministrator)
                                    No users yet. Add one or run <span class="font-mono text-xs">php artisan db:seed</span>.
                                @else
                                    No users in the directory yet.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($isAdministrator)
            // A component for displaying the create user modal
            @include('users.partials.modal-create')
            // A component for displaying the edit user modal
            @include('users.partials.modal-edit')
            // A component for displaying the delete user modal
            @include('users.partials.modal-delete')
        @endif
    </div>
@endsection

@push('scripts')
    @if ($isAdministrator)
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>
    @endif
@endpush
