<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_the_users_table(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create([
            'name' => 'Cliente de prueba',
            'role' => 'user',
        ]);

        $this->actingAs($admin)
            ->get(route('users.index'))
            ->assertOk()
            ->assertSee('Usuarios')
            ->assertSee($customer->name)
            ->assertSee($customer->email);
    }

    public function test_admin_can_create_an_administrator(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('users.store'), [
                'name' => 'Nueva Administradora',
                'email' => 'nueva.admin@example.com',
                'role' => 'admin',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])
            ->assertRedirect(route('users.index'))
            ->assertSessionHasNoErrors();

        $created = User::where('email', 'nueva.admin@example.com')->firstOrFail();

        $this->assertSame('admin', $created->role);
        $this->assertTrue(Hash::check('password123', $created->password));
    }

    public function test_admin_can_update_a_user_without_changing_the_password(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'user']);
        $password = $customer->password;

        $this->actingAs($admin)
            ->put(route('users.update', $customer), [
                'name' => 'Nombre actualizado',
                'email' => 'actualizado@example.com',
                'role' => 'admin',
                'password' => '',
                'password_confirmation' => '',
            ])
            ->assertRedirect(route('users.index'))
            ->assertSessionHasNoErrors();

        $customer->refresh();

        $this->assertSame('Nombre actualizado', $customer->name);
        $this->assertSame('actualizado@example.com', $customer->email);
        $this->assertSame('admin', $customer->role);
        $this->assertSame($password, $customer->password);
    }

    public function test_admin_can_delete_another_user(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'user']);

        $this->actingAs($admin)
            ->delete(route('users.destroy', $customer))
            ->assertRedirect(route('users.index'));

        $this->assertModelMissing($customer);
    }

    public function test_customer_cannot_manage_users(): void
    {
        $customer = User::factory()->create(['role' => 'user']);

        $this->actingAs($customer)
            ->get(route('users.index'))
            ->assertForbidden();
    }

    public function test_admin_cannot_delete_their_own_account(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->delete(route('users.destroy', $admin))
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('error');

        $this->assertModelExists($admin);
    }

    public function test_last_administrator_cannot_be_demoted_or_deleted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'user']);

        $this->actingAs($admin)
            ->put(route('users.update', $admin), [
                'name' => $admin->name,
                'email' => $admin->email,
                'role' => 'user',
                'password' => '',
                'password_confirmation' => '',
            ])
            ->assertSessionHasErrors('role');

        $this->actingAs($admin)
            ->delete(route('users.destroy', $customer))
            ->assertRedirect(route('users.index'));

        $otherAdmin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->delete(route('users.destroy', $otherAdmin))
            ->assertRedirect(route('users.index'));

        $this->assertSame(1, User::where('role', 'admin')->count());
    }
}
