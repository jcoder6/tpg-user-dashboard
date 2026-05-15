{{-- Delete role confirmation modal (expects parent Alpine: deleteOpen, deleteTarget) --}}
<div
    x-show="deleteOpen"
    x-cloak
    class="fixed inset-0 z-[60] flex items-end justify-center p-4 sm:items-center"
    role="dialog"
    aria-modal="true"
    aria-labelledby="delete-role-title"
>
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="deleteOpen = false"></div>
    <div
        class="relative w-full max-w-md rounded-xl border border-slate-200 bg-white p-6 shadow-xl dark:border-slate-700 dark:bg-slate-900"
        @click.stop
    >
        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-red-100 dark:bg-red-950/50">
            <svg class="h-5 w-5 text-red-600 dark:text-red-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
            </svg>
        </div>
        <h3 id="delete-role-title" class="mt-4 text-lg font-semibold text-slate-900 dark:text-slate-100">Delete role?</h3>
        <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">
            <span class="font-medium text-slate-900 dark:text-slate-200" x-text="deleteTarget.name"></span>
            will be removed. This cannot be undone.
        </p>
        <p class="mt-2 text-sm text-slate-600 dark:text-slate-400" x-show="deleteTarget.usersCount > 0">
            <span class="font-semibold text-amber-700 dark:text-amber-400" x-text="deleteTarget.usersCount"></span>
            user(s) currently have this role; their assignment will be cleared.
        </p>
        <p class="mt-2 text-sm text-slate-600 dark:text-slate-400" x-show="deleteTarget.usersCount === 0">
            No users are assigned this role.
        </p>

        <form method="POST" x-bind:action="deleteTarget.url" class="mt-6 flex flex-wrap items-center justify-end gap-3">
            @csrf
            @method('DELETE')
            <button
                type="button"
                class="rounded-lg px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800"
                @click="deleteOpen = false"
            >
                Cancel
            </button>
            <button
                type="submit"
                class="inline-flex justify-center rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500"
            >
                Delete role
            </button>
        </form>
    </div>
</div>
