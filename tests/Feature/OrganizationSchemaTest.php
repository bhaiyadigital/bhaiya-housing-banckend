<?php

namespace Tests\Feature;

use App\Models\Content;
use App\Support\Seo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrganizationSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_organization_block_has_the_company_facts_and_an_existing_logo(): void
    {
        $schema = Seo::organizationSchema();

        $this->assertSame(['Organization', 'RealEstateAgent'], $schema['@type']);
        $this->assertStringEndsWith('/#organization', $schema['@id']);
        $this->assertSame('2011', $schema['foundingDate']);
        $this->assertCount(3, $schema['location']);
        $this->assertCount(2, $schema['contactPoint']);
        $this->assertArrayNotHasKey('employee', $schema);
        $this->assertArrayNotHasKey('makesOffer', $schema);
        $this->assertFileExists(public_path(basename($schema['logo']['url'])));
    }

    public function test_project_block_uses_only_the_saved_data(): void
    {
        $project = Content::forceCreate([
            'type' => 'project', 'name' => 'p', 'title' => 'P', 'short' => 'Residential', 'status' => 1,
            'location' => '296, Sadhinota Soroni, North Badda, Dhaka-1212',
            'extra' => json_encode(['size' => ['Type A - 1,340 sq. ft.', 'Unit B- 1345-1640 sq. ft.', 'On request']]),
            'body_4' => '<p>Common facilities include:</p><ul><li>Reception lobby.</li></ul>'
                . '<p>4-Bedroom Apartments with Modern Facilities</p><ul><li>1 Master Bedroom</li></ul>',
        ]);

        $schema = Seo::project($project, []);

        $this->assertSame('Dhaka', $schema['address']['addressLocality']);
        $this->assertSame('1212', $schema['address']['postalCode']);
        $this->assertCount(2, $schema['containsPlace']);
        $this->assertSame(1340, $schema['containsPlace'][0]['floorSize']['value']);
        $this->assertSame(1640, $schema['containsPlace'][1]['floorSize']['maxValue']);
        $this->assertSame(['Reception lobby'], array_column($schema['amenityFeature'], 'name'));
    }

    public function test_a_size_that_the_description_contradicts_is_left_out(): void
    {
        $project = Content::forceCreate([
            'type' => 'project', 'name' => 'u', 'title' => 'U', 'status' => 1,
            'extra' => json_encode(['size' => '2148 sq. ft.(Approx.)']),
            'body_4' => '<p>Spacious 2,128 sq. ft. apartments</p>',
        ]);

        $this->assertArrayNotHasKey('containsPlace', Seo::project($project, []));
    }

    public function test_listing_pages_render_their_item_list(): void
    {
        $setting = Content::forceCreate(['type' => 'settings', 'title' => 'Bhaiya Housing', 'status' => 1]);
        view()->share(['setting' => $setting, 'socials' => collect(), 'pages' => collect(),
            'allMeta' => collect(), 'menuImages' => collect()]);
        $blog = Content::forceCreate(['type' => 'blogs', 'name' => 'first-post', 'title' => 'First', 'status' => 1]);

        $html = view('partials.meta', [
            'pageKey' => 'blog',
            'schemas' => [Seo::itemList([['name' => $blog->title, 'url' => route('blog.details', $blog->name)]])],
        ])->render();
        $this->assertStringContainsString('"ItemList"', $html);

        $this->get('/blog')->assertOk()->assertSee('"ItemList"', false);
    }

    public function test_office_address_is_split_and_gets_coordinates(): void
    {
        $office = Content::forceCreate([
            'type' => 'office_location', 'title' => 'Corporate Office', 'status' => 1,
            'location' => 'Century Trade Center, Road # 17, Banani C/A, Dhaka-1213.',
        ]);

        $schema = Seo::offices(collect([$office]))[0];

        $this->assertSame('Bhaiya Housing Ltd. — Corporate Office', $schema['name']);
        $this->assertStringEndsWith('/office-locations#corporate-office', $schema['@id']);
        $this->assertSame('Century Trade Center, Road # 17, Banani C/A', $schema['address']['streetAddress']);
        $this->assertSame('1213', $schema['address']['postalCode']);
        $this->assertSame(23.7688503, $schema['geo']['latitude']);
    }

    public function test_event_times_and_job_text(): void
    {
        $event = Content::forceCreate([
            'type' => 'events', 'name' => 'e', 'title' => 'E', 'status' => 1,
            'location' => 'Town Hall', 'start_date' => '2020-06-25 10:00:00',
        ]);
        $job = Content::forceCreate([
            'type' => 'job-position', 'name' => 'j', 'title' => 'J', 'status' => 1,
            'body' => '<p>Sales &amp; Marketing &lt;b&gt;</p>',
        ]);

        $schema = Seo::event($event, ['https://bhaiyahousing.com/images/a b.webp']);

        $this->assertSame('2020-06-25T10:00:00+06:00', $schema['startDate']);
        $this->assertArrayNotHasKey('eventStatus', $schema);
        $this->assertSame('https://bhaiyahousing.com/images/a%20b.webp', $schema['image'][0]);
        $this->assertSame('<p>Sales & Marketing &lt;b&gt;</p>', Seo::jobPosting($job)['description']);
    }

    private function renderMeta(string $pageKey, array $extra = []): string
    {
        $setting = Content::forceCreate(['type' => 'settings', 'title' => 'Bhaiya Housing Ltd.', 'status' => 1]);
        view()->share(['setting' => $setting, 'socials' => collect(), 'pages' => collect(),
            'allMeta' => collect(), 'menuImages' => collect()]);

        return view('partials.meta', ['pageKey' => $pageKey] + $extra)->render();
    }

    public function test_home_title_puts_the_brand_first_and_other_pages_last(): void
    {
        $this->assertStringContainsString(
            '<title>Bhaiya Housing Ltd. | Real Estate Company in Bangladesh</title>',
            $this->renderMeta('home'));

        $this->assertStringContainsString(
            '<title>Residential &amp; Commercial Projects in Bangladesh | Bhaiya Housing Ltd.</title>',
            $this->renderMeta('projects'));

        $this->assertStringContainsString(
            '<title>Daisy Dell | Bhaiya Housing Ltd.</title>',
            $this->renderMeta('projects', ['title' => Seo::title((object) ['meta_title' => null, 'title' => 'Daisy Dell | Bhaiya Housing'])]));
    }

    public function test_organization_is_printed_on_the_home_page_only(): void
    {
        $this->assertStringContainsString('"RealEstateAgent"', $this->renderMeta('home'));
        $this->assertStringNotContainsString('"RealEstateAgent"', $this->renderMeta('about'));
    }

    public function test_each_page_type_gets_a_webpage_block(): void
    {
        $this->assertStringContainsString('"AboutPage"', $this->renderMeta('about'));
        $this->assertStringContainsString('"ContactPage"', $this->renderMeta('customer'));
        $this->assertStringContainsString('"@type":"WebPage"', $this->renderMeta('projects'));
    }

    public function test_webpage_and_page_type_are_one_block_with_both_types(): void
    {
        $html = $this->renderMeta('about');
        $this->assertStringContainsString('"@type":["WebPage","AboutPage"]', $html);
        $this->assertStringNotContainsString('"@type":"AboutPage"', $html);

        $html = $this->renderMeta('projects', ['schemas' => [Seo::collectionPage('Projects', collect([
            ['name' => 'P', 'url' => '/projects/p'],
        ]))]]);
        $this->assertStringContainsString('"@type":["WebPage","CollectionPage"]', $html);
        $this->assertSame(1, substr_count($html, '#webpage"'));
    }

    public function test_every_json_ld_block_is_valid_json(): void
    {
        $html = $this->renderMeta('customer');
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
        $this->assertNotEmpty($m[1]);
        foreach ($m[1] as $json) {
            json_decode($json, true);
            $this->assertSame(JSON_ERROR_NONE, json_last_error(), 'invalid JSON-LD block');
        }
    }

    public function test_posting_and_list_blocks_have_an_id(): void
    {
        $blog = Content::forceCreate(['type' => 'blogs', 'name' => 'a', 'title' => 'A', 'status' => 1]);
        $url = url()->current();

        $this->assertStringEndsWith('#blogposting', Seo::blogPosting($blog)['@id'] ?? '');
        $this->assertStringEndsWith('#itemlist', Seo::itemList(collect([['name' => 'x', 'url' => '/x']]))['@id'] ?? '');
    }

    public function test_other_blocks_point_to_the_same_organization(): void
    {
        $blog = Content::forceCreate(['type' => 'blogs', 'name' => 'a', 'title' => 'A', 'status' => 1]);

        $this->assertSame(Seo::organizationSchema()['@id'], Seo::blogPosting($blog)['publisher']['@id']);
    }
}
