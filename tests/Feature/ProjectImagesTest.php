<?php

namespace Tests\Feature;

use App\Http\Controllers\ContentController;
use App\Models\Content;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

/**
 * Project photo ordering: a newly uploaded photo can become the cover without deleting
 * the saved photos, photos can be removed, and uploads with the same file name never
 * overwrite each other. Runs on an in-memory SQLite database (see phpunit.xml).
 */
class ProjectImagesTest extends TestCase
{
    use RefreshDatabase;

    private array $created = [];

    protected function tearDown(): void
    {
        foreach ($this->created as $rel) {
            @unlink(public_path($rel));
        }
        parent::tearDown();
    }

    private function png(string $name): UploadedFile
    {
        // 1x1 transparent PNG
        $bin = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==');
        $tmp = tempnam(sys_get_temp_dir(), 'pi');
        file_put_contents($tmp, $bin);

        return new UploadedFile($tmp, $name, 'image/png', null, true);
    }

    private function project(array $paths): Content
    {
        return Content::forceCreate([
            'type' => 'project', 'name' => 'p-' . uniqid(), 'title' => 'P',
            'img_paths' => json_encode($paths), 'status' => 1,
        ]);
    }

    private function update(Content $c, array $data, array $files = [])
    {
        $req = Request::create('/contents/update', 'POST', array_merge([
            'id' => $c->id, 'type' => 'project', 'title' => 'P', 'name' => $c->name, 'status' => 1,
        ], $data), [], ['img_paths' => $files]);
        app(ContentController::class)->update($req);
        $c = $c->fresh();
        foreach ((array) json_decode($c->img_paths, true) as $p) {
            $this->created[] = $p;
        }

        return json_decode($c->img_paths, true);
    }

    public function test_new_photo_can_be_made_cover_without_deleting_saved_photos(): void
    {
        $c = $this->project(['images/a.jpg', 'images/b.jpg', 'images/c.jpg']);
        // new file n0 goes first, then e0, e1, e2
        $paths = $this->update($c, ['image_order' => 'n0,e0,e1,e2'], [$this->png('cover.png')]);

        $this->assertCount(4, $paths);
        $this->assertStringContainsString('cover', $paths[0]);
        $this->assertSame(['images/a.jpg', 'images/b.jpg', 'images/c.jpg'], array_slice($paths, 1));
    }

    public function test_saved_photo_can_be_made_cover_and_another_removed(): void
    {
        $c = $this->project(['images/a.jpg', 'images/b.jpg', 'images/c.jpg']);
        // c becomes cover, a is moved to the end, b is removed
        $paths = $this->update($c, ['image_order' => 'e2,e0', 'delete_images' => [1]]);

        $this->assertSame(['images/c.jpg', 'images/a.jpg'], $paths);
    }

    public function test_mixed_order_of_saved_and_new_photos(): void
    {
        $c = $this->project(['images/a.jpg', 'images/b.jpg']);
        $paths = $this->update($c, ['image_order' => 'e1,n1,e0,n0'], [$this->png('first-new.png'), $this->png('second-new.png')]);

        $this->assertCount(4, $paths);
        $this->assertSame('images/b.jpg', $paths[0]);
        $this->assertStringContainsString('second-new', $paths[1]);
        $this->assertSame('images/a.jpg', $paths[2]);
        $this->assertStringContainsString('first-new', $paths[3]);
    }

    public function test_a_photo_missing_from_the_order_is_never_lost(): void
    {
        $c = $this->project(['images/a.jpg', 'images/b.jpg', 'images/c.jpg']);
        $paths = $this->update($c, ['image_order' => 'e1']);

        $this->assertSame('images/b.jpg', $paths[0]);
        $this->assertEqualsCanonicalizing(['images/a.jpg', 'images/b.jpg', 'images/c.jpg'], $paths);
    }

    public function test_old_form_without_image_order_still_appends_new_uploads(): void
    {
        $c = $this->project(['images/a.jpg', 'images/b.jpg']);
        $paths = $this->update($c, ['existing_order' => '1,0'], [$this->png('late.png')]);

        $this->assertSame('images/b.jpg', $paths[0]);
        $this->assertSame('images/a.jpg', $paths[1]);
        $this->assertStringContainsString('late', $paths[2]);
    }

    public function test_same_file_name_uploaded_twice_does_not_overwrite(): void
    {
        $ctl = app(ContentController::class);
        $p1 = $ctl->uploadImage($this->png('1.png'));
        $p2 = $ctl->uploadImage($this->png('1.png'));
        $this->created[] = $p1;
        $this->created[] = $p2;

        $this->assertNotSame($p1, $p2);
        $this->assertFileExists(public_path($p1));
        $this->assertFileExists(public_path($p2));
    }
}
