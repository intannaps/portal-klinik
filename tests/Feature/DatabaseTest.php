<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\PracticeSite;
use App\Models\StudyProgram;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_factories_and_relationships_work(): void
    {
        $program = StudyProgram::factory()->create();
        $site = PracticeSite::factory()->forProgram($program)->create();
        $post = Post::factory()->published()->create();

        $this->assertTrue($site->studyPrograms->contains($program));
        $this->assertTrue($program->practiceSites->contains($site));
        $this->assertDatabaseHas('posts', ['id' => $post->id, 'status' => 'published']);
        $this->assertEquals(1, Post::published()->count());
    }

    public function test_seeder_is_idempotent_and_seeds_fictitious_content(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(4, StudyProgram::count());
        $this->assertSame(6, PracticeSite::count());
        $this->assertDatabaseHas('practice_sites', ['slug' => 'rs-harapan-nusantara-surabaya']);
        $this->assertDatabaseHas('pages', ['slug' => 'visi-misi']);
    }
}
