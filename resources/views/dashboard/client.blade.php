@extends('layouts.admin')
@section('title','Client dashboard')
@section('page-title','Client dashboard')
@section('content')
<div class="ws-intro"><div><h2>Welcome, {{ $user->name }}</h2><p>Track your assigned projects, milestones and invoices.</p></div><div class="ws-actions"><a class="ws-btn" href="{{ route('contact') }}">Request support</a><a class="ws-btn secondary" href="{{ route('account') }}">My account</a></div></div>
@include('partials.workspace-metrics')
@include('partials.workspace-projects')
@if(!$user->hasVerifiedEmail())<section class="ws-card"><h2>Verify your email to view invoices</h2><p>For your privacy, invoices are visible only after verifying the billing email address.</p><form method="POST" action="{{ route('verification.send') }}">@csrf<button class="ws-btn">Send verification email</button></form></section>@else
@include('partials.workspace-invoices')
@endif
@endsection