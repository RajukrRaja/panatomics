<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
class PublicCaseStudyController extends Controller
{
    public function index(): View { return view('public.information', ['title' => 'Case studies', 'label' => 'OUR WORK', 'intro' => 'Contact us to discuss relevant project examples.', 'cards' => [], 'note' => 'No case studies are currently published.']); }
    public function show(string $slug): View { abort(404); }
}
