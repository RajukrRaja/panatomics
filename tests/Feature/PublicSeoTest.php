<?php

namespace Tests\Feature;

use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_service_and_sitemap_are_available(): void
    {
        $this->get('/services')->assertOk()->assertSee('Technical SEO');
        $this->get('/services/technical-seo')->assertOk()->assertSee('Technical SEO | Patrozen')->assertSee('rel="canonical"', false);
        $this->get('/services/unknown-service')->assertNotFound();
        $this->get('/industries/retail-ecommerce')->assertOk();
        $this->get('/blog/website-launch-checklist')->assertOk();
        $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8')->assertSee('/services/technical-seo')->assertDontSee('/admin/')->assertDontSee('/privacy-policy');
    }

    public function test_admin_service_is_public_only_while_active(): void
    {
        $service = Service::create(['name' => 'Integration Consulting', 'slug' => 'integration-consulting', 'description' => 'Plan integration between your existing tools.', 'is_active' => true]);
        $this->get('/services/integration-consulting')->assertOk()->assertSee('Integration Consulting');
        $this->get('/sitemap.xml')->assertSee('/services/integration-consulting');
        $service->update(['is_active' => false]);
        $this->get('/services/integration-consulting')->assertNotFound();
        $this->get('/sitemap.xml')->assertDontSee('/services/integration-consulting');
    }

    public function test_contact_page_and_submission(): void
    {
        $this->get('/contact')->assertOk()->assertSee('Request a callback');
        $this->postJson('/instant-contact', ['name' => 'Test Customer', 'phone' => '9876543210', 'service' => 'Technical SEO'])->assertOk();
        $this->assertDatabaseHas('leads', ['first_name' => 'Test Customer', 'capture_method' => 'website']);
    }

    public function test_all_editorial_services_and_company_pages_render(): void
    {
        foreach (array_keys(config('patrozen-seo.services')) as $slug) {
            $this->get('/services/' . $slug)->assertOk();
        }
        foreach (array_keys(config('patrozen-seo.pages')) as $slug) {
            $this->get('/' . $slug)->assertOk();
        }
        $this->get('/service-categories/marketing')->assertOk();
        $this->get('/sitemap')->assertOk();
    }
}
