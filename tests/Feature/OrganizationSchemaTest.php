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

        $this->assertSame('Organization', $schema['@type']);
        $this->assertStringEndsWith('/#organization', $schema['@id']);
        $this->assertSame('2011', $schema['foundingDate']);
        $this->assertCount(3, $schema['location']);
        $this->assertCount(20, $schema['employee']);
        $this->assertFileExists(public_path(basename($schema['logo']['url'])));
    }

    public function test_other_blocks_point_to_the_same_organization(): void
    {
        $blog = Content::forceCreate(['type' => 'blogs', 'name' => 'a', 'title' => 'A', 'status' => 1]);

        $this->assertSame(Seo::organizationSchema()['@id'], Seo::blogPosting($blog)['publisher']['@id']);
    }
}
