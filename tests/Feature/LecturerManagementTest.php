<?php

namespace Tests\Feature;

use App\Models\Lecturer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LecturerManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_lecturer_and_persist_profile(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $response = $this->actingAs($admin)->post('/lecturers', [
            'name' => 'Jane Doe',
            'email' => 'jane.doe@example.com',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ]);

        $response->assertRedirect(route('lecturers.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'jane.doe@example.com',
            'role' => User::ROLE_LECTURER,
        ]);

        $this->assertDatabaseHas('lecturers', [
            'email' => 'jane.doe@example.com',
            'name' => 'Jane Doe',
        ]);
    }

    public function test_admin_can_update_lecturer_and_keep_tables_in_sync(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $user = User::factory()->create([
            'role' => User::ROLE_LECTURER,
            'email' => 'old@example.com',
            'name' => 'Old Name',
        ]);

        $lecturer = Lecturer::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
        ]);

        $response = $this->actingAs($admin)->put(route('lecturers.update', $lecturer), [
            'name' => 'New Name',
            'email' => 'new@example.com',
            'password' => '',
            'password_confirmation' => '',
        ]);

        $response->assertRedirect(route('lecturers.index'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'New Name',
            'email' => 'new@example.com',
        ]);

        $this->assertDatabaseHas('lecturers', [
            'id' => $lecturer->id,
            'name' => 'New Name',
            'email' => 'new@example.com',
        ]);
    }

    public function test_admin_can_delete_lecturer_and_profile_is_removed(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $user = User::factory()->create(['role' => User::ROLE_LECTURER]);

        $lecturer = Lecturer::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
        ]);

        $response = $this->actingAs($admin)->delete(route('lecturers.destroy', $lecturer));

        $response->assertRedirect(route('lecturers.index'));

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        $this->assertDatabaseMissing('lecturers', ['id' => $lecturer->id]);
    }
}
