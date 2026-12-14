<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    private function tokenFor(string $role): string
    {
        $user = User::forceCreate([
            'name' => ucfirst($role),
            'email' => "{$role}@example.com",
            'password' => 'password123',
            'role' => $role,
        ]);

        return auth('api')->login($user);
    }

    public function test_register_always_creates_user_role(): void
    {
        $this->postJson('/api/auth/register', [
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'password' => 'password123',
            'role' => 'admin',
        ])->assertStatus(201);

        $this->assertDatabaseHas('users', ['email' => 'budi@example.com', 'role' => 'user']);
    }

    public function test_login_returns_token_and_rejects_wrong_password(): void
    {
        $this->tokenFor('user');
        auth('api')->logout();

        $this->postJson('/api/auth/login', ['email' => 'user@example.com', 'password' => 'salah'])
            ->assertStatus(401);

        $this->postJson('/api/auth/login', ['email' => 'user@example.com', 'password' => 'password123'])
            ->assertStatus(200)
            ->assertJsonStructure(['token', 'user']);
    }

    public function test_protected_routes_reject_requests_without_token(): void
    {
        $this->getJson('/api/auth/me')->assertStatus(401);
        $this->postJson('/api/books', ['title' => 'A', 'author' => 'B'])->assertStatus(401);
        $this->getJson('/api/members')->assertStatus(401);
        $this->getJson('/api/books')->assertStatus(200);
    }

    public function test_logged_out_token_cannot_be_reused(): void
    {
        $headers = ['Authorization' => 'Bearer ' . $this->tokenFor('user')];

        $this->getJson('/api/auth/me', $headers)->assertStatus(200);
        $this->postJson('/api/auth/logout', [], $headers)->assertStatus(200);

        auth('api')->forgetUser();
        $this->getJson('/api/auth/me', $headers)->assertStatus(401);
    }

    public function test_user_role_is_forbidden_from_admin_routes(): void
    {
        $member = Member::create(['name' => 'Anggota Uji']);
        $headers = ['Authorization' => 'Bearer ' . $this->tokenFor('user')];

        $this->postJson('/api/books', ['title' => 'A', 'author' => 'B'], $headers)->assertStatus(403);
        $this->getJson('/api/members', $headers)->assertStatus(403);
        $this->postJson("/api/members/{$member->id}/borrow-book", ['book_id' => 1], $headers)->assertStatus(403);
    }

    public function test_admin_can_upload_replace_and_delete_book_cover(): void
    {
        Storage::fake('public');
        $headers = ['Authorization' => 'Bearer ' . $this->tokenFor('admin')];

        $created = $this->post('/api/books', [
            'title' => 'Kungfu Panda',
            'author' => 'Penulis',
            'file_path' => UploadedFile::fake()->image('cover.jpg'),
        ], $headers + ['Accept' => 'application/json'])->assertStatus(201);

        $oldPath = $created->json('data.file_path');
        Storage::disk('public')->assertExists($oldPath);
        $this->assertStringEndsWith('/storage/' . $oldPath, $created->json('data.file_url'));

        $id = $created->json('data.id');
        $updated = $this->post("/api/books/{$id}", [
            '_method' => 'PATCH',
            'file_path' => UploadedFile::fake()->image('baru.png'),
        ], $headers + ['Accept' => 'application/json'])->assertStatus(200);

        $newPath = $updated->json('data.file_path');
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($newPath);

        $this->deleteJson("/api/books/{$id}", [], $headers)->assertStatus(200);
        Storage::disk('public')->assertMissing($newPath);
    }

    public function test_upload_rejects_non_image_file(): void
    {
        Storage::fake('public');
        $headers = ['Authorization' => 'Bearer ' . $this->tokenFor('admin'), 'Accept' => 'application/json'];

        $this->post('/api/books', [
            'title' => 'A',
            'author' => 'B',
            'file_path' => UploadedFile::fake()->create('skrip.php', 10, 'text/x-php'),
        ], $headers)->assertStatus(422)->assertJsonValidationErrors('file_path');
    }
}
