<?php
namespace Tests\Feature;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class LightDesignTest extends TestCase
{
    use RefreshDatabase;
    public function test_public_light_design_and_contact_paths_render(): void
    {
        $this->get('/')->assertOk()->assertSee('data-theme="light"',false)->assertSee('Technology that helps')->assertSee('patrozen-logo-light.svg')->assertSee('images/seo/development.webp')->assertSee('brand-light.css')->assertSee('Discuss your project')->assertDontSee('three.min.js')->assertDontSee('This demo form needs a Laravel endpoint');
        $this->get('/services')->assertOk()->assertSee('patrozen-logo-light.svg')->assertSee('Contact us');
        $this->get('/contact')->assertOk()->assertSee('Request a callback')->assertSee('privacy policy');
        $this->get('/login')->assertOk()->assertSee('patrozen-logo-light.svg');
        $this->get('/register')->assertOk()->assertSee('patrozen-logo-light.svg');
    }
}
