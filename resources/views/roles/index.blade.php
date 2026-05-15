@extends('layouts.dashboard')

@php
    $hasCreateErrors = $errors->any() && old('_context') === 'create';
    $hasEditErrors = $errors->any() && old('_context') === 'edit';
    $oldEditPayload = $hasEditErrors
        ? [
            'id' => (int) old('role_id'),
            'name' => old('name', ''),
            'slug' => old('slug', ''),
            'description' => old('description', ''),
        ]
        : null;
@endphp

@section('title', 'User roles')

@section('heading', 'User roles')

@section('subheading', 'Define roles and assign them to users')

@section('content')
    <div
        class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900"
        x-data="{
            createOpen: {{ $hasCreateErrors ? 'true' : 'false' }},
            editOpen: {{ $hasEditErrors ? 'true' : 'false' }},
            deleteOpen: false,
            deleteTarget: { name: '', usersCount: 0, url: '' },
            editing: {{ \Illuminate\Support\Js::from($oldEditPayload ?? ['id' => null, 'name' => '', 'slug' => '', 'description' => '']) }},
            openEdit(role) {
                this.editing = {
                    id: role.id,
                    name: role.name,
                    slug: role.slug,
                    description: role.description ?? '',
                };
                this.editOpen = true;
            },
            openDelete(payload) {
                this.deleteTarget = {
                    name: payload.name,
                    usersCount: payload.usersCount ?? 0,
                    url: payload.url,
                };
                this.deleteOpen = true;
            },
        }"
        @keydown.escape.window="createOpen = false; editOpen = false; deleteOpen = false"
    >
        <div class="flex flex-wrap items-start justify-between gap-4">
            // A component for displaying the roles heading and description
            <div>
                <h2 class="text-base font-semibold">All roles</h2>
                <p class="mt-1 max-w-xl text-sm text-slate-600 dark:text-slate-400">
                    Each role can be linked to users. Deleting a role clears it from users (their <code class="rounded bg-slate-100 px-1 py-0.5 text-xs dark:bg-slate-800">role_id</code> is set to null).
                </p>
            </div>
            <button
                type="button"
                class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-500"
                @click="createOpen = true"
            >
                Add role
            </button>
        </div>

        // A component for displaying the roles table
        <div class="mt-8 overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
            <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700">
                <thead class="bg-slate-50 dark:bg-slate-800/50">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                            Role
                        </th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                            Slug
                        </th>
                        <th scope="col" class="hidden px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 md:table-cell dark:text-slate-400">
                            Description
                        </th>
                        <th scope="col" class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                            Users
                        </th>
                        <th scope="col" class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white dark:divide-slate-700 dark:bg-slate-900">
                    @forelse ($roles as $roleRow)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/30">
                            <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-slate-900 dark:text-slate-100">
                                {{ $roleRow->name }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-sm font-mono text-slate-600 dark:text-slate-400">
                                {{ $roleRow->slug }}
                            </td>
                            <td class="hidden max-w-md px-4 py-3 text-sm text-slate-600 md:table-cell dark:text-slate-400">
                                {{ $roleRow->description ? \Illuminate\Support\Str::limit($roleRow->description, 80) : '—' }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-right text-sm text-slate-600 dark:text-slate-400">
                                {{ $roleRow->users_count }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-right text-sm">
                                <div class="flex items-center justify-end gap-2">
                                    <button
                                        type="button"
                                        class="rounded-lg px-2 py-1 font-medium text-indigo-600 hover:bg-indigo-50 dark:text-indigo-400 dark:hover:bg-indigo-950/40"
                                        @click="openEdit(@js($roleRow->only(['id', 'name', 'slug', 'description'])))"
                                    >
                                        Edit
                                    </button>
                                    <button
                                        type="button"
                                        class="rounded-lg px-2 py-1 font-medium text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/30"
                                        @click="openDelete(@js(['name' => $roleRow->name, 'usersCount' => $roleRow->users_count, 'url' => route('user-roles.destroy', $roleRow)]))"
                                    >
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-12 text-center text-sm text-slate-500 dark:text-slate-400">
                                No roles yet. Add one or run <span class="font-mono text-xs">php artisan db:seed</span>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        // A component for displaying the create role modal
        @include('roles.partials.modal-create')
        // A component for displaying the edit role modal
        @include('roles.partials.modal-edit')
        // A component for displaying the delete role modal
        @include('roles.partials.modal-delete')
    </div>
@endsection

@push('scripts')
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>
@endpush
