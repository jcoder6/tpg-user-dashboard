<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function index(): View // A function to display the roles index page
    {
        $roles = Role::query()
            ->withCount('users')
            ->orderBy('name')
            ->get();

        return view('roles.index', compact('roles'));
    }

    public function store(Request $request): RedirectResponse // A function to create a new role
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                'unique:roles,slug',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
            ],
            'description' => ['nullable', 'string', 'max:65535'],
        ]);

        Role::query()->create($validated);

        return redirect()->route('user-roles.index')
            ->with('status', 'Role created successfully.');
    }

    public function update(Request $request, Role $role): RedirectResponse // A function to update a role
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('roles', 'slug')->ignore($role->id),
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
            ],
            'description' => ['nullable', 'string', 'max:65535'],
        ]);

        $role->update($validated);

        return redirect()->route('user-roles.index')
            ->with('status', 'Role updated successfully.');
    }

    public function destroy(Role $role): RedirectResponse // A function to delete a role
    {
        $role->delete();

        return redirect()->route('user-roles.index')
            ->with('status', 'Role deleted successfully.');
    }
}
