<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;

class InstantContactController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^[+0-9().\s-]{7,20}$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'service' => ['required', 'string', 'max:180'],
            'budget' => ['nullable', 'string', 'max:80'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        Lead::create([
            'first_name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'] ?? null,
            'capture_method' => 'website',
            'description' => 'Website enquiry: ' . $data['service'] . (!empty($data['budget']) ? "\nBudget: " . $data['budget'] : '') . (!empty($data['message']) ? "\nRequirements: " . $data['message'] : ''),
            'metadata' => ['service' => $data['service'], 'budget' => $data['budget'] ?? null, 'message' => $data['message'] ?? null],
        ]);

        $message = 'Thank you! Your enquiry has been received.';
        return $request->expectsJson()
            ? response()->json(['message' => $message])
            : redirect()->route('contact')->with('success', $message);
    }
}
