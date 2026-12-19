<!doctype html>
<html lang="en" data-theme="dark">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#050810">
<title>Patrozen | Website, App Development, Automation &amp; Digital Marketing</title>
<meta name="description" content="Patrozen builds business websites, mobile apps, Shopify and WordPress stores, Laravel software, CRM, workflow automation, AI integrations and SEO solutions. Discuss your next project.">
<meta name="robots" content="index,follow,max-image-preview:large">
<link rel="canonical" href="{{ route('home') }}">
<link rel="icon" type="image/svg+xml" href="{{ asset('images/patrozen-logo-light.svg') }}">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Patrozen">
<meta property="og:title" content="Patrozen | Technology for ambitious businesses">
<meta property="og:description" content="Websites, software, ecommerce, automation and digital marketing. Built around your business.">
<meta property="og:url" content="{{ route('home') }}">
<meta property="og:image" content="{{ asset('images/seo/automation.webp') }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Patrozen | Technology for ambitious businesses">
<meta name="twitter:description" content="Websites, software, ecommerce, automation and digital marketing. Built around your business.">
<meta name="twitter:image" content="{{ asset('images/seo/automation.webp') }}">
<script type="application/ld+json">
{!! json_encode(['@context' => 'https://schema.org', '@type' => 'Organization', 'name' => 'Patrozen', 'url' => route('home'), 'logo' => asset('images/patrozen-logo-light.svg'), 'description' => 'Website and software development, ecommerce, CRM, workflow automation, AI integrations and digital marketing services.'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) !!}
</script>
<link rel="stylesheet" href="{{ asset('css/homepage.css') }}?v=2">
@php
    $googleAnalyticsId = trim((string) config('services.google_analytics.measurement_id'));
    $googleAdsId = trim((string) config('services.google_ads.conversion_id'));
    $googleAdsConversionLabel = trim((string) config('services.google_ads.conversion_label'));
    $googleTagId = $googleAnalyticsId ?: $googleAdsId;
    $offerings = [
        ['name'=>'Web & software development','verb'=>'Build','description'=>'Launch a website, mobile app or custom system that makes doing business simpler.','image'=>'development','alt'=>'Illustrative software design workspace','links'=>['website-development'=>'Website development','mobile-app-development'=>'Mobile apps','wordpress-development'=>'WordPress','laravel-development'=>'Laravel development','custom-software-development'=>'Custom software']],
        ['name'=>'Ecommerce development','verb'=>'Sell','description'=>'Create a store that is easy to shop, manage and grow, from product discovery to checkout.','image'=>'commerce','alt'=>'Illustrative online storefront and product workspace','links'=>['shopify-development'=>'Shopify development','ecommerce-development'=>'Ecommerce development','ecommerce-seo'=>'Ecommerce SEO']],
        ['name'=>'Business systems & automation','verb'=>'Streamline','description'=>'Connect people, processes and tools with practical AI and automation built for your workflow.','image'=>'automation','alt'=>'Illustrative team mapping a business workflow','links'=>['workflow-automation'=>'Workflow automation','ai-integration'=>'AI integration','crm-solutions'=>'CRM solutions','project-management-solutions'=>'Project management','business-operations-management'=>'Business operations']],
        ['name'=>'SEO & digital marketing','verb'=>'Grow','description'=>'Reach customers who are looking for your services with sound strategy, useful content and measurable improvements.','image'=>'marketing','alt'=>'Illustrative digital marketing analysis workspace','links'=>['seo-services'=>'SEO services','digital-marketing'=>'Digital marketing','technical-seo'=>'Technical SEO','social-media-marketing'=>'Social media marketing','local-seo'=>'Local SEO']],
    ];
    $serviceList = collect($services ?? []);
    $servicesWithPricing = $serviceList->filter(fn ($service) => $service->starting_price !== null || $service->pricingPlans->isNotEmpty());
    $leadOptions = collect(['Website Development','Mobile App Development','Shopify Development','WordPress Development','Laravel Development','SEO & Digital Marketing','Business Operations','Workflow Automation','AI Integration','Other'])->merge($serviceList->pluck('name'))->unique()->values();
    $faqs = [
        ['What services does Patrozen offer?', 'Website and app development, Shopify and WordPress, custom Laravel software, CRM, workflow automation, AI integrations, SEO and digital marketing. We help you choose the approach that fits your needs.'],
        ['How much will my project cost?', 'Costs depend on the deliverables, integrations, content, deployment and support you need. Available published plans are shown on this page; we confirm the final scope and quote in writing before starting.'],
        ['Can you improve an existing website or system?', 'Yes. We can review your current website or business workflow, identify issues and recommend focused changes rather than replacing everything.'],
        ['How does a new project start?', 'Share what you want to achieve and any existing tools or constraints. We discuss requirements, agree a scope and delivery plan, then build, test and hand over the work.'],
    ];
@endphp
@if($googleTagId !== '')
<script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode($googleTagId) }}"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
window.gtag=gtag; gtag('js',new Date());
const analyticsId=@json($googleAnalyticsId), adsId=@json($googleAdsId);
if(analyticsId)gtag('config',analyticsId);
if(adsId && adsId!==analyticsId)gtag('config',adsId);
</script>
@endif
<style>
.pz-top{background:#101c35;color:#e5edff;font-size:12px;padding:9px 0}.pz-top .shell{display:flex;justify-content:space-between;gap:12px}.pz-top a{color:inherit}.pz-hero{background:radial-gradient(ellipse at 85% 10%,#233f76 0,transparent 55%),#081329;color:#fff;padding:clamp(60px,8vw,115px) 0;overflow:hidden}.pz-hero-grid{display:grid;grid-template-columns:1.1fr 1fr;align-items:center;gap:clamp(25px,5vw,80px)}.pz-kicker{font-size:12px;letter-spacing:.16em;font-weight:800;color:#679eff;margin:0 0 18px}.pz-hero h1{font-size:clamp(52px,7vw,104px);line-height:.98;letter-spacing:-.065em;margin:0 0 24px;color:white}.pz-hero h1 em{font-style:normal;color:#8db7ff}.pz-hero p:not(.pz-kicker){color:#c5d3e9;max-width:540px;line-height:1.7}.pz-hero .pz-sub{font-size:clamp(19px,2vw,27px);font-weight:700;color:white!important}.pz-photo{position:relative;min-width:0}.pz-photo img{display:block;width:100%;height:clamp(280px,35vw,480px);object-fit:cover;border-radius:12px 70px 12px 12px}.pz-photo-label{position:absolute;bottom:20px;left:15px;right:15px;padding:18px;background:#101c35ed;border-radius:8px;color:white;font-weight:700}.pz-tags,.pz-stack{display:flex;flex-wrap:wrap;gap:12px;margin-top:30px}.pz-tags span{border:1px solid #ffffff35;padding:8px 13px;border-radius:30px;font-size:12px}.pz-discovery{display:grid;grid-template-columns:1fr 1.4fr;gap:40px;padding-block:65px}.pz-discovery h2,.pz-tech h2{font-size:clamp(28px,4vw,48px);line-height:1.12;letter-spacing:-.04em}.pz-choices{display:grid;grid-template-columns:1fr 1fr;gap:12px}.pz-choices a{display:flex;align-items:center;justify-content:space-between;gap:10px;border:1px solid #8799b455;padding:20px;border-radius:8px;font-weight:700;text-decoration:none;color:inherit}.pz-choices a:hover{border-color:#679eff;color:#679eff}.pz-tech{padding:65px 0;background:#101c35;color:white}.pz-stack span{padding:16px 24px;border:1px solid #ffffff30;border-radius:8px;font-weight:700}.pz-hero .btn-outline{color:white;border-color:#ffffff70}@media(max-width:800px){.pz-hero-grid,.pz-discovery{grid-template-columns:1fr}.pz-top{display:none}.pz-hero h1{font-size:clamp(48px,11vw,76px)}.pz-photo img{height:300px}.pz-choices a{padding:14px;font-size:14px}}@media(prefers-reduced-motion:no-preference){.pz-photo{animation:pz-enter .65s ease-out}@keyframes pz-enter{from{opacity:0;transform:translateY(15px)}to{opacity:1;transform:none}}}
</style></head>
<body class="patrozen-public">
<a class="skip-link" href="#main">Skip to content</a>
<header class="home-header" id="patrozen-navigation">
  <div class="pz-top"><div class="shell"><span>Technology partner for ambitious businesses</span><a href="{{ route('contact') }}">Talk to our team ↗</a></div></div><div class="shell nav-shell">
    <a class="brand" href="{{ route('home') }}" aria-label="Patrozen home"><img src="{{ asset('images/patrozen-logo-light.svg') }}" alt="Patrozen" width="620" height="121"></a>
    <button type="button" class="nav-toggle" aria-controls="primary-navigation" aria-expanded="false" aria-label="Open menu"><span></span><span></span></button>
    <nav id="primary-navigation" class="primary-navigation" aria-label="Primary navigation">
      <details class="nav-group">
        <summary>Services <span class="chevron" aria-hidden="true"></span></summary>
        <div class="mega-menu">
          <div class="mega-heading"><strong>Find the right solution.</strong><a href="{{ route('services.index') }}">All services</a></div>
          @foreach($offerings as $offering)
          <div class="mega-column">
            <a class="mega-title" href="{{ route('service-categories.show', $offering['image']) }}">{{ $offering['name'] }}</a>
            @foreach($offering['links'] as $slug => $label)
            <a href="{{ route('services.show', $slug) }}">{{ $label }}</a>
            @endforeach
          </div>
          @endforeach
        </div>
      </details>
      <a href="{{ route('industries.index') }}">Industries</a>
      <a href="{{ route('pricing') }}">Pricing</a>
      <a href="{{ route('blog.index') }}">Insights</a>
      <details class="nav-group nav-company">
        <summary>Company <span class="chevron" aria-hidden="true"></span></summary>
        <div class="company-menu"><a href="{{ route('about') }}">About us</a><a href="{{ route('portfolio') }}">Portfolio</a><a href="{{ route('case-studies.index') }}">Case studies</a><a href="{{ route('how-we-work') }}">How we work</a><a href="{{ route('careers') }}">Careers</a></div>
      </details>
      <div class="mobile-actions">
        @auth
        <a href="{{ route('dashboard') }}">Dashboard</a>
        @else
        <a href="{{ route('login') }}">Client login</a>
        @endauth
        <a class="btn btn-primary" href="{{ route('contact') }}" data-open-lead>Discuss your project</a>
      </div>
    </nav>
    <div class="nav-actions">
      @auth
      <a class="login-link" href="{{ route('dashboard') }}">Dashboard</a>
      @else
      <a class="login-link" href="{{ route('login') }}">Client login</a>
      @endauth
      <a class="btn btn-primary" href="{{ route('contact') }}" data-open-lead>Let's talk</a>
    </div>
  </div>
</header>
<main id="main">
  <section class="pz-hero" id="top"><div class="shell pz-hero-grid"><div><p class="pz-kicker">PATROZEN / DIGITAL ENGINEERING</p><h1>Build smarter.<br>Grow <em>faster.</em></h1><p class="pz-sub">Website, software &amp; app development company</p><p>From your first website to complex business automation, we build technology that moves your business forward.</p><div class="hero-actions"><a class="btn btn-primary" href="{{ route('contact') }}" data-open-lead>Start your project ↗</a><a class="btn btn-outline" href="#services">Explore solutions</a></div><div class="pz-tags"><span>Web &amp; Mobile</span><span>AI &amp; CRM</span><span>SEO &amp; Growth</span></div></div><div class="pz-photo"><img src="{{ asset('images/seo/automation.webp') }}" alt="Illustrative collaborative technology workspace" width="1200" height="800" fetchpriority="high"><div class="pz-photo-label">Strategy → Design → Engineering</div></div></div></section>
  <div class="capability-strip"><div class="shell capability-inner">
    <a href="{{ route('services.show','website-development') }}">Websites &amp; apps</a>
    <a href="{{ route('services.show','ecommerce-development') }}">Ecommerce</a>
    <a href="{{ route('services.show','workflow-automation') }}">Automation &amp; AI</a>
    <a href="{{ route('services.show','seo-services') }}">SEO &amp; marketing</a>
  </div></div>

  <section class="shell pz-discovery"><div><p class="pz-kicker">LET'S BUILD SOMETHING</p><h2>What can we help you with?</h2><p>Choose a solution to explore, or discuss your requirements with our team.</p></div><div class="pz-choices">@foreach(['website-development'=>'Website development','mobile-app-development'=>'Mobile apps','shopify-development'=>'Shopify stores','crm-solutions'=>'CRM software','ai-integration'=>'AI integration','seo-services'=>'SEO & marketing'] as $slug=>$label)<a href="{{ route('services.show',$slug) }}">{{ $label }} <span>↗</span></a>@endforeach</div></section><section class="shell section" id="services">
    <div class="section-heading"><div><p class="eyebrow">What we do</p><h2>Our Core Development Services</h2></div><div><p>One partner for the technology you build, the processes you run and the customers you want to reach.</p><a class="text-link" href="{{ route('services.index') }}">Explore all services <span aria-hidden="true">↗</span></a></div></div>
    <div class="offering-grid">
      @foreach($offerings as $offering)
      <article class="offering">
        <a class="offering-image" href="{{ route('service-categories.show',$offering['image']) }}" tabindex="-1" aria-hidden="true"><img src="{{ asset('images/seo/'.$offering['image'].'.webp') }}" alt="" width="1200" height="800" loading="lazy" decoding="async"><span>{{ $offering['verb'] }}</span></a>
        <div class="offering-copy">
          <h3><a href="{{ route('service-categories.show',$offering['image']) }}">{{ $offering['name'] }}</a></h3>
          <p>{{ $offering['description'] }}</p>
          <div class="offering-links">@foreach($offering['links'] as $slug => $label)<a href="{{ route('services.show',$slug) }}">{{ $label }} <span aria-hidden="true">↗</span></a>@endforeach</div>
        </div>
      </article>
      @endforeach
    </div>
  </section>

  <section class="pz-tech"><div class="shell"><p class="pz-kicker">ENGINEERED WITH THE RIGHT TOOLS</p><h2>Technology that fits your business.</h2><div class="pz-stack">@foreach(['Laravel','React','Node.js','WordPress','Shopify','PHP','MySQL','REST APIs'] as $tech)<span>{{ $tech }}</span>@endforeach</div></div></section><section class="section approach" id="workflow-map">
    <div class="shell approach-layout">
      <div><p class="eyebrow">How we work</p><h2>Clarity first.<br>Better results next.</h2><p class="section-intro">No need to arrive with a perfect brief. We turn your goals and the things slowing you down into a practical plan.</p><a class="text-link" href="{{ route('how-we-work') }}">Our delivery process <span aria-hidden="true">↗</span></a></div>
      <ol class="process-list">
        <li><span class="step">01</span><div><h3>Understand</h3><p>Define the problem, audience, existing tools and the result that matters.</p></div></li>
        <li><span class="step">02</span><div><h3>Plan &amp; design</h3><p>Agree on scope, user journeys, delivery stages and a written proposal.</p></div></li>
        <li><span class="step">03</span><div><h3>Build &amp; validate</h3><p>Develop the solution, test key workflows and review its usability with you.</p></div></li>
        <li><span class="step">04</span><div><h3>Launch &amp; support</h3><p>Prepare for release, hand over the work and agree on ongoing support.</p></div></li>
      </ol>
    </div>
  </section>

  <section class="section shell" id="industries">
    <div class="section-heading"><div><p class="eyebrow">Industries</p><h2>Designed for real<br>business needs.</h2></div><p>Whether you're selling products, delivering services or training people, we shape the solution around your team.</p></div>
    <div class="industry-list">
      @foreach(['retail-ecommerce'=>['Retail & ecommerce','Product discovery, checkout and order workflows.'],'professional-services'=>['Professional services','Enquiries, clients, projects and delivery.'],'education'=>['Education & training','Learning experiences and administrative systems.'],'small-business'=>['Small businesses','Connected tools, customer acquisition and everyday operations.']] as $slug => $industry)
      <a href="{{ route('industries.show',$slug) }}"><strong>{{ $industry[0] }}</strong><span>{{ $industry[1] }}</span><span class="industry-arrow" aria-hidden="true">↗</span></a>
      @endforeach
    </div>
  </section>

  <section class="section pricing" id="pricing"><div class="shell">
    <div class="section-heading"><div><p class="eyebrow">Pricing &amp; plans</p><h2>Clear scope.<br>Transparent pricing.</h2></div><div><p>Choose an available plan or ask us to prepare a quote that fits your actual requirements.</p><a class="text-link" href="{{ route('pricing') }}">Pricing information <span aria-hidden="true">↗</span></a></div></div>
    @if($servicesWithPricing->isNotEmpty())
    <div class="pricing-list">
    @foreach($servicesWithPricing as $service)
      <details class="pricing-item">
        <summary><strong>{{ $service->name }}</strong><span class="pricing-from">@php $starting = $service->starting_price ?? $service->pricingPlans->min('price'); @endphp @if($starting !== null)From {{ strtoupper($service->currency ?? 'INR') }} {{ number_format((float) $starting, 0) }}@else Request pricing @endif</span><span class="plus" aria-hidden="true"></span></summary>
        <div class="pricing-body">
          @if($service->pricingPlans->isNotEmpty())
          <div class="plan-grid">
          @foreach($service->pricingPlans as $plan)
          <article class="plan"><h3>{{ $plan->name }}</h3>
          <strong class="plan-price">{{ strtoupper($plan->currency ?? $service->currency ?? 'INR') }} {{ number_format((float) $plan->price, 0) }}</strong>
          @if($plan->compare_at_price && (float) $plan->compare_at_price > (float) $plan->price)<p>Reference price: <del>{{ strtoupper($plan->currency ?? $service->currency ?? 'INR') }} {{ number_format((float) $plan->compare_at_price, 0) }}</del></p>@endif
          <p>{{ \Illuminate\Support\Str::headline($plan->billing_type ?? 'one-time') }}</p>
          <p>Delivery: {{ $plan->delivery_days ? $plan->delivery_days . ' days estimated' : 'To be agreed' }}<br>Revisions: {{ $plan->unlimited_revisions ? 'Unlimited' : ($plan->revision_limit ?? 'To be agreed') }}</p>
          @if($plan->description)<p>{{ $plan->description }}</p>@endif
          @if(is_array($plan->features) && count($plan->features))
            <ul>@foreach($plan->features as $feature)
              @php $featureText = is_array($feature) ? ($feature['name'] ?? $feature['title'] ?? '') : $feature; @endphp
              @if(is_scalar($featureText) && filled($featureText))<li>{{ $featureText }}</li>@endif
            @endforeach</ul>
          @endif
          <a class="btn btn-outline" href="{{ route('contact') }}" data-open-lead data-lead-purpose="{{ $service->name }}">Discuss this plan</a></article>
          @endforeach
          </div>
          @else
          <p>Contact us to confirm the deliverables and final quote for {{ $service->name }}.</p>
          @endif
          <a class="text-link" href="{{ route('services.show',$service->slug) }}">View service details <span aria-hidden="true">↗</span></a>
        </div>
      </details>
    @endforeach
    </div>
    @else
    <div class="pricing-empty"><p>Tell us what you need to build. We'll clarify the scope, delivery schedule and cost before work begins.</p><a class="btn btn-primary" href="{{ route('contact') }}" data-open-lead>Request a quote</a></div>
    @endif
    @php $otherServices = $serviceList->reject(fn ($s) => $servicesWithPricing->contains('id', $s->id)); @endphp
    @if($otherServices->isNotEmpty())
    <div class="other-services"><h3>More services</h3><div>@foreach($otherServices as $service)<a href="{{ route('services.show',$service->slug) }}">{{ $service->name }} <span aria-hidden="true">↗</span></a>@endforeach</div></div>
    @endif
  </div></section>

  <section class="section shell" id="insights">
    <div class="section-heading"><div><p class="eyebrow">Insights</p><h2>Ideas you can<br>put to work.</h2></div><a class="text-link" href="{{ route('blog.index') }}">Read all articles <span aria-hidden="true">↗</span></a></div>
    <div class="insights-grid">
      @foreach([['website-launch-checklist','development','Development','A practical website launch checklist'],['map-your-workflow','automation','Automation','How to map your business workflow'],['seo-audit-priorities','marketing','SEO','What to prioritize in an SEO audit']] as $article)
      <article class="insight"><a href="{{ route('blog.show',$article[0]) }}"><img src="{{ asset('images/seo/'.$article[1].'.webp') }}" alt="" width="1200" height="800" loading="lazy" decoding="async"><div><span>{{ $article[2] }}</span><h3>{{ $article[3] }}</h3><strong>Read article <span aria-hidden="true">↗</span></strong></div></a></article>
      @endforeach
    </div>
  </section>

  <section class="section faq-section" id="questions"><div class="shell faq-layout">
    <div><p class="eyebrow">Have questions?</p><h2>Let's clear things up.</h2><p class="section-intro">Not sure where to start? Find answers to common questions, or get in touch for a conversation.</p><a class="text-link" href="{{ route('faq') }}">More FAQs <span aria-hidden="true">↗</span></a></div>
    <div class="faq-list">@foreach($faqs as $faq)<details><summary>{{ $faq[0] }}<span class="plus" aria-hidden="true"></span></summary><p>{{ $faq[1] }}</p></details>@endforeach</div>
  </div></section>

  <section class="contact-section shell" id="contact">
    <div class="contact-inner"><div><p class="eyebrow">Your next step</p><h2>Let's make<br>something work.</h2><p>Tell us what you're trying to accomplish. We'll help you decide where to begin.</p></div><div class="contact-actions"><a class="btn btn-white" href="{{ route('contact') }}" data-open-lead>Discuss your project <span aria-hidden="true">↗</span></a><a class="btn btn-ghost" href="{{ route('contact') }}">Visit contact page</a></div></div>
  </section>
</main>
<footer class="home-footer"><div class="shell">
  <div class="footer-grid">
    <div class="footer-brand"><a class="brand" href="{{ route('home') }}"><img src="{{ asset('images/patrozen-logo-light.svg') }}" alt="Patrozen" width="620" height="121" loading="lazy"></a><p>Technology, automation and digital growth for ambitious businesses.</p><a class="text-link" href="{{ route('contact') }}">Get in touch <span aria-hidden="true">↗</span></a></div>
    @foreach([
      'Services'=>['services.index'=>'All services','service-categories.index'=>'Service categories','industries.index'=>'Industries','pricing'=>'Pricing & plans','how-we-work'=>'How we work'],
      'Company'=>['about'=>'About us','portfolio'=>'Portfolio','case-studies.index'=>'Case studies','team.index'=>'Our team','testimonials'=>'Testimonials','careers'=>'Careers'],
      'Resources'=>['blog.index'=>'Blog & insights','faq'=>'FAQs','contact'=>'Contact','login'=>'Client login','register'=>'Create account','dashboard'=>'Dashboard'],
    ] as $heading=>$links)
    <div class="footer-column"><h2>{{ $heading }}</h2>@foreach($links as $routeName=>$label)<a href="{{ route($routeName) }}">{{ $label }}</a>@endforeach</div>
    @endforeach
  </div>
  <div class="footer-bottom"><span>© {{ now()->year }} Patrozen. All rights reserved.</span><div>@foreach(['privacy'=>'Privacy','terms'=>'Terms','cookies'=>'Cookies','refund'=>'Refund','delivery'=>'Delivery','payment'=>'Payment','sitemap'=>'Sitemap'] as $routeName=>$label)<a href="{{ route($routeName) }}">{{ $label }}</a>@endforeach</div></div>
</div></footer>

<div class="lead-modal-backdrop" id="leadModalBackdrop" aria-hidden="true">
  <section class="lead-modal" role="dialog" aria-modal="true" aria-labelledby="leadModalTitle">
    <button class="close-button" id="leadModalClose" type="button" aria-label="Close enquiry form">×</button>
    <h2 id="leadModalTitle">Tell us about your project.</h2><p>Leave your details and we'll get in touch to discuss the next steps.</p>
    <form class="lead-form" id="leadCaptureForm" action="{{ route('instant-contact.store') }}" method="POST" data-google-ads="{{ $googleAdsId }}" data-google-ads-label="{{ $googleAdsConversionLabel }}" data-google-analytics="{{ $googleAnalyticsId }}">
      @csrf
      <label for="leadName">Full name <span aria-hidden="true">*</span></label><input id="leadName" name="name" autocomplete="name" maxlength="100" required>
      <label for="leadPhone">Phone number <span aria-hidden="true">*</span></label><input id="leadPhone" name="phone" type="tel" inputmode="tel" autocomplete="tel" maxlength="20" placeholder="+91" required>
      <label for="leadEmail">Email address</label><input id="leadEmail" name="email" type="email" autocomplete="email" maxlength="150">
      <label for="leadPurpose">Interested in <span aria-hidden="true">*</span></label><select id="leadPurpose" name="service" required><option value="">Select a service</option>@foreach($leadOptions as $option)<option value="{{ $option }}">{{ $option }}</option>@endforeach</select>
      <div id="leadFormSuccess" class="lead-form-success" role="status" aria-live="polite"></div>
      <button class="btn btn-primary" id="leadSubmitButton" type="submit">Request a callback</button>
      <small>We use these details to respond to your enquiry. <a href="{{ route('privacy') }}">Privacy policy</a>.</small>
    </form>
  </section>
</div>
<button class="chat-fab" id="panChatFab" aria-controls="panChatPanel" aria-expanded="false" type="button"><span class="chat-icon" aria-hidden="true"></span> Chat with us</button>
<section class="chat-panel" id="panChatPanel" aria-hidden="true" role="dialog" aria-label="Patrozen AI assistant" data-endpoint="{{ route('ai.chat') }}">
  <header><div><strong>Patrozen AI</strong><small>Ask about our services</small></div><button class="close-button" id="panChatClose" type="button" aria-label="Close chat">×</button></header>
  <div id="panChatMessages" role="log" aria-live="polite"><p class="chat-message assistant">Hi! How can we help with your website, software, automation or marketing project?</p></div>
  <form id="panChatForm"><label class="sr-only" for="panChatInput">Your message</label><textarea id="panChatInput" rows="2" maxlength="4000" required placeholder="Type your message…"></textarea><button class="btn btn-primary" type="submit" id="panChatSend">Send</button></form>
  <small class="chat-disclaimer">AI may make mistakes. Please don't share sensitive information.</small>
</section>
<script defer src="{{ asset('js/homepage.js') }}?v=1"></script>
<script defer src="{{ asset('js/lead-form.js') }}?v=2"></script>
</body>
</html>
