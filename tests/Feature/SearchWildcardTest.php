<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Genre;
use App\Models\LibraryMember;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchWildcardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_search_treats_percent_and_underscore_as_literal_text(): void
    {
        $head = $this->headLibrarian();
        $this->assertTrue(Genre::where('genre_name', 'Science')->exists(), 'Seeded genres give "%" something to over-match.');
        Genre::create(['genre_name' => '100% Fiction']);
        Book::factory()->create(['book_title' => 'Plain Title']);
        Book::factory()->create(['book_title' => 'Snake_case Guide']);
        LibraryMember::factory()->student()->create(['first_name' => 'Ana', 'last_name' => 'Reyes']);

        $this->actingAs($head);

        $genres = $this->getJson(route('catalog.index', ['lookup' => 'genres', 'q' => '%']))->assertOk();
        $this->assertSame(['100% Fiction'], collect($genres->json('data'))->pluck('genre_name')->all());

        $books = $this->get(route('books.index', ['title' => '_']))->assertOk();
        $books->assertSee('Snake_case Guide')->assertDontSee('Plain Title');

        $this->getJson(route('accounts.index', ['q' => '%']))->assertOk()->assertJsonCount(0, 'data');
        $this->getJson(route('api.v1.members.index', ['q' => '_']))->assertOk()->assertJsonCount(0, 'data');
    }

    public function test_backslash_is_matched_literally(): void
    {
        $this->actingAs($this->headLibrarian());
        Genre::create(['genre_name' => 'Plain']);
        Genre::create(['genre_name' => 'Back\\slash']);

        $genres = $this->getJson(route('catalog.index', ['lookup' => 'genres', 'q' => '\\']))->assertOk();
        $this->assertSame(['Back\\slash'], collect($genres->json('data'))->pluck('genre_name')->all());
        $this->getJson(route('catalog.index', ['lookup' => 'genres', 'q' => 'k\\s']))->assertOk()->assertJsonCount(1, 'data');
    }

    public function test_archived_member_search_applies_a_zero_term(): void
    {
        $head = $this->headLibrarian();
        $match = LibraryMember::factory()->student()->create(['first_name' => 'Zero', 'last_name' => 'Match']);
        $match->user->update(['reference_number' => '100000000001']);
        $other = LibraryMember::factory()->student()->create(['first_name' => 'Other', 'last_name' => 'Person']);
        $other->user->update(['reference_number' => '123456789123', 'user_qr_value' => 'UBNHS-QR-ABC']);
        $match->delete();
        $other->delete();

        $results = $this->actingAs($head)->getJson(route('api.v1.members.archive', ['q' => '0']))->assertOk();
        $this->assertSame([$match->getKey()], collect($results->json('data'))->pluck('member_id')->all());
        $this->getJson(route('api.v1.members.archive', ['q' => ['x']]))->assertOk()->assertJsonCount(2, 'data');
    }
}
