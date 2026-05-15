{{-- Edit role modal (expects parent Alpine: editOpen, editing) --}}
<div
    x-show="editOpen"
    x-cloak
    class="fixed inset-0 z-50 flex items-end justify-center p-4 sm:items-center"
    role="dialog"
    aria-modal="true"
    aria-labelledby="edit-role-title"
>
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="editOpen = false"></div>
    <div
        class="relative max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-xl border border-slate-200 bg-white p-6 shadow-xl dark:border-slate-700 dark:bg-slate-900"
        @click.stop
    >
        <h3 id="edit-role-title" class="text-lg font-semibold text-slate-900 dark:text-slate-100">Edit role</h3>
        <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Update name, slug, or description.</p>

        <form method="POST" x-bind:action="`{{ url('/user-roles') }}/${editing.id}`" class="mt-6 space-y-5">
            @csrf
            @method('PUT')
            <input type="hidden" name="_context" value="edit">
            <input type="hidden" name="role_id" x-bind:value="editing.id">

            <div>
                <label for="edit_name" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Name</label>
                <input
                    id="edit_name"
                    name="name"
                    type="text"
                    x-model="editing.name"
                    required
                    class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100"
                >
                @error('name')
                    @if ($hasEditErrors)
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @endif
                @enderror
            </div>

            <div>
                <label for="edit_slug" class="block text-sm font-medium text-slate-700 dark:text-slate-300">
                    Slug
                    <span class="font-normal text-slate-500 dark:text-slate-400">(lowercase, hyphens only)</span>
                </label>
                <input
                    id="edit_slug"
                    name="slug"
                    type="text"
                    x-model="editing.slug"
                    required
                    pattern="[a-z0-9]+(-[a-z0-9]+)*"
                    class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 font-mono text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100"
                >
                @error('slug')
                    @if ($hasEditErrors)
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @endif
                @enderror
            </div>

            <div>
                <label for="edit_description" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Description</label>
                <textarea
                    id="edit_description"
                    name="description"
                    rows="4"
                    x-model="editing.description"
                    class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100"
                ></textarea>
                @error('description')
                    @if ($hasEditErrors)
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @endif
                @enderror
            </div>

            <div class="flex flex-wrap items-center justify-end gap-3 pt-2">
                <button
                    type="button"
                    class="rounded-lg px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800"
                    @click="editOpen = false"
                >
                    Cancel
                </button>
                <button
                    type="submit"
                    class="inline-flex justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500"
                >
                    Save changes
                </button>
            </div>
        </form>
    </div>
</div>
