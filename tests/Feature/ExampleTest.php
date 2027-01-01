<?php

namespace Tests\Feature;

use App\Models\Note;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_home_page_shows_the_version_and_notes(): void
    {
        $this->post('/notes', ['body' => 'hello'])->assertRedirect();

        $this->get('/')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Home')
            ->where('info.version', config('app.version'))
            ->where('notes.0.body', 'hello'));
    }

    public function test_a_file_is_saved_and_can_be_downloaded(): void
    {
        Storage::fake();

        $this->post('/notes', [
            'body' => 'with a file',
            'file' => UploadedFile::fake()->createWithContent('hello.txt', 'from storage'),
        ])->assertRedirect();

        $response = $this->get('/notes/'.Note::sole()->id.'/file')->assertDownload('hello.txt');
        $this->assertSame('from storage', $response->streamedContent());
    }

    public function test_note_without_a_file_has_nothing_to_download(): void
    {
        $this->get('/notes/'.Note::create(['body' => 'no file'])->id.'/file')->assertNotFound();
    }

    public function test_empty_note_is_refused(): void
    {
        $this->post('/notes', ['body' => ''])->assertSessionHasErrors('body');
    }

    public function test_info_can_be_read_from_another_site(): void
    {
        $this->getJson('/api/info', ['Origin' => 'https://fe.example.com'])
            ->assertOk()
            ->assertHeader('Access-Control-Allow-Origin', '*')
            ->assertJsonPath('notes', 0);
    }
}
