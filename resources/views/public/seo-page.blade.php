<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $metaTitle }}</title>
<meta name="description" content="{{ $metaDescription }}">
<meta name="robots" content="{{ $noindex ? 'noindex,follow' : 'index,follow,max-image-preview:large' }}">
<link rel="canonical" href="{{ $canonical }}">
<link rel="icon" href="{{ asset('favicon.ico') }}">
<meta property="og:title" content="{{ $metaTitle }}">
<meta property="og:description" content="{{ $metaDescription }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Patrozen">
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="{{ $metaTitle }}">
<meta name="twitter:description" content="{{ $metaDescription }}">
@if($schema)
<script type="application/ld+json">{!! json_encode($schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) !!}</script>
@endif
<link rel="stylesheet" href="{{ asset('css/public-seo.css') }}">
</head>
<body>
<header class="site-header">
  <nav class="wrap nav" aria-label="Primary">
    <a class="brand" href="{{ route('home') }}"><img src="{{ asset('images/patrozen-logo.svg') }}" alt="Patrozen" width="140" height="42"></a>
    <div class="nav-links">
      <a href="{{ route('services.index') }}">Services</a>
      <a href="{{ route('industries.index') }}">Industries</a>
      <a href="{{ route('blog.index') }}">Resources</a>
      <a href="{{ route('about') }}">About</a>
      <a href="{{ route('contact') }}" class="button">Let's talk</a>
    </div>
  </nav>
</header>
<main class="wrap">
  <nav class="breadcrumbs" aria-label="Breadcrumb">
    <a href="{{ route('home') }}">Home</a>
    @isset($parent)
      <span aria-hidden="true">/</span><a href="{{ $parent['url'] }}">{{ $parent['title'] }}</a>
    @endisset
    <span aria-hidden="true">/</span><span aria-current="page">{{ $title }}</span>
  </nav>
  <section class="intro">
    <h1>{{ $title }}</h1>
    <p>{{ $description }}</p>
    @if($price)<p class="price">Starting from {{ $price }}</p>@endif
    @unless($contactForm)
      <a class="button" href="{{ route('contact') }}">Discuss your requirements</a>
    @endunless
  </section>
  @foreach($sections as $heading => $items)
    @if(count($items))
    <section class="section">
      @if($heading)<h2>{{ $heading }}</h2>@endif
      <ul class="list">@foreach($items as $item)<li>{{ $item }}</li>@endforeach</ul>
    </section>
    @endif
  @endforeach
  @if($contactForm)
  <section class="section">
    <h2>Request a callback</h2>
    @if(session('success'))<p role="status">{{ session('success') }}</p>@endif
    <form method="POST" action="{{ route('instant-contact.store') }}" class="contact-form">
      @csrf
      <label for="name">Name</label><input id="name" name="name" autocomplete="name" maxlength="100" value="{{ old('name') }}" required>
      @error('name')<p role="alert">{{ $message }}</p>@enderror
      <label for="phone">Phone number</label><input id="phone" type="tel" name="phone" autocomplete="tel" maxlength="20" value="{{ old('phone') }}" required>
      @error('phone')<p role="alert">{{ $message }}</p>@enderror
      <label for="email">Email (optional)</label><input id="email" type="email" name="email" autocomplete="email" maxlength="150" value="{{ old('email') }}">
      @error('email')<p role="alert">{{ $message }}</p>@enderror
      <label for="service">Service or requirement</label><input id="service" name="service" maxlength="180" value="{{ old('service') }}" required>
      @error('service')<p role="alert">{{ $message }}</p>@enderror
      <button type="submit" class="button">Request a callback</button>
    </form>
  </section>
  @endif
  @if(count($links))
  <section class="section">
    <h2>Explore further</h2>
    <div class="link-list">
    @foreach($links as $link)
      <article>
        <h3><a href="{{ $link['url'] }}">{{ $link['title'] }}</a></h3>
        @if(!empty($link['description']))<p>{{ $link['description'] }}</p>@endif
        @if(!empty($link['price']))<p class="price">From {{ $link['price'] }}</p>@endif
      </article>
    @endforeach
    </div>
  </section>
  @endif
  <section class="final-cta">
    <h2>Have a project in mind?</h2>
    <a class="button" href="{{ route('contact') }}">Talk to Patrozen</a>
  </section>
</main>
<footer class="wrap footer">
  <span>© {{ now()->year }} Patrozen</span>
  <nav aria-label="Footer"><a href="{{ route('services.index') }}">Services</a><a href="{{ route('pricing') }}">Pricing</a><a href="{{ route('faq') }}">FAQs</a><a href="{{ route('sitemap') }}">Sitemap</a><a href="{{ route('privacy') }}">Privacy</a><a href="{{ route('terms') }}">Terms</a></nav>
</footer>
</body>
</html>
