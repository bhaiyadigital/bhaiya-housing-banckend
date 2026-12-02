<?php

namespace Tests\Feature;

use App\Http\Controllers\ContentController;
use App\Models\Content;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

/**
 * "Sold Out" is a separate flag next to the main status (Upcoming / Ongoing / Complete),
 * so a project can be e.g. Ongoing AND Sold Out. Runs on in-memory SQLite (see phpunit.xml).
 */
class ProjectSoldOutTest extends TestCase
{
    use RefreshDatabase;

    private function project(): Content
    {
        return Content::forceCreate([
            'type' => 'project', 'name' => 'sold-test', 'title' => 'Sold Test',
            'img_paths' => json_encode([]), 'status' => 1,
        ]);
    }

    private function save(Content $c, array $extra): array
    {
        $req = Request::create('/contents/update', 'POST', array_merge([
            'id' => $c->id, 'type' => 'project', 'title' => 'Sold Test', 'name' => 'sold-test', 'status' => 1,
        ], $extra));
        app(ContentController::class)->update($req);
        $e = $c->fresh()->extra;

        return is_string($e) ? json_decode($e, true) : $e;
    }

    public function test_sold_out_can_be_saved_together_with_a_status(): void
    {
        $extra = $this->save($this->project(), ['extra_status' => 'ongoing', 'extra_sold_out' => '1']);

        $this->assertSame('ongoing', $extra['status']);
        $this->assertTrue($extra['sold_out']);
    }

    public function test_sold_out_is_off_when_the_box_is_not_ticked(): void
    {
        $c = $this->project();
        $this->save($c, ['extra_status' => 'upcoming', 'extra_sold_out' => '1']);
        $extra = $this->save($c, ['extra_status' => 'upcoming']); // box unticked on the next save

        $this->assertSame('upcoming', $extra['status']);
        $this->assertFalse($extra['sold_out']);
    }

    public function test_project_details_shows_status_and_sold_out_badge(): void
    {
        $setting = Content::forceCreate(['type' => 'settings', 'title' => 'Bhaiya Housing', 'status' => 1, 'extra' => '+880 1938-886333']);
        view()->share([
            'setting' => $setting, 'socials' => collect(), 'pages' => collect(),
            'allMeta' => collect(), 'menuImages' => collect(), 'contents' => [],
        ]);
        $c = $this->project();
        $this->save($c, ['extra_status' => 'ongoing', 'extra_sold_out' => '1']);

        $html = $this->get(route('projects.show', ['name' => 'sold-test']))->assertOk()->getContent();
        $this->assertStringContainsString('Ongoing', $html);
        $this->assertStringContainsString('Sold Out', $html);

        // and without the flag there is no badge
        $this->save($c, ['extra_status' => 'ongoing']);
        $html = $this->get(route('projects.show', ['name' => 'sold-test']))->assertOk()->getContent();
        $this->assertStringNotContainsString('Sold Out', $html);
    }

    public function test_projects_page_receives_the_sold_out_flag(): void
    {
        // The public layout reads these shared variables, which AppServiceProvider normally loads at boot.
        // (The test database tables are created after boot, so share them here.)
        $setting = Content::forceCreate(['type' => 'settings', 'title' => 'Bhaiya Housing', 'status' => 1, 'extra' => '+880 1938-886333']);
        view()->share([
            'setting' => $setting, 'socials' => collect(), 'pages' => collect(),
            'allMeta' => collect(), 'menuImages' => collect(), 'contents' => [],
        ]);
        $c = $this->project();
        $this->save($c, ['extra_status' => 'complete', 'extra_sold_out' => '1']);

        $html = $this->get('/projects')->assertOk()->getContent();
        $this->assertMatchesRegularExpression('/"sold_out":true/', $html);
    }
}
