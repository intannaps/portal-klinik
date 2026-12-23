<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\Post;
use App\Models\PracticeSite;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_can_create_published_post_that_appears_on_public_page(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->post(route('admin.berita.store'), [
            'title' => 'Berita Uji Editor',
            'slug' => '',
            'type' => 'berita',
            'category' => 'Berita Kampus',
            'status' => 'published',
            'published_at' => now()->format('Y-m-d\TH:i'),
            'excerpt' => 'Ringkasan berita uji.',
            'content_text' => "Paragraf pertama.\nParagraf kedua.",
        ])->assertRedirect(route('admin.berita.index'));

        $this->assertDatabaseHas('posts', ['slug' => 'berita-uji-editor', 'author_id' => $editor->id]);

        $this->get('/berita/berita-uji-editor')->assertOk()->assertSee('Berita Uji Editor');
    }

    public function test_duplicate_slug_is_rejected_by_validation(): void
    {
        $admin = User::factory()->admin()->create();
        StudyProgram::factory()->create(['slug' => 'prog-uji']);

        $this->actingAs($admin)->post(route('admin.program-studi.store'), [
            'name' => 'Program U Oxygen',
            'slug' => 'prog-uji',
            'short_name' => 'PU',
            'is_active' => '1',
        ])->assertSessionHasErrors('slug');

        $this->assertSame(1, StudyProgram::where('slug', 'prog-uji')->count());
    }

    public function test_editor_is_forbidden_from_admin_only_modules(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get(route('admin.program-studi.index'))->assertForbidden();
        $this->actingAs($editor)->post(route('admin.program-studi.store'), [
            'name' => 'Program Terlarang',
            'is_active' => '1',
        ])->assertForbidden();
        $this->actingAs($editor)->get(route('admin.lahan-praktik.index'))->assertForbidden();
    }

    public function test_admin_creates_practice_site_and_public_filter_shows_it_per_program(): void
    {
        $admin = User::factory()->admin()->create();
        $program = StudyProgram::factory()->create(['slug' => 's1-farmasi-uji']);
        $other = StudyProgram::factory()->create(['slug' => 'd3-kebidanan-uji']);
        PracticeSite::factory()->forProgram($other)->create(['name' => 'Lahan Prodi Lain']);

        $this->actingAs($admin)->post(route('admin.lahan-praktik.store'), [
            'name' => 'RS Uji Farmasi',
            'slug' => '',
            'type' => 'TIPE B',
            'category' => 'RS Umum',
            'city' => 'Surabaya',
            'description' => 'Lahan uji farmasi.',
            'units_text' => "Depo Rawat Jalan\nPIO",
            'quota' => 12,
            'status' => 'Aktif',
            'mou_until' => '2028-01-01',
            'study_program_ids' => [$program->id],
            'is_active' => '1',
        ])->assertRedirect(route('admin.lahan-praktik.index'));

        $this->assertDatabaseHas('practice_sites', ['slug' => 'rs-uji-farmasi', 'quota' => 12]);

        $this->get('/lahan-praktik?prodi=s1-farmasi-uji')->assertOk()->assertSee('RS Uji Farmasi')->assertDontSee('Lahan Prodi Lain');
        $this->get('/lahan-praktik/rs-uji-farmasi')->assertOk()->assertSee('Depo Rawat Jalan');
    }

    public function test_admin_image_upload_is_stored_on_configured_disk(): void
    {
        Storage::fake(config('filesystems.default'));
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.berita.store'), [
            'title' => 'Berita Bergambar',
            'slug' => '',
            'type' => 'berita',
            'category' => 'Berita Kampus',
            'status' => 'published',
            'published_at' => now()->format('Y-m-d\TH:i'),
            'excerpt' => 'Berita dengan gambar.',
            'content_text' => 'Isi berita bergambar.',
            'image' => UploadedFile::fake()->createWithContent('sampul.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8Xw8AAwMCAO+ip1sAAAAASUVORK5CYII=')),
        ])->assertRedirect(route('admin.berita.index'));

        $post = Post::where('slug', 'berita-bergambar')->firstOrFail();
        $this->assertNotEmpty($post->image);
        Storage::disk(config('filesystems.default'))->assertExists($post->image);
    }

    public function test_admin_index_searches_with_pagination(): void
    {
        $admin = User::factory()->admin()->create();
        Facility::factory()->count(11)->create(['name' => 'Fasilitas Umum']);
        Facility::factory()->create(['name' => 'Fasilitas CariunikTiga']);

        $this->actingAs($admin)
            ->get(route('admin.fasilitas.index', ['cari' => 'CariunikTiga']))
            ->assertOk()->assertSee('Fasilitas CariunikTiga')->assertDontSee('Fasilitas Umum');

        $this->actingAs($admin)
            ->get(route('admin.fasilitas.index'))
            ->assertOk()
            ->assertViewHas('rows', fn ($paginator) => $paginator->total() === 12 && $paginator->perPage() === 10);
    }

    public function test_guest_cannot_access_admin_crud(): void
    {
        $this->get(route('admin.berita.index'))->assertRedirect(route('login'));
        $this->post(route('admin.berita.store'), [])->assertRedirect(route('login'));
    }

    public function test_admin_can_create_editor_user_without_public_registration(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.pengguna.store'), [
            'name' => 'Editor Baru',
            'email' => 'editor-baru@example.com',
            'role' => 'editor',
            'password' => 'password-rahasia',
        ])->assertRedirect(route('admin.pengguna.index'));

        $this->assertDatabaseHas('users', ['email' => 'editor-baru@example.com', 'role' => 'editor']);
        $this->get('/register')->assertNotFound();
    }

    public function test_published_post_with_future_published_at_is_shown_first_on_public_listing(): void
    {
        Post::factory()->published()->create([
            'title' => 'Berita Lama',
            'slug' => 'berita-lama',
            'published_at' => now()->subDays(2),
            'created_at' => now()->subDays(2),
        ]);
        Post::factory()->published()->announcement()->create([
            'title' => 'Pengumuman Tes Masa Depan',
            'slug' => 'pengumuman-tes-masa-depan',
            'published_at' => now()->addYear(),
            'created_at' => now(),
        ]);

        $this->get('/berita')->assertOk()->assertSeeInOrder(['Pengumuman Tes Masa Depan', 'Berita Lama']);
        $this->get('/berita/pengumuman-tes-masa-depan')->assertOk()->assertSee('Pengumuman Tes Masa Depan');
        $this->get('/berita?kategori=pengumuman')->assertOk()->assertSee('Pengumuman Tes Masa Depan');
    }

    public function test_draft_post_is_not_shown_publicly(): void
    {
        Post::factory()->draft()->create(['slug' => 'berita-draf', 'title' => 'Berita Draf Rahasia']);

        $this->get('/berita/berita-draf')->assertNotFound();
        $this->get('/berita')->assertOk()->assertDontSee('Berita Draf Rahasia');
    }
}
