<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CodelabFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::forceCreate([
            'name' => 'Admin Uji',
            'email' => 'admin.uji@example.com',
            'password' => 'password123',
            'role' => 'admin',
        ]), 'api');
    }

    private function seedLibrary(): array
    {
        $member = Member::create(['name' => 'Anggota Uji']);
        $book = Book::create([
            'title' => 'Buku Uji',
            'author' => 'Penulis Uji',
            'is_available' => true,
        ]);

        return [$member, $book];
    }

    public function test_member_can_borrow_available_book(): void
    {
        [$member, $book] = $this->seedLibrary();

        $response = $this->postJson("/api/members/{$member->id}/borrow-book", [
            'book_id' => $book->id,
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('message', 'Buku berhasil dipinjam');

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'member_id' => $member->id,
            'is_available' => false,
        ]);
    }

    public function test_borrow_rejects_book_already_on_loan(): void
    {
        [$member, $book] = $this->seedLibrary();
        $book->update(['is_available' => false, 'member_id' => $member->id]);

        $this->postJson("/api/members/{$member->id}/borrow-book", [
            'book_id' => $book->id,
        ])->assertStatus(409);
    }

    public function test_borrow_rejects_unknown_book(): void
    {
        [$member, $book] = $this->seedLibrary();

        $this->postJson("/api/members/{$member->id}/borrow-book", [
            'book_id' => 9999,
        ])->assertStatus(422);
    }

    public function test_member_show_lists_borrowed_books(): void
    {
        [$member, $book] = $this->seedLibrary();

        $this->postJson("/api/members/{$member->id}/borrow-book", [
            'book_id' => $book->id,
        ])->assertStatus(200);

        $response = $this->getJson("/api/members/{$member->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $member->id)
            ->assertJsonPath('data.name', 'Anggota Uji')
            ->assertJsonCount(1, 'data.books')
            ->assertJsonPath('data.books.0.id', $book->id);
    }

    public function test_member_can_return_borrowed_book(): void
    {
        [$member, $book] = $this->seedLibrary();

        $this->postJson("/api/members/{$member->id}/borrow-book", [
            'book_id' => $book->id,
        ])->assertStatus(200);

        $response = $this->patchJson("/api/members/{$member->id}/return-book/{$book->id}");

        $response->assertStatus(200)
            ->assertJsonPath('message', 'Buku berhasil dikembalikan');

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'member_id' => null,
            'is_available' => true,
        ]);
    }

    public function test_return_rejects_book_borrowed_by_another_member(): void
    {
        $owner = Member::create(['name' => 'Pemilik']);
        $other = Member::create(['name' => 'Orang Lain']);
        $book = Book::create([
            'title' => 'Buku Uji',
            'author' => 'Penulis Uji',
            'is_available' => false,
            'member_id' => $owner->id,
        ]);

        $this->patchJson("/api/members/{$other->id}/return-book/{$book->id}")
            ->assertStatus(409);

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'member_id' => $owner->id,
            'is_available' => false,
        ]);
    }

    public function test_book_crud_endpoints_work(): void
    {
        $created = $this->postJson('/api/books', [
            'title' => 'Laskar Pelangi',
            'author' => 'Andrea Hirata',
        ]);

        $created->assertStatus(201);
        $bookId = $created->json('data.id');

        $this->getJson('/api/books')->assertStatus(200);
        $this->getJson("/api/books/{$bookId}")->assertStatus(200);

        $this->patchJson("/api/books/{$bookId}", ['title' => 'Laskar Pelangi Edisi 2'])
            ->assertStatus(200)
            ->assertJsonPath('data.title', 'Laskar Pelangi Edisi 2');

        $this->deleteJson("/api/books/{$bookId}")->assertStatus(200);
    }

    public function test_book_validation_returns_422_on_empty_title(): void
    {
        $this->postJson('/api/books', ['author' => 'Tanpa Judul'])
            ->assertStatus(422);
    }
}
