<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow"><meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','Workspace') | Patrozen</title><link rel="icon" href="{{ asset('favicon.ico') }}">
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
@stack('styles')
<link rel="stylesheet" href="{{ asset('css/site-resilience.css') }}?v=2"><link rel="stylesheet" href="{{ asset('css/workspace.css') }}?v=4"><link rel="stylesheet" href="{{ asset('css/patrozen-light.css') }}?v=1">
</head><body class="ws-body">
<a class="ws-skip" href="#workspace-content">Skip to content</a>
<div class="ws-shell">
<aside class="ws-sidebar"><a class="ws-brand" href="{{ route('dashboard') }}"><img src="{{ asset('images/patrozen-logo-light.svg') }}" alt="Patrozen" width="160" height="32"><small>{{ ucfirst(auth()->user()->role) }} workspace</small></a><div class="ws-desktop">@include('partials.workspace-nav')</div><details class="ws-mobile"><summary>Workspace menu</summary>@include('partials.workspace-nav')</details></aside>
<div class="ws-main"><header class="ws-top"><span>@yield('page-subtitle','Workspace')</span><a href="{{ route('account') }}">{{ auth()->user()->name }}</a></header>
<main id="workspace-content" class="ws-content"><h1 class="ws-heading">@yield('page-title','Workspace')</h1>
@if(session('success'))<div class="ws-alert" role="status">{{ session('success') }}</div>@endif
@if(session('error'))<div class="ws-alert ws-error" role="alert">{{ session('error') }}</div>@endif
@if($errors->any())<div class="ws-alert ws-error" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@yield('content')
</main></div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" defer></script>
<script src="{{ asset('js/site-resilience.js') }}?v=2" defer></script>
@stack('scripts')
</body></html>