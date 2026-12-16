<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\View\View;

class PublicServiceController extends Controller
{
    public function index(): View
    {
        return view('public.services', [
            'title' => 'Services', 'intro' => 'Explore development services and compare current pricing from our service catalog.',
            'services' => Service::with(['category', 'activePricingPlans'])->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function show(string $slug): View
    {
        $service = Service::with(['category', 'activePricingPlans' => fn ($query) => $query->orderBy('price')])
            ->where('is_active', true)->where('slug', $slug)->firstOrFail();
        return view('public.service', ['title' => $service->name, 'service' => $service]);
    }

    public function categories(): View
    {
        return view('public.categories', ['title' => 'Service categories', 'categories' => ServiceCategory::where('is_active', true)->withCount('activeServices')->orderBy('sort_order')->get()]);
    }

    public function byCategory(string $slug): View
    {
        $category = ServiceCategory::where('is_active', true)->where('slug', $slug)->firstOrFail();
        return view('public.services', ['title' => $category->name, 'intro' => $category->description, 'services' => $category->activeServices()->with(['category', 'activePricingPlans'])->orderBy('sort_order')->get()]);
    }
}
