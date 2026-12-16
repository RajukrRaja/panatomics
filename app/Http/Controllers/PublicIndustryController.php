<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
class PublicIndustryController extends Controller
{
    private function sectors(): array { return ['retail' => ['Retail & e-commerce', 'Online stores, product catalogs and order workflows.'], 'education' => ['Education', 'Learning portals, admissions and communication workflows.'], 'professional-services' => ['Professional services', 'Lead management, client portals and business websites.']]; }
    public function index(): View { return view('public.information', ['title' => 'Industries', 'label' => 'SECTOR SOLUTIONS', 'intro' => 'Explore possible technology applications by sector.', 'cards' => array_values($this->sectors())]); }
    public function show(string $slug): View { $sector = $this->sectors()[$slug] ?? null; abort_unless($sector, 404); return view('public.information', ['title' => $sector[0], 'label' => 'INDUSTRY', 'intro' => $sector[1], 'cards' => [['Discovery', 'Discuss your workflows, requirements and integration needs.'], ['Implementation', 'Agree on a practical scope and delivery plan.']]]); }
}
