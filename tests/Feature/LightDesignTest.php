<?php

namespace Tests\Feature;

use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LightDesignTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_light_design_and_contact_paths_render(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('data-theme="light"', false)
            ->assertSee('Build smarter.')
            ->assertSee('Grow better.')
            ->assertSee('patrozen-logo-light.svg')
            ->assertSee('images/seo/automation.webp')
            ->assertSee('css/homepage.css')
            ->assertSee('js/homepage.js')
            ->assertSee('Discuss your project')
            ->assertSee('leadCaptureForm')
            ->assertSee('panChatForm')
            ->assertSee(route('services.show', 'laravel-development'))
            ->assertSee(route('services.show', 'technical-seo'))
            ->assertSee(route('blog.show', 'website-launch-checklist'))
            ->assertDontSee('three.min.js')
            ->assertDontSee('brand-light.css')
            ->assertDontSee('This demo form needs a Laravel endpoint');

        $this->get('/services')->assertOk()->assertSee('patrozen-logo-light.svg')->assertSee('Contact us');
        $this->get('/contact')->assertOk()->assertSee('Request a callback')->assertSee('privacy policy');
        $this->get('/login')->assertOk()->assertSee('patrozen-logo-light.svg');
        $this->get('/register')->assertOk()->assertSee('patrozen-logo-light.svg');
    }

    public function test_new_homepage_renders_active_catalog_and_pricing(): void
    {
        $service = Service::create([
            'name' => 'Integration Consulting',
            'slug' => 'integration-consulting',
            'description' => 'Connect existing systems.',
            'starting_price' => 15000,
            'is_active' => true,
        ]);
        $service->pricingPlans()->create([
            'name' => 'Standard Integration',
            'slug' => 'standard-integration',
            'price' => 15000,
            'features' => ['Workflow assessment', ['name' => 'API integration']],
            'is_active' => true,
        ]);
        $service->pricingPlans()->create([
            'name' => 'Inactive hidden plan',
            'slug' => 'hidden-plan',
            'price' => 1000,
            'is_active' => false,
        ]);
        Service::create(['name' => 'Inactive hidden service', 'slug' => 'inactive-hidden-service', 'is_active' => false]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Integration Consulting')
            ->assertSee('Standard Integration')
            ->assertSee('INR 15,000')
            ->assertSee('Workflow assessment')
            ->assertSee('API integration')
            ->assertSee(route('services.show', 'integration-consulting'))
            ->assertDontSee('Inactive hidden plan')
            ->assertDontSee('Inactive hidden service');
    }
}
