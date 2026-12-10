<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Faculty;
use App\Models\Lecturer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthRegisterTest extends TestCase
{
    use RefreshDatabase;

    private Department $department;

    protected function setUp(): void
    {
        parent::setUp();

        $faculty = Faculty::create([
            'name' => 'Fakultas Teknik',
            'code' => 'FT',
        ]);

        $this->department = Department::create([
            'faculty_id' => $faculty->id,
            'name' => 'Teknik Informatika',
            'code' => 'TI',
            'degree' => 'S1',
        ]);
    }

    public function test_guest_can_view_register_page(): void
    {
        $response = $this->get(route('register'));

        $response->assertStatus(200);
        $response->assertSee('Registrasi Akun Dosen');
        $response->assertSee('Teknik Informatika');
    }

    public function test_guest_can_register_and_automatically_gets_dosen_role(): void
    {
        $response = $this->post(route('register.post'), [
            'name' => 'Dr. Budi Santoso',
            'email' => 'Budi.Santoso@kampus.ac.id',
            'nidn' => '0412345678',
            'phone' => '081234567890',
            'department_id' => $this->department->id,
            'password' => 'Rahasia123',
            'password_confirmation' => 'Rahasia123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $user = User::where('email', 'budi.santoso@kampus.ac.id')->first();
        $this->assertNotNull($user);
        $this->assertSame('dosen', $user->role);
        $this->assertTrue($user->is_active);

        $lecturer = Lecturer::where('user_id', $user->id)->first();
        $this->assertNotNull($lecturer);
        $this->assertSame($this->department->id, $lecturer->department_id);
        $this->assertSame('0412345678', $lecturer->nidn);
    }

    public function test_guest_can_register_without_optional_nidn(): void
    {
        $response = $this->post(route('register.post'), [
            'name' => 'Siti Aminah',
            'email' => 'siti@kampus.ac.id',
            'nidn' => '',
            'phone' => '',
            'department_id' => $this->department->id,
            'password' => 'Rahasia123',
            'password_confirmation' => 'Rahasia123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $user = User::where('email', 'siti@kampus.ac.id')->first();
        $this->assertNotNull($user);
        $this->assertSame('dosen', $user->role);
        $this->assertNull($user->lecturer?->nidn);
    }

    public function test_register_fails_with_duplicate_email_or_invalid_password_confirmation(): void
    {
        User::factory()->create(['email' => 'existing@kampus.ac.id']);

        $response = $this->post(route('register.post'), [
            'name' => 'Test User',
            'email' => 'existing@kampus.ac.id',
            'department_id' => $this->department->id,
            'password' => 'Rahasia123',
            'password_confirmation' => 'Beda12345',
        ]);

        $response->assertSessionHasErrors(['email', 'password']);
        $this->assertGuest();
    }

    public function test_authenticated_user_cannot_access_register_page(): void
    {
        $user = User::factory()->create(['role' => 'dosen', 'is_active' => true]);

        $response = $this->actingAs($user)->get(route('register'));

        $response->assertRedirect(route('dashboard'));
    }
}
