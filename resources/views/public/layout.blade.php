<!doctype html>
<html lang="en" data-theme="dark"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($description ?? $intro ?? $title.' | Patrozen'), 155) }}"><title>{{ $title }} | Patrozen</title><link rel="stylesheet" href="{{ asset('css/patrozen-navigation.css') }}?v=20261216-6"><link rel="stylesheet" href="{{ asset('css/patrozen-pages.css') }}?v=20261216-6"><link rel="stylesheet" href="{{ asset('css/patrozen-theme.css') }}?v=20261216-6"></head><body class="public-body">
@include('public.partials.navigation')
<main class="public-main"><div class="public-shell"><nav class="public-breadcrumb" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><span aria-current="page">{{ $title }}</span></nav></div>@yield('content')</main>
@include('public.partials.footer')
</body></html>