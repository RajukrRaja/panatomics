<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
class PublicTeamController extends Controller
{
    public function index(): View { return view('public.information', ['title' => 'Our team', 'label' => 'PATROZEN', 'intro' => 'Talk with us about the expertise and roles required for your project.', 'cards' => [['Design', 'User experience and interface planning.'], ['Development', 'Website, mobile and backend implementation.'], ['Delivery', 'Scope coordination, testing and handover.']], 'note' => 'Individual team profiles are not currently published.']); }
    public function show(string $slug): View { abort(404); }
}
