<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class AdminDashboardAccessTest extends TestCase
{
    use DatabaseMigrations;

    private function seedDatabase(): void
    {
        // Use unique email to avoid duplicate constraint when admin already exists
        $adminEmail = 'admin@test.local';

        if (! User::where('email', $adminEmail)->exists()) {
            User::create([
                'nama'       => 'Admin User',
                'email'      => $adminEmail,
                'no_telepon' => '08111111111',
                'password'   => bcrypt('AdminSeralyn123!'),
                'role'       => 'admin',
            ]);
        }

        $customerEmail = 'customer@test.local';

        if (! User::where('email', $customerEmail)->exists()) {
            User::create([
                'nama'       => 'Customer User',
                'email'      => $customerEmail,
                'no_telepon' => '08222222222',
                'password'   => bcrypt('password'),
                'role'       => 'customer',
            ]);
        }
    }

    public function test_admin_can_login_and_access_dashboard(): void
    {
        $this->seedDatabase();

        $response = $this->post('/login', [
            'email' => 'admin@test.local',
            'password' => 'AdminSeralyn123!',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_redirects_to_login_when_credentials_invalid(): void
    {
        $this->seedDatabase();

        $response = $this->post('/login', [
            'email' => 'admin@test.local',
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $response = $this->get('/admin/dashboard');

        $response->assertRedirect(route('login'));
    }

    public function test_customer_cannot_access_admin_dashboard(): void
    {
        $customerEmail = 'customer@test.local';

        if (! User::where('email', $customerEmail)->exists()) {
            User::create([
                'nama'       => 'Customer User',
                'email'      => $customerEmail,
                'no_telepon' => '08222222222',
                'password'   => bcrypt('password'),
                'role'       => 'customer',
            ]);
        }

        $customer = User::where('email', $customerEmail)->first();

        $this->actingAs($customer);

        $response = $this->get('/admin/dashboard');

        $response->assertStatus(403);
    }
}
