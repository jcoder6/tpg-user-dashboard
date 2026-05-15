<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\RequiresPhpExtension;
use Tests\TestCase;

#[RequiresPhpExtension('pdo_sqlite')]
class MemberDashboardAccessTest extends TestCase
{
    use RefreshDatabase;

    private function memberUser(): User
    {
        $this->seed(RoleSeeder::class);

        return User::factory()->create([
            'role_id' => Role::query()->where('slug', 'member')->value('id'),
        ]);
    }

    public function test_member_can_view_users_index(): void
    {
        $this->actingAs($this->memberUser())
            ->get(route('users.index'))
            ->assertOk();
    }

    public function test_member_cannot_access_role_routes(): void
    {
        $member = $this->memberUser();

        $this->actingAs($member)
            ->get(route('user-roles.index'))
            ->assertForbidden();
    }

    public function test_member_cannot_mutate_users(): void
    {
        $member = $this->memberUser();
        $roleId = Role::query()->where('slug', 'member')->value('id');

        $this->actingAs($member)
            ->post(route('users.store'), [
                'name' => 'New',
                'email' => 'new-user@example.com',
                'password' => 'password123',
                'role_id' => $roleId,
                '_context' => 'create',
            ])
            ->assertForbidden();

        $target = User::factory()->create([
            'role_id' => $roleId,
        ]);

        $this->actingAs($member)
            ->put(route('users.update', $target), [
                'user_id' => $target->id,
                'name' => 'Changed',
                'email' => $target->email,
                'password' => '',
                'role_id' => $roleId,
                '_context' => 'edit',
            ])
            ->assertForbidden();

        $this->actingAs($member)
            ->delete(route('users.destroy', $target))
            ->assertForbidden();
    }
}
