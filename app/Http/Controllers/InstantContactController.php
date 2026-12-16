<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\LeadSource;
use App\Models\LeadStatus;
use Illuminate\Http\Request;

class InstantContactController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^[+0-9 ()-]{7,20}$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'service' => ['required', 'string', 'max:150'],
            'message' => ['nullable', 'string', 'max:4000'],
        ]);
        $status = LeadStatus::where('is_active', true)->where('is_default', true)->first()
            ?? LeadStatus::where('is_active', true)->where('slug', 'new')->first();
        $source = LeadSource::where('is_active', true)->where('slug', 'website')->first();
        Lead::create([
            'first_name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'] ?? null,
            'status_id' => $status?->id,
            'source_id' => $source?->id,
            'capture_method' => 'website',
            'description' => 'Service enquiry: '.$data['service']."\n".($data['message'] ?? ''),
            'landing_page' => substr((string) $request->headers->get('referer', ''), 0, 2048),
            'metadata' => ['requested_service' => $data['service']],
        ]);
        $message = 'Thank you! Your enquiry has been received.';
        return $request->expectsJson() ? response()->json(['message' => $message], 201) : back()->with('success', $message);
    }
}
