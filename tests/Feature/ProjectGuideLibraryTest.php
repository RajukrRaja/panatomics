<?php

namespace Tests\Feature;

use App\Support\ProjectGuideLibrary;
use Tests\TestCase;

class ProjectGuideLibraryTest extends TestCase
{
    public function test_project_inventory_has_exactly_3000_unique_leaf_urls(): void
    {
        $this->assertSame(3000, ProjectGuideLibrary::count());
        $urls = [];
        for ($page = 1; $page <= 30; $page++) {
            $links = ProjectGuideLibrary::inventory($page);
            $this->assertCount(100, $links);
            foreach ($links as $link) {
                $urls[] = $link['url'];
            }
        }
        $this->assertCount(3000, array_unique($urls));
    }

    public function test_only_individually_edited_guides_are_eligible_for_xml_sitemap(): void
    {
        $this->assertCount(10, ProjectGuideLibrary::publishedLinks());
        $published = ProjectGuideLibrary::resolve('website-development', 'professional-services', 'requirements');
        $draft = ProjectGuideLibrary::resolve('website-development', 'retail', 'handover');
        $this->assertTrue($published['indexable']);
        $this->assertFalse($draft['indexable']);
        $this->assertNotSame($published['title'], $draft['title']);
        $this->assertNull(ProjectGuideLibrary::resolve('invalid-topic', 'retail', 'handover'));
    }

    public function test_guide_routes_render_with_correct_indexing_and_no_left_toc(): void
    {
        $this->get('/project-guides/website-development/professional-services/requirements')
            ->assertOk()
            ->assertSee('index,follow,max-image-preview:large')
            ->assertSee('Interactive requirements brief')
            ->assertDontSee('On this page');
        $this->get('/project-guides/website-development/retail/handover')
            ->assertOk()
            ->assertSee('noindex,follow', false);
        $this->get('/project-guides/invalid-topic/retail/handover')->assertNotFound();
        $this->get('/sitemap/project-guides/31')->assertNotFound();
    }
}
