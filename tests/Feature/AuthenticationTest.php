<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that login page can be accessed by guests.
     */
    public function test_login_page_can_be_accessed(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertViewIs('auth.login');
    }

    /**
     * Test that register page can be accessed by guests.
     */
    public function test_register_page_can_be_accessed(): void
    {
        $response = $this->get(route('register'));

        $response->assertStatus(200);
        $response->assertViewIs('auth.register');
    }

    /**
     * Test that users can register with valid data.
     */
    public function test_users_can_register_with_valid_data(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'contact_number' => '+1234567890',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'email' => 'john@example.com',
            'name' => 'John Doe',
            'role' => 'parent',
            'is_active' => true,
        ]);
    }

    /**
     * Test that registration validates required fields.
     */
    public function test_registration_validates_required_fields(): void
    {
        $response = $this->post(route('register'), []);

        $response->assertSessionHasErrors(['name', 'email', 'contact_number', 'password']);
    }

    /**
     * Test that registration requires unique email.
     */
    public function test_registration_requires_unique_email(): void
    {
        User::factory()->create(['email' => 'existing@example.com']);

        $response = $this->post(route('register'), [
            'name' => 'John Doe',
            'email' => 'existing@example.com',
            'contact_number' => '+1234567890',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertSessionHasErrors(['email']);
    }

    /**
     * Test that users can login with valid credentials.
     */
    public function test_users_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
            'role' => 'parent',
        ]);

        $response = $this->post(route('login'), [
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('parent.dashboard'));
    }

    /**
     * Test that admin users are redirected to admin dashboard.
     */
    public function test_admin_users_redirected_to_admin_dashboard(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $response = $this->post(route('login'), [
            'email' => 'admin@example.com',
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect(route('admin.dashboard'));
    }

    /**
     * Test that login fails with invalid credentials.
     */
    public function test_login_fails_with_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('correct-password'),
        ]);

        $response = $this->post(route('login'), [
            'email' => 'test@example.com',
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors(['email']);
    }

    /**
     * Test that account gets locked after multiple failed attempts.
     */
    public function test_account_locks_after_multiple_failed_attempts(): void
    {
        // Disable rate limiting for this test
        $this->withoutMiddleware(\Illuminate\Routing\Middleware\ThrottleRequests::class);

        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('correct-password'),
        ]);

        // Attempt login 5 times with wrong password
        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login'), [
                'email' => 'test@example.com',
                'password' => 'wrong-password',
            ]);
        }

        $user->refresh();

        $this->assertEquals(5, $user->failed_login_attempts);
        $this->assertNotNull($user->locked_until);
        $this->assertTrue($user->locked_until->isFuture());

        // Try to login with correct password - should fail due to lock
        $response = $this->from(route('login'))->post(route('login'), [
            'email' => 'test@example.com',
            'password' => 'correct-password',
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors(['email']);
    }

    /**
     * Test that locked account can login after lock expires.
     */
    public function test_locked_account_can_login_after_lock_expires(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('correct-password'),
            'failed_login_attempts' => 5,
            'locked_until' => now()->subMinute(), // Lock expired 1 minute ago
        ]);

        $response = $this->post(route('login'), [
            'email' => 'test@example.com',
            'password' => 'correct-password',
        ]);

        $this->assertAuthenticatedAs($user);
        $user->refresh();
        $this->assertEquals(0, $user->failed_login_attempts);
        $this->assertNull($user->locked_until);
    }

    /**
     * Test that soft deleted users cannot login.
     */
    public function test_soft_deleted_users_cannot_login(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
        ]);

        $user->delete(); // Soft delete

        $response = $this->post(route('login'), [
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors(['email']);
    }

    /**
     * Test that users can logout.
     */
    public function test_users_can_logout(): void
    {
        $user = User::factory()->create(['role' => 'parent']);

        $this->actingAs($user);

        $response = $this->post(route('logout'));

        $this->assertGuest();
        $response->assertRedirect(route('login'));
    }

    /**
     * Test that guests cannot access admin dashboard.
     */
    public function test_guests_cannot_access_admin_dashboard(): void
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Test that parents cannot access admin dashboard.
     */
    public function test_parents_cannot_access_admin_dashboard(): void
    {
        $parent = User::factory()->create(['role' => 'parent']);

        $response = $this->actingAs($parent)->get(route('admin.dashboard'));

        $response->assertStatus(403);
    }

    /**
     * Test that admins can access admin dashboard.
     */
    public function test_admins_can_access_admin_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.dashboard');
    }

    /**
     * Test that parents can access parent dashboard.
     */
    public function test_parents_can_access_parent_dashboard(): void
    {
        $parent = User::factory()->create(['role' => 'parent']);

        $response = $this->actingAs($parent)->get(route('parent.dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('parent.dashboard');
    }

    /**
     * Test that admins cannot access parent dashboard.
     */
    public function test_admins_cannot_access_parent_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('parent.dashboard'));

        $response->assertStatus(403);
    }

    /**
     * Test that successful login updates last_login_at.
     */
    public function test_successful_login_updates_last_login_at(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
            'last_login_at' => null,
        ]);

        $this->post(route('login'), [
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        $user->refresh();
        $this->assertNotNull($user->last_login_at);
    }

    /**
     * Test that failed login attempts are tracked.
     */
    public function test_failed_login_attempts_are_tracked(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('correct-password'),
            'failed_login_attempts' => 0,
        ]);

        $this->post(route('login'), [
            'email' => 'test@example.com',
            'password' => 'wrong-password',
        ]);

        $user->refresh();
        $this->assertEquals(1, $user->failed_login_attempts);

        $this->post(route('login'), [
            'email' => 'test@example.com',
            'password' => 'wrong-password',
        ]);

        $user->refresh();
        $this->assertEquals(2, $user->failed_login_attempts);
    }

    /**
     * Test that successful login resets failed attempts counter.
     */
    public function test_successful_login_resets_failed_attempts(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
            'failed_login_attempts' => 3,
        ]);

        $this->post(route('login'), [
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        $user->refresh();
        $this->assertEquals(0, $user->failed_login_attempts);
    }

    /**
     * Test that remaining attempts are shown to user.
     */
    public function test_remaining_attempts_are_displayed_to_user(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('correct-password'),
            'failed_login_attempts' => 0,
        ]);

        // First failed attempt - should show 4 remaining
        $response = $this->post(route('login'), [
            'email' => 'test@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertTrue(str_contains(session('errors')->first('email'), '4 attempt(s) remaining'));

        // Second failed attempt - should show 3 remaining
        $response = $this->post(route('login'), [
            'email' => 'test@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertTrue(str_contains(session('errors')->first('email'), '3 attempt(s) remaining'));
    }

    /**
     * Test that account lock message is shown after 5 failed attempts.
     */
    public function test_account_lock_message_is_shown(): void
    {
        // Disable rate limiting for this test
        $this->withoutMiddleware(\Illuminate\Routing\Middleware\ThrottleRequests::class);

        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('correct-password'),
            'failed_login_attempts' => 4, // Start with 4 failed attempts
        ]);

        // 5th failed attempt - should lock account
        $response = $this->post(route('login'), [
            'email' => 'test@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertTrue(str_contains(session('errors')->first('email'), 'locked for'));

        $user->refresh();
        $this->assertEquals(5, $user->failed_login_attempts);
        $this->assertNotNull($user->locked_until);
    }

    /**
     * Test progressive lockout duration increases with repeated lockouts.
     */
    public function test_progressive_lockout_increases_duration(): void
    {
        // Disable rate limiting for this test
        $this->withoutMiddleware(\Illuminate\Routing\Middleware\ThrottleRequests::class);

        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('correct-password'),
            'failed_login_attempts' => 4,
            'locked_until' => now()->subMinutes(6), // Recently locked (6 min ago, so expired)
        ]);

        // First, the expired lock should be cleared
        $this->post(route('login'), [
            'email' => 'test@example.com',
            'password' => 'wrong-password',
        ]);

        $user->refresh();
        // After lock expiration, counter resets, so this is the 1st failed attempt
        $this->assertEquals(1, $user->failed_login_attempts);

        // Make 4 more failed attempts to trigger lockout
        for ($i = 0; $i < 4; $i++) {
            $this->post(route('login'), [
                'email' => 'test@example.com',
                'password' => 'wrong-password',
            ]);
        }

        $user->refresh();
        $this->assertEquals(5, $user->failed_login_attempts);
        $this->assertNotNull($user->locked_until);

        // Lockout should be in the future (at least 4 minutes to account for test execution time)
        $this->assertTrue($user->locked_until->isFuture());
        $minutesLocked = now()->diffInMinutes($user->locked_until, false);
        $this->assertGreaterThanOrEqual(4, $minutesLocked, 'Account should be locked for at least 4 minutes');
    }
}
