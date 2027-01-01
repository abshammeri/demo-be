<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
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
