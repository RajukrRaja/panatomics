<!DOCTYPE html>
<html class="scroll-smooth" lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<meta content="{{ csrf_token() }}" name="csrf-token"/>
<meta content="#0b1314" name="theme-color"/>
<title>Patrozen | Technology, Automation &amp; Digital Growth</title>
<meta name="description" content="Patrozen helps businesses streamline operations with business management and project management solutions, CRM, workflow automation, custom software, website and app development, Shopify development, and digital marketing services."/>
<meta name="keywords" content="business management solutions, business operations management, project management solutions, project management software, CRM solutions, customer relationship management, workflow automation, business process automation, custom software development, website development, mobile app development, Shopify development, digital marketing services, SEO services, social media marketing, content strategy, website maintenance"/>
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@type": "Organization",
  "name": "Patrozen",
  "description": "Patrozen provides business operations and project management solutions, CRM and workflow automation, custom software, website and mobile app development, Shopify development, and digital marketing services.",
  "knowsAbout": [
    "Business Operations Management",
    "Project Management",
    "Customer Relationship Management",
    "Workflow Automation",
    "Business Process Automation",
    "Custom Software Development",
    "Website Development",
    "Mobile App Development",
    "Shopify Development",
    "Search Engine Optimization",
    "Digital Marketing",
    "Social Media Marketing",
    "Content Strategy"
  ]
}
</script>
<link rel="canonical" href="{{ route('home') }}"/>
<meta property="og:url" content="{{ route('home') }}"/>
<link rel="icon" href="{{ asset('favicon.ico') }}"/>
<meta name="robots" content="index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1"/>
<meta name="referrer" content="strict-origin-when-cross-origin"/>
<meta property="og:title" content="Patrozen | Business Operations &amp; Project Management"/>
<meta property="og:description" content="Streamline business operations, manage projects and client relationships, automate workflows, build digital products, and grow online with Patrozen."/>
<meta property="og:type" content="website"/>
<meta property="og:site_name" content="Patrozen"/>
<meta name="twitter:card" content="summary_large_image"/>
<meta name="twitter:title" content="Patrozen | Business Operations &amp; Project Management"/>
<meta name="twitter:description" content="Business operations, project management, CRM, workflow automation, software development, and digital marketing solutions by Patrozen."/>
@php
    $googleAnalyticsId = trim((string) config('services.google_analytics.measurement_id'));
    $googleAdsId = trim((string) config('services.google_ads.conversion_id'));
    $googleAdsConversionLabel = trim((string) config('services.google_ads.conversion_label'));
    $googleTagId = $googleAnalyticsId !== '' ? $googleAnalyticsId : $googleAdsId;
@endphp
@if ($googleTagId !== '')
<script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode($googleTagId) }}"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    window.gtag = window.gtag || gtag;
    gtag('js', new Date());
    const googleAnalyticsId = @json($googleAnalyticsId);
    const googleAdsId = @json($googleAdsId);
    if (googleAnalyticsId) {
        gtag('config', googleAnalyticsId, { send_page_view: true });
    }
    if (googleAdsId) {
        gtag('config', googleAdsId);
    }
</script>
@endif
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&amp;family=Space+Grotesk:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<style>
:root{color-scheme:light;--bg:#f7f8fc;--surface:#fff;--surface-soft:#f1f3fa;--text:#171b2c;--muted:#68718a;--line:#e5e8f1;--primary:#6258f5;--primary-deep:#4539d5;--primary-soft:#eeedff;--mint:#b9f5df;--mint-strong:#37c99a;--blue:#7ca9ff;--peach:#ffd7be;--shadow:0 18px 60px rgba(31,39,74,.09);--max:1720px}
html[data-theme="dark"]{color-scheme:dark;--bg:#0c1020;--surface:#12182a;--surface-soft:#1a2238;--text:#f1f3ff;--muted:#a4adc4;--line:#29334b;--primary:#948dff;--primary-deep:#aaa5ff;--primary-soft:#28274c;--shadow:0 18px 60px rgba(0,0,0,.25)}
*{box-sizing:border-box}
html{scroll-behavior:smooth;scroll-padding-top:100px}
body{margin:0;background:var(--bg);color:var(--text);font-family:"Outfit",system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;font-size:15px;line-height:1.6;overflow-x:hidden;transition:background .25s,color .25s}
button,input,textarea,select{font:inherit}
button,a{-webkit-tap-highlight-color:transparent}
button{cursor:pointer}
a{color:inherit;text-decoration:none}
svg{display:block}
img{max-width:100%;display:block}
button:focus-visible,a:focus-visible,input:focus-visible,textarea:focus-visible{outline:3px solid rgba(98,88,245,.35);outline-offset:4px}
.font-display{font-family:"Space Grotesk","Outfit",sans-serif}
.container{width:calc(100% - clamp(32px,5vw,100px));max-width:var(--max);margin-inline:auto}
.section{padding:112px 0}
.section-sm{padding:76px 0}
.section-label{display:inline-flex;align-items:center;gap:9px;color:var(--primary);font-size:11px;font-weight:800;letter-spacing:1.6px;text-transform:uppercase}
.section-label:before{content:"";width:22px;height:2px;border-radius:2px;background:currentColor}
.section-title{max-width:760px;margin:17px 0 0;font-family:"Space Grotesk","Outfit",sans-serif;font-size:clamp(32px,4.2vw,54px);font-weight:800;line-height:1.12;letter-spacing:-2px}
.section-copy{max-width:610px;margin:18px 0 0;color:var(--muted);font-size:16px;line-height:1.8}
.text-gradient{background:linear-gradient(105deg,var(--primary),#8c7cff 48%,#32bb9b);-webkit-background-clip:text;background-clip:text;color:transparent}
.site-header{position:fixed;z-index:100;top:0;left:0;right:0;height:82px;display:flex;align-items:center;border-bottom:1px solid transparent;transition:height .25s,background .25s,border-color .25s,box-shadow .25s}
.site-header.scrolled{height:72px;background:color-mix(in srgb,var(--surface) 88%,transparent);backdrop-filter:blur(18px);border-color:var(--line);box-shadow:0 7px 30px rgba(24,32,60,.04)}
.header-inner{display:flex;align-items:center;justify-content:space-between;gap:26px}
.brand{display:inline-flex;align-items:center;gap:11px;flex-shrink:0}
.brand-symbol{position:relative;display:grid;place-items:center;width:42px;height:42px;border-radius:14px;background:linear-gradient(145deg,#847cff,#4b40d7);color:#fff;font-family:"Space Grotesk","Outfit",sans-serif;font-size:21px;font-weight:800;box-shadow:0 9px 22px rgba(98,88,245,.25)}
.brand-symbol:after{content:"";position:absolute;right:8px;top:8px;width:5px;height:5px;border-radius:50%;background:var(--mint)}
.brand-word{font-family:"Space Grotesk","Outfit",sans-serif;font-size:19px;font-weight:800;letter-spacing:-.8px}
.brand-caption{margin-top:-3px;color:var(--muted);font-size:9px;font-weight:700;letter-spacing:1.7px;text-transform:uppercase}
.desktop-nav{display:flex;align-items:center;gap:30px;margin-left:auto}
.desktop-nav a{position:relative;padding:8px 0;color:var(--muted);font-size:12px;font-weight:700;transition:color .2s}
.desktop-nav a:after{content:"";position:absolute;left:0;right:100%;bottom:0;height:2px;border-radius:2px;background:var(--primary);transition:right .25s}
.desktop-nav a:hover{color:var(--text)}
.desktop-nav a:hover:after{right:0}
.header-actions{display:flex;align-items:center;gap:10px}
.button{position:relative;display:inline-flex;align-items:center;justify-content:center;gap:9px;min-height:47px;padding:0 19px;border:1px solid var(--line);border-radius:12px;background:var(--surface);color:var(--text);font-size:12px;font-weight:800;white-space:nowrap;transition:transform .22s,box-shadow .22s,background .22s,border-color .22s}
.button:hover{transform:translateY(-2px);box-shadow:0 10px 25px rgba(31,39,74,.1)}
.button-primary{border-color:transparent;background:linear-gradient(125deg,var(--primary),var(--primary-deep));color:#fff;box-shadow:0 9px 23px rgba(98,88,245,.24)}
.button-primary:hover{box-shadow:0 13px 29px rgba(98,88,245,.33)}
.button-dark{border-color:#191d30;background:#191d30;color:white}
.button-plain{border-color:transparent;background:transparent}
.button-sm{min-height:40px;padding:0 15px;font-size:11px}
.theme-toggle,.menu-toggle{display:grid;place-items:center;width:42px;height:42px;border:1px solid var(--line);border-radius:12px;background:var(--surface);color:var(--text);transition:all .2s}
.theme-toggle:hover,.menu-toggle:hover{border-color:var(--primary);color:var(--primary)}
.menu-toggle{display:none}
.mobile-menu{position:fixed;z-index:99;top:72px;left:0;right:0;display:none;padding:16px 24px 22px;border-bottom:1px solid var(--line);background:var(--surface);box-shadow:var(--shadow)}
.mobile-menu.open{display:block;animation:menu-in .25s ease both}
.mobile-menu a{display:block;padding:13px 4px;border-bottom:1px solid var(--line);font-size:13px;font-weight:700}
.mobile-menu-actions{display:flex;gap:10px;padding-top:15px}
.mobile-menu-actions .button{flex:1}
.hero{position:relative;min-height:790px;padding:156px 0 75px;overflow:hidden;isolation:isolate}
.hero:before{content:"";position:absolute;z-index:-2;width:760px;height:760px;right:-170px;top:-220px;border-radius:50%;background:radial-gradient(circle,rgba(135,124,255,.17),rgba(135,124,255,0) 68%);pointer-events:none}
.hero:after{content:"";position:absolute;z-index:-2;width:580px;height:580px;left:-300px;bottom:-270px;border-radius:50%;background:radial-gradient(circle,rgba(55,201,154,.12),rgba(55,201,154,0) 70%);pointer-events:none}
.hero-grid{display:grid;grid-template-columns:minmax(0,.96fr) minmax(0,1.04fr);align-items:center;gap:45px}
.hero-copy{position:relative;z-index:2;padding:16px 0 34px}
.announcement{display:inline-flex;align-items:center;gap:9px;padding:7px 11px 7px 7px;border:1px solid var(--line);border-radius:999px;background:var(--surface);box-shadow:0 5px 18px rgba(30,41,70,.04);font-size:10px;font-weight:700;color:var(--muted)}
.announcement-pill{padding:4px 8px;border-radius:999px;background:var(--primary-soft);color:var(--primary);font-size:9px;font-weight:800}
.announcement-arrow{width:17px;height:17px;display:grid;place-items:center;border-radius:50%;background:var(--surface-soft);color:var(--primary)}
.hero-title{max-width:660px;margin:24px 0 0;font-family:"Space Grotesk","Outfit",sans-serif;font-size:clamp(43px,5.3vw,70px);font-weight:800;line-height:1.04;letter-spacing:-3.8px}
.hero-title .line-two{display:block;margin-top:5px}
.hero-description{max-width:510px;margin:24px 0 0;color:var(--muted);font-size:16px;line-height:1.85}
.hero-actions{display:flex;flex-wrap:wrap;gap:11px;margin-top:30px}
.hero-proof{display:flex;align-items:center;gap:13px;margin-top:30px}
.avatar-stack{display:flex;align-items:center;padding-left:2px}
.proof-avatar{width:31px;height:31px;display:grid;place-items:center;margin-left:-5px;border:2px solid var(--bg);border-radius:50%;background:linear-gradient(145deg,#f5bf9f,#d77c67);color:#fff;font-size:9px;font-weight:800}
.proof-avatar:nth-child(2){background:linear-gradient(145deg,#b8d6ff,#547ec6)}
.proof-avatar:nth-child(3){background:linear-gradient(145deg,#c9f0d9,#479d7b)}
.proof-avatar:nth-child(4){background:linear-gradient(145deg,#f4d3a0,#bd7b34)}
.proof-stars{color:#f3b84f;font-size:12px;letter-spacing:1px}
.proof-copy{color:var(--muted);font-size:10px}
.proof-copy strong{color:var(--text)}
.hero-visual{position:relative;min-width:0;perspective:1200px}
.visual-orbit{position:absolute;inset:3% -2% -3% 0;z-index:-1;border:1px solid rgba(117,109,255,.13);border-radius:48%;transform:rotate(-14deg)}
.visual-orbit:before,.visual-orbit:after{content:"";position:absolute;inset:9%;border:1px dashed rgba(117,109,255,.16);border-radius:48%}
.visual-orbit:after{inset:19%;border-style:solid;opacity:.65}
.dashboard-window{position:relative;overflow:hidden;border:1px solid rgba(117,126,163,.25);border-radius:22px;background:var(--surface);box-shadow:0 38px 100px rgba(41,44,94,.17),0 6px 20px rgba(41,44,94,.07);transform:rotateY(-5deg) rotateX(2deg);transform-style:preserve-3d;animation:hero-float 7s ease-in-out infinite}
.window-top{height:48px;display:flex;align-items:center;gap:6px;padding:0 15px;border-bottom:1px solid var(--line);background:var(--surface)}
.window-dot{width:7px;height:7px;border-radius:50%;background:#ff827b}
.window-dot:nth-child(2){background:#f2c76b}
.window-dot:nth-child(3){background:#53c99a}
.window-address{width:44%;height:22px;margin-left:13px;border:1px solid var(--line);border-radius:7px;background:var(--surface-soft)}
.window-avatar{width:23px;height:23px;display:grid;place-items:center;margin-left:auto;border-radius:7px;background:var(--primary-soft);color:var(--primary);font-size:8px;font-weight:800}
.window-content{padding:19px}
.window-welcome{display:flex;align-items:center;justify-content:space-between;gap:12px}
.window-kicker{font-size:8px;color:var(--muted);font-weight:700}
.window-heading{margin-top:4px;font-family:"Space Grotesk","Outfit",sans-serif;font-size:17px;font-weight:800;letter-spacing:-.5px}
.window-new{display:flex;align-items:center;gap:5px;padding:8px 10px;border-radius:8px;background:var(--primary);color:#fff;font-size:8px;font-weight:800}
.window-stat-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:9px;margin-top:17px}
.window-stat{padding:12px 11px;border:1px solid var(--line);border-radius:11px;background:var(--surface)}
.window-stat-label{font-size:7px;color:var(--muted);font-weight:700}
.window-stat-value{margin-top:6px;font-family:"Space Grotesk","Outfit",sans-serif;font-size:18px;font-weight:800;letter-spacing:-.7px}
.window-stat-foot{display:flex;align-items:center;gap:4px;margin-top:5px;color:#21a87c;font-size:7px;font-weight:800}
.window-main-grid{display:grid;grid-template-columns:1.35fr .9fr;gap:10px;margin-top:11px}
.window-panel{min-width:0;padding:13px;border:1px solid var(--line);border-radius:12px;background:var(--surface)}
.window-panel-head{display:flex;align-items:center;justify-content:space-between;gap:8px;font-size:9px;font-weight:800}
.window-panel-sub{margin-top:3px;color:var(--muted);font-size:7px}
.window-chart{width:100%;height:106px;margin-top:10px;overflow:visible}
.chart-grid-line{stroke:var(--line);stroke-width:1;stroke-dasharray:3 4}
.chart-fill{fill:url(#chartGradient)}
.chart-line{fill:none;stroke:#6a5df7;stroke-width:2.8;stroke-linecap:round;stroke-linejoin:round}
.window-activity{display:flex;align-items:center;gap:8px;padding:10px 0;border-bottom:1px solid var(--line)}
.window-activity:last-child{border-bottom:0;padding-bottom:0}
.activity-dot{width:24px;height:24px;display:grid;place-items:center;flex-shrink:0;border-radius:8px;background:var(--primary-soft);color:var(--primary);font-size:8px;font-weight:800}
.activity-line{height:5px;width:70%;border-radius:5px;background:var(--surface-soft)}
.activity-line.short{width:45%;margin-top:5px}
.activity-lines{flex:1}
.window-table{margin-top:11px;padding:13px;border:1px solid var(--line);border-radius:12px;background:var(--surface)}
.window-table-head{display:flex;align-items:center;justify-content:space-between;font-size:9px;font-weight:800}
.window-row{display:grid;grid-template-columns:1.3fr .8fr .55fr;align-items:center;gap:8px;padding:10px 0;border-bottom:1px solid var(--line)}
.window-row:last-child{border-bottom:0}
.window-project{display:flex;align-items:center;gap:6px;min-width:0}
.window-project-icon{width:20px;height:20px;display:grid;place-items:center;border-radius:6px;background:var(--primary-soft);color:var(--primary);font-size:7px;font-weight:800}
.window-skeleton{height:5px;width:65%;border-radius:8px;background:var(--surface-soft)}
.window-status{height:15px;width:42px;border-radius:5px;background:var(--mint);opacity:.85}
.window-budget{height:5px;width:80%;border-radius:8px;background:var(--surface-soft)}
.floating-card{position:absolute;z-index:4;display:flex;align-items:center;gap:11px;padding:13px 15px;border:1px solid rgba(117,126,163,.19);border-radius:15px;background:var(--surface);box-shadow:0 16px 42px rgba(32,39,82,.13);animation:float-soft 5s ease-in-out infinite}
.floating-card.payment{right:-30px;top:15%;animation-delay:-1.8s}
.floating-card.growth{left:-35px;bottom:14%;animation-delay:-.7s}
.float-icon{width:36px;height:36px;display:grid;place-items:center;border-radius:11px;background:var(--mint);color:#126f55}
.float-icon.purple{background:var(--primary-soft);color:var(--primary)}
.float-label{color:var(--muted);font-size:8px;font-weight:700}
.float-value{margin-top:2px;font-family:"Space Grotesk","Outfit",sans-serif;font-size:14px;font-weight:800}
.float-positive{margin-top:1px;color:#20a57a;font-size:8px;font-weight:800}
.hero-footnote{display:flex;align-items:center;gap:8px;margin-top:18px;color:var(--muted);font-size:9px}
.hero-footnote svg{color:#2caf85}
.trusted{padding:28px 0 38px;border-top:1px solid var(--line);border-bottom:1px solid var(--line);background:var(--surface)}
.trusted-inner{display:grid;grid-template-columns:1.1fr 2.5fr;align-items:center;gap:30px}
.trusted-copy{max-width:190px;color:var(--muted);font-size:10px;line-height:1.8}
.trusted-logos{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));align-items:center;gap:25px}
.trusted-logo{display:flex;align-items:center;justify-content:center;gap:7px;color:var(--muted);opacity:.72;font-family:"Space Grotesk","Outfit",sans-serif;font-size:13px;font-weight:800;letter-spacing:-.4px;white-space:nowrap}
.trusted-logo svg{width:19px;height:19px;flex-shrink:0}
.features-head{display:flex;align-items:flex-end;justify-content:space-between;gap:35px;margin-bottom:48px}
.features-head .section-copy{max-width:380px;margin-bottom:5px}
.feature-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:17px}
.feature-card{position:relative;min-height:280px;padding:28px;overflow:hidden;border:1px solid var(--line);border-radius:20px;background:var(--surface);transition:transform .28s,border-color .28s,box-shadow .28s}
.feature-card:hover{transform:translateY(-7px);border-color:color-mix(in srgb,var(--primary) 35%,var(--line));box-shadow:var(--shadow)}
.feature-card:after{content:"";position:absolute;width:180px;height:180px;right:-100px;bottom:-110px;border-radius:50%;background:var(--primary-soft);opacity:.7;transition:transform .35s}
.feature-card:hover:after{transform:scale(1.35)}
.feature-icon{width:48px;height:48px;display:grid;place-items:center;border-radius:15px;background:var(--primary-soft);color:var(--primary)}
.feature-icon.mint{background:#e1faf0;color:#13956e}
.feature-icon.blue{background:#eaf1ff;color:#3d72df}
.feature-icon.peach{background:#fff0e5;color:#cb7845}
.feature-icon.gold{background:#fff4d9;color:#bc861d}
.feature-icon.pink{background:#ffebf2;color:#d95e8d}
.feature-title{margin:22px 0 0;font-family:"Space Grotesk","Outfit",sans-serif;font-size:18px;font-weight:800;letter-spacing:-.5px}
.feature-copy{max-width:320px;margin:10px 0 0;color:var(--muted);font-size:12px;line-height:1.9}
.feature-link{position:relative;z-index:1;display:inline-flex;align-items:center;gap:7px;margin-top:18px;color:var(--primary);font-size:10px;font-weight:800}
.feature-link svg{transition:transform .2s}
.feature-link:hover svg{transform:translateX(4px)}
.workflow{position:relative;overflow:hidden;background:#171b31;color:#fff}
.workflow:before{content:"";position:absolute;right:-170px;top:-300px;width:650px;height:650px;border-radius:50%;background:radial-gradient(circle,rgba(117,104,255,.25),transparent 70%)}
.workflow .section-label{color:#b9b3ff}
.workflow .section-copy{color:#aeb6d0}
.workflow-grid{display:grid;grid-template-columns:.88fr 1.12fr;align-items:center;gap:75px}
.workflow-steps{display:flex;flex-direction:column;margin-top:36px}
.workflow-step{position:relative;display:grid;grid-template-columns:42px 1fr;gap:15px;padding:0 0 28px}
.workflow-step:not(:last-child):before{content:"";position:absolute;left:20px;top:43px;bottom:0;width:1px;background:rgba(255,255,255,.14)}
.step-number{position:relative;z-index:1;width:42px;height:42px;display:grid;place-items:center;border:1px solid rgba(255,255,255,.17);border-radius:13px;background:#222743;color:#c7c3ff;font-family:"Space Grotesk","Outfit",sans-serif;font-size:12px;font-weight:800}
.workflow-step.active .step-number{border-color:#8177ff;background:#6258f5;color:#fff;box-shadow:0 8px 22px rgba(98,88,245,.25)}
.step-title{margin:2px 0 0;font-family:"Space Grotesk","Outfit",sans-serif;font-size:15px;font-weight:800}
.step-copy{margin:7px 0 0;color:#aab2cc;font-size:11px;line-height:1.8}
.workflow-visual{position:relative;padding:25px;border:1px solid rgba(255,255,255,.12);border-radius:24px;background:rgba(255,255,255,.045);backdrop-filter:blur(12px)}
.workflow-visual-head{display:flex;align-items:center;justify-content:space-between;gap:15px}
.workflow-visual-title{font-family:"Space Grotesk","Outfit",sans-serif;font-size:13px;font-weight:800}
.live-label{display:inline-flex;align-items:center;gap:6px;padding:5px 8px;border-radius:7px;background:rgba(55,201,154,.13);color:#75e8c0;font-size:8px;font-weight:800}
.live-label:before{content:"";width:5px;height:5px;border-radius:50%;background:#58dfb1;box-shadow:0 0 0 4px rgba(88,223,177,.1)}
.workflow-metric-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:11px;margin-top:19px}
.workflow-metric{padding:15px;border:1px solid rgba(255,255,255,.1);border-radius:13px;background:rgba(255,255,255,.045)}
.workflow-metric-label{color:#a9b1cb;font-size:9px}
.workflow-metric-value{margin-top:5px;font-family:"Space Grotesk","Outfit",sans-serif;font-size:23px;font-weight:800;letter-spacing:-.8px}
.workflow-metric-change{margin-top:5px;color:#72e0bb;font-size:8px;font-weight:800}
.workflow-chart{margin-top:14px;padding:16px;border:1px solid rgba(255,255,255,.1);border-radius:13px;background:rgba(255,255,255,.035)}
.workflow-bars{height:100px;display:flex;align-items:flex-end;gap:9px;margin-top:18px}
.workflow-bar{flex:1;min-width:4px;border-radius:5px 5px 2px 2px;background:linear-gradient(180deg,#8d83ff,#5d54eb);opacity:.9;transform-origin:bottom;animation:bar-grow 1.1s cubic-bezier(.2,.8,.2,1) both}
.workflow-bar:nth-child(2n){background:linear-gradient(180deg,#a5f0d8,#4bbd9b)}
.workflow-bottom{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-top:15px;color:#a9b1cb;font-size:9px}
.workflow-bottom strong{color:#fff}
.outcomes{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:0;margin-top:60px;padding-top:34px;border-top:1px solid rgba(255,255,255,.14)}
.outcome{padding:0 25px;border-right:1px solid rgba(255,255,255,.13)}
.outcome:first-child{padding-left:0}
.outcome:last-child{border-right:0}
.outcome-value{font-family:"Space Grotesk","Outfit",sans-serif;font-size:34px;font-weight:800;letter-spacing:-1.5px}
.outcome-label{margin-top:6px;color:#aeb6d0;font-size:10px}
.solutions-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px;margin-top:45px}
.solution-card{position:relative;display:flex;flex-direction:column;min-height:335px;padding:32px;border:1px solid var(--line);border-radius:22px;overflow:hidden;background:var(--surface)}
.solution-card.primary-solution{background:linear-gradient(140deg,#eeedff,#f8f8ff 70%);color:#1d2040;border-color:#dedbff}
html[data-theme="dark"] .solution-card.primary-solution{background:linear-gradient(140deg,#252449,#171b30);color:var(--text);border-color:#39365f}
.solution-tag{display:inline-flex;align-self:flex-start;padding:6px 9px;border-radius:7px;background:var(--primary-soft);color:var(--primary);font-size:9px;font-weight:800}
.solution-title{max-width:400px;margin:20px 0 0;font-family:"Space Grotesk","Outfit",sans-serif;font-size:27px;font-weight:800;line-height:1.2;letter-spacing:-1px}
.solution-copy{max-width:430px;margin:12px 0 0;color:var(--muted);font-size:12px;line-height:1.85}
.solution-list{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:11px;margin-top:20px}
.solution-list span{display:flex;align-items:center;gap:7px;font-size:10px;font-weight:700}
.solution-list svg{flex-shrink:0;color:#20a77d}
.solution-bottom{display:flex;align-items:flex-end;justify-content:space-between;gap:15px;margin-top:auto;padding-top:25px}
.solution-graphic{position:absolute;right:24px;bottom:24px;width:108px;height:108px;opacity:.75}
.solution-graphic .orbit{position:absolute;inset:0;border:1px solid rgba(98,88,245,.24);border-radius:50%;animation:orbit 14s linear infinite}
.solution-graphic .orbit:nth-child(2){inset:14px;transform:rotate(40deg);border-style:dashed}
.solution-graphic .orbit:nth-child(3){inset:29px;background:linear-gradient(140deg,#9189ff,#5e55e8);border:0;box-shadow:0 8px 24px rgba(98,88,245,.25)}
.solution-graphic .orbit:nth-child(3):after{content:"P";position:absolute;inset:0;display:grid;place-items:center;color:white;font-family:"Space Grotesk","Outfit",sans-serif;font-size:28px;font-weight:800}
.testimonial-head{display:flex;align-items:flex-end;justify-content:space-between;gap:20px;margin-bottom:42px}
.testimonial-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:17px}
.quote-card{padding:27px;border:1px solid var(--line);border-radius:19px;background:var(--surface);transition:transform .25s,box-shadow .25s}
.quote-card:hover{transform:translateY(-5px);box-shadow:var(--shadow)}
.quote-stars{color:#eeb54b;font-size:13px;letter-spacing:2px}
.quote-text{margin:19px 0 25px;font-size:13px;line-height:1.9}
.quote-person{display:flex;align-items:center;gap:11px;padding-top:17px;border-top:1px solid var(--line)}
.quote-avatar{width:39px;height:39px;display:grid;place-items:center;border-radius:12px;background:linear-gradient(145deg,#f2c7b5,#c67e68);color:#fff;font-size:11px;font-weight:800}
.quote-avatar.blue{background:linear-gradient(145deg,#b7d1ff,#5a7dc5)}
.quote-avatar.green{background:linear-gradient(145deg,#bcebd8,#4b9b7c)}
.quote-name{font-size:11px;font-weight:800}
.quote-role{margin-top:3px;color:var(--muted);font-size:9px}
.pricing-wrap{padding:80px 0;background:var(--surface-soft)}
.pricing-head{text-align:center}
.pricing-head .section-title,.pricing-head .section-copy{margin-inline:auto}
.pricing-toggle{display:inline-flex;align-items:center;gap:5px;margin-top:25px;padding:5px;border:1px solid var(--line);border-radius:12px;background:var(--surface)}
.pricing-toggle button{min-height:34px;padding:0 13px;border:0;border-radius:8px;background:transparent;color:var(--muted);font-size:10px;font-weight:800}
.pricing-toggle button.active{background:var(--primary-soft);color:var(--primary)}
.pricing-toggle span{color:#1a9e73;font-size:9px;font-weight:800}
.pricing-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:17px;margin-top:42px}
.price-card{position:relative;display:flex;flex-direction:column;padding:29px;border:1px solid var(--line);border-radius:20px;background:var(--surface);transition:transform .25s,box-shadow .25s}
.price-card:hover{transform:translateY(-5px);box-shadow:var(--shadow)}
.price-card.featured{border:1.5px solid var(--primary);box-shadow:0 15px 45px rgba(98,88,245,.12)}
.popular-badge{position:absolute;right:18px;top:18px;padding:6px 9px;border-radius:7px;background:var(--primary-soft);color:var(--primary);font-size:8px;font-weight:800;text-transform:uppercase;letter-spacing:.6px}
.plan-name{font-family:"Space Grotesk","Outfit",sans-serif;font-size:17px;font-weight:800}
.plan-copy{min-height:42px;margin-top:8px;color:var(--muted);font-size:10px;line-height:1.8}
.plan-price{display:flex;align-items:baseline;gap:5px;margin-top:22px}
.plan-currency{font-size:16px;font-weight:800}
.plan-amount{font-family:"Space Grotesk","Outfit",sans-serif;font-size:39px;font-weight:800;letter-spacing:-1.8px}
.plan-period{color:var(--muted);font-size:10px}
.plan-button{width:100%;margin-top:19px}
.plan-divider{height:1px;margin:23px 0 17px;background:var(--line)}
.plan-includes{color:var(--muted);font-size:9px;font-weight:800;text-transform:uppercase;letter-spacing:.8px}
.plan-features{display:flex;flex-direction:column;gap:12px;margin:17px 0 0;padding:0;list-style:none}
.plan-features li{display:flex;align-items:flex-start;gap:9px;font-size:10px}
.plan-features svg{width:14px;height:14px;margin-top:1px;flex-shrink:0;color:#1aa47a}
.pricing-note{margin-top:24px;text-align:center;color:var(--muted);font-size:10px}
.faq-layout{display:grid;grid-template-columns:.75fr 1.25fr;gap:85px}
.faq-list{border-top:1px solid var(--line)}
.faq-item{border-bottom:1px solid var(--line)}
.faq-question{width:100%;display:flex;align-items:center;justify-content:space-between;gap:15px;padding:20px 0;border:0;background:transparent;color:var(--text);text-align:left;font-family:"Space Grotesk","Outfit",sans-serif;font-size:13px;font-weight:800}
.faq-plus{width:27px;height:27px;display:grid;place-items:center;flex-shrink:0;border:1px solid var(--line);border-radius:8px;color:var(--muted);transition:transform .25s,background .25s,color .25s}
.faq-item.open .faq-plus{transform:rotate(45deg);background:var(--primary-soft);color:var(--primary);border-color:transparent}
.faq-answer{max-height:0;overflow:hidden;color:var(--muted);font-size:11px;line-height:1.9;transition:max-height .3s ease,padding .3s}
.faq-item.open .faq-answer{max-height:240px;padding:0 35px 20px 0}
.faq-contact{margin-top:28px;padding:19px;border:1px solid var(--line);border-radius:14px;background:var(--surface)}
.faq-contact-title{font-size:11px;font-weight:800}
.faq-contact-copy{margin-top:5px;color:var(--muted);font-size:10px}
.cta-section{padding:30px 0 100px}
.cta-card{position:relative;display:grid;grid-template-columns:1fr auto;align-items:center;gap:30px;padding:55px 58px;overflow:hidden;border-radius:26px;background:linear-gradient(115deg,#655af5,#4537cf);color:white;box-shadow:0 24px 65px rgba(76,64,208,.23)}
.cta-card:before{content:"";position:absolute;right:20%;top:-270px;width:510px;height:510px;border:1px solid rgba(255,255,255,.15);border-radius:50%;box-shadow:0 0 0 35px rgba(255,255,255,.035),0 0 0 70px rgba(255,255,255,.025)}
.cta-card:after{content:"";position:absolute;right:-80px;bottom:-240px;width:440px;height:440px;border:1px solid rgba(255,255,255,.15);border-radius:50%;box-shadow:0 0 0 28px rgba(255,255,255,.03)}
.cta-copy,.cta-actions{position:relative;z-index:1}
.cta-title{max-width:620px;margin:0;font-family:"Space Grotesk","Outfit",sans-serif;font-size:clamp(30px,4vw,45px);font-weight:800;line-height:1.13;letter-spacing:-1.7px}
.cta-description{max-width:570px;margin:14px 0 0;color:#d6d3ff;font-size:12px;line-height:1.9}
.cta-actions{display:flex;flex-direction:column;gap:10px;min-width:170px}
.cta-actions .button{background:#fff;color:#4f43d7;border-color:#fff}
.cta-actions .button.secondary{background:rgba(255,255,255,.12);color:#fff;border-color:rgba(255,255,255,.28)}
.cta-footnote{margin-top:12px;color:#d6d3ff;font-size:8px;text-align:center}
.site-footer{padding:52px 0 25px;border-top:1px solid var(--line);background:var(--surface)}
.footer-grid{display:grid;grid-template-columns:1.5fr repeat(3,minmax(0,1fr));gap:55px}
.footer-brand-copy{max-width:270px;margin:17px 0 0;color:var(--muted);font-size:11px;line-height:1.9}
.footer-socials{display:flex;gap:8px;margin-top:20px}
.social-link{width:34px;height:34px;display:grid;place-items:center;border:1px solid var(--line);border-radius:10px;color:var(--muted);transition:all .2s}
.social-link:hover{border-color:var(--primary);color:var(--primary);transform:translateY(-2px)}
.footer-column-title{margin:5px 0 17px;font-size:10px;font-weight:800;letter-spacing:.6px}
.footer-links{display:flex;flex-direction:column;gap:12px}
.footer-links a{color:var(--muted);font-size:10px;transition:color .2s}
.footer-links a:hover{color:var(--primary)}
.footer-bottom{display:flex;align-items:center;justify-content:space-between;gap:20px;margin-top:48px;padding-top:21px;border-top:1px solid var(--line);color:var(--muted);font-size:9px}
.footer-bottom-links{display:flex;gap:18px}
.footer-bottom-links a:hover{color:var(--primary)}
.back-to-top{position:fixed;z-index:70;right:23px;bottom:23px;width:43px;height:43px;display:grid;place-items:center;border:1px solid var(--line);border-radius:13px;background:var(--surface);color:var(--text);box-shadow:var(--shadow);opacity:0;visibility:hidden;transform:translateY(10px);transition:all .25s}
.back-to-top.show{opacity:1;visibility:visible;transform:translateY(0)}
.toast-region{position:fixed;right:20px;bottom:78px;z-index:200;display:flex;flex-direction:column;gap:8px;max-width:min(360px,calc(100vw - 40px))}
.toast{display:flex;align-items:flex-start;gap:10px;padding:13px 15px;border:1px solid var(--line);border-radius:13px;background:var(--surface);box-shadow:0 18px 55px rgba(15,23,42,.18);animation:toast-in .3s ease both}
.toast-icon{width:26px;height:26px;display:grid;place-items:center;flex-shrink:0;border-radius:8px;background:var(--primary-soft);color:var(--primary)}
.toast-title{font-size:11px;font-weight:800}
.toast-copy{margin-top:3px;color:var(--muted);font-size:10px}
.modal-backdrop{position:fixed;inset:0;z-index:180;display:grid;place-items:center;padding:18px;background:rgba(9,13,28,.56);backdrop-filter:blur(6px);opacity:0;visibility:hidden;transition:opacity .2s,visibility .2s}
.modal-backdrop.open{opacity:1;visibility:visible}
.modal{width:min(520px,100%);padding:27px;border:1px solid var(--line);border-radius:20px;background:var(--surface);box-shadow:0 30px 100px rgba(0,0,0,.24);transform:translateY(12px) scale(.98);transition:transform .25s}
.modal-backdrop.open .modal{transform:translateY(0) scale(1)}
.modal-top{display:flex;align-items:flex-start;justify-content:space-between;gap:15px}
.modal-title{margin:0;font-family:"Space Grotesk","Outfit",sans-serif;font-size:20px;font-weight:800;letter-spacing:-.7px}
.modal-copy{margin:7px 0 0;color:var(--muted);font-size:11px;line-height:1.8}
.modal-close{width:34px;height:34px;display:grid;place-items:center;border:1px solid var(--line);border-radius:10px;background:var(--surface);color:var(--muted)}
.modal-form{display:flex;flex-direction:column;gap:13px;margin-top:23px}
.form-label{font-size:10px;font-weight:800}
.form-control{width:100%;min-height:43px;margin-top:7px;padding:10px 12px;border:1px solid var(--line);border-radius:10px;background:var(--surface-soft);color:var(--text);font-size:11px}
.form-control:focus{border-color:var(--primary);outline:0;box-shadow:0 0 0 3px color-mix(in srgb,var(--primary) 15%,transparent)}
textarea.form-control{min-height:95px;resize:vertical}
.modal-form .button{width:100%}
.modal-privacy{color:var(--muted);font-size:9px;line-height:1.7;text-align:center}
.reveal{opacity:0;transform:translateY(22px);transition:opacity .7s cubic-bezier(.2,.8,.2,1),transform .7s cubic-bezier(.2,.8,.2,1)}
.reveal.visible{opacity:1;transform:translateY(0)}
.reveal-left{opacity:0;transform:translateX(-24px);transition:opacity .7s ease,transform .7s ease}
.reveal-left.visible{opacity:1;transform:translateX(0)}
.reveal-right{opacity:0;transform:translateX(24px);transition:opacity .7s ease,transform .7s ease}
.reveal-right.visible{opacity:1;transform:translateX(0)}
.delay-1{transition-delay:.08s}
.delay-2{transition-delay:.16s}
.delay-3{transition-delay:.24s}
.delay-4{transition-delay:.32s}
@keyframes hero-float{0%,100%{transform:rotateY(-5deg) rotateX(2deg) translateY(0)}50%{transform:rotateY(-3deg) rotateX(1deg) translateY(-9px)}}
@keyframes float-soft{0%,100%{transform:translateY(0)}50%{transform:translateY(-9px)}}
@keyframes orbit{to{transform:rotate(360deg)}}
@keyframes bar-grow{from{transform:scaleY(.15);opacity:.2}to{transform:scaleY(1);opacity:.9}}
@keyframes toast-in{from{opacity:0;transform:translateX(15px)}to{opacity:1;transform:translateX(0)}}
@keyframes menu-in{from{opacity:0;transform:translateY(-8px)}to{opacity:1;transform:translateY(0)}}
@media(min-width:1450px){.hero{min-height:840px;padding-top:175px}.hero-grid{gap:65px}.section{padding:130px 0}.feature-card{min-height:300px}}
@media(max-width:1100px){.desktop-nav{gap:19px}.header-actions .login-link{display:none}.hero-grid{gap:28px}.hero-title{font-size:clamp(42px,5.5vw,62px)}.floating-card.payment{right:-8px}.floating-card.growth{left:-12px}.workflow-grid{gap:42px}.faq-layout{gap:45px}.footer-grid{gap:30px}}
@media(max-width:900px){.section{padding:88px 0}.desktop-nav{display:none}.menu-toggle{display:grid}.header-inner{gap:14px}.header-actions{margin-left:auto}.hero{padding-top:130px;min-height:auto}.hero-grid{grid-template-columns:1fr;gap:45px}.hero-copy{max-width:700px;padding-bottom:0}.hero-title{max-width:760px;font-size:clamp(48px,8vw,76px)}.hero-description{max-width:620px}.hero-visual{width:min(690px,100%);margin:0 auto}.trusted-inner{grid-template-columns:1fr;gap:20px}.trusted-copy{max-width:500px}.trusted-logos{grid-template-columns:repeat(5,minmax(0,1fr))}.features-head{display:block}.features-head .section-copy{max-width:570px}.feature-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.workflow-grid{grid-template-columns:1fr;gap:40px}.workflow-copy{max-width:650px}.workflow-visual{width:min(650px,100%);margin:0 auto}.outcomes{margin-top:43px}.solutions-grid{gap:14px}.solution-card{padding:25px}.testimonial-grid{grid-template-columns:1fr 1fr}.testimonial-grid .quote-card:last-child{grid-column:1/-1}.faq-layout{grid-template-columns:1fr;gap:35px}.faq-intro{max-width:600px}.cta-card{padding:42px;grid-template-columns:1fr auto}.footer-grid{grid-template-columns:1.4fr 1fr 1fr;gap:28px}.footer-brand{grid-column:1/-1}}
@media(max-width:620px){.container{width:calc(100% - 36px)}.site-header{height:70px}.site-header.scrolled{height:66px}.brand-symbol{width:38px;height:38px;border-radius:12px}.brand-word{font-size:17px}.brand-caption{font-size:8px}.header-actions{gap:7px}.header-actions .button-primary{min-height:39px;padding:0 12px;font-size:10px}.theme-toggle,.menu-toggle{width:38px;height:38px}.mobile-menu{top:66px;padding-inline:18px}.hero{padding:112px 0 55px}.hero-grid{gap:34px}.announcement{font-size:9px}.hero-title{margin-top:20px;font-size:clamp(40px,11.5vw,60px);letter-spacing:-2.8px}.hero-description{margin-top:19px;font-size:14px;line-height:1.8}.hero-actions{margin-top:24px}.hero-actions .button{flex:1;padding:0 12px;min-height:45px;font-size:10px}.hero-proof{margin-top:24px}.dashboard-window{border-radius:15px;transform:none;animation:none}.window-content{padding:12px}.window-top{height:38px}.window-heading{font-size:13px}.window-new{padding:7px;font-size:7px}.window-stat-grid{gap:5px;margin-top:11px}.window-stat{padding:8px 7px;border-radius:8px}.window-stat-value{font-size:13px}.window-stat-label{font-size:6px}.window-stat-foot{font-size:6px}.window-main-grid{gap:6px;margin-top:7px}.window-panel{padding:8px;border-radius:9px}.window-panel-head{font-size:8px}.window-chart{height:75px}.window-activity{gap:5px;padding:7px 0}.activity-dot{width:18px;height:18px}.window-table{padding:8px;margin-top:7px}.window-row{padding:7px 0}.window-project-icon{width:16px;height:16px}.floating-card{padding:9px 10px;gap:7px;border-radius:11px}.floating-card.payment{right:-5px;top:8%}.floating-card.growth{left:-5px;bottom:8%}.float-icon{width:28px;height:28px;border-radius:8px}.float-value{font-size:11px}.float-label,.float-positive{font-size:7px}.hero-footnote{font-size:8px}.trusted{padding:24px 0}.trusted-logos{grid-template-columns:repeat(3,minmax(0,1fr));gap:20px 10px}.trusted-logo{font-size:11px}.trusted-logo:nth-child(n+4){display:none}.section{padding:75px 0}.section-sm{padding:60px 0}.section-title{font-size:clamp(30px,8.7vw,43px);letter-spacing:-1.5px}.section-copy{font-size:13px;line-height:1.8}.features-head{margin-bottom:28px}.feature-grid{grid-template-columns:1fr;gap:11px}.feature-card{min-height:auto;padding:23px}.feature-title{margin-top:16px;font-size:17px}.feature-copy{font-size:11px}.workflow-grid{gap:28px}.workflow-steps{margin-top:28px}.workflow-visual{padding:15px;border-radius:17px}.workflow-metric{padding:11px}.workflow-metric-value{font-size:20px}.workflow-bars{height:80px;gap:5px}.outcomes{grid-template-columns:1fr 1fr;row-gap:25px;margin-top:35px;padding-top:28px}.outcome{padding:0 12px;border-right:0}.outcome:nth-child(odd){padding-left:0;border-right:1px solid rgba(255,255,255,.13)}.outcome-value{font-size:29px}.outcome-label{font-size:9px}.solutions-grid{grid-template-columns:1fr;margin-top:28px}.solution-card{min-height:315px;padding:23px}.solution-title{font-size:25px}.solution-graphic{right:17px;bottom:15px;transform:scale(.78);transform-origin:bottom right}.testimonial-head{display:block;margin-bottom:27px}.testimonial-grid{grid-template-columns:1fr;gap:11px}.testimonial-grid .quote-card:last-child{grid-column:auto}.quote-card{padding:23px}.pricing-wrap{padding:65px 0}.pricing-grid{grid-template-columns:1fr;gap:12px;margin-top:30px}.price-card{padding:25px}.plan-copy{min-height:0}.faq-layout{gap:28px}.faq-question{font-size:12px}.cta-section{padding:15px 0 65px}.cta-card{grid-template-columns:1fr;padding:31px 24px;border-radius:20px;gap:23px}.cta-title{font-size:34px;letter-spacing:-1.2px}.cta-actions{min-width:0;flex-direction:row;flex-wrap:wrap}.cta-actions .button{flex:1;padding:0 12px;font-size:10px}.cta-footnote{width:100%;text-align:left}.footer-grid{grid-template-columns:1fr 1fr;gap:28px 20px}.footer-brand{grid-column:1/-1}.footer-bottom{align-items:flex-start;flex-direction:column;margin-top:35px;gap:13px}.footer-bottom-links{gap:14px}.back-to-top{right:14px;bottom:14px;width:39px;height:39px}}
@media(max-width:370px){.container{width:calc(100% - 28px)}.header-actions .button-primary{padding:0 9px}.hero-title{font-size:39px}.hero-actions{gap:7px}.hero-actions .button{font-size:9px}.window-content{padding:9px}.window-stat-value{font-size:11px}.floating-card.payment{right:-2px}.floating-card.growth{left:-2px}.trusted-logo{font-size:10px}.solution-list{grid-template-columns:1fr}.cta-title{font-size:30px}}
@media(prefers-reduced-motion:reduce){*,*:before,*:after{scroll-behavior:auto!important;animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important}.reveal,.reveal-left,.reveal-right{opacity:1;transform:none}}
</style>


<style id="panatomics-authentic-refresh">
:root{--max:1280px}
.site-header{height:88px;background:color-mix(in srgb,var(--bg) 90%,transparent);backdrop-filter:blur(16px);border-bottom-color:color-mix(in srgb,var(--line) 55%,transparent)}
.site-header.scrolled{height:74px}
.header-inner{gap:clamp(14px,2vw,30px)}
.brand{gap:12px;min-width:190px}
.brand-symbol{width:44px;height:44px;border-radius:13px}
.brand-word{font-size:20px;letter-spacing:-.9px}
.brand-caption{font-size:8px;letter-spacing:1.5px}
.desktop-nav{gap:clamp(14px,2vw,29px)}
.desktop-nav a{font-size:13px;color:var(--text);opacity:.76}
.desktop-nav a:hover{opacity:1}
.header-actions{gap:8px}
.header-actions .button{min-height:42px;padding-inline:15px}
.hero{min-height:760px;padding-top:160px;padding-bottom:92px}
.hero-grid{grid-template-columns:minmax(0,.88fr) minmax(0,1.12fr);gap:clamp(34px,5vw,74px)}
.hero-title{font-size:clamp(48px,5.3vw,72px);letter-spacing:-3.9px;line-height:1.02}
.hero-description{font-size:17px;max-width:540px}
.hero-photo-composition{position:relative;min-height:540px;isolation:isolate}
.hero-photo-main{position:absolute;inset:25px 65px 32px 0;overflow:hidden;border-radius:28px;background:var(--surface-soft);box-shadow:0 32px 80px rgba(23,27,44,.17)}
.hero-photo-main:after,.showcase-image:after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(10,15,25,.02) 35%,rgba(10,15,25,.46));pointer-events:none}
.hero-photo-main img,.hero-photo-small img,.showcase-image img,.pricing-contact-visual>img{width:100%;height:100%;object-fit:cover}
.hero-photo-main img{object-position:center;transition:transform .8s cubic-bezier(.2,.7,.2,1)}
.hero-photo-composition:hover .hero-photo-main img{transform:scale(1.035)}
.photo-caption{position:absolute;z-index:1;left:22px;right:22px;bottom:22px;display:flex;align-items:center;gap:12px;padding:15px 17px;border:1px solid rgba(255,255,255,.25);border-radius:16px;background:rgba(255,255,255,.91);color:#171b2c;backdrop-filter:blur(16px)}
.photo-caption-mark{display:grid;place-items:center;width:39px;height:39px;flex-shrink:0;border-radius:12px;background:linear-gradient(145deg,#8178ff,#4b40d7);color:#fff;font-family:"Space Grotesk","Outfit",sans-serif;font-size:18px;font-weight:800}
.photo-caption strong,.hero-note-card strong,.pricing-image-note strong{display:block;font-size:12px;font-weight:800;line-height:1.4}
.photo-caption small,.hero-note-card small,.pricing-image-note small{display:block;margin-top:3px;color:#68718a;font-size:10px;line-height:1.45}
.hero-photo-small{position:absolute;z-index:2;overflow:hidden;border:6px solid var(--bg);border-radius:22px;background:var(--surface-soft);box-shadow:0 20px 50px rgba(23,27,44,.18)}
.hero-photo-small-top{top:0;right:0;width:42%;height:205px;transform:rotate(3deg)}
.hero-photo-small-bottom{right:0;bottom:0;width:38%;height:205px;transform:rotate(-3deg)}
.hero-photo-small img{transition:transform .7s ease}
.hero-photo-small:hover img{transform:scale(1.06)}
.photo-tag{position:absolute;left:12px;right:12px;bottom:12px;display:flex;align-items:center;gap:7px;padding:9px 10px;border-radius:10px;background:rgba(255,255,255,.92);color:#202438;font-size:10px;font-weight:800}
.photo-tag-dot{width:7px;height:7px;border-radius:50%;background:#32bb91;box-shadow:0 0 0 4px rgba(50,187,145,.14)}
.hero-note-card{position:absolute;z-index:3;left:-26px;bottom:70px;display:flex;align-items:center;gap:11px;padding:15px 17px;border:1px solid var(--line);border-radius:15px;background:var(--surface);box-shadow:0 15px 42px rgba(23,27,44,.12)}
.hero-note-icon{display:grid;place-items:center;width:36px;height:36px;border-radius:11px;background:#e1f8ef;color:#148e68}
.hero-note-icon svg{width:18px;height:18px}
.trusted{padding:26px 0;border-top:1px solid var(--line);border-bottom:1px solid var(--line);background:var(--surface)}
.principles-row{display:flex;align-items:center;justify-content:space-between;gap:18px;flex-wrap:wrap}
.principles-row .trusted-copy{margin:0;max-width:320px;color:var(--text);font-family:"Space Grotesk","Outfit",sans-serif;font-size:13px;font-weight:800}
.principle-chip{display:flex;align-items:center;gap:8px;color:var(--muted);font-size:12px;font-weight:700;white-space:nowrap}
.principle-check{display:grid;place-items:center;width:21px;height:21px;border-radius:50%;background:var(--primary-soft);color:var(--primary);font-size:12px;font-weight:900}
.showcase-section{overflow:hidden}
.showcase-heading{display:grid;grid-template-columns:1fr minmax(260px,.58fr);align-items:end;gap:45px;margin-bottom:38px}
.showcase-heading .section-title{margin-top:16px}
.showcase-heading .section-copy{margin:0 0 5px}
.showcase-grid{display:grid;grid-template-columns:1.15fr 1fr 1fr;gap:20px;align-items:stretch}
.showcase-card{overflow:hidden;border:1px solid var(--line);border-radius:22px;background:var(--surface);transition:transform .28s,border-color .28s,box-shadow .28s}
.showcase-card:hover{transform:translateY(-5px);border-color:color-mix(in srgb,var(--primary) 45%,var(--line));box-shadow:var(--shadow)}
.showcase-image{position:relative;height:250px;overflow:hidden;background:var(--surface-soft)}
.showcase-card-large .showcase-image{height:300px}
.showcase-image img{transition:transform .8s cubic-bezier(.2,.7,.2,1)}
.showcase-card:hover .showcase-image img{transform:scale(1.04)}
.showcase-number{position:absolute;z-index:1;top:15px;left:15px;display:grid;place-items:center;width:37px;height:37px;border:1px solid rgba(255,255,255,.35);border-radius:12px;background:rgba(18,24,42,.52);color:white;font-size:11px;font-weight:800;backdrop-filter:blur(12px)}
.showcase-copy{padding:23px 22px 25px}
.showcase-eyebrow{color:var(--primary);font-size:10px;font-weight:800;letter-spacing:1.4px;text-transform:uppercase}
.showcase-copy h3{margin:9px 0 8px;font-family:"Space Grotesk","Outfit",sans-serif;font-size:clamp(18px,2vw,24px);font-weight:800;letter-spacing:-.7px;line-height:1.25}
.showcase-copy p{margin:0;color:var(--muted);font-size:13px;line-height:1.75}
.showcase-disclaimer{margin:18px 0 0;color:var(--muted);font-size:10px}
.pricing-contact-layout{display:grid;grid-template-columns:minmax(0,.9fr) minmax(0,1.1fr);align-items:center;gap:clamp(35px,6vw,80px)}
.pricing-contact-copy .section-title{font-size:clamp(36px,4.2vw,54px)}
.pricing-contact-points{display:grid;gap:12px;margin:25px 0 28px}
.pricing-contact-points span{display:flex;align-items:center;gap:10px;color:var(--text);font-size:13px;font-weight:700}
.pricing-contact-points i{display:grid;place-items:center;width:22px;height:22px;border-radius:50%;background:var(--primary-soft);color:var(--primary);font-size:12px;font-style:normal}
.pricing-contact-visual{position:relative;min-height:440px;overflow:hidden;border-radius:26px;background:var(--surface-soft)}
.pricing-contact-visual:after{content:"";position:absolute;inset:35% 0 0;background:linear-gradient(180deg,transparent,rgba(12,16,32,.28));pointer-events:none}
.pricing-image-note{position:absolute;z-index:1;right:18px;bottom:18px;left:18px;display:flex;align-items:center;gap:12px;padding:16px;border:1px solid rgba(255,255,255,.32);border-radius:16px;background:rgba(255,255,255,.92);color:#171b2c;backdrop-filter:blur(16px)}
.pricing-image-note-icon{display:grid;place-items:center;width:39px;height:39px;border-radius:12px;background:#eeedff;color:#6258f5}
.pricing-image-note-icon svg{width:19px;height:19px}
html[data-theme="dark"] .photo-caption,html[data-theme="dark"] .photo-tag,html[data-theme="dark"] .pricing-image-note{background:rgba(20,25,43,.93);color:#f1f3ff;border-color:rgba(255,255,255,.12)}
html[data-theme="dark"] .photo-caption small,html[data-theme="dark"] .hero-note-card small,html[data-theme="dark"] .pricing-image-note small{color:#a4adc4}
@media(max-width:1100px){.brand{min-width:170px}.desktop-nav{gap:17px}.desktop-nav a{font-size:12px}.hero-grid{gap:34px}.hero-photo-composition{min-height:480px}.hero-photo-main{right:48px}.hero-photo-small-top{height:175px}.hero-photo-small-bottom{height:175px}.hero-note-card{left:-12px}.showcase-grid{gap:14px}.showcase-image{height:220px}.showcase-card-large .showcase-image{height:260px}}
@media(max-width:900px){.site-header,.site-header.scrolled{height:74px}.header-inner{gap:12px}.desktop-nav{display:none}.header-actions{margin-left:auto}.header-actions .login-link{display:inline-flex}.menu-toggle{display:grid}.hero{padding-top:125px;padding-bottom:70px}.hero-grid{grid-template-columns:1fr;gap:30px}.hero-copy{max-width:760px}.hero-title{font-size:clamp(48px,8.5vw,76px)}.hero-photo-composition{width:min(720px,100%);min-height:530px;margin:0 auto}.hero-photo-main{inset:20px 70px 28px 0}.hero-photo-small-top{height:200px}.hero-photo-small-bottom{height:200px}.hero-note-card{left:-5px}.principles-row{justify-content:flex-start;column-gap:24px}.principles-row .trusted-copy{flex-basis:100%;max-width:none}.showcase-heading{grid-template-columns:1fr;gap:16px}.showcase-heading .section-copy{max-width:620px}.showcase-grid{grid-template-columns:1fr 1fr}.showcase-card-large{grid-column:1/-1}.showcase-card-large .showcase-image{height:330px}.pricing-contact-layout{grid-template-columns:1fr}.pricing-contact-copy{max-width:680px}.pricing-contact-visual{min-height:390px;width:100%}}
@media(max-width:620px){.container{width:calc(100% - 36px)}.site-header,.site-header.scrolled{height:68px}.brand{min-width:0;gap:9px}.brand-symbol{width:37px;height:37px;border-radius:11px;font-size:18px}.brand-word{font-size:16px}.brand-caption{font-size:7px;letter-spacing:1.1px}.header-actions{gap:6px}.header-actions .login-link{display:none}.header-actions .button-primary{min-height:38px;padding-inline:11px;font-size:10px}.theme-toggle,.menu-toggle{width:37px;height:37px}.mobile-menu{top:68px}.hero{padding:105px 0 52px}.hero-grid{gap:23px}.hero-title{font-size:clamp(40px,11.2vw,60px);letter-spacing:-2.7px}.hero-description{font-size:14px}.hero-actions .button{flex:1;min-width:0;padding-inline:10px;font-size:10px}.hero-photo-composition{min-height:350px;width:100%}.hero-photo-main{inset:14px 44px 24px 0;border-radius:20px}.photo-caption{left:12px;right:12px;bottom:12px;gap:9px;padding:10px}.photo-caption-mark{width:31px;height:31px;border-radius:9px;font-size:15px}.photo-caption strong{font-size:10px}.photo-caption small{font-size:8px}.hero-photo-small{border-width:4px;border-radius:15px}.hero-photo-small-top{width:43%;height:130px}.hero-photo-small-bottom{width:38%;height:130px}.photo-tag{left:7px;right:7px;bottom:7px;padding:7px;font-size:8px}.hero-note-card{left:-3px;bottom:39px;gap:8px;padding:10px;border-radius:12px}.hero-note-icon{width:29px;height:29px;border-radius:8px}.hero-note-card strong{font-size:10px}.hero-note-card small{font-size:8px}.principles-row{gap:12px 18px}.principles-row .trusted-copy{font-size:12px}.principle-chip{font-size:10px}.principle-check{width:18px;height:18px;font-size:10px}.showcase-heading{margin-bottom:25px}.showcase-grid{grid-template-columns:1fr;gap:13px}.showcase-card-large{grid-column:auto}.showcase-image,.showcase-card-large .showcase-image{height:230px}.showcase-copy{padding:19px}.showcase-copy h3{font-size:21px}.showcase-copy p{font-size:12px}.pricing-contact-layout{gap:27px}.pricing-contact-copy .section-title{font-size:clamp(34px,9vw,43px)}.pricing-contact-visual{min-height:290px;border-radius:19px}.pricing-image-note{left:10px;right:10px;bottom:10px;padding:11px}.pricing-image-note strong{font-size:11px}.pricing-image-note small{font-size:9px}.showcase-disclaimer{font-size:9px;line-height:1.6}}
@media(max-width:370px){.header-actions .button-primary{padding-inline:8px}.brand-caption{display:none}.hero-title{font-size:38px}.hero-actions{gap:7px}.hero-photo-composition{min-height:315px}.hero-photo-small-top,.hero-photo-small-bottom{height:112px}.hero-note-card{bottom:28px}}
@media(prefers-reduced-motion:reduce){.hero-photo-main img,.hero-photo-small img,.showcase-image img{transition:none}}
</style>
<style id="panatomics-layout-utilities">
.block{display:block}.inline-flex{display:inline-flex}.flex{display:flex}.hidden{display:none}.items-center{align-items:center}.justify-center{justify-content:center}.gap-2{gap:.5rem}.ml-auto{margin-left:auto}.mt-1{margin-top:.25rem}.mt-3{margin-top:.75rem}.text-slate-400{color:#94a3b8}.text-slate-500{color:#64748b}.hero-proof-honest{gap:11px}.hero-proof-icon{display:grid;place-items:center;width:34px;height:34px;border:1px solid var(--line);border-radius:11px;background:var(--surface);color:var(--primary)}.hero-proof-icon svg{width:18px;height:18px}.hero-proof-honest .proof-copy{font-size:11px}.hero-proof-honest .proof-copy strong{font-weight:800}.hero-proof-honest .proof-copy span{color:var(--muted)}
@media(min-width:768px){.md\:flex{display:flex}}
</style>
<style>
:root{--max:1720px}
.container{width:calc(100% - clamp(32px,5vw,100px));max-width:var(--max);margin-inline:auto}
body{font-family:"Outfit",system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif}
h1,h2,h3,h4,.font-display,.brand-word,.section-title,.hero-title{font-family:"Space Grotesk","Outfit",sans-serif}
.expanded-section-heading{display:grid;grid-template-columns:minmax(0,1fr) minmax(280px,.72fr);align-items:end;gap:clamp(30px,5vw,90px);margin-bottom:44px}
.expanded-section-heading .section-title{max-width:790px}
.expanded-section-heading .section-copy{margin:0 0 4px}
.service-suite{background:var(--surface-soft)}
.service-suite-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px}
.service-suite-card{min-height:285px;padding:27px;border:1px solid var(--line);border-radius:22px;background:var(--surface);transition:transform .3s,border-color .3s,box-shadow .3s}
.service-suite-card:hover,.trust-card:hover{transform:translateY(-5px);border-color:color-mix(in srgb,var(--primary) 45%,var(--line));box-shadow:var(--shadow)}
.service-suite-card-featured{grid-column:span 2;grid-row:span 2;padding:0;overflow:hidden}
.service-suite-photo{height:245px;overflow:hidden}
.service-suite-photo img{width:100%;height:100%;object-fit:cover;transition:transform .6s}
.service-suite-card-featured:hover .service-suite-photo img{transform:scale(1.04)}
.service-suite-content{padding:26px}
.service-suite-number{display:block;color:var(--primary);font-size:10px;font-weight:800;letter-spacing:1.4px}
.service-suite-card h3,.trust-card h3{margin:14px 0 9px;font-family:"Space Grotesk","Outfit",sans-serif;font-size:21px;line-height:1.25;letter-spacing:-.5px}
.service-suite-card p,.trust-card p{margin:0;color:var(--muted);font-size:13px;line-height:1.8}
.service-suite-card .feature-link{display:inline-flex;gap:8px;margin-top:18px}
.service-suite-icon{display:grid;place-items:center;width:43px;height:43px;border-radius:13px;background:var(--primary-soft);color:var(--primary);font-size:23px}
.section-footnote{margin:25px 0 0;color:var(--muted);font-size:11px}
.industries-grid{display:grid;grid-template-columns:1.3fr 1fr 1fr;gap:16px}
.industry-card{position:relative;min-height:390px;overflow:hidden;border-radius:22px;background:#172033;isolation:isolate}
.industry-card:after{position:absolute;inset:0;content:"";z-index:-1;background:linear-gradient(180deg,rgba(8,13,24,.02) 15%,rgba(8,13,24,.82) 100%)}
.industry-card img{position:absolute;inset:0;z-index:-2;width:100%;height:100%;object-fit:cover;transition:transform .7s}
.industry-card:hover img{transform:scale(1.045)}
.industry-overlay{position:absolute;right:24px;bottom:24px;left:24px;color:#fff}
.industry-overlay span{font-size:10px;font-weight:800;letter-spacing:1.5px;color:#d4d5ff}
.industry-overlay h3{margin:12px 0 8px;font-family:"Space Grotesk","Outfit",sans-serif;font-size:clamp(22px,2.1vw,30px);line-height:1.18;letter-spacing:-.7px}
.industry-overlay p{max-width:340px;margin:0;color:rgba(255,255,255,.8);font-size:13px;line-height:1.7}
.industries-note{display:flex;align-items:center;gap:15px;margin-top:22px;padding:20px 22px;border:1px solid var(--line);border-radius:17px;background:var(--surface)}
.industries-note-mark{display:grid;place-items:center;flex:0 0 42px;height:42px;border-radius:13px;background:var(--primary);color:white;font-family:"Space Grotesk","Outfit",sans-serif;font-weight:800}
.industries-note p{flex:1;margin:0;color:var(--muted);font-size:12px;line-height:1.7}
.industries-note p strong{color:var(--text)}
.industries-note>a{white-space:nowrap;color:var(--primary);font-size:12px;font-weight:800}
.reviews-section{padding-top:90px;padding-bottom:90px;background:var(--surface-soft)}
.reviews-panel{display:grid;grid-template-columns:minmax(0,.95fr) minmax(0,1.05fr);align-items:center;gap:clamp(35px,6vw,100px);padding:clamp(25px,5vw,76px);border:1px solid var(--line);border-radius:30px;background:var(--surface)}
.reviews-copy .section-title{font-size:clamp(34px,4vw,54px)}
.reviews-copy .section-copy{font-size:14px}
.reviews-promise-list{display:grid;gap:17px;margin:28px 0 30px}
.reviews-promise-list>div{display:flex;align-items:flex-start;gap:12px}
.reviews-promise-list>div>span{display:grid;place-items:center;flex:0 0 25px;height:25px;border-radius:50%;background:var(--primary-soft);color:var(--primary);font-size:13px;font-weight:800}
.reviews-promise-list p{margin:0}
.reviews-promise-list strong,.reviews-promise-list small{display:block}
.reviews-promise-list strong{font-size:13px}
.reviews-promise-list small{margin-top:3px;color:var(--muted);font-size:11px;line-height:1.6}
.reviews-visual{position:relative;min-height:470px;overflow:hidden;border-radius:22px;background:var(--surface-soft)}
.reviews-visual>img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
.reviews-visual:after{position:absolute;inset:35% 0 0;content:"";background:linear-gradient(180deg,transparent,rgba(10,14,27,.5))}
.reviews-visual-caption{position:absolute;z-index:1;right:18px;bottom:18px;left:18px;display:flex;align-items:center;gap:13px;padding:17px;border:1px solid rgba(255,255,255,.22);border-radius:16px;background:rgba(255,255,255,.94);color:#171b2c;backdrop-filter:blur(14px)}
.reviews-caption-mark{font-family:Georgia,serif;font-size:48px;line-height:.7;color:#6258f5}
.reviews-visual-caption strong,.reviews-visual-caption small{display:block}
.reviews-visual-caption strong{font-size:13px}
.reviews-visual-caption small{margin-top:3px;color:#68718a;font-size:10px}
.trust-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:15px}
.trust-card{padding:26px;border:1px solid var(--line);border-radius:20px;background:var(--surface);transition:transform .3s,border-color .3s,box-shadow .3s}
.trust-icon{display:grid;place-items:center;width:42px;height:42px;border-radius:13px;background:var(--primary-soft);color:var(--primary);font-size:21px}
.trust-card h3{font-size:18px}
.trust-card p{font-size:12px}
.trust-disclaimer{display:flex;align-items:flex-start;gap:12px;margin-top:23px;padding:16px 18px;border:1px solid var(--line);border-radius:14px;background:var(--surface-soft);color:var(--muted)}
.trust-disclaimer>span{color:var(--primary);font-size:17px}
.trust-disclaimer p{margin:0;font-size:11px;line-height:1.7}
html[data-theme="dark"] .reviews-visual-caption{background:rgba(20,25,43,.94);color:#f1f3ff;border-color:rgba(255,255,255,.12)}
html[data-theme="dark"] .reviews-visual-caption small{color:#a4adc4}
@media(max-width:1100px){.service-suite-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.service-suite-card-featured{grid-row:auto}.industries-grid{grid-template-columns:1fr 1fr}.industry-card-wide{grid-column:1/-1;min-height:350px}.trust-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:900px){.expanded-section-heading{grid-template-columns:1fr;gap:15px}.expanded-section-heading .section-copy{max-width:680px}.reviews-panel{grid-template-columns:1fr}.reviews-visual{min-height:400px}}
@media(max-width:620px){.container{width:calc(100% - 36px)}.expanded-section-heading{margin-bottom:28px}.service-suite-grid{grid-template-columns:1fr}.service-suite-card-featured{grid-column:auto}.service-suite-photo{height:205px}.service-suite-card{min-height:auto;padding:22px}.service-suite-content{padding:22px}.industries-grid{grid-template-columns:1fr}.industry-card,.industry-card-wide{grid-column:auto;min-height:320px}.industries-note{align-items:flex-start;flex-wrap:wrap;padding:16px}.industries-note p{flex-basis:calc(100% - 60px)}.industries-note>a{margin-left:57px}.reviews-panel{padding:22px;border-radius:22px}.reviews-visual{min-height:320px}.trust-grid{grid-template-columns:1fr}.trust-card{padding:22px}.reviews-section{padding-top:60px;padding-bottom:60px}}
</style>
<style>
:root{--max:1840px;--primary:#645bff;--primary-deep:#3f36d9;--primary-soft:#efedff;--mint:#a9f7d6;--bg:#f7f7fb;--surface:#fff;--surface-soft:#f0f0f8;--text:#16162b;--muted:#666b83;--line:#e4e4ef;--shadow:0 24px 80px rgba(33,30,90,.09)}
html[data-theme="dark"]{--bg:#090b17;--surface:#111528;--surface-soft:#171b31;--text:#f5f4ff;--muted:#a6abc5;--line:#282d49;--primary:#a39bff;--primary-deep:#786eff;--primary-soft:#282547;--shadow:0 24px 80px rgba(0,0,0,.3)}
body{font-family:"Outfit",sans-serif;font-size:16px;letter-spacing:-.12px}
h1,h2,h3,h4,.font-display,.brand-word,.brand-symbol,.section-title,.hero-title{font-family:"Space Grotesk",sans-serif}
.container{width:calc(100% - clamp(28px,4.5vw,110px));max-width:var(--max);margin-inline:auto}
.section{padding:clamp(76px,8vw,140px) 0}
.section-title{letter-spacing:-2.4px;font-weight:700}
.hero{min-height:810px;padding:150px 0 78px;background:radial-gradient(ellipse at 76% 42%,rgba(105,93,255,.09),transparent 42%),radial-gradient(ellipse at 18% 80%,rgba(49,210,170,.07),transparent 35%)}
.hero-grid{grid-template-columns:minmax(0,.9fr) minmax(0,1.1fr);gap:clamp(24px,4vw,80px)}
.hero-title{font-size:clamp(48px,6vw,88px);letter-spacing:-5px;line-height:.99}
.hero-description{font-size:17px;max-width:550px}
.announcement{box-shadow:0 12px 38px rgba(33,30,90,.06)}
.hero-particle-stage{position:relative;isolation:isolate;min-height:600px;overflow:hidden;border:1px solid color-mix(in srgb,var(--primary) 18%,var(--line));border-radius:36px;background:radial-gradient(circle at 50% 48%,rgba(110,96,255,.14),transparent 29%),radial-gradient(circle at 45% 50%,rgba(51,226,179,.07),transparent 52%),linear-gradient(145deg,color-mix(in srgb,var(--surface) 92%,#dedaff),var(--surface-soft));box-shadow:0 30px 90px rgba(51,45,130,.09)}
.hero-particle-stage:before{position:absolute;inset:0;z-index:-1;content:"";opacity:.35;background-image:linear-gradient(rgba(113,105,210,.09) 1px,transparent 1px),linear-gradient(90deg,rgba(113,105,210,.09) 1px,transparent 1px);background-size:38px 38px;mask-image:radial-gradient(ellipse at center,#000 20%,transparent 78%)}
#panatomics-particles{position:absolute;inset:0;width:100%;height:100%;z-index:0}
.particle-vignette{position:absolute;inset:0;z-index:1;pointer-events:none;background:radial-gradient(ellipse at center,transparent 25%,color-mix(in srgb,var(--surface-soft) 35%,transparent) 100%)}
.particle-center-glow{position:absolute;left:50%;top:49%;width:260px;height:260px;transform:translate(-50%,-50%);border-radius:50%;background:radial-gradient(circle,rgba(111,99,255,.2),rgba(70,210,177,.08) 48%,transparent 72%);filter:blur(9px);animation:core-pulse 5s ease-in-out infinite}
.particle-orbit{position:absolute;left:50%;top:49%;border:1px solid rgba(112,103,255,.22);border-radius:50%;pointer-events:none}
.orbit-one{width:280px;height:280px;transform:translate(-50%,-50%) rotate(24deg);animation:orbit-spin 30s linear infinite}
.orbit-two{width:405px;height:230px;transform:translate(-50%,-50%) rotate(-34deg);border-color:rgba(50,200,166,.23);animation:orbit-spin 42s linear infinite reverse}
.orbit-three{width:470px;height:365px;transform:translate(-50%,-50%) rotate(61deg);border-style:dashed;border-color:rgba(112,103,255,.17);animation:orbit-spin 58s linear infinite}
.particle-core{position:absolute;left:50%;top:49%;z-index:3;display:flex;align-items:center;justify-content:center;flex-direction:column;width:126px;height:126px;transform:translate(-50%,-50%);border:1px solid rgba(255,255,255,.8);border-radius:37px;background:linear-gradient(145deg,#8d83ff,#5145e7 62%,#3830bd);color:#fff;box-shadow:0 25px 75px rgba(82,68,233,.38),inset 0 1px 0 rgba(255,255,255,.45);animation:core-float 6s ease-in-out infinite}
.core-ring{position:absolute;inset:-9px;border:1px solid rgba(103,94,255,.28);border-radius:44px;animation:ring-pulse 3s ease-out infinite}
.core-letter{font-family:"Space Grotesk",sans-serif;font-size:48px;font-weight:700;line-height:1}
.core-caption{margin-top:8px;font-size:7px;font-weight:800;letter-spacing:1.3px;white-space:nowrap}
.particle-node{position:absolute;z-index:4;display:flex;align-items:center;gap:9px;padding:9px 13px 9px 9px;border:1px solid color-mix(in srgb,var(--primary) 15%,var(--line));border-radius:14px;background:color-mix(in srgb,var(--surface) 91%,transparent);box-shadow:0 12px 34px rgba(35,32,93,.1);backdrop-filter:blur(14px);animation:node-float 7s ease-in-out infinite}
.node-glyph{display:grid;place-items:center;width:34px;height:34px;border-radius:10px;background:var(--primary-soft);color:var(--primary);font-size:17px;font-weight:800}
.node-label{font-size:11px;font-weight:800}
.node-a{top:19%;left:11%}.node-b{top:21%;right:8%;animation-delay:-2s}.node-c{bottom:23%;left:8%;animation-delay:-4s}.node-d{right:7%;bottom:22%;animation-delay:-1s}
.particle-float-card{position:absolute;z-index:5;display:flex;align-items:center;gap:10px;padding:12px 15px;border:1px solid color-mix(in srgb,var(--primary) 14%,var(--line));border-radius:16px;background:var(--surface);box-shadow:0 15px 42px rgba(30,29,85,.11);animation:node-float 8s ease-in-out infinite}
.particle-float-card strong,.particle-float-card small{display:block}
.particle-float-card strong{font-size:11px}.particle-float-card small{margin-top:2px;color:var(--muted);font-size:9px}
.float-card-icon{display:grid;place-items:center;width:33px;height:33px;border-radius:10px;background:var(--primary-soft);color:var(--primary);font-size:17px}
.float-card-one{top:42%;left:3%}.float-card-two{right:3%;bottom:39%;animation-delay:-3s}
.particle-bottom-label{position:absolute;right:20px;bottom:18px;left:20px;z-index:4;display:flex;align-items:center;justify-content:center;gap:9px;color:var(--muted);font-size:8px;font-weight:800;letter-spacing:1.4px}
.live-dot{width:6px;height:6px;border-radius:50%;background:#36c89a;box-shadow:0 0 0 4px rgba(54,200,154,.13)}
.particle-label-divider{height:12px;width:1px;background:var(--line)}
.manifesto-section{background:var(--surface-soft)}
.manifesto-layout{display:grid;grid-template-columns:minmax(280px,.8fr) minmax(0,1.2fr);align-items:center;gap:clamp(45px,9vw,160px)}
.manifesto-stamp{position:relative;display:flex;flex-direction:column;justify-content:space-between;min-height:440px;padding:35px;border-radius:28px;overflow:hidden;background:radial-gradient(circle at 85% 12%,rgba(169,247,214,.6),transparent 29%),linear-gradient(145deg,#29225f,#5b4de6 58%,#9d91ff);color:white;box-shadow:0 30px 80px rgba(67,55,182,.2)}
.manifesto-stamp:before,.manifesto-stamp:after{position:absolute;content:"";border:1px solid rgba(255,255,255,.17);border-radius:50%}
.manifesto-stamp:before{width:350px;height:350px;right:-120px;top:65px}.manifesto-stamp:after{width:250px;height:250px;right:-70px;top:115px}
.manifesto-stamp>span:first-child{font-size:10px;font-weight:800;letter-spacing:2px;line-height:1.8}
.manifesto-stamp>strong{position:relative;z-index:1;font-family:"Space Grotesk",sans-serif;font-size:clamp(54px,6vw,85px);line-height:.86;letter-spacing:-5px}
.manifesto-stamp em{font-style:normal;color:#a9f7d6}
.stamp-orbit{font-size:9px;font-weight:800;letter-spacing:2px}
.manifesto-points{display:grid;gap:0;margin-top:32px}
.manifesto-points>div{display:flex;gap:18px;padding:18px 0;border-bottom:1px solid var(--line)}
.manifesto-points b{color:var(--primary);font-size:12px}
.manifesto-points strong,.manifesto-points small{display:block}
.manifesto-points strong{font-size:14px}.manifesto-points small{margin-top:4px;color:var(--muted);font-size:12px}
.workflow-map-section{overflow:hidden}
.workflow-map{position:relative;display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:18px;margin-top:55px}
.workflow-map-line{position:absolute;top:35px;left:10%;right:10%;height:1px;background:linear-gradient(90deg,var(--primary),#3bd4a6);opacity:.35}
.workflow-map article{position:relative;padding:0 24px 25px;border:1px solid var(--line);border-radius:20px;background:var(--surface)}
.workflow-step{position:absolute;right:17px;top:16px;color:var(--muted);font-size:9px;font-weight:800;letter-spacing:1px}
.workflow-map-icon{position:relative;z-index:1;display:grid;place-items:center;width:52px;height:52px;margin:10px 0 22px;border:5px solid var(--bg);border-radius:17px;background:var(--primary);color:white;font-size:20px;box-shadow:0 0 0 1px var(--line)}
.workflow-map h3,.operations-card h3,.roles-list h3,.onboarding-steps h3,.principle-grid h3{font-family:"Space Grotesk",sans-serif;font-size:20px;letter-spacing:-.6px}
.workflow-map p,.operations-card p,.roles-list p,.onboarding-steps p,.principle-grid p{color:var(--muted);font-size:12px;line-height:1.8}
.feature-detail-grid{display:grid;grid-template-columns:minmax(0,.9fr) minmax(0,1.1fr);align-items:center;gap:clamp(40px,7vw,120px)}
.check-list{display:grid;gap:13px;padding:0;margin:27px 0 30px;list-style:none}
.check-list li{position:relative;padding-left:28px;color:var(--muted);font-size:13px}
.check-list li:before{position:absolute;left:0;top:1px;content:"✓";display:grid;place-items:center;width:18px;height:18px;border-radius:50%;background:var(--primary-soft);color:var(--primary);font-size:11px;font-weight:900}
.relationship-visual{padding:28px;border:1px solid var(--line);border-radius:28px;background:var(--surface-soft);box-shadow:var(--shadow)}
.relationship-visual-top{display:flex;justify-content:space-between;gap:12px;color:var(--muted);font-size:9px;font-weight:800;letter-spacing:1.2px}
.relationship-mini-pill{padding:5px 9px;border-radius:99px;background:var(--primary-soft);color:var(--primary);letter-spacing:0}
.relationship-track{position:relative;display:grid;gap:12px;margin:28px 0}
.relationship-track-line{position:absolute;top:36px;bottom:36px;left:25px;width:1px;background:linear-gradient(var(--primary),#37c99a)}
.relationship-stage{position:relative;display:flex;align-items:center;gap:15px;padding:15px;border:1px solid var(--line);border-radius:16px;background:var(--surface)}
.relationship-stage>span{display:grid;place-items:center;width:38px;height:38px;border-radius:12px;background:var(--primary-soft);color:var(--primary);font-size:10px;font-weight:900}
.relationship-stage div{flex:1}.relationship-stage strong,.relationship-stage small{display:block}.relationship-stage strong{font-size:12px}.relationship-stage small{margin-top:3px;color:var(--muted);font-size:10px}.relationship-stage>b{color:var(--primary);font-size:17px}
.relationship-bottom{display:flex;align-items:center;gap:11px;padding-top:20px;border-top:1px solid var(--line)}
.relationship-bottom-mark{display:grid;place-items:center;width:36px;height:36px;border-radius:11px;background:linear-gradient(140deg,#8e82ff,#4e43d8);color:#fff;font-weight:900}
.relationship-bottom strong,.relationship-bottom small{display:block}.relationship-bottom strong{font-size:11px}.relationship-bottom small{margin-top:3px;color:var(--muted);font-size:9px}
.operations-section{background:var(--surface-soft)}
.operations-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}
.operations-card{min-height:350px;padding:28px;border:1px solid var(--line);border-radius:23px;background:var(--surface)}
.operations-card-dark{background:linear-gradient(145deg,#211d53,#4d42c8);color:white;border-color:transparent}
.operations-index{font-size:9px;font-weight:800;letter-spacing:1.4px;color:var(--primary)}
.operations-card-dark .operations-index{color:#bcb7ff}
.operations-illustration{position:relative;height:120px;margin:15px 0 22px}
.op-line{position:absolute;left:9%;right:9%;top:55px;height:2px;background:linear-gradient(90deg,#a49aff,#71ebc2)}
.op-dot{position:absolute;top:45px;width:22px;height:22px;border:5px solid #fff;border-radius:50%;background:#796dff;box-shadow:0 0 0 5px rgba(255,255,255,.13)}
.op-dot-one{left:10%}.op-dot-two{left:48%;background:#5fe0b3}.op-dot-three{right:10%}
.op-chip{position:absolute;padding:6px 10px;border-radius:9px;background:rgba(255,255,255,.13);font-size:10px}.op-chip-one{left:15%;top:12px}.op-chip-two{right:8%;bottom:5px}
.handover-illustration,.followup-illustration{display:flex;align-items:center;justify-content:space-between;height:120px;margin:15px 0 22px}
.handover-illustration span{display:grid;place-items:center;width:54px;height:54px;border:1px solid var(--line);border-radius:17px;background:var(--primary-soft);color:var(--primary);font-weight:900;font-size:20px}
.handover-illustration i{color:var(--primary);font-style:normal;font-size:21px}
.followup-illustration{justify-content:flex-start;gap:14px}
.followup-illustration span{display:grid;place-items:center;width:46px;height:46px;border-radius:14px;background:#dff8ed;color:#148a62;font-size:21px;font-weight:900}
.followup-illustration .followup-pending{background:#fff0d9;color:#a96a0a}
.operations-card h3{margin:0 0 9px;font-size:21px}.operations-card p{margin:0}
.roles-list{border-top:1px solid var(--line)}
.roles-list article{display:flex;align-items:center;gap:20px;padding:23px 4px;border-bottom:1px solid var(--line);transition:padding .2s}
.roles-list article:hover{padding-inline:14px}
.role-avatar{display:grid;place-items:center;flex:0 0 50px;height:50px;border-radius:16px;font-family:"Space Grotesk",sans-serif;font-weight:800;font-size:19px}
.role-avatar-purple{background:#eeebff;color:#6454df}.role-avatar-mint{background:#dff8ed;color:#208665}.role-avatar-peach{background:#ffeadc;color:#b66a39}.role-avatar-blue{background:#e3efff;color:#3978d0}
.roles-list article>div{flex:1}.roles-list h3{margin:0 0 5px;font-size:17px}.roles-list p{margin:0}.role-arrow{color:var(--primary);font-size:22px}
.integration-section{background:var(--surface-soft)}
.integration-layout{display:grid;grid-template-columns:minmax(0,.9fr) minmax(0,1.1fr);align-items:center;gap:60px}
.integration-layout .button{margin-top:27px}
.integration-orbit{position:relative;min-height:470px;overflow:hidden;border:1px solid var(--line);border-radius:28px;background:radial-gradient(circle at center,rgba(105,91,255,.13),transparent 56%),var(--surface)}
.integration-ring{position:absolute;left:50%;top:47%;border:1px solid rgba(111,98,255,.22);border-radius:50%;transform:translate(-50%,-50%)}
.integration-ring-one{width:280px;height:280px}.integration-ring-two{width:420px;height:420px;border-style:dashed;opacity:.7}
.integration-center{position:absolute;left:50%;top:47%;display:grid;place-items:center;width:80px;height:80px;transform:translate(-50%,-50%);border-radius:25px;background:linear-gradient(145deg,#8b80ff,#493dd1);color:white;font-family:"Space Grotesk",sans-serif;font-size:35px;font-weight:700;box-shadow:0 15px 45px rgba(90,76,225,.32)}
.integration-token{position:absolute;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:4px;width:72px;height:72px;border:1px solid var(--line);border-radius:20px;background:var(--surface);box-shadow:0 12px 35px rgba(25,26,60,.08);color:var(--primary);font-size:22px}
.integration-token small{color:var(--muted);font-size:8px;font-weight:800}
.token-mail{left:calc(50% - 36px);top:8%}.token-calendar{right:10%;top:34%}.token-data{right:21%;bottom:10%}.token-team{left:18%;bottom:13%}.token-files{left:7%;top:36%}
.integration-caption{position:absolute;left:0;right:0;bottom:16px;text-align:center;color:var(--muted);font-size:8px;font-weight:800;letter-spacing:1.7px}
.onboarding-steps{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px}
.onboarding-steps article{padding:25px;border:1px solid var(--line);border-radius:20px;background:var(--surface)}
.onboarding-steps article>span{color:var(--primary);font-size:9px;font-weight:900;letter-spacing:1.1px}
.onboarding-steps h3{margin:22px 0 9px;font-size:19px}.onboarding-steps p{margin:0}
.outcomes-panel{display:grid;grid-template-columns:minmax(0,.9fr) minmax(0,1.1fr);gap:clamp(35px,7vw,100px);padding:clamp(28px,5vw,75px);border:1px solid var(--line);border-radius:30px;background:var(--surface)}
.outcome-list{display:grid;gap:0}
.outcome-list>div{display:flex;align-items:center;gap:16px;padding:18px 0;border-bottom:1px solid var(--line)}
.outcome-symbol{display:grid;place-items:center;flex:0 0 42px;height:42px;border-radius:13px;background:var(--primary-soft);color:var(--primary);font-size:19px}
.outcome-list strong,.outcome-list small{display:block}.outcome-list strong{font-size:13px}.outcome-list small{margin-top:4px;color:var(--muted);font-size:11px;line-height:1.7}
.principle-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px}
.principle-grid article{padding:25px;border-top:2px solid var(--primary);border-radius:0 0 18px 18px;background:var(--surface-soft)}
.principle-grid article>span{color:var(--primary);font-size:10px;font-weight:900;letter-spacing:1.2px}
.principle-grid h3{margin:20px 0 9px;font-size:18px}.principle-grid p{margin:0}
.questions-layout{display:grid;grid-template-columns:minmax(0,.8fr) minmax(0,1.2fr);gap:clamp(35px,7vw,120px)}
.question-stack{border-top:1px solid var(--line)}
.question-stack details{border-bottom:1px solid var(--line)}
.question-stack summary{display:flex;align-items:center;justify-content:space-between;gap:18px;padding:21px 0;cursor:pointer;list-style:none;font-size:14px;font-weight:700}
.question-stack summary::-webkit-details-marker{display:none}
.question-stack summary span{display:grid;place-items:center;flex:0 0 28px;height:28px;border-radius:9px;background:var(--primary-soft);color:var(--primary);font-size:18px;transition:transform .2s}
.question-stack details[open] summary span{transform:rotate(45deg)}
.question-stack details p{margin:0;padding:0 40px 22px 0;color:var(--muted);font-size:12px;line-height:1.8}
.contact-prep-section{padding-top:30px}
.contact-prep-panel{display:grid;grid-template-columns:auto minmax(0,1fr) auto;align-items:center;gap:30px;padding:clamp(25px,4vw,55px);border:1px solid var(--line);border-radius:28px;background:radial-gradient(circle at 8% 20%,rgba(119,106,255,.14),transparent 30%),var(--surface)}
.contact-prep-symbol{position:relative;display:grid;place-items:center;width:72px;height:72px;border-radius:23px;background:linear-gradient(145deg,#8e82ff,#4c40d6);color:white;font-family:"Space Grotesk",sans-serif;font-size:36px;font-weight:700;box-shadow:0 15px 35px rgba(89,74,220,.24)}
.contact-prep-symbol span{position:absolute;right:-8px;top:-8px;color:#39c99a;font-size:25px}
.contact-prep-panel .section-title{font-size:clamp(27px,3vw,40px);letter-spacing:-1.5px}
.contact-prep-panel .section-copy{font-size:13px;margin-top:10px}
@keyframes core-pulse{0%,100%{transform:translate(-50%,-50%) scale(.92);opacity:.65}50%{transform:translate(-50%,-50%) scale(1.12);opacity:1}}
@keyframes core-float{0%,100%{margin-top:0}50%{margin-top:-10px}}
@keyframes ring-pulse{0%{transform:scale(.92);opacity:.8}100%{transform:scale(1.25);opacity:0}}
@keyframes node-float{0%,100%{translate:0 0}50%{translate:0 -9px}}
@keyframes orbit-spin{from{rotate:0deg}to{rotate:360deg}}
@media(max-width:1150px){.hero-grid{grid-template-columns:1fr}.hero-copy{max-width:850px}.hero-particle-stage{min-height:570px}.workflow-map{grid-template-columns:repeat(2,minmax(0,1fr))}.workflow-map-line{display:none}.onboarding-steps,.principle-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.manifesto-layout{gap:45px}.contact-prep-panel{grid-template-columns:auto minmax(0,1fr)}.contact-prep-panel>.button{grid-column:2;justify-self:start}}
@media(max-width:760px){.hero{padding-top:130px}.hero-title{font-size:clamp(43px,11vw,68px);letter-spacing:-3px}.hero-particle-stage{min-height:490px;border-radius:25px}.orbit-three{width:340px;height:290px}.orbit-two{width:300px;height:180px}.orbit-one{width:210px;height:210px}.particle-core{width:100px;height:100px;border-radius:29px}.core-letter{font-size:39px}.core-caption{font-size:6px}.particle-node{gap:6px;padding:7px}.node-glyph{width:28px;height:28px}.node-label{font-size:9px}.node-a{left:4%;top:17%}.node-b{right:3%;top:18%}.node-c{left:3%;bottom:21%}.node-d{right:3%;bottom:20%}.particle-float-card{padding:9px}.particle-float-card strong{font-size:9px}.particle-float-card small{font-size:8px}.float-card-one{left:2%;top:43%}.float-card-two{right:2%;bottom:40%}.particle-bottom-label{font-size:6px;letter-spacing:.8px}.manifesto-layout,.feature-detail-grid,.integration-layout,.outcomes-panel,.questions-layout{grid-template-columns:1fr}.manifesto-stamp{min-height:350px}.workflow-map{gap:12px}.workflow-map article{padding:0 16px 20px}.operations-grid{grid-template-columns:1fr}.operations-card{min-height:300px}.integration-orbit{min-height:400px}.token-calendar{right:5%}.token-data{right:12%}.token-team{left:10%}.token-files{left:4%}.contact-prep-panel{grid-template-columns:1fr}.contact-prep-panel>.button{grid-column:auto}.contact-prep-symbol{width:60px;height:60px;font-size:30px}.roles-list article{gap:13px}}
@media(max-width:520px){.hero-particle-stage{min-height:410px}.particle-node{flex-direction:column;gap:3px;padding:6px 7px}.node-glyph{width:25px;height:25px;font-size:13px}.node-label{font-size:8px}.float-card-one{top:39%}.float-card-two{bottom:36%}.particle-float-card{max-width:145px}.particle-float-card .float-card-icon{width:26px;height:26px;font-size:13px}.particle-bottom-label{flex-wrap:wrap;bottom:11px}.workflow-map,.onboarding-steps,.principle-grid{grid-template-columns:1fr}.workflow-map-icon{margin-bottom:12px}.relationship-visual{padding:17px}.integration-orbit{min-height:350px}.integration-ring-one{width:220px;height:220px}.integration-ring-two{width:310px;height:310px}.integration-token{width:60px;height:60px;border-radius:16px;font-size:18px}.manifesto-stamp>strong{font-size:60px}.roles-list article{align-items:flex-start}.roles-list p{font-size:11px}}
@media(prefers-reduced-motion:reduce){*,*::before,*::after{animation-duration:.01ms!important;animation-iteration-count:1!important;scroll-behavior:auto!important;transition-duration:.01ms!important}}
</style>
<style>
.resource-section{background:var(--surface-soft)}
.resource-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:17px}
.resource-card{padding:24px;border:1px solid var(--line);border-radius:23px;background:var(--surface);transition:transform .25s,box-shadow .25s}
.resource-card:hover{transform:translateY(-5px);box-shadow:var(--shadow)}
.resource-type{font-size:9px;font-weight:900;letter-spacing:1.2px;color:var(--primary)}
.resource-art{position:relative;display:flex;align-items:center;justify-content:center;height:170px;margin:17px 0 22px;overflow:hidden;border-radius:16px}
.resource-art-purple{background:linear-gradient(145deg,#e5e1ff,#b9b1ff)}
.resource-art-mark{position:absolute;left:20px;top:15px;color:rgba(67,53,173,.55);font-family:"Space Grotesk",sans-serif;font-size:14px;font-weight:800}
.resource-art-line{width:120px;height:74px;border:1px solid rgba(71,55,180,.45);border-radius:17px;transform:rotate(-13deg)}
.resource-art-dot{position:absolute;width:28px;height:28px;border:7px solid #fff;border-radius:50%;background:#6859ed;box-shadow:0 10px 25px rgba(63,48,179,.25)}
.resource-art-mint{background:linear-gradient(145deg,#dcf8ed,#a4e9ce)}
.resource-art-check{display:grid;place-items:center;width:65px;height:65px;border-radius:20px;background:#fff;color:#239b70;font-size:31px;box-shadow:0 12px 30px rgba(22,130,89,.14)}
.resource-art-bars{position:absolute;display:flex;gap:7px;bottom:20px;right:20px}
.resource-art-bars i{display:block;width:7px;height:25px;border-radius:4px;background:rgba(32,132,97,.35)}
.resource-art-bars i:nth-child(2){height:38px}.resource-art-bars i:nth-child(3){height:31px}
.resource-art-peach{background:linear-gradient(145deg,#ffe8d9,#ffc6a8)}
.resource-art-circle{width:86px;height:86px;border:1px solid rgba(168,93,45,.45);border-radius:50%}
.resource-art-circle.small{position:absolute;width:48px;height:48px;background:rgba(255,255,255,.42)}
.resource-art-cross{position:absolute;color:#a65f37;font-size:29px;font-weight:500}
.resource-card h3{margin:0 0 8px;font-family:"Space Grotesk",sans-serif;font-size:20px;letter-spacing:-.7px}
.resource-card p{min-height:63px;margin:0;color:var(--muted);font-size:12px;line-height:1.8}
.resource-card>a{display:inline-flex;gap:8px;margin-top:18px;color:var(--primary);font-size:11px;font-weight:800}
@media(max-width:850px){.resource-grid{grid-template-columns:1fr 1fr}.resource-card-featured{grid-column:1/-1}}
@media(max-width:560px){.resource-grid{grid-template-columns:1fr}.resource-card-featured{grid-column:auto}.resource-art{height:145px}}
</style>
<style>
.hero{position:relative;isolation:isolate;min-height:0;padding:clamp(145px,16vw,230px) 0 clamp(76px,9vw,132px);overflow:hidden;background:var(--bg)}
.hero:before,.hero:after{display:none!important}
.hero-grid{display:block;width:100%;max-width:none}
.hero-copy{width:100%;max-width:none;padding:0;text-align:center;display:flex;align-items:center;flex-direction:column}
.hero-copy .announcement{margin-inline:auto}
.hero-title{max-width:1200px;margin:27px auto 0;font-size:clamp(48px,8.2vw,124px);line-height:.98;letter-spacing:-.075em;font-weight:700}
.hero-title .line-two{display:inline;margin:0}
.hero-description{max-width:780px;margin:28px auto 0;font-size:clamp(16px,1.45vw,20px);line-height:1.8}
.hero-actions{justify-content:center;margin-top:31px}
.hero-proof{justify-content:center}
.hero-footnote{justify-content:center}
.hero-particle-stage,.hero-photo-composition,.hero-visual{display:none!important}
.hero-title .text-gradient{background:linear-gradient(100deg,#7468ff 0%,#a49bff 36%,#57d9ba 72%,#7468ff 100%);background-size:240% 100%;-webkit-background-clip:text;background-clip:text;color:transparent;animation:hero-gradient-shift 8s ease-in-out infinite}
.hero-wordline{display:block}
.hero-particle-field{position:relative;width:100%;height:clamp(90px,13vw,170px);margin:42px auto 0;overflow:hidden;mask-image:linear-gradient(90deg,transparent 0%,#000 15%,#000 85%,transparent 100%)}
#panatomics-particles{display:block;width:100%;height:100%}
.hero-particle-caption{position:absolute;bottom:3px;left:0;right:0;text-align:center;color:var(--muted);font-size:9px;font-weight:800;letter-spacing:2.5px;text-transform:uppercase;pointer-events:none}
@keyframes hero-gradient-shift{0%,100%{background-position:0% 50%}50%{background-position:100% 50%}}
@media(max-width:760px){.hero{padding:125px 0 72px}.hero-title{font-size:clamp(44px,12vw,76px);letter-spacing:-.065em}.hero-description{margin-top:22px;font-size:15px}.hero-particle-field{height:100px;margin-top:32px}.hero-proof{flex-wrap:wrap}}
@media(max-width:420px){.hero{padding-top:112px}.hero-title{font-size:clamp(39px,11.8vw,52px)}.hero-actions{width:100%;flex-direction:column;align-items:stretch}.hero-actions .button{width:100%}.hero-particle-caption{font-size:7px;letter-spacing:1.4px}}
</style>
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet"/>
<style>
.lead-modal-backdrop{position:fixed;inset:0;z-index:1000;display:none;align-items:center;justify-content:center;padding:18px;background:rgba(9,10,25,.62);backdrop-filter:blur(9px)}
.lead-modal-backdrop.open{display:flex;animation:lead-backdrop-in .2s ease both}
.lead-modal{position:relative;width:min(100%,680px);max-height:min(92vh,900px);overflow:auto;border:1px solid var(--line);border-radius:25px;background:var(--surface);color:var(--text);box-shadow:0 30px 100px rgba(0,0,0,.3);animation:lead-modal-in .28s cubic-bezier(.2,.8,.2,1) both}
.lead-modal-head{padding:30px 30px 20px;background:radial-gradient(circle at 92% 0,rgba(104,92,255,.15),transparent 42%),var(--surface-soft);border-bottom:1px solid var(--line)}
.lead-modal-eyebrow{display:inline-flex;align-items:center;gap:8px;color:var(--primary);font-size:10px;font-weight:900;letter-spacing:1.5px;text-transform:uppercase}
.lead-modal-head h2{margin:13px 42px 8px 0;font-family:"Space Grotesk",sans-serif;font-size:clamp(26px,4vw,36px);line-height:1.1;letter-spacing:-1.6px}
.lead-modal-head p{margin:0;color:var(--muted);font-size:13px;line-height:1.7}
.lead-modal-close{position:absolute;right:18px;top:18px;display:grid;place-items:center;width:40px;height:40px;border:1px solid var(--line);border-radius:12px;background:var(--surface);color:var(--text);font-size:22px}
.lead-form{display:grid;grid-template-columns:1fr 1fr;gap:15px;padding:25px 30px 30px}
.lead-field{display:flex;flex-direction:column;gap:7px;min-width:0}
.lead-field-full{grid-column:1/-1}
.lead-field label{font-size:11px;font-weight:800}
.lead-field input,.lead-field select,.lead-field textarea{width:100%;min-height:45px;padding:11px 12px;border:1px solid var(--line);border-radius:11px;background:var(--bg);color:var(--text);font:inherit;font-size:13px;outline:none;transition:border-color .2s,box-shadow .2s}
.lead-field textarea{min-height:88px;resize:vertical}
.lead-field input:focus,.lead-field select:focus,.lead-field textarea:focus{border-color:var(--primary);box-shadow:0 0 0 3px color-mix(in srgb,var(--primary) 14%,transparent)}
.lead-form-actions{grid-column:1/-1;display:flex;align-items:center;gap:14px;flex-wrap:wrap;margin-top:2px}
.lead-form-note{color:var(--muted);font-size:10px;line-height:1.5}
.lead-form-success{display:none;grid-column:1/-1;padding:13px 15px;border:1px solid #a5e8ce;border-radius:12px;background:#eafaf3;color:#176b4b;font-size:12px;line-height:1.6}
.lead-form-success.show{display:block}
body.lead-modal-open{overflow:hidden}
@keyframes lead-backdrop-in{from{opacity:0}to{opacity:1}}
@keyframes lead-modal-in{from{opacity:0;transform:translateY(16px) scale(.985)}to{opacity:1;transform:translateY(0) scale(1)}}
@media(max-width:560px){.lead-modal-backdrop{padding:8px}.lead-modal{border-radius:20px;max-height:96vh}.lead-modal-head{padding:24px 20px 18px}.lead-form{grid-template-columns:1fr;padding:20px;gap:13px}.lead-field-full,.lead-form-actions,.lead-form-success{grid-column:auto}.lead-form-actions{align-items:stretch;flex-direction:column}.lead-form-actions .button{width:100%}.lead-modal-close{right:12px;top:12px;width:36px;height:36px}}
</style>

<style>
.hero-particle-field{position:relative;max-width:1180px;margin-inline:auto;background:radial-gradient(ellipse at 50% 50%,rgba(101,91,255,.055),transparent 70%);border-radius:50%;overflow:hidden}
.hero-particle-caption{bottom:0;color:var(--muted);opacity:.8}
html[data-theme="dark"] .hero-particle-field{background:radial-gradient(ellipse at 50% 50%,rgba(132,122,255,.12),transparent 72%)}
</style>


<style>
/* Fast first paint and accessible fallback if the animation CDN is unavailable. */
@media (prefers-reduced-motion: reduce) {
  [data-aos] { opacity: 1 !important; transform: none !important; transition: none !important; }
}
</style>


<style id="panatomics-modern-visual-refresh">
:root{
 --max:1440px;
 --bg:#f8f9fc;
 --surface:#ffffff;
 --surface-soft:#f0f2f8;
 --text:#171a2a;
 --muted:#687087;
 --line:#e6e8f0;
 --primary:#675cff;
 --primary-deep:#4c40e8;
 --primary-soft:#eeecff;
 --mint:#a8f4d8;
 --shadow:0 22px 70px rgba(24,29,63,.075)
}
html{scroll-padding-top:92px}
body{font-family:"Outfit",sans-serif;font-size:16px;letter-spacing:-.18px;-webkit-font-smoothing:antialiased}
.site-header{height:84px}
.site-header.scrolled{height:72px;background:rgba(255,255,255,.86);backdrop-filter:blur(22px);box-shadow:0 8px 35px rgba(25,30,65,.055)}
.header-inner{gap:30px}
.brand{gap:10px}
.brand-symbol{width:38px;height:38px;border-radius:12px;box-shadow:0 8px 20px rgba(98,88,245,.22)}
.brand-word{font-size:18px;letter-spacing:-.9px}
.brand-caption{font-size:8px;letter-spacing:1.45px}
.desktop-nav{gap:clamp(17px,2.1vw,31px)}
.desktop-nav a{font-size:12px;color:#697087}
.button{min-height:48px;padding-inline:21px;border-radius:13px;font-size:12px;font-weight:750}
.button-primary{background:linear-gradient(115deg,#756aff,#4c40e8);box-shadow:0 10px 25px rgba(94,81,240,.23)}
.button-primary:hover{box-shadow:0 15px 32px rgba(94,81,240,.3);transform:translateY(-2px)}
.button:not(.button-primary):hover{border-color:rgba(103,92,255,.38);background:#fff}
.hero{min-height:0;padding:150px 0 64px;background:#0c1020;color:#f7f8ff;overflow:hidden;isolation:isolate}
.hero:before{display:block!important;z-index:-1;top:-390px;right:-120px;width:820px;height:820px;background:radial-gradient(circle,rgba(104,91,255,.23),transparent 67%)}
.hero:after{display:block!important;z-index:-1;left:8%;bottom:-460px;width:760px;height:760px;background:radial-gradient(circle,rgba(67,211,174,.12),transparent 68%)}
.hero-grid{display:block;width:100%;max-width:none}
.hero-copy{width:100%;max-width:none;padding:0;text-align:center;display:flex;align-items:center;flex-direction:column}
.announcement{padding:7px 12px 7px 7px;border-color:rgba(255,255,255,.15);background:rgba(255,255,255,.055);box-shadow:none;color:#c7cbe0;backdrop-filter:blur(12px)}
.announcement-pill{background:rgba(135,125,255,.19);color:#c5c0ff}
.announcement-arrow{background:rgba(255,255,255,.1);color:#d8d5ff}
.hero-title{max-width:1250px;margin:28px auto 0;font-size:clamp(54px,8.5vw,126px);font-weight:700;line-height:.94;letter-spacing:-.078em;color:#fbfbff}
.hero-title .line-two{display:inline;margin:0}
.hero-title .text-gradient{background:linear-gradient(100deg,#a8a0ff 0%,#ffffff 32%,#9bf2d4 70%,#8f86ff 100%);background-size:220% 100%;-webkit-background-clip:text;background-clip:text;color:transparent;animation:hero-gradient-shift 9s ease-in-out infinite}
.hero-description{max-width:740px;margin:28px auto 0;color:#b8bfd5;font-size:clamp(16px,1.45vw,19px);line-height:1.8}
.hero-actions{justify-content:center;margin-top:31px;gap:13px}
.hero-actions .button{min-height:53px;padding-inline:24px}
.hero-actions .button:not(.button-primary){border-color:rgba(255,255,255,.2);background:rgba(255,255,255,.06);color:#f5f6ff}
.hero-actions .button:not(.button-primary):hover{background:rgba(255,255,255,.12);border-color:rgba(255,255,255,.34)}
.hero-proof{justify-content:center;margin-top:27px}
.hero-proof-icon{border-color:rgba(255,255,255,.15);background:rgba(255,255,255,.06);color:#a9f4d7}
.hero-proof-honest .proof-copy{color:#aeb5cd}
.hero-proof-honest .proof-copy strong{color:#f5f6ff}
.hero-proof-honest .proof-copy span{color:#aeb5cd}
.hero-footnote{justify-content:center;color:#aeb5cd;font-size:10px}
.hero-footnote svg{color:#a9f4d7}
.hero-particle-field{position:relative;width:min(100%,1440px);height:clamp(100px,14vw,180px);margin:24px auto 0;overflow:hidden;mask-image:linear-gradient(90deg,transparent 0%,#000 12%,#000 88%,transparent 100%)}
#panatomics-particles{display:block;width:100%;height:100%}
.hero-particle-caption{bottom:3px;color:#939bb7;font-size:9px;letter-spacing:2.7px}
.trusted{padding:30px 0;border-bottom:1px solid var(--line);background:#fff}
.principles-row{gap:16px 28px}
.principles-row .trusted-copy{font-size:13px;letter-spacing:-.2px}
.principle-chip{padding:9px 12px;border:1px solid #e8eaf2;border-radius:999px;background:#fbfbfe;color:#4e566d;font-size:10px;font-weight:700}
.principle-check{width:19px;height:19px;border-radius:50%;background:#e2fbf1;color:#159b71}
.section{padding:clamp(78px,8vw,128px) 0}
.section-title{font-size:clamp(34px,4.4vw,60px);line-height:1.06;letter-spacing:-.065em;font-weight:700}
.section-label{font-size:10px;letter-spacing:1.8px}
.section-copy{font-size:15px;line-height:1.85;color:#747b91}
.features-head,.expanded-section-heading,.showcase-heading{margin-bottom:42px}
.feature-grid{gap:16px}
.feature-card,.service-suite-card,.quote-card,.trust-card,.resource-card,.price-card,.solution-card{border-radius:22px;border-color:#e7e9f2;box-shadow:0 5px 22px rgba(26,31,65,.025);transition:transform .28s ease,border-color .28s ease,box-shadow .28s ease}
.feature-card{padding:30px;min-height:270px;background:linear-gradient(155deg,#fff,#fcfcff)}
.feature-card:hover,.service-suite-card:hover,.trust-card:hover,.resource-card:hover{transform:translateY(-5px);border-color:rgba(103,92,255,.3);box-shadow:0 22px 48px rgba(31,34,78,.08)}
.feature-icon{width:48px;height:48px;border-radius:15px}
.feature-title{font-size:20px;letter-spacing:-.7px}
.feature-copy{font-size:13px;line-height:1.8;color:#747b91}
.feature-link{font-size:12px}
.service-suite-grid{gap:16px}
.service-suite-card{padding:28px;background:#fff}
.service-suite-card-featured{background:#fff}
.service-suite-photo{border-radius:15px}
.service-suite-number{font-size:9px;letter-spacing:1.4px}
.service-suite-content h3,.service-suite-card h3{font-size:20px;letter-spacing:-.7px;line-height:1.2}
.workflow-visual,.reviews-panel,.contact-prep-panel{border-radius:28px}
.workflow-visual{box-shadow:0 24px 60px rgba(20,23,55,.13)}
.workflow-step{padding:19px 0}
.workflow-step.active{border-radius:16px}
.solution-card{padding:30px}
.quote-card{padding:29px;background:#fff}
.price-card{padding:30px}
.price-card.featured{box-shadow:0 24px 60px rgba(85,73,226,.16);border-color:rgba(103,92,255,.42)}
.faq-question{font-size:14px;letter-spacing:-.2px}
.cta-card{border-radius:28px;box-shadow:0 25px 75px rgba(58,49,167,.18)}
footer{background:#0c1020;color:#f5f6ff}
footer p,footer a{color:#aab2cb}
footer a:hover{color:#fff}
footer .brand-caption{color:#aab2cb}
footer .brand-word{color:#f5f6ff}
footer .footer-bottom{border-color:rgba(255,255,255,.14)}
.lead-modal{border-radius:25px;box-shadow:0 35px 120px rgba(0,0,0,.38)}
.lead-modal-head{padding:34px 34px 23px}
.lead-field input,.lead-field textarea,.lead-field select{min-height:48px;border-radius:12px}
@keyframes hero-gradient-shift{0%,100%{background-position:0% 50%}50%{background-position:100% 50%}}
@media(max-width:900px){
 .site-header,.site-header.scrolled{height:72px}
 .hero{padding:126px 0 52px}
 .hero-title{font-size:clamp(48px,9.8vw,84px);letter-spacing:-.07em}
 .hero-particle-field{height:125px;margin-top:26px}
 .feature-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
 .trusted{padding:26px 0}
}
@media(max-width:620px){
 .site-header,.site-header.scrolled{height:66px}
 .hero{padding:108px 0 38px}
 .announcement{font-size:9px;gap:6px}
 .hero-title{margin-top:23px;font-size:clamp(40px,11.6vw,62px);letter-spacing:-.068em;line-height:1}
 .hero-description{margin-top:20px;font-size:14px;line-height:1.75}
 .hero-actions{width:100%;flex-direction:column;align-items:stretch;gap:10px;margin-top:25px}
 .hero-actions .button{width:100%;min-height:49px}
 .hero-proof{margin-top:22px;gap:9px}
 .hero-particle-field{height:95px;margin-top:20px}
 .hero-particle-caption{font-size:7px;letter-spacing:1.5px}
 .section{padding:70px 0}
 .section-title{font-size:clamp(31px,8.8vw,44px);letter-spacing:-.06em}
 .features-head,.expanded-section-heading,.showcase-heading{margin-bottom:28px}
 .feature-grid,.service-suite-grid,.trust-grid,.resource-grid,.pricing-grid{grid-template-columns:1fr}
 .feature-card,.service-suite-card,.quote-card,.price-card,.solution-card{padding:23px;border-radius:18px}
 .feature-card{min-height:0}
 .principles-row{gap:10px}
 .principles-row .trusted-copy{flex-basis:100%;max-width:none}
 .principle-chip{font-size:9px}
 .lead-modal-head{padding:25px 22px 18px}
 .lead-form{padding:22px}
}
@media(prefers-reduced-motion:reduce){
 .hero-title .text-gradient{animation:none}
 .feature-card,.service-suite-card,.trust-card,.resource-card,.button{transition:none}
}
</style>


<style id="panatomics-typography-refresh">
:root{
 --font-display:"Outfit", "Inter", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
 --font-body:"Inter", "Outfit", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
 --copy-color:#626b82;
 --heading-color:#171a2a;
 --eyebrow-color:#6257e8;
}
html{font-size:16px;text-rendering:optimizeLegibility;-webkit-text-size-adjust:100%}
body{font-family:var(--font-body);font-size:16px;line-height:1.7;letter-spacing:-.012em;color:var(--heading-color)}
h1,h2,h3,h4,h5,h6,.hero-title,.section-title,.feature-title,.service-suite-card h3,.solution-card h3,.price-card h3{
 font-family:var(--font-display);font-weight:650;line-height:1.12;letter-spacing:-.045em;text-wrap:balance;color:var(--heading-color)
}
h1,.hero-title{font-weight:700;letter-spacing:-.065em;line-height:.99}
h2,.section-title{font-weight:680;letter-spacing:-.055em;line-height:1.06}
h3,.feature-title,.service-suite-card h3{font-weight:650;letter-spacing:-.035em;line-height:1.2}
p{max-width:72ch;line-height:1.82;letter-spacing:-.012em;text-wrap:pretty}
.hero-title{max-width:1180px}
.hero-description{max-width:690px;font-size:clamp(16px,1.3vw,19px);line-height:1.9;letter-spacing:-.015em;color:#c2c8da}
.section-title{max-width:900px;margin-inline:auto}
.section-copy,.feature-copy,.service-suite-copy,.solution-copy,.resource-copy,.trust-copy,.quote-copy,.faq-answer,.workflow-copy,.contact-prep-copy p{
 font-size:14px;line-height:1.9;letter-spacing:-.008em;color:var(--copy-color)
}
.section-copy{max-width:700px;margin:18px auto 0;font-size:15px;line-height:1.9}
.section-label,.eyebrow,.kicker,.section-eyebrow{
 display:inline-flex;align-items:center;gap:9px;font-size:10px;font-weight:800;line-height:1.4;letter-spacing:.17em;text-transform:uppercase;color:var(--eyebrow-color)
}
.section-label:before,.eyebrow:before,.section-eyebrow:before{
 content:"";display:inline-block;width:20px;height:1px;background:currentColor;opacity:.65
}
.feature-title{font-size:clamp(18px,1.5vw,22px);line-height:1.22}
.feature-copy{margin-top:10px;max-width:42ch}
.feature-card p,.service-suite-card p,.solution-card p,.resource-card p,.trust-card p,.quote-card p,.price-card p{
 line-height:1.85;max-width:54ch
}
a,button,input,textarea,select{font:inherit}
.button{font-size:12px;font-weight:750;letter-spacing:.005em}
.desktop-nav a{font-size:12px;font-weight:650;letter-spacing:.005em}
.announcement{font-size:10px;letter-spacing:.025em}
.announcement-pill{font-size:9px;font-weight:800;letter-spacing:.08em;text-transform:uppercase}
.hero-proof .proof-copy{font-size:11px;line-height:1.55}
.hero-proof .proof-copy strong{font-weight:750}
.principle-chip{font-size:10px;font-weight:700;line-height:1.4;letter-spacing:.01em}
.stat-value,.metric-value,.outcome-number{font-variant-numeric:tabular-nums;letter-spacing:-.055em;font-weight:700}
.card-label,.feature-tag,.service-suite-number,.resource-category,.quote-role,.price-period,.field-label{
 font-size:10px;font-weight:750;line-height:1.5;letter-spacing:.08em;text-transform:uppercase
}
.quote-card blockquote,.testimonial-quote{font-size:clamp(16px,1.5vw,19px);line-height:1.75;letter-spacing:-.02em;text-wrap:pretty}
.faq-question{font-size:14px;font-weight:700;line-height:1.5;letter-spacing:-.015em}
.faq-answer{font-size:13px;line-height:1.85}
.price-amount,.pricing-price{font-size:clamp(34px,4vw,48px);line-height:1;letter-spacing:-.065em;font-weight:750}
footer p,footer a{font-size:12px;line-height:1.8;letter-spacing:0}
footer h3,footer h4{font-size:12px;letter-spacing:.04em}
.lead-modal h2,.lead-modal-title{font-size:clamp(25px,3vw,34px);line-height:1.1;letter-spacing:-.05em}
.lead-modal p{font-size:13px;line-height:1.8}
input,textarea,select{font-size:14px;line-height:1.5}
::placeholder{color:#9ba2b4;opacity:1}
@media(max-width:760px){
 body{font-size:15px;line-height:1.7}
 .hero-title{line-height:1.02;letter-spacing:-.06em;text-wrap:balance}
 .hero-description{font-size:15px;line-height:1.8}
 .section-title{font-size:clamp(30px,8.4vw,43px);line-height:1.08;letter-spacing:-.05em}
 .section-copy{font-size:14px;line-height:1.85}
 .feature-title{font-size:19px}
 .feature-copy,.section-copy,.service-suite-copy,.solution-copy,.resource-copy,.trust-copy,.quote-copy,.faq-answer{font-size:13px;line-height:1.8}
}
@media(max-width:420px){
 .hero-title{font-size:clamp(37px,11vw,48px)}
 .hero-description{font-size:14px}
 .section-title{font-size:31px}
}
</style>


<style id="panatomics-orange-3d-refresh">
:root{
 --bg:#f5f5f6;
 --surface:#ffffff;
 --surface-soft:#ececee;
 --text:#171719;
 --muted:#69696f;
 --line:#dedee2;
 --primary:#ff6a1a;
 --primary-deep:#e94d08;
 --primary-soft:#fff0e7;
 --shadow:0 24px 70px rgba(16,16,18,.11);
 --orange-glow:rgba(255,106,26,.24);
}
body{background:var(--bg);color:var(--text)}
.site-header{background:rgba(248,248,249,.86);backdrop-filter:blur(22px);border-color:rgba(25,25,28,.08)}
.site-header.scrolled{background:rgba(250,250,251,.9);box-shadow:0 12px 36px rgba(0,0,0,.09)}
.brand-symbol{background:linear-gradient(145deg,#ff8a43,#f04b0b)!important;box-shadow:0 9px 22px rgba(255,106,26,.28)!important}
.brand-word{color:#171719}
.brand-caption{color:#74747b}
.desktop-nav a{color:#55555d}
.desktop-nav a:hover{color:#f05b12}
.button-primary{background:linear-gradient(135deg,#ff7b2b,#f04d0a)!important;box-shadow:0 12px 27px rgba(255,98,22,.26)!important}
.button-primary:hover{box-shadow:0 18px 35px rgba(255,98,22,.36)!important}
.hero{position:relative;isolation:isolate;overflow:hidden;background:#090a0c!important;color:#fff!important}
.hero:before{content:"";position:absolute;z-index:0;inset:-20%;width:auto;height:auto;top:auto;right:auto;left:auto;bottom:auto;background:radial-gradient(ellipse at 50% 38%,rgba(255,95,18,.17),transparent 42%),radial-gradient(ellipse at 10% 80%,rgba(255,255,255,.07),transparent 36%),radial-gradient(ellipse at 90% 18%,rgba(255,106,26,.11),transparent 34%)!important;pointer-events:none}
.hero:after{content:"";position:absolute;z-index:0;inset:0;width:auto;height:auto;left:auto;bottom:auto;background:radial-gradient(ellipse at center,rgba(9,10,12,.22) 0%,rgba(9,10,12,.08) 42%,rgba(9,10,12,.32) 100%),linear-gradient(180deg,rgba(8,9,11,.14),rgba(8,9,11,.28) 68%,#090a0c 100%)!important;pointer-events:none}
.hero-three-canvas{position:absolute!important;inset:0!important;width:100%!important;height:100%!important;z-index:0!important;pointer-events:none;opacity:.9!important;mix-blend-mode:screen}
.hero .container,.hero .hero-grid,.hero .hero-copy,.hero .hero-particle-field{position:relative;z-index:2}
.hero .container{max-width:1500px;width:100%;padding-left:clamp(20px,5vw,84px);padding-right:clamp(20px,5vw,84px)}
.hero-copy{max-width:none!important;width:100%!important}
.hero-title{max-width:1320px!important;color:#fff!important;text-shadow:0 4px 32px rgba(0,0,0,.22)}
.hero-title .text-gradient{background:linear-gradient(100deg,#ffb07b 0%,#ff6a1a 28%,#fff 63%,#bfc0c5 100%)!important;-webkit-background-clip:text!important;background-clip:text!important;color:transparent!important}
.hero-description{color:#d0d0d4!important}
.hero .announcement{background:rgba(255,255,255,.055);border-color:rgba(255,255,255,.17);color:#d8d8dc;box-shadow:0 8px 30px rgba(0,0,0,.12)}
.hero .announcement-pill{background:rgba(255,106,26,.2);color:#ff9a62}
.hero .announcement-arrow{background:rgba(255,255,255,.09);color:#ff9a62}
.hero-actions .button-primary{color:#fff!important}
.hero-actions .button:not(.button-primary){border-color:rgba(255,255,255,.23)!important;background:rgba(255,255,255,.06)!important;color:#fff!important;backdrop-filter:blur(8px)}
.hero-proof-icon{background:rgba(255,106,26,.12)!important;border-color:rgba(255,106,26,.25)!important;color:#ff9a62!important}
.hero-proof .proof-copy,.hero-footnote{color:#c0c0c5!important}
.hero-proof .proof-copy strong{color:#fff!important}
.hero-particle-field{mask-image:linear-gradient(90deg,transparent,#000 9%,#000 91%,transparent);opacity:.8}
.hero-particle-caption{color:#aaaab1!important}
.trusted,.trust-strip{background:#fff}
.section-label,.eyebrow,.kicker,.section-eyebrow{color:#e95410!important}
.section-label:before,.eyebrow:before,.section-eyebrow:before{background:#ff6a1a}
.section-title{color:#171719}
.feature-icon,.service-suite-icon,.solution-icon{background:linear-gradient(145deg,#fff2e9,#ffe1cf)!important;color:#e95410!important;box-shadow:inset 0 1px 0 #fff,0 8px 20px rgba(255,106,26,.08)}
.feature-card,.service-suite-card,.quote-card,.trust-card,.resource-card,.price-card,.solution-card,.showcase-card,.workflow-visual,.reviews-panel,.contact-prep-panel,.cta-card,.lead-modal{
 transform-style:preserve-3d;
}
.feature-card,.service-suite-card,.quote-card,.trust-card,.resource-card,.price-card,.solution-card,.showcase-card{
 border-color:#e5e5e8!important;box-shadow:0 8px 0 rgba(17,17,20,.025),0 16px 38px rgba(17,17,20,.055)!important;
 transition:transform .32s cubic-bezier(.2,.8,.2,1),box-shadow .32s ease,border-color .32s ease!important;
}
.feature-card:hover,.service-suite-card:hover,.quote-card:hover,.trust-card:hover,.resource-card:hover,.solution-card:hover,.showcase-card:hover{
 transform:perspective(1000px) translateY(-7px) rotateX(1.1deg)!important;
 border-color:rgba(255,106,26,.28)!important;
 box-shadow:0 10px 0 rgba(17,17,20,.025),0 28px 55px rgba(17,17,20,.12)!important;
}
.price-card:hover{transform:perspective(1000px) translateY(-5px) rotateX(1deg);box-shadow:0 26px 60px rgba(17,17,20,.12)!important}
.price-card.featured{border-color:rgba(255,106,26,.45)!important;box-shadow:0 9px 0 rgba(255,106,26,.07),0 24px 60px rgba(255,106,26,.11)!important}
.cta-card{background:linear-gradient(135deg,#171719,#28282d 65%,#3a2016)!important;box-shadow:0 26px 65px rgba(17,17,20,.2)!important}
.cta-card h2,.cta-card h3,.cta-card p{color:#fff!important}
.cta-card .button-primary{background:linear-gradient(135deg,#ff8b43,#f04d0a)!important}
footer{background:#090a0c!important;color:#fff!important}
footer p,footer a{color:#b5b5bb!important}
footer a:hover{color:#ff8b43!important}
footer .brand-word{color:#fff!important}
footer .brand-caption{color:#a3a3aa!important}
footer .footer-bottom{border-color:rgba(255,255,255,.13)!important}
.lead-modal{box-shadow:0 35px 120px rgba(0,0,0,.4)!important}
.lead-modal .button-primary{background:linear-gradient(135deg,#ff7b2b,#f04d0a)!important}
@media(max-width:760px){
 .hero .container{padding-left:20px;padding-right:20px}
 .hero-three-canvas{opacity:.68!important}
 .feature-card:hover,.service-suite-card:hover,.quote-card:hover,.trust-card:hover,.resource-card:hover,.solution-card:hover,.showcase-card:hover{transform:translateY(-3px)!important}
}
@media(prefers-reduced-motion:reduce){
 .feature-card,.service-suite-card,.quote-card,.trust-card,.resource-card,.price-card,.solution-card,.showcase-card{transition:none!important}
 .feature-card:hover,.service-suite-card:hover,.quote-card:hover,.trust-card:hover,.resource-card:hover,.solution-card:hover,.showcase-card:hover{transform:none!important}
}
</style>


<style id="panatomics-layout-stability">
*,*::before,*::after{box-sizing:border-box}
html{width:100%;max-width:100%;overflow-x:clip;scroll-behavior:smooth}
body{width:100%;max-width:100%;margin:0;overflow-x:clip}
img,svg,video,canvas,iframe{max-width:100%}
img,video{height:auto}
button,input,textarea,select{max-width:100%}
.container,.site-header .container,footer .container{
 width:min(100% - 48px, 1440px)!important;
 max-width:1440px!important;
 margin-inline:auto!important;
}
main,main section,body>section,footer{min-width:0;max-width:100%}
main section{position:relative;isolation:isolate}
main section>.container,main section .container{min-width:0}
main section img{object-fit:cover}
main .section-title,main h1,main h2,main h3,main p{overflow-wrap:anywhere}
main p{max-width:72ch}
main .section-title{max-width:960px}
main .section-head,main .section-heading,main .section-intro{max-width:100%}
main [class*="grid"],main [class*="row"],main [class*="columns"]{min-width:0}
main [class*="grid"]>* ,main [class*="row"]>* ,main [class*="columns"]>*{min-width:0}
main [class*="grid"] img,main [class*="row"] img{max-width:100%}
.hero{width:100%;max-width:100%;overflow:hidden}
.hero .container{width:min(100% - 48px,1500px)!important;max-width:1500px!important}
.hero-three-canvas{position:absolute!important;inset:0!important;width:100%!important;height:100%!important;max-width:none!important;pointer-events:none}
.hero-particle-field{max-width:100%;overflow:hidden}
.lead-modal-backdrop,#leadModalBackdrop{position:fixed;inset:0;z-index:9999;overflow-y:auto;overscroll-behavior:contain;padding:clamp(12px,3vw,32px)}
.lead-modal{width:min(100%,640px);max-width:100%;max-height:calc(100dvh - 24px);overflow-y:auto;margin:auto}
.lead-modal form,.lead-modal input,.lead-modal textarea,.lead-modal select{width:100%;min-width:0}
footer .footer-grid{min-width:0}
footer a,footer p{overflow-wrap:anywhere}
@media(max-width:1100px){
 .container,.site-header .container,footer .container{width:min(100% - 36px,1440px)!important}
 .hero .container{width:min(100% - 36px,1500px)!important}
}
@media(max-width:760px){
 .container,.site-header .container,footer .container{width:calc(100% - 32px)!important}
 .hero .container{width:calc(100% - 32px)!important}
 main section{overflow-x:clip}
 main section .section-title{max-width:100%;font-size:clamp(30px,7.5vw,44px)}
 main section [class*="grid"]{grid-template-columns:repeat(2,minmax(0,1fr))}
 main section [class*="row"]{flex-wrap:wrap}
 main section [class*="row"]>*{min-width:0}
 .lead-modal-backdrop,#leadModalBackdrop{padding:12px}
 .lead-modal{max-height:calc(100dvh - 24px);border-radius:20px}
}
@media(max-width:560px){
 .container,.site-header .container,footer .container{width:calc(100% - 28px)!important}
 .hero .container{width:calc(100% - 28px)!important}
 main section [class*="grid"]{grid-template-columns:minmax(0,1fr)!important}
 main section [class*="row"]{gap:16px}
 main section [class*="row"]>*{width:100%;max-width:100%}
 main section img{border-radius:14px}
 .hero-title{font-size:clamp(36px,10.6vw,54px)!important;line-height:1.03!important}
 .hero-description{font-size:14px!important}
 .hero-actions{width:100%}
 .hero-actions .button{width:100%}
 .lead-modal-head{padding:22px 18px 16px!important}
 .lead-modal form{padding:18px!important}
}
@media(prefers-reduced-motion:reduce){
 html{scroll-behavior:auto}
}
</style>


<style id="panatomics-section-depth-css">
.pan-3d-section{transform-style:preserve-3d;perspective:1400px}
.pan-3d-content{transform-style:preserve-3d}
.pan-3d-card{position:relative;transform-style:preserve-3d;backface-visibility:hidden;will-change:transform;transition:transform .3s cubic-bezier(.2,.8,.2,1),box-shadow .3s ease}
.pan-3d-card::after{content:"";position:absolute;inset:0;pointer-events:none;border-radius:inherit;background:radial-gradient(circle at var(--pan-glare-x,50%) var(--pan-glare-y,50%),rgba(255,255,255,.19),transparent 48%);opacity:0;transition:opacity .25s ease}
.pan-3d-card:hover::after{opacity:1}
.pan-3d-card>*{transform:translateZ(8px)}
.hero .hero-copy{transform-style:preserve-3d}
@media(max-width:760px){
 .pan-3d-section{perspective:none}
 .pan-3d-card{will-change:auto}
 .pan-3d-card>*{transform:none}
 .pan-3d-card::after{display:none}
}
@media(prefers-reduced-motion:reduce){
 .pan-3d-section,.pan-3d-content,.pan-3d-card{transform:none!important;transition:none!important;perspective:none!important;will-change:auto!important}
 .pan-3d-card>*{transform:none!important}
 .pan-3d-card::after{display:none!important}
}
</style>


<style id="dynamic-service-pricing-styles">
.service-dynamic-grid{grid-template-columns:repeat(3,minmax(0,1fr));align-items:start;gap:22px}
.service-dynamic-card{min-width:0;padding:0;overflow:hidden}
.service-dynamic-photo{height:190px;margin:0;border-radius:0}
.service-dynamic-photo img{width:100%;height:100%;object-fit:cover}
.service-dynamic-icon{width:54px;height:54px;margin:24px 24px 0;font-size:24px;font-weight:800}
.service-dynamic-content{padding:24px}
.service-dynamic-content h3{margin-top:10px}
.service-dynamic-tagline{min-height:50px}
.service-starting-price{display:flex;flex-direction:column;gap:2px;margin:17px 0;padding:13px 15px;border:1px solid var(--line);border-radius:13px;background:var(--surface-soft)}
.service-starting-price span{color:var(--muted);font-size:10px;font-weight:700}
.service-starting-price strong{font-size:24px;line-height:1.3;letter-spacing:-.7px;color:var(--primary)}
.service-plan-list{display:grid;gap:12px;margin-top:20px}
.service-plan-list-heading{font-size:10px;font-weight:800;letter-spacing:1px;text-transform:uppercase;color:var(--muted)}
.service-plan-mini{padding:15px;border:1px solid var(--line);border-radius:14px;background:var(--surface)}
.service-plan-mini-featured{border-color:var(--primary);box-shadow:0 8px 22px rgba(98,88,245,.08)}
.service-plan-mini-top{display:flex;align-items:flex-start;justify-content:space-between;gap:12px}
.service-plan-mini-top>div:first-child{display:flex;align-items:center;gap:7px;flex-wrap:wrap}
.service-plan-mini-top strong{font-size:13px;font-weight:800}
.service-plan-popular{padding:3px 6px;border-radius:5px;background:var(--primary-soft);color:var(--primary);font-size:8px;font-weight:800}
.service-plan-mini-price{text-align:right;white-space:nowrap}
.service-plan-mini-price strong{display:block;font-size:17px;color:var(--text)}
.service-plan-mini-price del{display:block;color:var(--muted);font-size:10px}
.service-plan-mini>p{margin:10px 0 0;color:var(--muted);font-size:11px;line-height:1.7}
.service-plan-meta{display:flex;flex-wrap:wrap;gap:6px;margin-top:11px}
.service-plan-meta span{padding:4px 7px;border-radius:6px;background:var(--surface-soft);color:var(--muted);font-size:9px;font-weight:700}
.service-plan-features{display:grid;gap:7px;margin:13px 0 0;padding:0;list-style:none}
.service-plan-features li{display:flex;align-items:flex-start;gap:7px;font-size:10px;line-height:1.5;color:var(--text)}
.service-plan-features li span{flex-shrink:0;color:#1aa47a;font-weight:900}
.service-plan-features .service-plan-more{color:var(--muted);padding-left:17px}
.service-plan-button{width:100%;margin-top:14px;white-space:normal;text-align:center}
.service-no-plans{margin-top:15px!important}
.service-empty-state{grid-column:1/-1;padding:40px 25px;text-align:center;border:1px dashed var(--line);border-radius:20px;background:var(--surface)}
.service-empty-state h3{margin:15px 0 8px}
.service-empty-state p{color:var(--muted);font-size:13px}
@media(max-width:1100px){.service-dynamic-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:620px){.service-dynamic-grid{grid-template-columns:1fr}.service-dynamic-content{padding:21px}.service-dynamic-photo{height:210px}.service-dynamic-tagline{min-height:0}}

#services .service-pricing-details{margin-top:20px;border-top:1px solid #eee8e5;padding-top:15px}
#services .service-pricing-trigger{display:flex;align-items:center;justify-content:space-between;gap:12px;list-style:none;cursor:pointer;padding:13px 15px;border:1px solid #ffd4c3;border-radius:12px;background:#fff5f0;color:var(--service-orange-dark);font-size:12px;font-weight:800;transition:background .2s,border-color .2s}
#services .service-pricing-trigger::-webkit-details-marker{display:none}
#services .service-pricing-trigger:hover{background:#ffebe2;border-color:#ffb99c}
#services .service-pricing-trigger-icon{display:grid;place-items:center;width:25px;height:25px;border-radius:8px;background:#ff5a16;color:white;font-size:19px;line-height:1;transition:transform .2s}
#services .service-pricing-details.is-open .service-pricing-trigger-icon{transform:rotate(45deg)}
#services .service-pricing-panel[hidden]{display:none!important}
#services .service-pricing-trigger{width:100%;text-align:left;font-family:inherit}
#services .service-pricing-panel{padding-top:3px;animation:service-panel-in .22s ease}
@keyframes service-panel-in{from{opacity:0;transform:translateY(-5px)}to{opacity:1;transform:translateY(0)}}
@media(prefers-reduced-motion:reduce){#services .service-pricing-panel{animation:none}}
</style>

<style id="service-pricing-redesign">
:root{--service-orange:#ff5a16;--service-orange-dark:#ed4b0b;--service-ink:#202024;--service-muted:#77777f;--service-border:#e8e5e3}
#services.service-suite{padding:clamp(58px,7vw,96px) 0;background:#f4f3f2;color:var(--service-ink)}
#services .container{max-width:1320px}
#services .expanded-section-heading{grid-template-columns:minmax(0,1fr) minmax(230px,.65fr);align-items:end;gap:28px;margin-bottom:28px}
#services .section-label{color:var(--service-orange)!important;font-size:10px;letter-spacing:1.5px}
#services .section-label:before{background:var(--service-orange)!important}
#services .section-title{max-width:620px;margin-top:10px;font-size:clamp(30px,3.5vw,48px);line-height:1.08;letter-spacing:-1.8px}
#services .text-gradient{background:none;color:var(--service-orange);-webkit-text-fill-color:var(--service-orange)}
#services .expanded-section-heading .section-copy{max-width:340px;margin:0 0 3px;font-size:12px;line-height:1.7;color:#77777f}
#services .service-dynamic-grid{grid-template-columns:repeat(3,minmax(0,1fr));align-items:stretch;gap:18px}
#services .service-dynamic-card{display:flex;flex-direction:column;min-width:0;min-height:100%;padding:0;overflow:hidden;border:1px solid var(--service-border)!important;border-radius:14px;background:#fff;box-shadow:0 5px 18px rgba(32,25,20,.045)!important;transform:none!important}
#services .service-dynamic-card:hover{border-color:#ffc4a9!important;box-shadow:0 12px 28px rgba(40,25,15,.09)!important;transform:translateY(-3px)!important}
#services .service-dynamic-photo{height:150px;flex-shrink:0;overflow:hidden;background:#f5e8e1}
#services .service-dynamic-photo img{width:100%;height:100%;object-fit:cover;object-position:center}
#services .service-dynamic-icon{width:34px;height:34px;margin:16px 17px 0;border-radius:9px;background:#fff0e8!important;color:var(--service-orange)!important;font-size:16px;box-shadow:none!important}
#services .service-dynamic-content{display:flex;flex:1;flex-direction:column;padding:17px}
#services .service-suite-number{font-size:8px;letter-spacing:1px;color:var(--service-orange)!important;text-transform:uppercase}
#services .service-dynamic-content h3{margin:7px 0 6px;font-size:17px;line-height:1.25;letter-spacing:-.45px;color:#202024}
#services .service-dynamic-tagline{min-height:34px;margin:0;color:#77777f;font-size:10px;line-height:1.6}
#services .service-starting-price{gap:3px;margin:13px 0 2px;padding:10px 12px;border:1px solid #ece9e7;border-radius:8px;background:#f4f3f2}
#services .service-starting-price span{font-size:8px;color:#77777f}
#services .service-starting-price strong{font-size:19px;color:var(--service-orange)!important;letter-spacing:-.4px}
#services .service-plan-list{gap:9px;margin-top:14px}
#services .service-plan-list-heading{font-size:8px;letter-spacing:.9px;color:#77777f}
#services .service-plan-mini{display:flex;flex-direction:column;padding:10px;border:1px solid #e9e6e4;border-radius:9px;background:#fff;box-shadow:0 2px 5px rgba(20,20,20,.025)}
#services .service-plan-mini-featured{border-color:#ff9d72;background:linear-gradient(180deg,#fff 0%,#fffaf7 100%);box-shadow:0 3px 10px rgba(255,90,22,.08)}
#services .service-plan-mini-top{align-items:flex-start;gap:7px}
#services .service-plan-mini-top>div:first-child{gap:5px}
#services .service-plan-mini-top strong{font-size:10px;color:#262326}
#services .service-plan-popular{padding:2px 5px;border-radius:4px;background:#fff0e8;color:var(--service-orange)!important;font-size:7px;font-weight:800}
#services .service-plan-mini-price strong{font-size:13px;color:#252327!important}
#services .service-plan-mini-price del{font-size:8px;color:#929097}
#services .service-plan-mini>p{margin:7px 0 0;font-size:9px;line-height:1.55;color:#77777f}
#services .service-plan-meta{gap:5px;margin-top:7px}
#services .service-plan-meta span{padding:3px 5px;border:1px solid #eee9e6;border-radius:4px;background:#f8f7f6;color:#68666b;font-size:7px}
#services .service-plan-features{gap:5px;margin:8px 0 0}
#services .service-plan-features li{gap:5px;font-size:8px;line-height:1.45;color:#57545a}
#services .service-plan-features li span{color:var(--service-orange)!important;font-weight:900}
#services .service-plan-more{color:var(--service-orange)!important;font-weight:700}
#services .service-plan-button{width:100%;min-height:32px;margin-top:9px;padding:0 9px;border:0;border-radius:6px;background:linear-gradient(135deg,#ff6a1a,#f04b0a)!important;color:#fff!important;font-size:9px;box-shadow:0 4px 10px rgba(255,90,22,.15)}
#services .service-plan-button:hover{background:var(--service-orange-dark)!important;box-shadow:0 6px 15px rgba(255,90,22,.22)}
#services .service-no-plans{margin:12px 0;color:#77777f;font-size:10px}
#services .section-footnote{margin-top:18px;font-size:9px;color:#77777f}
#services .service-empty-state{grid-column:1/-1;padding:38px 20px;border:1px dashed #d8d2ce;border-radius:14px;background:#fff;text-align:center}
#services .service-empty-state h3{margin:12px 0 5px;font-size:18px}
#services .service-empty-state p{margin:0;color:#77777f;font-size:12px}
@media(max-width:1000px){#services .service-dynamic-grid{grid-template-columns:repeat(2,minmax(0,1fr))}#services .expanded-section-heading{grid-template-columns:1fr .75fr}}
@media(max-width:640px){#services.service-suite{padding:55px 0}#services .expanded-section-heading{grid-template-columns:1fr;gap:12px;margin-bottom:22px}#services .expanded-section-heading .section-copy{max-width:100%}#services .section-title{font-size:34px;letter-spacing:-1.2px}#services .service-dynamic-grid{grid-template-columns:1fr;gap:14px}#services .service-dynamic-photo{height:185px}#services .service-dynamic-content{padding:15px}#services .service-dynamic-tagline{min-height:0}#services .service-plan-mini{padding:12px}#services .service-plan-mini-top strong{font-size:11px}#services .service-plan-mini-price strong{font-size:14px}}
</style>



<!-- Responsive, accessibility and technical SEO refinements -->
<style id="panatomics-responsive-seo-refinements">
:root { text-size-adjust: 100%; -webkit-text-size-adjust: 100%; }
html { scroll-padding-top: 100px; }
body { min-width: 320px; overflow-x: clip; }
main, section, header, footer, nav, article, aside { min-width: 0; }
.container { width: min(100% - clamp(28px, 5vw, 72px), var(--max, 1280px)); }
img, picture, video, canvas, svg { max-width: 100%; }
img { height: auto; }
button, input, textarea, select { max-width: 100%; }
pre, code { max-width: 100%; overflow-wrap: anywhere; }
.section-title, .hero-title, .cta-title, .solution-title, h1, h2, h3, p, a, button, li { overflow-wrap: break-word; }
.hero-title { text-wrap: balance; }
.section-title, .cta-title { text-wrap: balance; }
.section-copy, .hero-description { text-wrap: pretty; }
.site-header { padding-inline: 0; }
.header-inner { min-width: 0; }
.desktop-nav { min-width: 0; }
.header-actions { min-width: 0; }
.button { max-width: 100%; white-space: normal; text-align: center; }

/* Common grids should shrink without creating horizontal page scroll. */
.hero-grid, .features-head, .feature-grid, .workflow-grid, .solutions-grid,
.testimonial-grid, .pricing-grid, .faq-layout, .cta-card, .footer-grid,
.showcase-heading, .showcase-grid, .pricing-contact-layout, .principles-row,
.workflow-map, .industry-grid, .industry-cards, .service-grid, .service-cards {
  min-width: 0;
}
.feature-card, .solution-card, .quote-card, .price-card, .showcase-card,
.workflow-visual, .workflow-copy, .faq-intro, .faq-list, .cta-copy,
.cta-actions, .footer-column, .pricing-contact-copy, .pricing-contact-visual {
  min-width: 0;
}

/* Accessible motion and interactive targets. */
button, a, input, textarea, select { touch-action: manipulation; }
@media (hover: none) {
  .feature-card:hover, .solution-card:hover, .quote-card:hover,
  .price-card:hover, .showcase-card:hover, .button:hover { transform: none; }
}
@media (prefers-reduced-motion: reduce) {
  html { scroll-behavior: auto !important; }
  *, *::before, *::after {
    animation-duration: .01ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: .01ms !important;
    scroll-behavior: auto !important;
  }
  .reveal, .reveal-left, .reveal-right { opacity: 1 !important; transform: none !important; }
}

@media (max-width: 900px) {
  .container { width: min(100% - 40px, 760px); }
  .desktop-nav { display: none !important; }
  .menu-toggle { display: grid !important; }
  .header-inner { gap: 12px; }
  .brand { min-width: 0; }
  .hero-grid, .workflow-grid, .pricing-contact-layout, .faq-layout { grid-template-columns: minmax(0, 1fr); }
  .hero-copy { max-width: 100%; }
  .hero-visual, .hero-photo-composition, .workflow-visual, .pricing-contact-visual { width: 100%; max-width: 100%; }
  .showcase-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .showcase-card-large { grid-column: 1 / -1; }
  .feature-grid, .testimonial-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .pricing-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .footer-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .footer-brand { grid-column: 1 / -1; }
  .cta-card { grid-template-columns: minmax(0, 1fr); }
  .cta-actions { width: 100%; max-width: 420px; }
  .trusted-logos { grid-template-columns: repeat(3, minmax(0, 1fr)); }
}

@media (max-width: 620px) {
  html { scroll-padding-top: 78px; }
  .container { width: calc(100% - 32px); }
  .section { padding-block: 64px; }
  .section-sm { padding-block: 48px; }
  .site-header, .site-header.scrolled { height: 66px; }
  .header-inner { gap: 8px; }
  .brand { gap: 8px; }
  .brand-symbol { width: 36px; height: 36px; }
  .brand-word { font-size: 16px; }
  .brand-caption { font-size: 7px; letter-spacing: 1px; }
  .header-actions { gap: 6px; }
  .header-actions .button-primary { min-height: 37px; padding-inline: 10px; font-size: 10px; }
  .theme-toggle, .menu-toggle { width: 36px; height: 36px; }
  .mobile-menu { top: 66px; max-height: calc(100dvh - 66px); overflow-y: auto; padding-inline: 16px; }
  .hero { min-height: 0; padding: 100px 0 48px; }
  .hero-title { font-size: clamp(38px, 10.5vw, 56px); line-height: 1.08; letter-spacing: -2px; }
  .hero-description { font-size: 14px; }
  .hero-actions { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .hero-actions .button { min-width: 0; width: 100%; white-space: normal; }
  .hero-photo-composition { min-height: clamp(300px, 80vw, 390px); }
  .hero-photo-main { right: 36px; }
  .hero-photo-small-top { height: clamp(110px, 31vw, 145px); }
  .hero-photo-small-bottom { height: clamp(110px, 31vw, 145px); }
  .hero-note-card { max-width: calc(100% - 20px); }
  .trusted-logos { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
  .trusted-logo { white-space: normal; text-align: center; }
  .feature-grid, .solutions-grid, .testimonial-grid, .pricing-grid,
  .showcase-grid, .footer-grid { grid-template-columns: minmax(0, 1fr); }
  .showcase-card-large, .footer-brand { grid-column: auto; }
  .feature-card, .solution-card, .quote-card, .price-card { padding: 20px; }
  .solution-card { min-height: 0; }
  .solution-bottom { align-items: flex-start; flex-direction: column; }
  .solution-graphic { opacity: .3; }
  .workflow-visual { padding: 13px; }
  .workflow-metric-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .workflow-metric { min-width: 0; padding: 10px; }
  .workflow-metric-value { font-size: clamp(18px, 5vw, 24px); }
  .workflow-map { grid-template-columns: minmax(0, 1fr); }
  .outcomes { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .outcome { min-width: 0; padding-inline: 8px; }
  .outcome-value { font-size: clamp(23px, 7vw, 30px); }
  .pricing-contact-visual { min-height: 300px; }
  .faq-question { gap: 10px; font-size: 12px; }
  .faq-item.open .faq-answer { max-height: 500px; }
  .cta-section { padding: 10px 0 52px; }
  .cta-card { padding: 28px 20px; gap: 22px; }
  .cta-title { font-size: clamp(29px, 8vw, 36px); }
  .cta-actions { flex-direction: column; max-width: none; }
  .cta-actions .button { width: 100%; }
  .footer-bottom { align-items: flex-start; flex-direction: column; }
  .footer-bottom-links { flex-wrap: wrap; }
  .back-to-top { right: 12px; bottom: 12px; }
  #panChatPanel { right: 8px; width: calc(100vw - 16px); max-width: 420px; }
}

@media (max-width: 380px) {
  .container { width: calc(100% - 26px); }
  .brand-caption { display: none; }
  .header-actions .button-primary { padding-inline: 8px; }
  .hero-title { font-size: 37px; letter-spacing: -1.6px; }
  .hero-actions { grid-template-columns: minmax(0, 1fr); }
  .window-stat-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
  .workflow-metric-grid, .outcomes { grid-template-columns: minmax(0, 1fr); }
  .outcome, .outcome:nth-child(odd) { padding: 0; border-right: 0; }
  .photo-caption { left: 8px; right: 8px; padding: 8px; }
  .mobile-menu-actions { flex-direction: column; }
}
</style>

<style id="panatomics-premium-dark-palette">
:root{color-scheme:dark;--bg:#090d18;--surface:#101727;--surface-soft:#151f32;--text:#f4f7ff;--muted:#a9b7ce;--line:#27364e;--primary:#60a5fa;--primary-deep:#2563eb;--primary-soft:#172d4c;--mint:#143f39;--mint-strong:#34d399;--blue:#60a5fa;--peach:#fb923c;--shadow:0 22px 70px rgba(0,0,0,.35);--pan-readable:#f4f7ff;--pan-readable-muted:#a9b7ce;--pan-3d-shadow:0 22px 48px rgba(0,0,0,.32),0 5px 12px rgba(0,0,0,.2);--pan-3d-shadow-hover:0 32px 65px rgba(0,0,0,.48),0 12px 24px rgba(0,0,0,.28)}
html{color-scheme:dark;background:#090d18}
html[data-theme="dark"]{color-scheme:dark;--bg:#090d18;--surface:#101727;--surface-soft:#151f32;--text:#f4f7ff;--muted:#a9b7ce;--line:#27364e;--primary:#60a5fa;--primary-deep:#3b82f6;--primary-soft:#172d4c;--shadow:0 22px 70px rgba(0,0,0,.35)}
body{background:var(--bg)!important;color:var(--text)!important}
main{background:var(--bg)}
.site-header,.site-header.scrolled{background:rgba(9,13,24,.88)!important;border-color:rgba(96,165,250,.18)!important;box-shadow:0 10px 40px rgba(0,0,0,.18)}
.brand-word,.window-heading,.feature-title,.solution-title,.plan-name,.quote-name,.showcase-copy h3,.workflow-visual-title,.faq-question,.footer-column-title,.modal-title,.faq-contact-title{color:#f4f7ff}
.brand-caption,.section-copy,.feature-copy,.solution-copy,.plan-copy,.quote-role,.showcase-copy p,.pricing-note,.faq-answer,.footer-brand-copy,.footer-links a,.trusted-copy,.hero-description{color:#a9b7ce}
.section,.section-sm,.showcase-section,.contact-prep-section{background:var(--bg)!important}
.trusted,.trust-strip,.site-footer,.pricing-wrap{background:#0d1422!important;border-color:#26364e!important}
.section-title{color:#f4f7ff!important}
.section-label,.eyebrow,.kicker,.section-eyebrow{color:#60a5fa!important}
.section-label:before,.eyebrow:before,.section-eyebrow:before{background:#60a5fa!important}
.text-gradient{background-image:linear-gradient(100deg,#60a5fa 0%,#a5b4fc 38%,#fb923c 70%,#34d399 100%)!important;-webkit-background-clip:text!important;background-clip:text!important;-webkit-text-fill-color:transparent!important;color:transparent!important}
.button-primary{background:linear-gradient(125deg,#2563eb,#60a5fa)!important;border-color:transparent!important;color:#fff!important;box-shadow:0 10px 28px rgba(37,99,235,.28)!important}
.button-primary:hover{box-shadow:0 14px 34px rgba(37,99,235,.4)!important}
.button:not(.button-primary),.theme-toggle,.menu-toggle{background:#121d30!important;border-color:#2c3e59!important;color:#eaf2ff!important}
.button:not(.button-primary):hover,.theme-toggle:hover,.menu-toggle:hover{border-color:#60a5fa!important;color:#93c5fd!important}
.desktop-nav a{color:#c3d0e4!important}.desktop-nav a:hover{color:#60a5fa!important}
.announcement,.feature-card,.service-suite-card,.quote-card,.trust-card,.resource-card,.price-card,.solution-card,.showcase-card,.faq-contact,.contact-prep-panel,.faq-item,.modal,.form-control,.window-stat,.window-panel,.window-table{background:#101827!important;border-color:#27364e!important;color:#edf4ff!important}
.feature-card:hover,.service-suite-card:hover,.quote-card:hover,.trust-card:hover,.resource-card:hover,.price-card:hover,.solution-card:hover,.showcase-card:hover{border-color:rgba(96,165,250,.55)!important;box-shadow:0 26px 65px rgba(0,0,0,.38),0 0 0 1px rgba(96,165,250,.08)!important}
.feature-icon,.service-suite-icon,.solution-icon{background:rgba(96,165,250,.13)!important;color:#60a5fa!important;box-shadow:inset 0 1px 0 rgba(255,255,255,.04),0 8px 24px rgba(96,165,250,.08)!important}
.feature-icon.mint,.activity-dot{background:rgba(52,211,153,.13)!important;color:#34d399!important}
.feature-icon.blue{background:rgba(96,165,250,.14)!important;color:#60a5fa!important}
.feature-icon.peach{background:rgba(251,146,60,.14)!important;color:#fb923c!important}
.feature-icon.gold{background:rgba(250,204,21,.14)!important;color:#facc15!important}
.feature-icon.pink{background:rgba(244,114,182,.14)!important;color:#f472b6!important}
.feature-link,.footer-links a:hover,.social-link:hover{color:#60a5fa!important}
.workflow{background:#080d19!important;color:#f4f7ff!important}.workflow .section-label{color:#93c5fd!important}.workflow .section-copy,.workflow .step-copy,.workflow .workflow-bottom,.workflow .outcome-label,.workflow .workflow-metric-label{color:#a9b7ce!important}.step-number{background:#13203a!important;border-color:#314766!important;color:#93c5fd!important}.workflow-step.active .step-number{background:#2563eb!important;color:#fff!important}.workflow-visual,.workflow-metric,.workflow-chart{background:rgba(16,27,45,.82)!important;border-color:#293a55!important}.workflow-bar{background:linear-gradient(180deg,#60a5fa,#2563eb)!important}.workflow-bar:nth-child(2n){background:linear-gradient(180deg,#6ee7b7,#059669)!important}
.solution-card.primary-solution{background:linear-gradient(145deg,#142743,#101827 72%)!important;color:#f4f7ff!important;border-color:#2c4d72!important}.solution-card.primary-solution .solution-title,.solution-card.primary-solution .solution-copy{color:#f4f7ff!important}.solution-tag,.popular-badge,.announcement-pill{background:rgba(96,165,250,.15)!important;color:#93c5fd!important}
.solution-list svg,.plan-features svg,.pricing-contact-points i{color:#34d399!important}.plan-features li{color:#d8e2f2}.price-card.featured{border-color:#60a5fa!important;box-shadow:0 0 0 1px rgba(96,165,250,.22),0 20px 55px rgba(37,99,235,.13)!important}.pricing-toggle{background:#101827!important;border-color:#27364e!important}.pricing-toggle button{color:#a9b7ce!important}.pricing-toggle button.active{background:#1b3556!important;color:#93c5fd!important}
.cta-card{background:linear-gradient(120deg,#172b49,#172039 56%,#3a2116)!important;border:1px solid rgba(96,165,250,.22)!important}.cta-card .button:not(.secondary){background:#f4f7ff!important;color:#172b49!important}.cta-card .button.secondary{background:rgba(255,255,255,.07)!important;color:#fff!important;border-color:rgba(255,255,255,.2)!important}
.site-footer{background:#070b13!important}.site-footer .brand-word,.site-footer .footer-column-title{color:#f4f7ff!important}.site-footer p,.site-footer a{color:#a9b7ce!important}.footer-bottom{border-color:#27364e!important}
.form-control{background:#0b1220!important;border-color:#2c3e59!important;color:#f4f7ff!important}.form-control::placeholder{color:#71829d!important}.form-control:focus{border-color:#60a5fa!important;box-shadow:0 0 0 3px rgba(96,165,250,.15)!important}.form-label{color:#e5edf9!important}.modal-privacy{color:#9babc4!important}
.faq-question{color:#f4f7ff!important}.faq-plus{background:#142138!important;border-color:#2b3d57!important;color:#93c5fd!important}.faq-item.open .faq-plus{background:rgba(96,165,250,.16)!important;color:#93c5fd!important}.faq-contact{background:#101827!important}
.hero{background-color:#090d18!important}.hero:before{background:radial-gradient(circle,rgba(37,99,235,.2),rgba(37,99,235,0) 68%)!important}.hero:after{background:radial-gradient(circle,rgba(52,211,153,.1),rgba(52,211,153,0) 70%)!important}.hero .announcement{background:rgba(16,24,39,.8)!important;border-color:#2a3b56!important;color:#c7d5e8!important}.hero .announcement-pill{background:rgba(251,146,60,.15)!important;color:#fdba74!important}.hero .announcement-arrow{background:#1a2b45!important;color:#93c5fd!important}.hero-description{color:#c1cde0!important}.hero-proof .proof-copy,.hero-footnote{color:#a9b7ce!important}.hero-proof .proof-copy strong{color:#f4f7ff!important}
.window-top,.window-content,.window-stat,.window-panel,.window-table{background:#0f1727!important}.window-stat-label,.window-panel-sub{color:#94a7c2!important}.window-stat-value,.window-heading,.window-panel-head,.window-table-head{color:#f4f7ff!important}.window-stat-foot,.float-positive{color:#34d399!important}.window-status{background:#14533f!important}.window-skeleton,.window-budget,.activity-line{background:#233149!important}.float-icon{background:rgba(52,211,153,.16)!important;color:#6ee7b7!important}.float-icon.purple{background:rgba(96,165,250,.15)!important;color:#93c5fd!important}.floating-card{background:#101827!important;border-color:#293a55!important;color:#f4f7ff!important}.float-label{color:#a9b7ce!important}
.photo-caption,.photo-tag,.pricing-image-note{background:rgba(13,20,34,.94)!important;color:#f4f7ff!important;border-color:rgba(255,255,255,.14)!important}.photo-caption strong,.photo-tag,.pricing-image-note strong{color:#f4f7ff!important}.photo-caption small,.hero-note-card small,.pricing-image-note small{color:#a9b7ce!important}.hero-note-card{background:#101827!important;border-color:#27364e!important;color:#f4f7ff!important}.hero-note-icon{background:rgba(52,211,153,.14)!important;color:#34d399!important}.photo-tag-dot{background:#34d399!important}
.principles-row .trusted-copy,.principle-chip{color:#d8e4f4!important}.principle-check{background:rgba(96,165,250,.14)!important;color:#93c5fd!important}.showcase-eyebrow{color:#fb923c!important}.showcase-number{background:rgba(9,13,24,.78)!important;color:#fff!important}.showcase-disclaimer,.section-footnote{color:#91a2bc!important}.pricing-contact-points span{color:#dce7f6!important}.pricing-contact-points i{background:rgba(52,211,153,.14)!important;color:#34d399!important}
.contact-prep-panel{background:linear-gradient(135deg,#111b2d,#14243b)!important;border-color:#2b4667!important}.contact-prep-symbol{color:#60a5fa!important}.back-to-top,.toast{background:#101827!important;border-color:#27364e!important;color:#f4f7ff!important}.toast-title{color:#f4f7ff!important}.toast-copy{color:#a9b7ce!important}.toast-icon{background:rgba(96,165,250,.15)!important;color:#93c5fd!important}.mobile-menu{background:#0d1422!important;border-color:#27364e!important}.mobile-menu a{color:#eaf2ff!important;border-color:#27364e!important}
::selection{background:rgba(96,165,250,.35);color:#fff}a:focus-visible,button:focus-visible,input:focus-visible,textarea:focus-visible{outline-color:#60a5fa!important}
@media(prefers-reduced-motion:reduce){*,*:before,*:after{scroll-behavior:auto!important;animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important}}
</style>

<style id="panatomics-performance-branding">
.footer-brand-logo-link{display:inline-flex;align-items:center;min-height:44px}
.footer-brand-logo{display:block;width:180px;height:39px;max-width:100%;object-fit:contain;object-position:left center}
@media(max-width:620px){.footer-brand-logo{width:165px;height:auto}}
</style>

<style id="panatomics-route-directory-styles">
.pan-route-directory{position:relative;overflow:hidden;background:var(--surface-soft)}
.pan-route-heading{display:grid;grid-template-columns:1fr minmax(260px,.65fr);align-items:end;gap:40px;margin-bottom:38px}
.pan-route-heading .section-copy{margin:0 0 5px}
.pan-route-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:15px}
.pan-route-card{min-width:0;padding:25px;border:1px solid var(--line);border-radius:19px;background:var(--surface);transition:transform .25s,border-color .25s,box-shadow .25s}
.pan-route-card:hover{transform:translateY(-5px);border-color:color-mix(in srgb,var(--primary) 40%,var(--line));box-shadow:var(--shadow)}
.pan-route-kicker{display:block;color:var(--primary);font-size:9px;font-weight:900;letter-spacing:1.4px;text-transform:uppercase}
.pan-route-card h3,.pan-route-legal h3,.pan-route-workspace h3{margin:13px 0 0;font-family:"Space Grotesk","Outfit",sans-serif;font-size:19px;font-weight:800;letter-spacing:-.6px}
.pan-route-card p,.pan-route-workspace p{margin:9px 0 0;color:var(--muted);font-size:11px;line-height:1.8}
.pan-route-links{display:grid;gap:0;margin-top:17px}
.pan-route-links a{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:10px 0;border-top:1px solid var(--line);font-size:11px;font-weight:700;transition:color .2s}
.pan-route-links a:hover,.pan-route-legal-links a:hover,.pan-route-admin-links a:hover{color:var(--primary)}
.pan-route-links a span{color:var(--primary);font-size:14px}
.pan-route-legal{display:flex;align-items:center;justify-content:space-between;gap:25px;margin-top:17px;padding:23px 25px;border:1px solid var(--line);border-radius:18px;background:var(--surface)}
.pan-route-legal h3{margin-top:6px;font-size:16px}
.pan-route-legal-links{display:flex;flex-wrap:wrap;gap:10px 19px}
.pan-route-legal-links a{color:var(--muted);font-size:11px;font-weight:700}
.pan-route-workspace{display:grid;grid-template-columns:1fr 1fr;gap:30px;margin-top:17px;padding:30px;border:1px solid var(--line);border-radius:20px;background:var(--surface)}
.pan-route-workspace h3{font-size:23px}
.pan-route-workspace-actions{display:flex;flex-wrap:wrap;gap:9px;margin-top:19px}
.pan-route-workspace-actions .button{min-height:40px;font-size:10px}
.pan-route-admin{padding-left:28px;border-left:1px solid var(--line)}
.pan-route-admin h4{margin:0 0 13px;font-family:"Space Grotesk","Outfit",sans-serif;font-size:13px;font-weight:800}
.pan-route-admin-links{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:9px 14px}
.pan-route-admin-links a{color:var(--muted);font-size:10px;font-weight:700;transition:color .2s}
.pan-route-admin>p{font-size:9px}
.pan-route-reference{margin-top:17px;border:1px solid var(--line);border-radius:17px;background:var(--surface);overflow:hidden}
.pan-route-reference>summary{display:flex;align-items:center;justify-content:space-between;gap:15px;padding:20px 23px;cursor:pointer;list-style:none;font-size:12px;font-weight:800}
.pan-route-reference>summary::-webkit-details-marker{display:none}
.pan-route-reference>summary:after{content:"+";display:grid;place-items:center;width:27px;height:27px;border-radius:8px;background:var(--primary-soft);color:var(--primary);font-size:18px}
.pan-route-reference[open]>summary:after{content:"−"}
.pan-route-reference-content{display:grid;gap:27px;padding:0 23px 25px}
.pan-route-reference-group h3{margin:0 0 12px;font-family:"Space Grotesk","Outfit",sans-serif;font-size:15px;font-weight:800}
.pan-route-table-wrap{width:100%;overflow-x:auto;border:1px solid var(--line);border-radius:11px}
.pan-route-table{width:100%;min-width:620px;border-collapse:collapse;text-align:left}
.pan-route-table th,.pan-route-table td{padding:10px 12px;border-bottom:1px solid var(--line);vertical-align:top;font-size:10px}
.pan-route-table th{background:var(--surface-soft);color:var(--muted);font-size:9px;font-weight:900;letter-spacing:.6px;text-transform:uppercase}
.pan-route-table td:first-child{font-weight:800;color:var(--primary);white-space:nowrap}
.pan-route-table td:nth-child(2){font-family:ui-monospace,SFMono-Regular,Menlo,monospace;overflow-wrap:anywhere}
.pan-route-table tr:last-child td{border-bottom:0}
.pan-route-reference-note{margin:12px 0 0;color:var(--muted);font-size:10px;line-height:1.8}
@media(max-width:1050px){.pan-route-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:760px){.pan-route-heading{grid-template-columns:1fr;gap:13px}.pan-route-legal{align-items:flex-start;flex-direction:column}.pan-route-workspace{grid-template-columns:1fr}.pan-route-admin{padding:23px 0 0;border-left:0;border-top:1px solid var(--line)}}
@media(max-width:520px){.pan-route-grid{grid-template-columns:1fr}.pan-route-card{padding:21px}.pan-route-legal,.pan-route-workspace{padding:22px}.pan-route-admin-links{grid-template-columns:1fr 1fr}.pan-route-reference>summary{padding:17px}.pan-route-reference-content{padding:0 15px 18px}.pan-route-workspace-actions .button{flex:1}}
</style>


<style id="panatomics-navigation-refresh">
#panatomics-header{--ph-ease:cubic-bezier(.22,.8,.25,1)}
#panatomics-header .pan-hdr-links{gap:2px}
#panatomics-header .pan-hdr-links> a,#panatomics-header .pan-hdr-nav-trigger{padding:10px 11px;font-size:12px}
#panatomics-header .pan-hdr-nav-item:focus-within .pan-hdr-mega-menu{opacity:1;visibility:visible;transform:translateX(-50%) translateY(0);pointer-events:auto}
#panatomics-header .pan-hdr-mega-menu{width:min(650px,calc(100vw - 40px));top:calc(100% - 1px);padding-top:14px;transition:opacity .22s ease,visibility .22s ease,transform .22s var(--ph-ease)}
#panatomics-header .pan-hdr-mega-inner{padding:22px 24px;border-radius:16px;box-shadow:0 24px 65px rgba(15,23,42,.18)}
#panatomics-header .pan-hdr-mega-wide{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:22px 34px}
#panatomics-header .pan-hdr-service-group{gap:4px}
#panatomics-header .pan-hdr-service-group a{padding:9px 10px;font-size:12px;border-radius:8px}
#panatomics-header .pan-hdr-service-group a:hover,#panatomics-header .pan-hdr-service-group a:focus-visible{background:#eef2ff;color:#4338ca;transform:translateX(3px)}
#panatomics-header .pan-hdr-mobile{max-height:calc(100dvh - 110px);overflow-y:auto;overscroll-behavior:contain}
#panatomics-header .pan-hdr-mobile nav{gap:4px;padding:12px}
#panatomics-header .pan-hdr-mobile nav>a,#panatomics-header .pan-hdr-mobile summary{display:flex;align-items:center;justify-content:space-between;padding:12px 14px;border-radius:9px;font-size:14px;color:#3730a3;cursor:pointer}
#panatomics-header .pan-hdr-mobile details{border-bottom:1px solid #edf0f5}
#panatomics-header .pan-hdr-mobile details[open]>summary{background:#eef2ff;color:#3730a3}
#panatomics-header .pan-hdr-mobile details[open]>summary span{transform:rotate(45deg)}
#panatomics-header .pan-hdr-mobile summary span{transition:transform .2s ease}
#panatomics-header .pan-hdr-mobile-sub{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:2px;padding:4px 8px 12px;animation:phSubIn .2s ease both}
#panatomics-header .pan-hdr-mobile-sub a{padding:9px 10px;border-radius:7px;color:#64748b;font-size:12px;opacity:1;transform:none;animation:none}
#panatomics-header .pan-hdr-mobile-sub a:hover{background:#f1f5f9;color:#4338ca}
@keyframes phSubIn{from{opacity:0;transform:translateY(-5px)}to{opacity:1;transform:translateY(0)}}
.pan-route-directory{padding-top:48px!important;padding-bottom:58px!important}
.pan-route-heading{display:flex;align-items:flex-end;justify-content:space-between;gap:30px;margin-bottom:25px}
.pan-route-plain-grid{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:26px;padding:25px 0;border-top:1px solid var(--line);border-bottom:1px solid var(--line)}
.pan-route-plain-group{display:flex;flex-direction:column;align-items:flex-start;gap:10px;min-width:0}
.pan-route-plain-group>span{color:var(--primary);font-size:9px;font-weight:800;letter-spacing:1.2px;text-transform:uppercase}
.pan-route-plain-group h3{margin:0 0 5px;font-family:"Space Grotesk","Outfit",sans-serif;font-size:15px;font-weight:800}
.pan-route-plain-group a{color:var(--muted);font-size:11px;line-height:1.5;transition:color .18s ease,transform .18s ease}
.pan-route-plain-group a:hover{color:var(--primary);transform:translateX(3px)}
@media(max-width:1100px){.pan-route-plain-grid{grid-template-columns:repeat(3,minmax(0,1fr))}#panatomics-header .pan-hdr-links> a,#panatomics-header .pan-hdr-nav-trigger{padding-inline:7px;font-size:11px}}
@media(max-width:760px){.pan-route-directory{padding-top:34px!important}.pan-route-heading{display:block}.pan-route-heading .section-copy{margin-top:12px}.pan-route-plain-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:23px 18px}}
@media(max-width:420px){.pan-route-plain-grid{grid-template-columns:1fr 1fr;gap:20px 13px}.pan-route-plain-group h3{font-size:13px}.pan-route-plain-group a{font-size:10px}#panatomics-header .pan-hdr-mobile-sub{grid-template-columns:1fr}}
@media(prefers-reduced-motion:reduce){#panatomics-header *,#panatomics-header *:before,#panatomics-header *:after,.pan-route-plain-group a{animation:none!important;transition:none!important;scroll-behavior:auto!important}}
</style>


<style id="panatomics-cardless-editorial-system">
:root{--editorial-line:color-mix(in srgb,var(--line) 82%,transparent)}
.feature-card,.pt-card,.trust-card,.operations-card,.pan-cs-card,.resource-card,.price-card,.quote-card,.showcase-card,.solution-card,.faq-contact,.workflow-visual,.window-panel,.window-table,.window-stat,.testimonial-card,.service-card,.industry-card,.portfolio-card,.blog-card,.team-card,.case-study-card{border:0!important;border-radius:0!important;box-shadow:none!important;background:transparent!important}
.feature-card,.pt-card,.trust-card,.operations-card,.pan-cs-card,.resource-card,.price-card,.quote-card,.solution-card{position:relative;transform:none!important;transition:background .25s ease,color .25s ease,border-color .25s ease!important}
.feature-card:after,.feature-card:before,.solution-card:before,.solution-card:after{display:none!important}
.feature-grid,.pt-grid,.trust-grid,.operations-grid,.pan-cs-grid,.resource-grid,.pricing-grid,.testimonial-grid,.solutions-grid{gap:0!important;align-items:stretch}
.feature-card,.pt-card,.trust-card,.operations-card,.pan-cs-card,.resource-card,.price-card,.quote-card,.solution-card{padding:clamp(20px,2.4vw,34px)!important;border-bottom:1px solid var(--editorial-line)!important}
.feature-card:hover,.pt-card:hover,.trust-card:hover,.operations-card:hover,.pan-cs-card:hover,.resource-card:hover,.price-card:hover,.quote-card:hover,.solution-card:hover{transform:none!important;background:var(--surface-soft)!important;box-shadow:none!important}
.feature-card:nth-child(3n+1),.trust-card:nth-child(odd),.operations-card:nth-child(odd),.pan-cs-card:nth-child(odd),.resource-card:nth-child(odd),.quote-card:nth-child(odd){border-right:1px solid var(--editorial-line)!important}
.feature-icon,.trust-icon,.operations-illustration,.handover-illustration,.followup-illustration,.resource-art{border-radius:12px!important}
.feature-title,.showcase-copy h3,.resource-card h3,.operations-card h3,.trust-card h3{letter-spacing:-.6px}
.showcase-card{display:grid;grid-template-columns:minmax(180px,.78fr) 1fr;align-items:center;border-bottom:1px solid var(--editorial-line)!important;overflow:visible!important}
.showcase-card:nth-child(even){grid-template-columns:1fr minmax(180px,.78fr)}
.showcase-card:nth-child(even) .showcase-image{order:2}
.showcase-image,.showcase-card-large .showcase-image{height:100%;min-height:230px;border-radius:0!important}
.showcase-copy{padding:clamp(22px,3vw,42px)!important}
.price-card{display:grid;grid-template-columns:minmax(150px,1fr) minmax(120px,.7fr) minmax(150px,.9fr);align-items:center;gap:20px}
.price-card .plan-button{width:auto;margin-top:0}
.price-card .plan-divider{display:none}
.price-card .plan-features{grid-column:1/-1;display:grid;grid-template-columns:repeat(3,minmax(0,1fr));padding-top:15px;border-top:1px solid var(--editorial-line)}
.popular-badge{position:static;display:inline-flex;margin-bottom:10px}
.quote-card{display:flex;flex-direction:column}
.quote-person{margin-top:auto}
.pan-route-plain-grid{gap:0!important}
.pan-route-plain-grid>*{border-bottom:1px solid var(--editorial-line);padding:15px 8px}
.cta-card{border-radius:24px}
.faq-list,.faq-item{border-color:var(--editorial-line)}
.faq-contact{border-top:1px solid var(--editorial-line)!important;padding:20px 0!important}
.footer-column-title{padding-bottom:10px;border-bottom:1px solid var(--editorial-line)}
.footer-links a{width:fit-content;padding:3px 0}
@media(max-width:900px){.showcase-card,.showcase-card:nth-child(even){grid-template-columns:1fr}.showcase-card:nth-child(even) .showcase-image{order:0}.showcase-image,.showcase-card-large .showcase-image{height:250px}.price-card{grid-template-columns:1fr 1fr}.price-card .plan-features{grid-column:1/-1}.price-card .plan-button{grid-column:1/-1;width:100%}}
@media(max-width:620px){.feature-grid,.pt-grid,.trust-grid,.operations-grid,.pan-cs-grid,.resource-grid,.pricing-grid,.testimonial-grid,.solutions-grid{grid-template-columns:1fr!important}.feature-card,.pt-card,.trust-card,.operations-card,.pan-cs-card,.resource-card,.price-card,.quote-card,.solution-card{border-right:0!important;padding:22px 4px!important}.price-card{display:flex;align-items:stretch;gap:8px}.price-card .plan-features{grid-template-columns:1fr 1fr;width:100%}.showcase-card{border-bottom:1px solid var(--editorial-line)!important}.showcase-image,.showcase-card-large .showcase-image{height:220px;min-height:220px}.showcase-copy{padding:22px 4px 28px!important}.cta-card{border-radius:18px}}
@media(prefers-reduced-motion:reduce){.feature-card,.pt-card,.trust-card,.operations-card,.pan-cs-card,.resource-card,.price-card,.quote-card,.solution-card,.showcase-card{transition:none!important}}
</style>


<style id="panatomics-navigation-polish">
#panatomics-header .pan-hdr-dock{background:rgba(255,255,255,.97);border:1px solid rgba(79,70,229,.12);box-shadow:0 10px 35px rgba(32,35,85,.09);backdrop-filter:blur(22px) saturate(180%)}
#panatomics-header .pan-hdr-links{gap:clamp(3px,.45vw,8px)}
#panatomics-header .pan-hdr-links> a,#panatomics-header .pan-hdr-nav-trigger{position:relative;display:inline-flex;align-items:center;gap:8px;padding:11px 12px;border-radius:11px;color:#34306f;font-size:12.5px;font-weight:800;letter-spacing:-.12px;line-height:1.2;transition:color .22s ease,background .22s ease,transform .22s ease,box-shadow .22s ease}
#panatomics-header .pan-hdr-links> a:before,#panatomics-header .pan-hdr-nav-trigger:before{content:"";position:absolute;left:12px;right:12px;bottom:5px;height:2px;border-radius:4px;background:linear-gradient(90deg,#6258f5,#38c99b);transform:scaleX(0);transform-origin:left;transition:transform .25s ease}
#panatomics-header .pan-hdr-links> a:hover,#panatomics-header .pan-hdr-nav-trigger:hover,#panatomics-header .pan-hdr-nav-item:focus-within>.pan-hdr-nav-trigger{color:#4f46e5;background:linear-gradient(135deg,rgba(98,88,245,.12),rgba(55,201,154,.08));box-shadow:inset 0 0 0 1px rgba(98,88,245,.08);transform:translateY(-1px)}
#panatomics-header .pan-hdr-links> a:hover:before,#panatomics-header .pan-hdr-nav-trigger:hover:before,#panatomics-header .pan-hdr-nav-item:focus-within>.pan-hdr-nav-trigger:before{transform:scaleX(1)}
#panatomics-header .pan-hdr-nav-trigger>span{display:inline-block;width:7px;height:7px;margin-left:1px;border-right:1.8px solid currentColor;border-bottom:1.8px solid currentColor;font-size:0;line-height:0;transform:rotate(45deg) translateY(-2px);transition:transform .24s ease,color .24s ease;opacity:.78}
#panatomics-header .pan-hdr-nav-item:hover>.pan-hdr-nav-trigger>span,#panatomics-header .pan-hdr-nav-item:focus-within>.pan-hdr-nav-trigger>span{transform:rotate(225deg) translate(-1px,-1px);color:#6258f5;opacity:1}
#panatomics-header .pan-hdr-nav-item{align-self:stretch}
#panatomics-header .pan-hdr-mega-menu{top:calc(100% - 1px);left:50%;width:min(570px,calc(100vw - 40px));padding-top:15px;transform:translateX(-50%) translateY(12px);opacity:0;visibility:hidden;pointer-events:none;transition:opacity .22s ease,transform .28s cubic-bezier(.2,.8,.2,1),visibility .22s ease}
#panatomics-header .pan-hdr-nav-item:hover>.pan-hdr-mega-menu,#panatomics-header .pan-hdr-nav-item:focus-within>.pan-hdr-mega-menu{opacity:1;visibility:visible;pointer-events:auto;transform:translateX(-50%) translateY(0)}
#panatomics-header .pan-hdr-mega-inner{display:grid;grid-template-columns:1fr 1fr;gap:22px;padding:23px 24px 16px;border:1px solid rgba(98,88,245,.14);border-radius:18px;background:rgba(255,255,255,.985);box-shadow:0 24px 65px rgba(24,28,74,.18);position:relative;overflow:hidden}
#panatomics-header .pan-hdr-mega-inner:before{content:"";position:absolute;left:0;right:0;top:0;height:3px;background:linear-gradient(90deg,#6258f5,#37c99a,#7ca9ff)}
#panatomics-header .pan-hdr-service-group{gap:3px;min-width:0}
#panatomics-header .pan-hdr-menu-heading{padding:3px 10px 11px;color:#5146d8;font-size:10px;font-weight:900;letter-spacing:1.1px}
#panatomics-header .pan-hdr-service-group a{position:relative;padding:9px 11px;border-radius:9px;color:#46506a;font-size:12px;font-weight:650;transition:color .18s ease,background .18s ease,transform .18s ease}
#panatomics-header .pan-hdr-service-group a:after{content:"↗";position:absolute;right:12px;color:#8b86e9;opacity:0;transform:translate(-4px,4px);transition:opacity .18s ease,transform .18s ease}
#panatomics-header .pan-hdr-service-group a:hover{color:#4f46e5;background:linear-gradient(90deg,#f0efff,#f5fbf9);transform:translateX(3px)}
#panatomics-header .pan-hdr-service-group a:hover:after{opacity:1;transform:translate(0,0)}
#panatomics-header .pan-hdr-service-all{grid-column:1/-1;margin-top:2px;padding:13px 10px 3px;border-top:1px solid #ececf7;color:#5146d8;font-size:12px;font-weight:850}
#panatomics-header .pan-hdr-service-all span{display:grid;place-items:center;width:25px;height:25px;border-radius:8px;background:#efeeff;transition:transform .2s ease,background .2s ease}
#panatomics-header .pan-hdr-service-all:hover span{transform:translate(3px,-2px);background:#e2e0ff}
#panatomics-header .pan-hdr-links> a:focus-visible,#panatomics-header .pan-hdr-nav-trigger:focus-visible,#panatomics-header .pan-hdr-service-group a:focus-visible{outline:3px solid rgba(98,88,245,.35);outline-offset:3px}
@media(min-width:961px) and (max-width:1250px){#panatomics-header .pan-hdr-brand{margin-right:8px}#panatomics-header .pan-hdr-links{gap:1px}#panatomics-header .pan-hdr-links> a,#panatomics-header .pan-hdr-nav-trigger{padding:10px 7px;font-size:11px;gap:6px}}
@media(max-width:960px){#panatomics-header .pan-hdr-links{display:none}#panatomics-header .pan-hdr-mega-menu{display:none}}
@media(prefers-reduced-motion:reduce){#panatomics-header .pan-hdr-links> a,#panatomics-header .pan-hdr-nav-trigger,#panatomics-header .pan-hdr-mega-menu,#panatomics-header .pan-hdr-service-group a,#panatomics-header .pan-hdr-nav-trigger>span{transition:none!important}}
</style>

</head>
<body>

@php
    $landingAuthenticated = auth()->check();
    $landingUser = auth()->user();
    $landingPrimaryUrl = $landingAuthenticated ? url('/dashboard') : (Route::has('register') ? route('register') : url('/login'));
    $landingPrimaryLabel = $landingAuthenticated ? 'Dashboard' : 'Start free';
    $landingLoginUrl = Route::has('login') ? route('login') : url('/login');
    $landingProfileUrl = Route::has('profile.edit') ? route('profile.edit') : url('/dashboard');
    $landingUserName = trim($landingUser?->name ?? 'User');
    $landingUserInitial = mb_strtoupper(mb_substr($landingUserName !== '' ? $landingUserName : 'U', 0, 1));
@endphp

<header id="patrozen-navigation" aria-label="Website header">
    <div class="ptz-bar">
        <a class="ptz-brand" href="{{ url('/') }}" aria-label="Patrozen home">
            <img class="ptz-logo" src="{{ asset('images/patrozen-logo.svg') }}?v=1" alt="PATROZEN" width="620" height="121" fetchpriority="high">
        </a>
        <nav class="ptz-links" id="ptz-primary-nav" aria-label="Primary navigation">
            <a href="{{ url('/') }}" aria-current="page">Home</a>
            <details class="ptz-dropdown"><summary>Services <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></summary><div class="ptz-dropdown-panel"><div class="ptz-mega-intro"><span class="ptz-eyebrow">BUILD. LAUNCH. SCALE.</span><strong class="ptz-mega-title">Technology that moves your business forward.</strong><p>Explore our development capabilities and compare plans.</p><a class="ptz-mega-cta" href="#services">Compare all services <svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 19 19 5M8 5h11v11"/></svg></a></div><div class="ptz-mega-grid"><a class="ptz-mega-card" href="#services"><span class="ptz-mega-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m8 6-6 6 6 6m8-12 6 6-6 6m-2-15-4 18"/></svg></span><span><strong>Website development</strong><small>Explore website development plans</small></span></a><a class="ptz-mega-card" href="#services"><span class="ptz-mega-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="6" y="2" width="12" height="20" rx="3"/><path d="M10 18h4"/></svg></span><span><strong>Mobile app development</strong><small>Explore mobile application plans</small></span></a><a class="ptz-mega-card" href="#services"><span class="ptz-mega-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 8h18l-1 13H4L3 8Zm5 0V6a4 4 0 0 1 8 0v2"/></svg></span><span><strong>Shopify &amp; e-commerce</strong><small>Explore online store development plans</small></span></a><a class="ptz-mega-card" href="#contact"><span class="ptz-mega-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11a8 8 0 0 1-8 8H6l-3 3v-8a9 9 0 1 1 18-3Z"/></svg></span><span><strong>Custom project enquiry</strong><small>Discuss your specific requirements</small></span></a></div></div></details>
<details class="ptz-dropdown"><summary>Solutions <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></summary><div class="ptz-dropdown-panel"><div class="ptz-mega-intro"><span class="ptz-eyebrow">SMARTER BUSINESS</span><strong class="ptz-mega-title">Connect your work. Accelerate growth.</strong><p>Explore ways to simplify business operations and collaborate better.</p><a class="ptz-mega-cta" href="#contact">Discuss your requirements <svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 19 19 5M8 5h11v11"/></svg></a></div><div class="ptz-mega-grid"><a class="ptz-mega-card" href="#client-relationships"><span class="ptz-mega-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="7" r="3"/><path d="M3 20v-2a6 6 0 0 1 12 0v2M16 4a3 3 0 0 1 0 6m5 10v-2a5 5 0 0 0-3-4"/></svg></span><span><strong>Client relationships</strong><small>Manage leads and client conversations</small></span></a><a class="ptz-mega-card" href="#operations"><span class="ptz-mega-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg></span><span><strong>Business operations</strong><small>Coordinate work and automate processes</small></span></a><a class="ptz-mega-card" href="#roles"><span class="ptz-mega-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3 9 5-9 5-9-5 9-5Zm-9 9 9 5 9-5m-18 5 9 5 9-5"/></svg></span><span><strong>Team management</strong><small>Clear responsibilities and collaboration</small></span></a><a class="ptz-mega-card" href="#outcomes"><span class="ptz-mega-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v18h18M7 15l5-5 4 3 5-7"/></svg></span><span><strong>Performance &amp; growth</strong><small>Track meaningful business outcomes</small></span></a></div></div></details>
<details class="ptz-dropdown"><summary>Company <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></summary><div class="ptz-dropdown-panel"><div class="ptz-mega-intro"><span class="ptz-eyebrow">MEET PATROZEN</span><strong class="ptz-mega-title">Technology with a purpose.</strong><p>Discover our approach, resources and the way we work.</p><a class="ptz-mega-cta" href="#contact">Get in touch <svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 19 19 5M8 5h11v11"/></svg></a></div><div class="ptz-mega-grid"><a class="ptz-mega-card" href="#manifesto"><span class="ptz-mega-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3 9 5-9 5-9-5 9-5Zm-9 9 9 5 9-5m-18 5 9 5 9-5"/></svg></span><span><strong>About our approach</strong><small>What drives our work</small></span></a><a class="ptz-mega-card" href="#testimonials"><span class="ptz-mega-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="7" r="3"/><path d="M3 20v-2a6 6 0 0 1 12 0v2M16 4a3 3 0 0 1 0 6m5 10v-2a5 5 0 0 0-3-4"/></svg></span><span><strong>Client experiences</strong><small>Trust and partnerships</small></span></a><a class="ptz-mega-card" href="#resources"><span class="ptz-mega-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v16M3 4h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5v15h-5a4 4 0 0 0-4 2 4 4 0 0 0-4-2H3V4Z"/></svg></span><span><strong>Resources</strong><small>Ideas for better business workflows</small></span></a><a class="ptz-mega-card" href="#questions"><span class="ptz-mega-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11a8 8 0 0 1-8 8H6l-3 3v-8a9 9 0 1 1 18-3Z"/></svg></span><span><strong>FAQs</strong><small>Answers to common questions</small></span></a></div></div></details>
            <a href="#contact">Contact</a>
            <div class="ptz-mobile-actions">
                @auth
                    <a class="ptz-secondary" href="{{ route('dashboard') }}">Dashboard</a>
                @else
                    <a class="ptz-secondary" href="{{ $landingLoginUrl }}">Client login</a>
                @endauth
                <a class="ptz-cta" href="#contact">Let’s talk <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 19 19 5M8 5h11v11"/></svg></a>
            </div>
        </nav>
        <div class="ptz-actions">
            @auth
                <a class="ptz-secondary" href="{{ route('dashboard') }}">Dashboard</a>
            @else
                <a class="ptz-secondary" href="{{ $landingLoginUrl }}">Client login</a>
            @endauth
            <a class="ptz-cta" href="#contact">Let’s talk <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 19 19 5M8 5h11v11"/></svg></a>
        </div>
        <button class="ptz-toggle" type="button" aria-label="Open navigation" aria-expanded="false" aria-controls="ptz-primary-nav">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path class="ptz-menu-icon" d="M4 6h16M4 12h16M4 18h16"/><path class="ptz-close-icon" d="m6 6 12 12M18 6 6 18"/></svg>
        </button>
    </div>
</header>
<style id="patrozen-navigation-styles">
#mobileMenu[hidden]{display:none!important}
#patrozen-navigation{--ptz-ink:#f5f7f2;--ptz-muted:#b1b9b4;--ptz-accent:#d9f99d;--ptz-edge:rgba(255,255,255,.13);position:fixed;top:16px;left:0;right:0;z-index:99999;pointer-events:none;color:var(--ptz-ink);font-family:"Outfit",system-ui,sans-serif;transition:top .25s ease}
#patrozen-navigation *{box-sizing:border-box}
#patrozen-navigation a{text-decoration:none;color:inherit}
#patrozen-navigation .ptz-bar{pointer-events:auto;position:relative;max-width:1240px;width:calc(100% - 56px);min-height:72px;margin:0 auto;padding:10px 12px 10px 22px;display:flex;align-items:center;justify-content:space-between;gap:20px;border:1px solid var(--ptz-edge);border-radius:24px;background:rgba(14,22,23,.94);backdrop-filter:blur(24px) saturate(140%);-webkit-backdrop-filter:blur(24px) saturate(140%);box-shadow:0 10px 36px #0003,inset 0 1px 0 #ffffff09;transition:background .25s,box-shadow .25s}
#patrozen-navigation[data-scrolled="true"]{top:10px}
#patrozen-navigation[data-scrolled="true"] .ptz-bar{background:rgba(10,17,19,.98);box-shadow:0 12px 42px #0006}
#patrozen-navigation .ptz-brand{display:flex;align-items:center;gap:9px;flex-shrink:0}
#patrozen-navigation .ptz-mark{display:block;flex-shrink:0}
#patrozen-navigation .ptz-wordmark{display:block;font-family:"Space Grotesk","Outfit",sans-serif;font-size:29px;font-weight:700;letter-spacing:-1.8px;line-height:1;color:var(--ptz-ink)}
#patrozen-navigation .ptz-wordmark span{color:var(--ptz-accent)}
#patrozen-navigation .ptz-links{display:flex;align-items:center;justify-content:center;gap:2px;min-width:0;margin:0;padding:4px;background:#ffffff06;border:1px solid #ffffff0b;border-radius:100px}
#patrozen-navigation .ptz-links>a,#patrozen-navigation summary{display:flex;align-items:center;gap:6px;white-space:nowrap;font-size:14px;font-weight:500;color:var(--ptz-muted);padding:10px 15px;border-radius:100px;cursor:pointer;line-height:1.25;transition:background .18s,color .18s}
#patrozen-navigation .ptz-links>a:hover,#patrozen-navigation summary:hover,#patrozen-navigation details[open]>summary,#patrozen-navigation .ptz-links>a[aria-current]{background:#ffffff10;color:var(--ptz-ink)}
#patrozen-navigation .ptz-links>a[aria-current]{color:var(--ptz-accent)}
#patrozen-navigation summary{list-style:none}
#patrozen-navigation summary::-webkit-details-marker{display:none}
#patrozen-navigation summary svg{opacity:.7;transition:transform .2s}
#patrozen-navigation details[open]>summary svg{transform:rotate(180deg)}
#patrozen-navigation .ptz-dropdown{position:static;margin:0}
#patrozen-navigation .ptz-dropdown-panel{position:absolute;top:calc(100% + 10px);left:50%;transform:translateX(-50%);width:min(600px,calc(100vw - 52px));padding:18px;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:6px;background:#111c1d;border:1px solid var(--ptz-edge);border-radius:20px;box-shadow:0 24px 70px #0007;animation:ptzReveal .18s ease both}
#patrozen-navigation details:not([open])>.ptz-dropdown-panel{display:none}
#patrozen-navigation .ptz-eyebrow{grid-column:1/-1;display:flex;justify-content:space-between;padding:4px 10px 14px;border-bottom:1px solid var(--ptz-edge);margin-bottom:4px;color:var(--ptz-accent);font-size:10px;letter-spacing:1.5px;font-weight:600}
#patrozen-navigation .ptz-eyebrow span{color:#8e9992;font-variant-numeric:tabular-nums}
#patrozen-navigation .ptz-dropdown-panel a{position:relative;display:block;padding:15px 32px 15px 12px;border-radius:12px;border:1px solid transparent;transition:background .18s,border-color .18s}
#patrozen-navigation .ptz-dropdown-panel a:after{content:"↗";position:absolute;right:12px;top:15px;color:var(--ptz-accent);opacity:.6;transition:transform .18s,opacity .18s}
#patrozen-navigation .ptz-dropdown-panel a:hover{background:#ffffff09;border-color:var(--ptz-edge)}
#patrozen-navigation .ptz-dropdown-panel a:hover:after{transform:translate(2px,-2px);opacity:1}
#patrozen-navigation .ptz-dropdown-panel strong{display:block;color:var(--ptz-ink);font-size:14px;font-weight:600}
#patrozen-navigation .ptz-dropdown-panel small{display:block;color:var(--ptz-muted);font-size:12px;line-height:1.5;margin-top:5px}
#patrozen-navigation .ptz-actions,#patrozen-navigation .ptz-mobile-actions{display:flex;align-items:center;gap:8px;flex-shrink:0}
#patrozen-navigation .ptz-secondary,#patrozen-navigation .ptz-cta{display:inline-flex;align-items:center;justify-content:center;gap:13px;min-height:48px;padding:0 16px;border-radius:100px;font-size:14px;font-weight:600;white-space:nowrap;transition:background .18s,color .18s,transform .18s}
#patrozen-navigation .ptz-secondary{color:var(--ptz-ink)}
#patrozen-navigation .ptz-secondary:hover{background:#ffffff10}
#patrozen-navigation .ptz-cta{background:var(--ptz-accent);color:#15220c;border:1px solid transparent;padding-inline:20px;box-shadow:0 3px 16px #c9f7841a}
#patrozen-navigation .ptz-cta:hover{background:#efffd0}
#patrozen-navigation .ptz-cta svg{flex-shrink:0;transition:transform .18s}
#patrozen-navigation .ptz-cta:hover svg{transform:translate(2px,-2px)}
#patrozen-navigation .ptz-toggle{display:none;width:44px;height:44px;align-items:center;justify-content:center;background:#ffffff09;color:var(--ptz-ink);border:1px solid var(--ptz-edge);border-radius:50%;cursor:pointer;flex-shrink:0}
#patrozen-navigation .ptz-close-icon,#patrozen-navigation .ptz-mobile-actions{display:none}
#patrozen-navigation .ptz-toggle[aria-expanded="true"] .ptz-menu-icon{display:none}
#patrozen-navigation .ptz-toggle[aria-expanded="true"] .ptz-close-icon{display:block}
#patrozen-navigation :is(a,button,summary):focus-visible{outline:2px solid var(--ptz-accent);outline-offset:3px}
html{scroll-padding-top:112px}
@keyframes ptzReveal{from{opacity:0;translate:0 -5px}to{opacity:1;translate:0 0}}
@media(min-width:1101px) and (max-width:1150px){
 #patrozen-navigation .ptz-bar{width:calc(100% - 32px);gap:10px;padding-left:16px}
 #patrozen-navigation .ptz-links>a,#patrozen-navigation summary{padding-inline:10px;font-size:13px}
 #patrozen-navigation .ptz-secondary,#patrozen-navigation .ptz-cta{padding-inline:13px;font-size:13px}
}
@media(max-width:1020px){
 #patrozen-navigation,#patrozen-navigation[data-scrolled="true"]{top:10px}
 #patrozen-navigation .ptz-bar{width:calc(100% - 24px);min-height:64px;padding:8px 10px 8px 15px;gap:10px;border-radius:20px}
 #patrozen-navigation .ptz-actions{display:none}
 #patrozen-navigation .ptz-toggle{display:flex}
 #patrozen-navigation .ptz-links{display:none;position:absolute;top:calc(100% + 8px);left:0;right:0;flex-direction:column;align-items:stretch;gap:4px;background:#111c1d;padding:14px;border:1px solid var(--ptz-edge);border-radius:20px;max-height:calc(100dvh - 100px);overflow:auto;overscroll-behavior:contain;box-shadow:0 20px 50px #0005}
 #patrozen-navigation[data-menu-open="true"] .ptz-links{display:flex;animation:ptzReveal .18s ease both}
 #patrozen-navigation .ptz-links>a,#patrozen-navigation summary{min-height:46px;justify-content:space-between;font-size:15px;border-radius:10px}
 #patrozen-navigation .ptz-dropdown-panel{position:static;width:auto;transform:none;box-shadow:none;margin:4px 0 8px;padding:10px;background:#ffffff04;grid-template-columns:1fr;border-radius:12px}
 #patrozen-navigation .ptz-mobile-actions{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:10px;padding-top:12px;border-top:1px solid var(--ptz-edge)}
 #patrozen-navigation .ptz-mobile-actions .ptz-secondary{border:1px solid var(--ptz-edge)}
 html{scroll-padding-top:92px}
}
@media(max-width:380px){
 #patrozen-navigation .ptz-wordmark{font-size:25px}
 #patrozen-navigation .ptz-mark{width:32px;height:32px}
 #patrozen-navigation .ptz-mobile-actions{grid-template-columns:1fr}
}
@media(prefers-reduced-motion:reduce){#patrozen-navigation,#patrozen-navigation *{transition:none!important;animation:none!important}}

#patrozen-navigation .ptz-logo{display:block;width:clamp(160px,17vw,210px);height:auto;max-width:100%;object-fit:contain}
#patrozen-navigation .ptz-dropdown-panel{width:min(890px,calc(100vw - 56px));grid-template-columns:minmax(0,.85fr) minmax(0,1.9fr);gap:22px;padding:20px;left:50%;top:calc(100% + 8px);background:#101b1c;border-radius:22px}
#patrozen-navigation .ptz-mega-intro{min-width:0;display:flex;flex-direction:column;align-items:flex-start;padding:20px;border:1px solid #d9f99d25;border-radius:15px;background:linear-gradient(145deg,#263a28,#152222 80%)}
#patrozen-navigation .ptz-mega-intro .ptz-eyebrow{display:block;border:0;padding:0;margin:0 0 14px;font-size:10px;letter-spacing:1.5px}
#patrozen-navigation .ptz-mega-intro .ptz-mega-title{font-family:"Space Grotesk","Outfit",sans-serif;font-size:22px;letter-spacing:-.8px;line-height:1.2;font-weight:700;color:#f5f7f2}
#patrozen-navigation .ptz-mega-intro p{color:#b1b9b4;font-size:13px;line-height:1.6;margin:10px 0 18px}
#patrozen-navigation .ptz-mega-intro .ptz-mega-cta{display:inline-flex;align-items:center;gap:8px;margin-top:auto;padding:0;color:#d9f99d;font-size:12px;font-weight:650;border:0}
#patrozen-navigation .ptz-mega-cta svg{width:15px;height:15px}
#patrozen-navigation .ptz-mega-intro .ptz-mega-cta:after{display:none}
#patrozen-navigation .ptz-mega-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));align-content:center;gap:8px;min-width:0}
#patrozen-navigation .ptz-mega-grid .ptz-mega-card{display:flex;align-items:flex-start;gap:12px;padding:16px 25px 16px 12px;min-width:0}
#patrozen-navigation .ptz-mega-icon{display:grid;place-items:center;flex-shrink:0;width:40px;height:40px;border-radius:11px;background:#d9f99d12;border:1px solid #d9f99d20;color:#d9f99d}
#patrozen-navigation .ptz-mega-card strong{font-size:14px;line-height:1.3}
#patrozen-navigation .ptz-mega-card small{font-size:12px;line-height:1.45}
@media(min-width:1101px){#patrozen-navigation .ptz-links>a,#patrozen-navigation summary{padding-inline:12px}}
@media(max-width:1100px){
 #patrozen-navigation,#patrozen-navigation[data-scrolled="true"]{top:10px}
 #patrozen-navigation .ptz-bar{width:calc(100% - 24px);min-height:64px;padding:8px 10px 8px 15px;gap:10px;border-radius:20px}
 #patrozen-navigation .ptz-logo{width:180px}
 #patrozen-navigation .ptz-actions{display:none}
 #patrozen-navigation .ptz-toggle{display:flex}
 #patrozen-navigation .ptz-links{display:none;position:absolute;top:calc(100% + 8px);left:0;right:0;flex-direction:column;align-items:stretch;gap:4px;background:#111c1d;padding:14px;border:1px solid var(--ptz-edge);border-radius:20px;max-height:calc(100dvh - 100px);overflow:auto;overscroll-behavior:contain;box-shadow:0 20px 50px #0005}
 #patrozen-navigation[data-menu-open="true"] .ptz-links{display:flex}
 #patrozen-navigation .ptz-links>a,#patrozen-navigation summary{min-height:46px;justify-content:space-between;font-size:15px;border-radius:10px}
 #patrozen-navigation .ptz-dropdown-panel{position:static;width:100%;transform:none;box-shadow:none;margin:4px 0 8px;padding:10px;background:#ffffff04;grid-template-columns:1fr;gap:10px;border-radius:12px}
 #patrozen-navigation .ptz-mega-intro{padding:14px}
 #patrozen-navigation .ptz-mega-intro .ptz-mega-title{font-size:18px}
 #patrozen-navigation .ptz-mega-intro p{margin:6px 0 12px}
 #patrozen-navigation .ptz-mega-grid .ptz-mega-card{padding:12px 24px 12px 8px;gap:9px}
 #patrozen-navigation .ptz-mega-icon{width:34px;height:34px}
 #patrozen-navigation .ptz-mobile-actions{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:10px;padding-top:12px;border-top:1px solid var(--ptz-edge)}
 #patrozen-navigation .ptz-mobile-actions .ptz-secondary{border:1px solid var(--ptz-edge)}
 html{scroll-padding-top:92px}
}
@media(max-width:520px){#patrozen-navigation .ptz-mega-grid{grid-template-columns:1fr}#patrozen-navigation .ptz-logo{width:164px}}
@media(max-width:350px){#patrozen-navigation .ptz-mobile-actions{grid-template-columns:1fr}}
</style>
<script id="patrozen-navigation-script">
(function(){
    const header=document.getElementById('patrozen-navigation');
    if(!header)return;
    const toggle=header.querySelector('.ptz-toggle');
    const nav=header.querySelector('.ptz-links');
    const dropdowns=Array.from(nav.querySelectorAll('details'));
    const desktop=window.matchMedia('(min-width:1021px)');
    const updateScroll=()=>{header.dataset.scrolled=String(window.scrollY>24);};
    updateScroll();
    window.addEventListener('scroll',updateScroll,{passive:true});
    const updateActive=()=>{const hash=window.location.hash;nav.querySelectorAll(':scope > a').forEach(link=>{const active=hash?link.getAttribute('href')===hash:!link.getAttribute('href').startsWith('#');if(active)link.setAttribute('aria-current',hash?'location':'page');else link.removeAttribute('aria-current');});};
    updateActive();window.addEventListener('hashchange',updateActive);
    function closeDropdowns(except){dropdowns.forEach(item=>{if(item!==except)item.open=false;});}
    function setMenu(open){header.dataset.menuOpen=String(open);toggle.setAttribute('aria-expanded',String(open));toggle.setAttribute('aria-label',open?'Close navigation':'Open navigation');if(!open)closeDropdowns();}
    toggle.addEventListener('click',()=>setMenu(toggle.getAttribute('aria-expanded')!=='true'));
    dropdowns.forEach(item=>item.addEventListener('toggle',()=>{if(item.open)closeDropdowns(item);}));
    header.querySelectorAll('a').forEach(link=>link.addEventListener('click',()=>{setMenu(false);}));
    document.addEventListener('click',event=>{if(!header.contains(event.target))setMenu(false);});
    document.addEventListener('keydown',event=>{if(event.key!=='Escape')return;const opened=dropdowns.find(item=>item.open);if(opened){opened.open=false;opened.querySelector('summary').focus();}else if(toggle.getAttribute('aria-expanded')==='true'){setMenu(false);toggle.focus();}});
    desktop.addEventListener('change',()=>setMenu(false));
})();
</script>


<nav hidden inert aria-hidden="true" aria-label="Legacy mobile navigation" class="mobile-menu" data-aos="flip-down" data-aos-duration="650" data-aos-easing="ease-out-cubic" id="mobileMenu">

<a data-aos="flip-left" data-aos-duration="650" data-aos-easing="ease-out-cubic" href="#client-relationships" onclick="closeMobileMenu()">Platform</a>

<a data-aos="flip-right" data-aos-duration="650" data-aos-easing="ease-out-cubic" href="#services" onclick="closeMobileMenu()">Services</a>

<a data-aos="slide-up" data-aos-duration="650" data-aos-easing="ease-out-cubic" href="#workflow-map" onclick="closeMobileMenu()">Workflow</a>

<a data-aos="slide-down" data-aos-duration="650" data-aos-easing="ease-out-cubic" href="#integrations" onclick="closeMobileMenu()">Integrations</a>

<a href="#reviews" onclick="closeMobileMenu()">Reviews</a>

<a href="#contact" onclick="closeMobileMenu()">Contact</a>

<div class="mobile-menu-actions"><a class="button" href="{{ $landingLoginUrl }}">Log in</a><a class="button button-primary" data-aos="slide-left" data-aos-duration="650" data-aos-easing="ease-out-cubic" href="{{ $landingPrimaryUrl }}">{{ $landingPrimaryLabel }}</a></div>

</nav>

<main>









<style id="service-pricing-table-styles">
#services .service-plan-table-wrap{width:100%;margin-top:14px;overflow-x:auto;border:1px solid #e8e5e3;border-radius:10px;background:#fff;overscroll-behavior-x:contain}
#services .service-plan-table{width:100%;min-width:760px;border-collapse:collapse;text-align:left;font-size:11px;color:#343438}
#services .service-plan-table th{padding:12px 13px;background:#f7f5f4;color:#77777f;font-size:9px;font-weight:800;letter-spacing:.5px;text-transform:uppercase;border-bottom:1px solid #e8e5e3;white-space:nowrap}
#services .service-plan-table td{padding:14px 13px;border-bottom:1px solid #efedeb;vertical-align:top}
#services .service-plan-table tbody tr:last-child td{border-bottom:0}
#services .service-plan-table tbody tr:hover{background:#fffaf7}
#services .service-plan-table .service-plan-table-featured{background:#fff8f4}
#services .service-plan-table-name{display:block;font-size:12px;color:#202024;white-space:nowrap}
#services .service-plan-table-description{display:block;max-width:190px;margin-top:5px;color:#77777f;font-size:10px;line-height:1.5;white-space:normal}
#services .service-plan-table-price{white-space:nowrap}
#services .service-plan-table-price strong{display:block;color:#ff5a16;font-size:14px}
#services .service-plan-table-price del{display:block;margin-top:3px;color:#89858a;font-size:10px}
#services .service-plan-table-features{display:grid;gap:5px;min-width:125px;margin:0;padding-left:15px;color:#55545a;font-size:10px;line-height:1.45}
#services .service-plan-table-more{color:#ed4b0b;font-weight:700;list-style:none;margin-left:-15px}
#services .service-plan-table-button{min-height:31px;padding:0 12px;font-size:10px;border-radius:7px}
@media(max-width:620px){#services .service-plan-table-wrap{overflow:visible;border:0;background:transparent}#services .service-plan-table{display:block;min-width:0;border-collapse:separate;border-spacing:0}#services .service-plan-table thead{display:none}#services .service-plan-table tbody{display:grid;gap:10px}#services .service-plan-table tr{display:grid;grid-template-columns:1fr 1fr;gap:0;border:1px solid #e8e5e3;border-radius:10px;background:#fff;overflow:hidden}#services .service-plan-table td{display:block;padding:10px 12px;border-bottom:1px solid #f0eeec;min-width:0;font-size:11px}#services .service-plan-table td:before{content:attr(data-label);display:block;margin-bottom:5px;color:#89858a;font-size:8px;font-weight:800;letter-spacing:.5px;text-transform:uppercase}#services .service-plan-table td:first-child,#services .service-plan-table td:nth-child(5){grid-column:1/-1}#services .service-plan-table td:last-child{display:flex;align-items:center;justify-content:flex-start;border-bottom:0}#services .service-plan-table td:last-child:before{margin:0 12px 0 0}#services .service-plan-table-description{max-width:none}#services .service-plan-table-features{min-width:0}}
</style>

<style id="service-comparison-table-style">
#services.service-suite{background:var(--bg)}
#services .service-suite-grid,#services .service-dynamic-card{display:none!important}
#services .service-compare-table-wrap{width:100%;max-width:100%;overflow-x:auto;border:1px solid #d5dbea;border-radius:10px;background:var(--surface);box-shadow:0 12px 32px rgba(22,34,66,.08)}
#services .service-compare-table{width:100%;min-width:780px;border-collapse:collapse;border-spacing:0;table-layout:fixed;text-align:center;border:1px solid #cbd3e1;background:var(--surface);color:var(--text)}
#services .service-compare-table th,#services .service-compare-table td{padding:15px 14px;border:1px solid #d3d9e5;border-radius:0!important;box-shadow:none!important;vertical-align:middle;background:transparent}
#services .service-compare-table thead th{background:#202b55;color:#fff;font-size:15px;font-weight:700;border-color:#46527a;padding-top:20px;padding-bottom:20px}
#services .service-compare-table thead th:first-child{background:#17203f;color:#fff;text-align:left}
#services .service-compare-table tbody tr:nth-child(even) td{background:#f5f7fc}
#services .service-compare-table tbody tr:hover td{background:#edf2ff}
#services .service-compare-table .compare-row-label{width:150px;background:#edf1fa;font-size:12px;font-weight:800;color:#27345c;border:1px solid #cbd3e1;text-align:left}
#services .service-compare-table tbody tr:nth-child(even) .compare-row-label{background:#e6ebf7}
#services .compare-service-category{display:block;color:#c5d2ff;font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:1px}
#services .compare-service-name{display:block;margin-top:4px;font-size:17px;line-height:1.35}
#services .compare-service-image{display:none!important}
#services .compare-service-description{margin:8px 0 0;color:var(--muted);font-size:12px;line-height:1.5;font-weight:400}
#services .compare-starting-price{color:#263b80;font-size:18px;white-space:nowrap}
#services .compare-plan-name{font-size:13px;font-weight:800}
#services .compare-popular{display:inline-block;margin:4px 0 0 4px;padding:3px 7px;background:#fff0c2;color:#7b5200;border:1px solid #f2d47b;border-radius:3px;font-size:9px;font-weight:800;white-space:nowrap}
#services .compare-plan-price{margin-top:5px;color:#263b80;font-size:20px;font-weight:800;white-space:nowrap}
#services .compare-old-price{display:block;color:var(--muted);font-size:11px}
#services .compare-plan-meta{margin-top:5px;color:var(--muted);font-size:11px}
#services .compare-features{display:inline-block;text-align:left;padding-left:17px;margin:8px auto;color:var(--text);font-size:11px;line-height:1.6}
#services .service-compare-table a.compare-choose{display:inline-flex!important;align-items:center;justify-content:center;min-height:38px;margin:0!important;padding:9px 15px!important;background:#242424!important;background-image:none!important;color:#fff!important;border:1px solid #242424!important;border-radius:3px!important;box-shadow:none!important;text-decoration:none!important;text-transform:none!important;font-size:12px!important;font-weight:700!important;line-height:1.3!important;letter-spacing:0!important;transform:none!important;white-space:nowrap}
#services .service-compare-table a.compare-choose:hover{background:#444!important;color:#fff!important;border-color:#444!important;box-shadow:none!important;transform:none!important}
#services .compare-cta-row th,#services .compare-cta-row td{padding:18px 14px;background:#e9edfb!important;border-top:2px solid #aab7e0} #services .compare-cta-row .compare-row-label{background:#dce4fb!important}
#services .service-cost-note{margin-top:18px;border:1px solid #cbd3e1;border-radius:8px;overflow:hidden;background:var(--surface);color:var(--text)}
#services .service-cost-note-title{padding:13px 14px;background:#202b55;color:#fff;border-bottom:1px solid #46527a;font-size:14px;font-weight:800;text-align:left}
#services .service-cost-note table{width:100%;border-collapse:collapse;text-align:left;font-size:12px}
#services .service-cost-note td{padding:11px 14px;border-bottom:1px solid #d8deea;vertical-align:top} #services .service-cost-note tr:nth-child(even) td{background:#f5f7fc}
#services .service-cost-note tr:last-child td{border-bottom:0}
#services .service-cost-note td:first-child{width:230px;font-weight:700}
#services .service-cost-disclaimer{margin:10px 0 0;color:var(--muted);font-size:11px;line-height:1.6}
#services .compare-unavailable{color:var(--muted);font-size:12px}
@media(max-width:620px){#services .service-compare-table{min-width:700px}#services .service-compare-table th,#services .service-compare-table td{padding:12px 10px}#services .service-compare-table .compare-row-label{width:120px}#services .compare-service-name{font-size:15px}#services .compare-plan-price{font-size:18px}}
</style>







<style>
/* =========================================
   HEADING
========================================= */

#services .services-heading {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 16px;
    margin-bottom: 36px;
    text-align: center;
}

#services .services-heading > div {
    width: 100%;
    text-align: center;
}

#services .services-heading .section-label {
    display: inline-block;
    margin-bottom: 12px;
}

#services .services-heading .section-title {
    margin: 0 auto;
    text-align: center;
}

#services .services-heading .section-copy {
    width: 100%;
    max-width: 720px;
    margin: 0 auto;
    text-align: center;
    line-height: 1.8;
}

/* =========================================
   DESKTOP COMPARISON TABLE
========================================= */

#services .service-compare-table-wrap {
    width: 100%;
    margin-top: 28px;
    overflow-x: auto;
    border: 1px solid #d8e0ed;
    border-radius: 10px;
    background: #fff;
    box-shadow: 0 8px 28px rgba(25, 42, 80, .06);
    -webkit-overflow-scrolling: touch;
}

#services .service-compare-table {
    width: 100%;
    min-width: 850px;
    table-layout: fixed;
    border-collapse: separate;
    border-spacing: 0;
    color: #26334b;
    background: #fff;
    font-size: 14px;
}

#services .service-compare-table th,
#services .service-compare-table td {
    padding: 20px 18px;
    vertical-align: top;
    text-align: left;
    border-right: 1px solid #e0e6f0;
    border-bottom: 1px solid #e0e6f0;
    overflow-wrap: anywhere;
}

#services .service-compare-table tr > *:last-child {
    border-right: 0;
}

#services .service-compare-table tbody tr:last-child > * {
    border-bottom: 0;
}

/* Header */

#services .service-compare-table thead th {
    padding: 24px 18px;
    color: #fff;
    vertical-align: top;
    background: #202d52;
    border-color: #3c4969;
}

#services .service-compare-table thead th:first-child {
    width: 190px;
    background: #17213d;
}

#services .table-heading-eyebrow {
    display: block;
    margin-bottom: 8px;
    color: #aebfe9;
    font-size: 10px;
    font-weight: 750;
    letter-spacing: 1.3px;
}

#services .service-compare-table thead th:first-child strong {
    display: block;
    color: #fff;
    font-size: 15px;
}

#services .compare-service-category {
    display: inline-block;
    margin-bottom: 12px;
    padding: 5px 8px;
    color: #e1eaff;
    background: rgba(255,255,255,.11);
    border: 1px solid rgba(255,255,255,.16);
    border-radius: 4px;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .5px;
    text-transform: uppercase;
}

#services .compare-service-name {
    display: block;
    margin-bottom: 10px;
    color: #fff;
    font-size: 18px;
    line-height: 1.4;
    font-weight: 700;
}

#services .compare-service-description {
    margin: 0;
    color: #d4dced;
    font-size: 12px;
    line-height: 1.75;
    font-weight: 400;
}

/* Row labels */

#services .service-compare-table .compare-row-label {
    width: 190px;
    min-width: 150px;
    color: #293750;
    background: #f3f6fb;
    font-size: 13px;
    font-weight: 700;
    line-height: 1.6;
    vertical-align: middle;
}

/* Alternating rows */

#services .service-compare-table tbody tr:nth-child(even) td {
    background: #f8faff;
}

#services .service-compare-table tbody tr:nth-child(odd) td {
    background: #fff;
}

#services .service-compare-table tbody td {
    color: #526078;
    line-height: 1.7;
}

#services .service-compare-table tbody tr:hover td {
    background: #f0f5ff;
}

#services .service-compare-table tbody tr:hover .compare-row-label {
    background: #e8eefb;
}

/* Starting price */

#services .service-compare-table .compare-starting-row td {
    background: #edf3ff;
}

#services .compare-starting-price {
    display: block;
    color: #253c8c;
    font-size: 23px;
    font-weight: 800;
    line-height: 1.3;
}

#services .compare-price-caption {
    display: block;
    margin-top: 5px;
    color: #697994;
    font-size: 11px;
}

/* Plans */

#services .compare-plan-number {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 28px;
    height: 24px;
    margin-right: 5px;
    padding: 0 5px;
    color: #354b93;
    background: #e5ebfb;
    border-radius: 4px;
    font-size: 10px;
    font-weight: 800;
}

#services .compare-plan-name {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 7px;
    margin-bottom: 10px;
    color: #26334b;
    font-size: 15px;
    font-weight: 750;
    line-height: 1.5;
}

#services .compare-popular {
    display: inline-block;
    padding: 3px 7px;
    color: #79550a;
    background: #fff0bd;
    border: 1px solid #f3df9b;
    border-radius: 3px;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .3px;
    text-transform: uppercase;
}

#services .compare-plan-price {
    margin-bottom: 3px;
    color: #263e91;
    font-size: 24px;
    font-weight: 800;
    line-height: 1.3;
}

#services .compare-old-price {
    display: inline-block;
    margin-bottom: 12px;
    color: #8b96a8;
    font-size: 12px;
}

#services .compare-plan-meta {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 10px;
    padding: 7px 0;
    border-bottom: 1px dashed #dce3ef;
    color: #6b7890;
    font-size: 11px;
    line-height: 1.5;
}

#services .compare-plan-meta strong {
    color: #35415a;
    text-align: right;
    font-weight: 700;
}

/* Features */

#services .compare-features {
    display: flex;
    flex-direction: column;
    gap: 9px;
    margin: 15px 0 0;
    padding: 0;
    list-style: none;
}

#services .compare-features li {
    display: flex;
    align-items: flex-start;
    gap: 7px;
    color: #526078;
    font-size: 12px;
    line-height: 1.65;
}

#services .compare-features li svg {
    flex: 0 0 16px;
    width: 16px;
    height: 16px;
    margin-top: 2px;
    color: #18865f;
}

#services .compare-unavailable {
    color: #8b96a8;
    font-size: 12px;
    font-style: italic;
}

/* Quote button */

#services .service-compare-table .compare-cta-row th,
#services .service-compare-table .compare-cta-row td {
    background: #edf2fc;
    vertical-align: middle;
}

#services .compare-choose {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    width: 100%;
    min-height: 44px;
    box-sizing: border-box;
    padding: 11px 13px;
    color: #fff !important;
    background: #30489a !important;
    border: 1px solid #30489a !important;
    border-radius: 5px !important;
    box-shadow: none !important;
    font-family: inherit;
    font-size: 12px;
    font-weight: 700;
    line-height: 1.4;
    text-decoration: none !important;
    white-space: normal;
    transition: background-color .2s ease;
}

#services .compare-choose:hover {
    color: #fff !important;
    background: #1f306d !important;
    border-color: #1f306d !important;
    box-shadow: none !important;
    transform: none !important;
}

#services .compare-choose svg {
    width: 18px;
    height: 18px;
    flex: 0 0 18px;
}

/* =========================================
   CUSTOMER COST DISCLOSURE
========================================= */

#services .service-cost-note {
    margin-top: 28px;
    overflow: hidden;
    border: 1px solid #dce3ef;
    border-radius: 8px;
    background: #fff;
}

#services .service-cost-note-heading {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 22px 24px;
    background: #f2f5fb;
    border-bottom: 1px solid #dce3ef;
}

#services .service-cost-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    flex: 0 0 40px;
    color: #79550a;
    background: #fff0bd;
    border: 1px solid #f1dfaa;
    border-radius: 6px;
}

#services .service-cost-icon svg {
    width: 21px;
    height: 21px;
}

#services .service-cost-note-heading h3 {
    margin: 0 0 6px;
    color: #26334b;
    font-size: 17px;
    font-weight: 750;
    line-height: 1.5;
}

#services .service-cost-note-heading p {
    margin: 0;
    color: #65738b;
    font-size: 13px;
    line-height: 1.75;
}

#services .service-cost-table-wrap {
    width: 100%;
    overflow-x: auto;
}

#services .service-cost-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
    font-size: 13px;
}

#services .service-cost-table thead th {
    padding: 13px 20px;
    color: #34415b;
    background: #f9faff;
    border-bottom: 1px solid #dce3ef;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .4px;
    text-transform: uppercase;
}

#services .service-cost-table th:first-child,
#services .service-cost-table td:first-child {
    width: 31%;
}

#services .service-cost-table td {
    padding: 15px 20px;
    color: #627087;
    border-bottom: 1px solid #e8edf5;
    line-height: 1.75;
    vertical-align: top;
}

#services .service-cost-table tbody tr:last-child td {
    border-bottom: 0;
}

#services .service-cost-table tbody tr:nth-child(even) td {
    background: #fafbfe;
}

#services .service-cost-table td:first-child {
    color: #2c3952;
    font-weight: 700;
}

#services .service-cost-disclaimer {
    margin: 0;
    padding: 16px 22px;
    color: #68758b;
    background: #fbfcff;
    border-top: 1px solid #e5eaf2;
    font-size: 12px;
    line-height: 1.8;
}

#services .service-empty-state {
    padding: 32px 20px;
    color: #65738b;
    background: #f7f9fd;
    border: 1px solid #e1e7f0;
    text-align: center;
}

#services .section-footnote {
    margin-top: 20px;
    color: #78849a;
    font-size: 12px;
    line-height: 1.7;
    text-align: center;
}

/* =========================================
   TABLET: 2 SERVICE COLUMNS
========================================= */

@media (max-width: 900px) and (min-width: 769px) {
    #services .service-compare-table {
        min-width: 760px;
    }

    #services .service-compare-table th,
    #services .service-compare-table td {
        padding: 15px 12px;
    }
}

/* =========================================
   MOBILE: BREAK TABLE INTO 2 COLUMNS
========================================= */

@media (max-width: 768px) {
    #services .services-heading {
        margin-bottom: 26px;
    }

    #services .services-heading .section-title {
        font-size: clamp(27px, 6vw, 36px);
    }

    #services .service-compare-table-wrap {
        overflow: visible !important;
        border: 0;
        border-radius: 0;
        box-shadow: none;
        background: transparent;
    }

    #services .service-compare-table {
        display: block;
        width: 100%;
        min-width: 0 !important;
        table-layout: auto;
        border-collapse: separate;
        border-spacing: 0;
        background: transparent;
    }

    /* Keep the overview heading; hide desktop service headers */
    #services .service-compare-table thead {
        display: block;
        width: 100%;
    }

    #services .service-compare-table thead tr {
        display: block;
        width: 100%;
    }

    #services .service-compare-table thead th:first-child {
        display: block;
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
        padding: 15px;
        border: 1px solid #d8e0ed;
        border-radius: 7px;
        background: #202d52;
    }

    #services .service-compare-table thead th:not(:first-child) {
        display: none;
    }

    #services .service-compare-table tbody {
        display: block;
        width: 100%;
    }

    /* Each table row becomes a separate responsive group */
    #services .service-compare-table tbody tr {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        width: 100%;
        margin-top: 16px;
        overflow: hidden;
        border: 1px solid #d8e0ed;
        border-radius: 8px;
        background: #fff;
    }

    #services .service-compare-table tbody tr > th.compare-row-label {
        display: block;
        grid-column: 1 / -1;
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
        padding: 13px 14px;
        color: #fff;
        background: #202d52 !important;
        border: 0;
        border-bottom: 1px solid #d8e0ed;
        font-size: 13px;
    }

    #services .service-compare-table tbody tr > td {
        display: block;
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
        padding: 14px 12px;
        border: 0;
        border-right: 1px solid #e0e6f0;
        border-bottom: 1px solid #e0e6f0;
        background: #fff !important;
        overflow-wrap: anywhere;
    }

    #services .service-compare-table tbody tr > td:nth-of-type(even) {
        border-right: 0;
    }

    /* Service names appear above each mobile value */
    #services .service-compare-table tbody tr > td::before {
        display: block;
        content: attr(data-service-name);
        margin-bottom: 9px;
        color: #30458d;
        font-size: 11px;
        line-height: 1.5;
        font-weight: 800;
    }

    #services .compare-starting-price {
        font-size: 19px;
        white-space: normal;
    }

    #services .compare-plan-name {
        align-items: flex-start;
        flex-direction: column;
        font-size: 13px;
    }

    #services .compare-plan-price {
        font-size: 19px;
        white-space: normal;
        overflow-wrap: anywhere;
    }

    #services .compare-old-price {
        overflow-wrap: anywhere;
    }

    #services .compare-plan-meta {
        flex-direction: column;
        gap: 3px;
    }

    #services .compare-plan-meta strong {
        text-align: left;
        overflow-wrap: anywhere;
    }

    #services .compare-features li {
        font-size: 11px;
    }

    #services .compare-choose {
        min-height: 42px;
        padding: 10px;
        font-size: 11px;
        overflow-wrap: anywhere;
    }

    /* Additional costs become stacked readable entries */
    #services .service-cost-note {
        border-radius: 7px;
    }

    #services .service-cost-note-heading {
        padding: 18px;
    }

    #services .service-cost-note-heading h3 {
        font-size: 15px;
    }

    #services .service-cost-table-wrap {
        overflow: visible;
    }

    #services .service-cost-table {
        display: block;
        width: 100%;
        min-width: 0;
    }

    #services .service-cost-table thead {
        display: none;
    }

    #services .service-cost-table tbody {
        display: block;
        width: 100%;
    }

    #services .service-cost-table tbody tr {
        display: block;
        padding: 12px 14px;
        border-bottom: 1px solid #e5eaf2;
    }

    #services .service-cost-table tbody td,
    #services .service-cost-table tbody td:first-child {
        display: block;
        width: 100%;
        box-sizing: border-box;
        padding: 5px 0;
        border: 0;
        background: transparent;
        overflow-wrap: anywhere;
    }

    #services .service-cost-table tbody td:first-child {
        color: #26334b;
        font-weight: 750;
    }

    #services .service-cost-table tbody td:last-child {
        color: #65738b;
        font-size: 12px;
        line-height: 1.7;
    }

    #services .service-cost-disclaimer {
        padding: 14px;
        font-size: 11px;
    }
}

/* =========================================
   VERY SMALL MOBILE: SINGLE COLUMN
========================================= */

@media (max-width: 420px) {
    #services .service-compare-table tbody tr {
        grid-template-columns: minmax(0, 1fr);
    }

    #services .service-compare-table tbody tr > td {
        border-right: 0;
    }

    #services .service-compare-table tbody tr > td::before {
        margin-bottom: 6px;
    }

    #services .service-compare-table tbody tr > td:last-child {
        border-bottom: 0;
    }

    #services .compare-plan-meta {
        flex-direction: row;
        justify-content: space-between;
    }

    #services .compare-plan-meta strong {
        text-align: right;
    }
}
</style>


@php
$testimonials = [
    [
        'initials' => 'BC',
        'name' => 'Business Client',
        'location' => 'New Delhi, India',
        'service' => 'Website Design & Development',
        'review' => 'Thank you to the Patrozen team for helping us shape a more professional digital presence. We wanted a website that communicated our services clearly, looked modern on every device and made it easier for visitors to understand our business. The team focused on the overall experience, including layout, navigation, responsive design and content structure. We especially appreciate the attention given to the small details that make a website feel consistent and easy to use. Having a digital solution planned around our business goals makes the entire experience much more valuable.'
    ],
    [
        'initials' => 'ST',
        'name' => 'Startup Client',
        'location' => 'Gurugram, Haryana, India',
        'service' => 'Custom Software Development',
        'review' => 'We are thankful to Patrozen for taking a thoughtful approach to our software requirements. Our idea needed more than a basic website; it required a solution that could support our workflows and adapt as the business grows. Discussing the functionality, user journey, technical structure and future improvements helped us understand how the different pieces fit together. We appreciate the emphasis on building something practical and maintainable instead of adding unnecessary complexity. Thank you for helping us think through our digital requirements and turn a broad idea into a more structured development plan.'
    ],
    [
        'initials' => 'PT',
        'name' => 'Product Team',
        'location' => 'Noida, Uttar Pradesh, India',
        'service' => 'UI/UX & Product Design',
        'review' => 'Thank you, Patrozen, for keeping the user experience at the centre of the design process. We wanted an interface that felt intuitive, with clearer navigation, consistent components and a smoother journey between important actions. The focus was not only on making screens look attractive but also on making the product easier to understand and use. This kind of structured thinking is valuable when a product has multiple features and different user needs. We appreciate the attention to usability, visual consistency and the importance of creating a design system that can support future improvements.'
    ],
    [
        'initials' => 'OP',
        'name' => 'Operations Client',
        'location' => 'Bengaluru, Karnataka, India',
        'service' => 'CRM & Business Automation',
        'review' => 'We appreciate the practical approach Patrozen brings to business technology. When teams manage customer information, internal tasks and follow-ups across different tools, it can become difficult to maintain visibility and consistency. A well-planned digital workflow can help organize information, clarify responsibilities and reduce repetitive manual work. We are thankful for the attention given to understanding the business process before considering possible solutions. From dashboards and integrations to role-based access and automation, the important thing is creating systems that are useful for the people working with them every day.'
    ],
    [
        'initials' => 'GT',
        'name' => 'Growth Client',
        'location' => 'Mumbai, Maharashtra, India',
        'service' => 'Digital Strategy & Development',
        'review' => 'Thank you to Patrozen for taking a long-term view of digital projects. A website or application needs to remain useful as customer expectations change and a business introduces new services, integrations and features. Thinking about performance, maintainability, future enhancements and the overall user experience from the beginning can make those changes easier to plan. We value the connection between design, technology and business objectives. A strong digital foundation is not just about launching a product; it is also about making informed decisions about what to improve next and how the solution can continue to support the business.'
    ],
];
@endphp




<style>
#testimonials.panatomics-testimonials {
    padding: 82px 24px;
    background: #ffffff;
    color: #172033;
    overflow: hidden;
}

#testimonials.panatomics-testimonials,
#testimonials.panatomics-testimonials * {
    box-sizing: border-box;
}

#testimonials.panatomics-testimonials .container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
}

#testimonials .pt-heading {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 38px;
    margin-bottom: 36px;
}

#testimonials .pt-heading-main {
    min-width: 0;
}

#testimonials .pt-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 15px;
    color: #ea580c;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2px;
}

#testimonials .pt-eyebrow-line {
    width: 28px;
    height: 3px;
    border-radius: 4px;
    background: linear-gradient(90deg, #f97316, #2563eb);
}

#testimonials .pt-title {
    margin: 0;
    color: #172033;
    font-size: clamp(32px, 4vw, 52px);
    font-weight: 850;
    line-height: 1.12;
    letter-spacing: -1.5px;
}

#testimonials .pt-title span {
    background: linear-gradient(100deg, #f97316, #e45a64 48%, #2563eb);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    color: transparent;
}

#testimonials .pt-intro {
    max-width: 390px;
    margin: 0 0 5px;
    color: #64748b;
    font-size: 13px;
    line-height: 1.85;
}

#testimonials .pt-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    align-items: stretch;
    gap: 20px;
}

#testimonials .pt-card {
    position: relative;
    display: flex;
    min-width: 0;
    flex-direction: column;
    padding: 24px;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    background: linear-gradient(145deg, #ffffff 0%, #fffaf6 58%, #f5f8ff 100%);
    box-shadow: 0 8px 28px rgba(15, 23, 42, .055);
    transition: transform .28s ease, border-color .28s ease, box-shadow .28s ease;
}

#testimonials .pt-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 24px;
    right: 24px;
    height: 3px;
    border-radius: 0 0 5px 5px;
    background: linear-gradient(90deg, #f97316, #e879a9, #2563eb);
}

#testimonials .pt-card:hover {
    transform: translateY(-5px);
    border-color: #c7d2fe;
    box-shadow: 0 18px 38px rgba(37, 99, 235, .10);
}

#testimonials .pt-card-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 10px;
}

#testimonials .pt-quote {
    height: 34px;
    color: #a855f7;
    font-family: Georgia, serif;
    font-size: 54px;
    font-weight: 800;
    line-height: .9;
}

#testimonials .pt-number {
    color: #cbd5e1;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 1px;
}

#testimonials .pt-service {
    display: inline-block;
    align-self: flex-start;
    margin-bottom: 12px;
    padding: 6px 10px;
    border: 1px solid #fed7aa;
    border-radius: 20px;
    background: #fff7ed;
    color: #c2410c;
    font-size: 10px;
    font-weight: 750;
    line-height: 1.4;
}

#testimonials .pt-review {
    margin: 0 0 22px;
    color: #526075;
    font-size: 13px;
    line-height: 1.85;
    overflow-wrap: anywhere;
}

#testimonials .pt-author {
    display: flex;
    align-items: center;
    gap: 11px;
    margin-top: auto;
    padding-top: 16px;
    border-top: 1px solid #e9edf3;
}

#testimonials .pt-avatar {
    display: grid;
    width: 40px;
    height: 40px;
    flex: 0 0 40px;
    place-items: center;
    border: 1px solid #fed7aa;
    border-radius: 50%;
    background: #fff0e3;
    color: #c2410c;
    font-size: 12px;
    font-weight: 850;
}

#testimonials .pt-author-info {
    flex: 1;
    min-width: 0;
    overflow-wrap: anywhere;
}

#testimonials .pt-author-info h3 {
    margin: 0 0 4px;
    color: #172033;
    font-size: 12px;
    font-weight: 800;
    line-height: 1.4;
}

#testimonials .pt-location {
    display: flex;
    align-items: center;
    gap: 5px;
    margin: 0;
    color: #7b8798;
    font-size: 11px;
    line-height: 1.5;
}

#testimonials .pt-location svg {
    width: 13px;
    height: 13px;
    flex: 0 0 13px;
}

#testimonials .pt-google-icon {
    display: inline-flex;
    width: 27px;
    height: 27px;
    flex: 0 0 27px;
    align-items: center;
    justify-content: center;
    margin-left: auto;
}

#testimonials .pt-google-icon svg {
    display: block;
    width: 24px;
    height: 24px;
}

#testimonials .pt-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-top: 28px;
    padding: 22px 24px;
    border: 1px solid #e2e8f0;
    border-radius: 15px;
    background: linear-gradient(110deg, #fff7ed 0%, #ffffff 48%, #eff6ff 100%);
}

#testimonials .pt-footer-copy {
    display: flex;
    align-items: center;
    gap: 14px;
}

#testimonials .pt-footer-accent {
    width: 4px;
    min-width: 4px;
    height: 43px;
    border-radius: 5px;
    background: linear-gradient(180deg, #f97316, #2563eb);
}

#testimonials .pt-footer h3 {
    margin: 0 0 5px;
    color: #172033;
    font-size: 16px;
    font-weight: 800;
}

#testimonials .pt-footer p {
    margin: 0;
    color: #64748b;
    font-size: 12px;
    line-height: 1.7;
}

#testimonials .pt-cta {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 12px 18px;
    border-radius: 9px;
    background: linear-gradient(110deg, #f97316, #2563eb);
    color: #ffffff;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none;
    white-space: nowrap;
    box-shadow: 0 6px 16px rgba(37, 99, 235, .16);
    transition: transform .2s ease, box-shadow .2s ease;
}

#testimonials .pt-cta:hover {
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 10px 22px rgba(37, 99, 235, .22);
}

#testimonials .pt-cta svg {
    width: 16px;
    height: 16px;
}

@media (max-width: 1000px) {
    #testimonials .pt-heading {
        align-items: flex-start;
        flex-direction: column;
        gap: 16px;
    }

    #testimonials .pt-intro {
        max-width: 650px;
    }

    #testimonials .pt-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }
}

@media (max-width: 600px) {
    #testimonials.panatomics-testimonials {
        padding: 52px 15px;
    }

    #testimonials .pt-title {
        font-size: clamp(29px, 8vw, 38px);
        letter-spacing: -.8px;
    }

    #testimonials .pt-intro {
        font-size: 12px;
        line-height: 1.75;
    }

    #testimonials .pt-grid {
        grid-template-columns: minmax(0, 1fr);
        gap: 15px;
    }

    #testimonials .pt-card {
        padding: 22px;
        border-radius: 14px;
    }

    #testimonials .pt-review {
        font-size: 13px;
        line-height: 1.8;
    }

    #testimonials .pt-footer {
        align-items: stretch;
        flex-direction: column;
        padding: 18px;
    }

    #testimonials .pt-cta {
        width: 100%;
    }
}

@media (prefers-reduced-motion: reduce) {
    #testimonials .pt-card,
    #testimonials .pt-cta {
        transition: none;
    }
}
</style>



<style>
.pan-core-services {
    --pan-cs-bg: var(--bg, #fff);
    --pan-cs-surface: var(--surface, #fff);
    --pan-cs-text: var(--text, #172033);
    --pan-cs-muted: var(--muted, #667085);
    --pan-cs-line: var(--line, #e7eaf0);
    --pan-cs-accent: var(--primary, #635bff);
    --pan-cs-accent-dark: var(--primary-deep, #4941d8);
    --pan-cs-accent-soft: var(--primary-soft, #f0efff);
    position: relative;
    isolation: isolate;
    overflow: hidden;
    padding: 100px 0;
    background: var(--pan-cs-bg);
    color: var(--pan-cs-text);
    font-family: inherit;
}

.pan-core-services *,
.pan-core-services *::before,
.pan-core-services *::after {
    box-sizing: border-box;
}

.pan-core-services a {
    color: inherit;
    text-decoration: none;
}

.pan-core-services svg {
    display: block;
    width: 100%;
    height: 100%;
}

.pan-cs-container {
    width: min(1240px, calc(100% - 48px));
    margin-inline: auto;
}

.pan-cs-heading {
    display: grid;
    grid-template-columns: minmax(0, 1.2fr) minmax(260px, .8fr);
    align-items: end;
    gap: 48px;
    margin-bottom: 46px;
}

.pan-cs-heading-copy {
    max-width: 760px;
}

.pan-cs-label,
.pan-cs-category-kicker {
    display: inline-block;
    color: var(--pan-cs-accent);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.8px;
    line-height: 1.6;
}

.pan-cs-heading h2 {
    margin: 15px 0 0;
    color: var(--pan-cs-text);
    font-size: clamp(34px, 4.4vw, 57px);
    font-weight: 800;
    letter-spacing: -2.2px;
    line-height: 1.12;
}

.pan-cs-heading h2 span {
    display: block;
    color: var(--pan-cs-accent);
}

.pan-cs-heading > p {
    max-width: 440px;
    margin: 0 0 5px;
    color: var(--pan-cs-muted);
    font-size: 15px;
    line-height: 1.9;
}

.pan-cs-featured {
    position: relative;
    display: grid;
    grid-template-columns: 1.1fr .9fr;
    align-items: center;
    min-height: 350px;
    overflow: hidden;
    padding: 48px 56px;
    border: 1px solid var(--pan-cs-line);
    border-radius: 26px;
    background: radial-gradient(circle at 85% 10%, rgba(99,91,255,.12), transparent 38%), var(--pan-cs-surface);
    box-shadow: 0 12px 35px rgba(20,25,50,.04);
}

.pan-cs-featured-content {
    position: relative;
    z-index: 2;
    max-width: 530px;
}

.pan-cs-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    color: var(--pan-cs-muted);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.3px;
}

.pan-cs-live-dot {
    width: 8px;
    height: 8px;
    flex-shrink: 0;
    border-radius: 50%;
    background: #32bb91;
    animation: panCsPulse 2s ease-in-out infinite;
}

.pan-cs-featured h3 {
    max-width: 510px;
    margin: 20px 0 14px;
    color: var(--pan-cs-text);
    font-size: clamp(30px, 3.5vw, 44px);
    font-weight: 800;
    letter-spacing: -1.7px;
    line-height: 1.12;
}

.pan-cs-featured-content > p {
    max-width: 470px;
    margin: 0 0 24px;
    color: var(--pan-cs-muted);
    font-size: 14px;
    line-height: 1.9;
}

.pan-cs-cta {
    display: inline-flex;
    min-height: 48px;
    align-items: center;
    justify-content: center;
    gap: 18px;
    padding: 0 21px;
    border: 1px solid var(--pan-cs-accent);
    border-radius: 12px;
    background: var(--pan-cs-accent);
    color: #fff !important;
    font-size: 13px;
    font-weight: 750;
    transition: background .25s ease, transform .25s ease, box-shadow .25s ease;
}

.pan-cs-cta span {
    font-size: 18px;
    transition: transform .25s ease;
}

.pan-cs-cta:hover {
    transform: translateY(-3px);
    background: var(--pan-cs-accent-dark);
    box-shadow: 0 10px 25px rgba(99,91,255,.22);
}

.pan-cs-cta:hover span {
    transform: translate(2px, -2px);
}

.pan-cs-visual {
    position: relative;
    display: grid;
    min-height: 255px;
    place-items: center;
    isolation: isolate;
}

.pan-cs-orbit {
    position: absolute;
    top: 50%;
    left: 50%;
    border: 1px solid rgba(99,91,255,.2);
    border-radius: 50%;
    transform: translate(-50%, -50%);
}

.pan-cs-orbit-one {
    width: 245px;
    height: 245px;
    animation: panCsOrbit 30s linear infinite;
}

.pan-cs-orbit-two {
    width: 185px;
    height: 185px;
    border-style: dashed;
    animation: panCsOrbit 24s linear infinite reverse;
}

.pan-cs-orbit-three {
    width: 125px;
    height: 125px;
    border-color: rgba(99,91,255,.35);
    animation: panCsOrbit 20s linear infinite;
}

.pan-cs-center-mark {
    position: relative;
    z-index: 1;
    display: grid;
    width: 82px;
    height: 82px;
    padding: 23px;
    place-items: center;
    border: 1px solid rgba(99,91,255,.25);
    border-radius: 25px;
    background: var(--pan-cs-surface);
    color: var(--pan-cs-accent);
    box-shadow: 0 15px 45px rgba(49,44,120,.14);
    animation: panCsFloat 5s ease-in-out infinite;
}

.pan-cs-float-label {
    position: absolute;
    z-index: 2;
    padding: 10px 13px;
    border: 1px solid var(--pan-cs-line);
    border-radius: 10px;
    background: var(--pan-cs-surface);
    color: var(--pan-cs-text);
    box-shadow: 0 8px 25px rgba(20,25,50,.08);
    font-size: 10px;
    font-weight: 750;
    white-space: nowrap;
}

.pan-cs-float-top {
    top: 24px;
    right: 0;
    animation: panCsFloatLabel 5s ease-in-out infinite;
}

.pan-cs-float-bottom {
    bottom: 20px;
    left: 0;
    animation: panCsFloatLabel 5s ease-in-out 1s infinite;
}

.pan-cs-category-heading {
    display: flex;
    align-items: end;
    justify-content: space-between;
    gap: 30px;
    margin: 65px 0 23px;
}

.pan-cs-category-heading h3 {
    margin: 7px 0 0;
    color: var(--pan-cs-text);
    font-size: clamp(27px, 3vw, 37px);
    font-weight: 800;
    letter-spacing: -1.2px;
    line-height: 1.2;
}

.pan-cs-category-heading > p {
    max-width: 430px;
    margin: 0;
    color: var(--pan-cs-muted);
    font-size: 13px;
    line-height: 1.8;
}

.pan-cs-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px;
}

.pan-cs-card {
    position: relative;
    display: flex;
    min-width: 0;
    min-height: 300px;
    flex-direction: column;
    padding: 25px;
    overflow: hidden;
    border: 1px solid #e4e0ff;
    border-radius: 20px;
    background: linear-gradient(145deg, #fff 0%, #f5f4ff 100%);
    box-shadow: 0 6px 22px rgba(79,70,180,.06);
    transition: transform .28s ease, border-color .28s ease, box-shadow .28s ease, background .28s ease;
}

.pan-cs-card::before {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 3px;
    background: linear-gradient(90deg, #635bff, #32bb91);
    content: "";
    transform: scaleX(0);
    transform-origin: left;
    transition: transform .3s ease;
}

.pan-cs-card:hover {
    transform: translateY(-5px);
    border-color: #c7bfff;
    background: linear-gradient(145deg, #f8f7ff 0%, #eeebff 100%);
    box-shadow: 0 16px 35px rgba(79,70,180,.12);
}

.pan-cs-card:hover::before {
    transform: scaleX(1);
}

.pan-cs-card-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 25px;
}

.pan-cs-icon {
    display: grid;
    width: 48px;
    height: 48px;
    flex-shrink: 0;
    padding: 13px;
    place-items: center;
    border: 1px solid #dcd6ff;
    border-radius: 14px;
    background: #eae7ff;
    color: #635bff;
    transition: transform .3s ease, background .3s ease, color .3s ease;
}

.pan-cs-card:hover .pan-cs-icon {
    transform: translateY(-3px) rotate(-4deg);
    background: #635bff;
    color: #fff;
}

.pan-cs-number {
    color: #77718e;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.5px;
    opacity: .7;
}

.pan-cs-card h4 {
    margin: 0 0 10px;
    color: var(--pan-cs-text);
    font-size: 19px;
    font-weight: 800;
    letter-spacing: -.45px;
    line-height: 1.4;
}

.pan-cs-card > p {
    margin: 0 0 22px;
    color: var(--pan-cs-muted);
    font-size: 13px;
    line-height: 1.8;
}

.pan-cs-outcome {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
    margin-top: auto;
    padding-top: 15px;
    border-top: 1px solid rgba(99,91,255,.14);
}

.pan-cs-outcome > span {
    color: var(--pan-cs-muted);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.1px;
}

.pan-cs-outcome strong {
    color: var(--pan-cs-text);
    font-size: 11px;
    font-weight: 750;
}

.pan-cs-link {
    display: inline-flex;
    width: fit-content;
    align-items: center;
    gap: 8px;
    margin-top: 16px;
    color: #635bff !important;
    font-size: 12px;
    font-weight: 800;
}

.pan-cs-link span {
    display: inline-block;
    font-size: 16px;
    transition: transform .25s ease;
}

.pan-cs-link:hover span {
    transform: translate(3px, -3px);
}

.pan-cs-secondary-heading {
    margin-top: 80px;
}

.pan-cs-secondary-grid,
.pan-cs-maintenance-grid {
    grid-template-columns: repeat(3, minmax(0, 1fr));
}

.pan-cs-bottom-cta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 28px;
    margin-top: 70px;
    padding: 32px 36px;
    border: 1px solid var(--pan-cs-line);
    border-radius: 20px;
    background: radial-gradient(circle at 100% 0%, rgba(99,91,255,.10), transparent 38%), var(--pan-cs-surface);
}

.pan-cs-bottom-cta > div {
    min-width: 0;
}

.pan-cs-bottom-cta h3 {
    margin: 8px 0 7px;
    color: var(--pan-cs-text);
    font-size: clamp(22px, 2.5vw, 30px);
    font-weight: 800;
    letter-spacing: -.8px;
    line-height: 1.3;
}

.pan-cs-bottom-cta p {
    max-width: 620px;
    margin: 0;
    color: var(--pan-cs-muted);
    font-size: 13px;
    line-height: 1.8;
}

.pan-cs-bottom-cta > .pan-cs-cta {
    flex-shrink: 0;
}

html[data-theme="dark"] .pan-core-services,
[data-theme="dark"] .pan-core-services {
    --pan-cs-bg: var(--bg, #10131d);
    --pan-cs-surface: var(--surface, #171b28);
    --pan-cs-text: var(--text, #f2f4fa);
    --pan-cs-muted: var(--muted, #a0a8bb);
    --pan-cs-line: var(--line, #2b3142);
    --pan-cs-accent-soft: rgba(120,112,255,.14);
}

html[data-theme="dark"] .pan-core-services .pan-cs-card,
[data-theme="dark"] .pan-core-services .pan-cs-card {
    border-color: #34334f;
    background: linear-gradient(145deg, #1b1d30 0%, #22213b 100%);
}

html[data-theme="dark"] .pan-core-services .pan-cs-card:hover,
[data-theme="dark"] .pan-core-services .pan-cs-card:hover {
    border-color: #6259a8;
    background: linear-gradient(145deg, #24243f 0%, #2b2850 100%);
    box-shadow: 0 16px 35px rgba(0,0,0,.2);
}

html[data-theme="dark"] .pan-core-services .pan-cs-icon,
[data-theme="dark"] .pan-core-services .pan-cs-icon {
    border-color: #3e396c;
    background: #2c2850;
    color: #b9b2ff;
}

html[data-theme="dark"] .pan-core-services .pan-cs-card:hover .pan-cs-icon,
[data-theme="dark"] .pan-core-services .pan-cs-card:hover .pan-cs-icon {
    background: #635bff;
    color: #fff;
}

html[data-theme="dark"] .pan-core-services .pan-cs-outcome,
[data-theme="dark"] .pan-core-services .pan-cs-outcome {
    border-color: #38334f;
}

html[data-theme="dark"] .pan-core-services .pan-cs-link,
[data-theme="dark"] .pan-core-services .pan-cs-link {
    color: #b9b2ff !important;
}

html[data-theme="dark"] .pan-cs-featured,
html[data-theme="dark"] .pan-cs-bottom-cta,
[data-theme="dark"] .pan-cs-featured,
[data-theme="dark"] .pan-cs-bottom-cta {
    box-shadow: none;
}

@keyframes panCsPulse {
    0%, 100% { box-shadow: 0 0 0 4px rgba(50,187,145,.12); }
    50% { box-shadow: 0 0 0 8px rgba(50,187,145,.035); }
}

@keyframes panCsOrbit {
    from { transform: translate(-50%, -50%) rotate(0deg); }
    to { transform: translate(-50%, -50%) rotate(360deg); }
}

@keyframes panCsFloat {
    0%, 100% { transform: translateY(0) rotateY(0deg); }
    50% { transform: translateY(-8px) rotateY(7deg); }
}

@keyframes panCsFloatLabel {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-5px); }
}

@media (min-width: 1500px) {
    .pan-cs-container {
        width: min(1320px, calc(100% - 64px));
    }

    .pan-cs-grid {
        gap: 24px;
    }

    .pan-cs-card {
        padding: 28px;
    }
}

@media (max-width: 1050px) {
    .pan-core-services {
        padding: 82px 0;
    }

    .pan-cs-heading {
        grid-template-columns: 1fr;
        gap: 17px;
    }

    .pan-cs-heading > p {
        max-width: 650px;
    }

    .pan-cs-featured {
        grid-template-columns: minmax(0, 1fr) minmax(200px, .8fr);
        padding: 40px;
    }

    .pan-cs-grid,
    .pan-cs-secondary-grid,
    .pan-cs-maintenance-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .pan-cs-card {
        padding: 23px;
    }

    .pan-cs-category-heading > p {
        max-width: 380px;
    }
}

@media (max-width: 700px) {
    .pan-core-services {
        padding: 68px 0;
    }

    .pan-cs-container {
        width: calc(100% - 32px);
    }

    .pan-cs-heading {
        gap: 15px;
        margin-bottom: 32px;
    }

    .pan-cs-heading h2 {
        font-size: clamp(33px, 8vw, 46px);
        letter-spacing: -1.5px;
    }

    .pan-cs-heading > p {
        font-size: 14px;
    }

    .pan-cs-featured {
        grid-template-columns: 1fr;
        gap: 5px;
        min-height: auto;
        padding: 29px 24px 14px;
        border-radius: 22px;
    }

    .pan-cs-featured h3 {
        margin-top: 17px;
        font-size: clamp(29px, 7.5vw, 39px);
        letter-spacing: -1.2px;
    }

    .pan-cs-featured-content > p {
        font-size: 13px;
    }

    .pan-cs-visual {
        min-height: 225px;
        margin-top: 5px;
    }

    .pan-cs-orbit-one {
        width: 190px;
        height: 190px;
    }

    .pan-cs-orbit-two {
        width: 145px;
        height: 145px;
    }

    .pan-cs-orbit-three {
        width: 102px;
        height: 102px;
    }

    .pan-cs-category-heading {
        align-items: flex-start;
        flex-direction: column;
        gap: 10px;
        margin-top: 58px;
    }

    .pan-cs-category-heading h3 {
        font-size: 29px;
        letter-spacing: -.8px;
    }

    .pan-cs-category-heading > p {
        max-width: 600px;
    }

    .pan-cs-grid,
    .pan-cs-secondary-grid,
    .pan-cs-maintenance-grid {
        gap: 13px;
    }

    .pan-cs-card {
        min-height: 290px;
        padding: 21px;
        border-radius: 17px;
    }

    .pan-cs-card-top {
        margin-bottom: 20px;
    }

    .pan-cs-card h4 {
        font-size: 18px;
    }

    .pan-cs-card > p {
        font-size: 12px;
    }

    .pan-cs-bottom-cta {
        align-items: flex-start;
        flex-direction: column;
        gap: 20px;
        margin-top: 48px;
        padding: 24px;
    }

    .pan-cs-bottom-cta h3 {
        font-size: 25px;
    }

    .pan-cs-bottom-cta > .pan-cs-cta {
        width: 100%;
    }
}

@media (max-width: 460px) {
    .pan-cs-grid,
    .pan-cs-secondary-grid,
    .pan-cs-maintenance-grid {
        grid-template-columns: 1fr;
    }

    .pan-cs-card {
        min-height: 0;
        padding: 23px;
    }

    .pan-cs-card-top {
        margin-bottom: 18px;
    }

    .pan-cs-card h4 {
        font-size: 20px;
    }

    .pan-cs-card > p {
        margin-bottom: 20px;
        font-size: 13px;
    }

    .pan-cs-outcome {
        margin-top: 0;
    }

    .pan-cs-float-label {
        padding: 8px 10px;
        font-size: 9px;
    }

    .pan-cs-float-top {
        right: -3px;
    }

    .pan-cs-float-bottom {
        left: -3px;
    }

    .pan-cs-cta {
        min-height: 46px;
    }
}

@media (hover: none) {
    .pan-cs-card:hover {
        transform: none;
    }

    .pan-cs-card:hover .pan-cs-icon {
        transform: none;
    }
}

@media (prefers-reduced-motion: reduce) {
    .pan-core-services *,
    .pan-core-services *::before,
    .pan-core-services *::after {
        scroll-behavior: auto !important;
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
    }
}
</style>






















<style>
.pan-core-services {
    --pan-cs-bg: var(--bg, #fff);
    --pan-cs-surface: var(--surface, #fff);
    --pan-cs-text: var(--text, #172033);
    --pan-cs-muted: var(--muted, #667085);
    --pan-cs-line: var(--line, #e7eaf0);
    --pan-cs-accent: var(--primary, #635bff);
    --pan-cs-accent-dark: var(--primary-deep, #4941d8);
    --pan-cs-accent-soft: var(--primary-soft, #f0efff);
    position: relative;
    isolation: isolate;
    overflow: hidden;
    padding: 100px 0;
    background: var(--pan-cs-bg);
    color: var(--pan-cs-text);
    font-family: inherit;
}

.pan-core-services *,
.pan-core-services *::before,
.pan-core-services *::after {
    box-sizing: border-box;
}

.pan-core-services a {
    color: inherit;
    text-decoration: none;
}

.pan-core-services svg {
    display: block;
    width: 100%;
    height: 100%;
}

.pan-cs-container {
    width: min(1240px, calc(100% - 48px));
    margin-inline: auto;
}

.pan-cs-heading {
    display: grid;
    grid-template-columns: minmax(0, 1.2fr) minmax(260px, .8fr);
    align-items: end;
    gap: 48px;
    margin-bottom: 46px;
}

.pan-cs-heading-copy {
    max-width: 760px;
}

.pan-cs-label,
.pan-cs-category-kicker {
    display: inline-block;
    color: var(--pan-cs-accent);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.8px;
    line-height: 1.6;
}

.pan-cs-heading h2 {
    margin: 15px 0 0;
    color: var(--pan-cs-text);
    font-size: clamp(34px, 4.4vw, 57px);
    font-weight: 800;
    letter-spacing: -2.2px;
    line-height: 1.12;
}

.pan-cs-heading h2 span {
    display: block;
    color: var(--pan-cs-accent);
}

.pan-cs-heading > p {
    max-width: 440px;
    margin: 0 0 5px;
    color: var(--pan-cs-muted);
    font-size: 15px;
    line-height: 1.9;
}

.pan-cs-featured {
    position: relative;
    display: grid;
    grid-template-columns: 1.1fr .9fr;
    align-items: center;
    min-height: 350px;
    overflow: hidden;
    padding: 48px 56px;
    border: 1px solid var(--pan-cs-line);
    border-radius: 26px;
    background: radial-gradient(circle at 85% 10%, rgba(99,91,255,.12), transparent 38%), var(--pan-cs-surface);
    box-shadow: 0 12px 35px rgba(20,25,50,.04);
}

.pan-cs-featured-content {
    position: relative;
    z-index: 2;
    max-width: 530px;
}

.pan-cs-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    color: var(--pan-cs-muted);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.3px;
}

.pan-cs-live-dot {
    width: 8px;
    height: 8px;
    flex-shrink: 0;
    border-radius: 50%;
    background: #32bb91;
    animation: panCsPulse 2s ease-in-out infinite;
}

.pan-cs-featured h3 {
    max-width: 510px;
    margin: 20px 0 14px;
    color: var(--pan-cs-text);
    font-size: clamp(30px, 3.5vw, 44px);
    font-weight: 800;
    letter-spacing: -1.7px;
    line-height: 1.12;
}

.pan-cs-featured-content > p {
    max-width: 470px;
    margin: 0 0 24px;
    color: var(--pan-cs-muted);
    font-size: 14px;
    line-height: 1.9;
}

.pan-cs-cta {
    display: inline-flex;
    min-height: 48px;
    align-items: center;
    justify-content: center;
    gap: 18px;
    padding: 0 21px;
    border: 1px solid var(--pan-cs-accent);
    border-radius: 12px;
    background: var(--pan-cs-accent);
    color: #fff !important;
    font-size: 13px;
    font-weight: 750;
    transition: background .25s ease, transform .25s ease, box-shadow .25s ease;
}

.pan-cs-cta span {
    font-size: 18px;
    transition: transform .25s ease;
}

.pan-cs-cta:hover {
    transform: translateY(-3px);
    background: var(--pan-cs-accent-dark);
    box-shadow: 0 10px 25px rgba(99,91,255,.22);
}

.pan-cs-cta:hover span {
    transform: translate(2px, -2px);
}

.pan-cs-visual {
    position: relative;
    display: grid;
    min-height: 255px;
    place-items: center;
    isolation: isolate;
}

.pan-cs-orbit {
    position: absolute;
    top: 50%;
    left: 50%;
    border: 1px solid rgba(99,91,255,.2);
    border-radius: 50%;
    transform: translate(-50%, -50%);
}

.pan-cs-orbit-one {
    width: 245px;
    height: 245px;
    animation: panCsOrbit 30s linear infinite;
}

.pan-cs-orbit-two {
    width: 185px;
    height: 185px;
    border-style: dashed;
    animation: panCsOrbit 24s linear infinite reverse;
}

.pan-cs-orbit-three {
    width: 125px;
    height: 125px;
    border-color: rgba(99,91,255,.35);
    animation: panCsOrbit 20s linear infinite;
}

.pan-cs-center-mark {
    position: relative;
    z-index: 3;
    display: grid;
    width: 104px;
    height: 104px;
    padding: 0;
    place-items: center;
    background: transparent;
    border: none;
    border-radius: 0;
    box-shadow: none;
    animation: panCsFloat 5s ease-in-out infinite;
}

.pan-cs-center-mark img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: contain;
    background: transparent;
    border: none;
    border-radius: 0;
    box-shadow: none;
}

.pan-cs-orbit-node {
    position: absolute;
    top: 50%;
    left: 50%;
    z-index: 2;
    display: grid;
    width: 43px;
    height: 43px;
    padding: 11px;
    place-items: center;
    border: 1px solid rgba(99,91,255,.22);
    border-radius: 15px;
    background: linear-gradient(145deg, #fff, #f0eeff);
    color: #635bff;
    box-shadow: 0 9px 24px rgba(65,54,155,.15);
    transform-origin: center;
    will-change: transform;
}

.pan-cs-orbit-node svg {
    width: 100%;
    height: 100%;
}

.pan-cs-node-one {
    animation: panCsNodeOrbitOne 13s linear infinite;
}

.pan-cs-node-two {
    animation: panCsNodeOrbitTwo 17s linear infinite;
}

.pan-cs-node-three {
    animation: panCsNodeOrbitThree 21s linear infinite;
}

.pan-cs-node-four {
    animation: panCsNodeOrbitFour 15s linear infinite;
}

.pan-cs-float-label {
    position: absolute;
    z-index: 2;
    padding: 10px 13px;
    border: 1px solid var(--pan-cs-line);
    border-radius: 10px;
    background: var(--pan-cs-surface);
    color: var(--pan-cs-text);
    box-shadow: 0 8px 25px rgba(20,25,50,.08);
    font-size: 10px;
    font-weight: 750;
    white-space: nowrap;
}

.pan-cs-float-top {
    top: 24px;
    right: 0;
    animation: panCsFloatLabel 5s ease-in-out infinite;
}

.pan-cs-float-bottom {
    bottom: 20px;
    left: 0;
    animation: panCsFloatLabel 5s ease-in-out 1s infinite;
}

.pan-cs-category-heading {
    display: flex;
    align-items: end;
    justify-content: space-between;
    gap: 30px;
    margin: 65px 0 23px;
}

.pan-cs-category-heading h3 {
    margin: 7px 0 0;
    color: var(--pan-cs-text);
    font-size: clamp(27px, 3vw, 37px);
    font-weight: 800;
    letter-spacing: -1.2px;
    line-height: 1.2;
}

.pan-cs-category-heading > p {
    max-width: 430px;
    margin: 0;
    color: var(--pan-cs-muted);
    font-size: 13px;
    line-height: 1.8;
}

.pan-cs-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px;
}

.pan-cs-card {
    position: relative;
    display: flex;
    min-width: 0;
    min-height: 300px;
    flex-direction: column;
    padding: 25px;
    overflow: hidden;
    border: 1px solid #e4e0ff;
    border-radius: 20px;
    background: linear-gradient(145deg, #fff 0%, #f5f4ff 100%);
    box-shadow: 0 6px 22px rgba(79,70,180,.06);
    transition: transform .28s ease, border-color .28s ease, box-shadow .28s ease, background .28s ease;
}

.pan-cs-card::before {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 3px;
    background: linear-gradient(90deg, #635bff, #32bb91);
    content: "";
    transform: scaleX(0);
    transform-origin: left;
    transition: transform .3s ease;
}

.pan-cs-card:hover {
    transform: translateY(-5px);
    border-color: #c7bfff;
    background: linear-gradient(145deg, #f8f7ff 0%, #eeebff 100%);
    box-shadow: 0 16px 35px rgba(79,70,180,.12);
}

.pan-cs-card:hover::before {
    transform: scaleX(1);
}

.pan-cs-card-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 25px;
}

.pan-cs-icon {
    display: grid;
    width: 48px;
    height: 48px;
    flex-shrink: 0;
    padding: 13px;
    place-items: center;
    border: 1px solid #dcd6ff;
    border-radius: 14px;
    background: #eae7ff;
    color: #635bff;
    transition: transform .3s ease, background .3s ease, color .3s ease;
}

.pan-cs-card:hover .pan-cs-icon {
    transform: translateY(-3px) rotate(-4deg);
    background: #635bff;
    color: #fff;
}

.pan-cs-number {
    color: #77718e;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.5px;
    opacity: .7;
}

.pan-cs-card h4 {
    margin: 0 0 10px;
    color: var(--pan-cs-text);
    font-size: 19px;
    font-weight: 800;
    letter-spacing: -.45px;
    line-height: 1.4;
}

.pan-cs-card > p {
    margin: 0 0 22px;
    color: var(--pan-cs-muted);
    font-size: 13px;
    line-height: 1.8;
}

.pan-cs-outcome {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
    margin-top: auto;
    padding-top: 15px;
    border-top: 1px solid rgba(99,91,255,.14);
}

.pan-cs-outcome > span {
    color: var(--pan-cs-muted);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.1px;
}

.pan-cs-outcome strong {
    color: var(--pan-cs-text);
    font-size: 11px;
    font-weight: 750;
}

.pan-cs-link {
    display: inline-flex;
    width: fit-content;
    align-items: center;
    gap: 8px;
    margin-top: 16px;
    color: #635bff !important;
    font-size: 12px;
    font-weight: 800;
}

.pan-cs-link span {
    display: inline-block;
    font-size: 16px;
    transition: transform .25s ease;
}

.pan-cs-link:hover span {
    transform: translate(3px, -3px);
}

.pan-cs-secondary-heading {
    margin-top: 80px;
}

.pan-cs-secondary-grid,
.pan-cs-maintenance-grid {
    grid-template-columns: repeat(3, minmax(0, 1fr));
}

.pan-cs-bottom-cta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 28px;
    margin-top: 70px;
    padding: 32px 36px;
    border: 1px solid var(--pan-cs-line);
    border-radius: 20px;
    background: radial-gradient(circle at 100% 0%, rgba(99,91,255,.10), transparent 38%), var(--pan-cs-surface);
}

.pan-cs-bottom-cta > div {
    min-width: 0;
}

.pan-cs-bottom-cta h3 {
    margin: 8px 0 7px;
    color: var(--pan-cs-text);
    font-size: clamp(22px, 2.5vw, 30px);
    font-weight: 800;
    letter-spacing: -.8px;
    line-height: 1.3;
}

.pan-cs-bottom-cta p {
    max-width: 620px;
    margin: 0;
    color: var(--pan-cs-muted);
    font-size: 13px;
    line-height: 1.8;
}

.pan-cs-bottom-cta > .pan-cs-cta {
    flex-shrink: 0;
}

html[data-theme="dark"] .pan-core-services,
[data-theme="dark"] .pan-core-services {
    --pan-cs-bg: var(--bg, #10131d);
    --pan-cs-surface: var(--surface, #171b28);
    --pan-cs-text: var(--text, #f2f4fa);
    --pan-cs-muted: var(--muted, #a0a8bb);
    --pan-cs-line: var(--line, #2b3142);
    --pan-cs-accent-soft: rgba(120,112,255,.14);
}

html[data-theme="dark"] .pan-core-services .pan-cs-card,
[data-theme="dark"] .pan-core-services .pan-cs-card {
    border-color: #34334f;
    background: linear-gradient(145deg, #1b1d30 0%, #22213b 100%);
}

html[data-theme="dark"] .pan-core-services .pan-cs-card:hover,
[data-theme="dark"] .pan-core-services .pan-cs-card:hover {
    border-color: #6259a8;
    background: linear-gradient(145deg, #24243f 0%, #2b2850 100%);
    box-shadow: 0 16px 35px rgba(0,0,0,.2);
}

html[data-theme="dark"] .pan-core-services .pan-cs-icon,
[data-theme="dark"] .pan-core-services .pan-cs-icon {
    border-color: #3e396c;
    background: #2c2850;
    color: #b9b2ff;
}

html[data-theme="dark"] .pan-core-services .pan-cs-card:hover .pan-cs-icon,
[data-theme="dark"] .pan-core-services .pan-cs-card:hover .pan-cs-icon {
    background: #635bff;
    color: #fff;
}

html[data-theme="dark"] .pan-core-services .pan-cs-outcome,
[data-theme="dark"] .pan-core-services .pan-cs-outcome {
    border-color: #38334f;
}

html[data-theme="dark"] .pan-core-services .pan-cs-link,
[data-theme="dark"] .pan-core-services .pan-cs-link {
    color: #b9b2ff !important;
}

html[data-theme="dark"] .pan-cs-featured,
html[data-theme="dark"] .pan-cs-bottom-cta,
[data-theme="dark"] .pan-cs-featured,
[data-theme="dark"] .pan-cs-bottom-cta {
    box-shadow: none;
}

@keyframes panCsPulse {
    0%, 100% {
        box-shadow: 0 0 0 4px rgba(50,187,145,.12);
    }
    50% {
        box-shadow: 0 0 0 8px rgba(50,187,145,.035);
    }
}

@keyframes panCsOrbit {
    from {
        transform: translate(-50%, -50%) rotate(0deg);
    }
    to {
        transform: translate(-50%, -50%) rotate(360deg);
    }
}

@keyframes panCsNodeOrbitOne {
    from {
        transform: translate(-50%, -50%) rotate(0deg) translateY(-106px) rotate(0deg);
    }
    to {
        transform: translate(-50%, -50%) rotate(360deg) translateY(-106px) rotate(-360deg);
    }
}

@keyframes panCsNodeOrbitTwo {
    from {
        transform: translate(-50%, -50%) rotate(85deg) translateY(-78px) rotate(-85deg);
    }
    to {
        transform: translate(-50%, -50%) rotate(445deg) translateY(-78px) rotate(-445deg);
    }
}

@keyframes panCsNodeOrbitThree {
    from {
        transform: translate(-50%, -50%) rotate(190deg) translateY(-122px) rotate(-190deg);
    }
    to {
        transform: translate(-50%, -50%) rotate(550deg) translateY(-122px) rotate(-550deg);
    }
}

@keyframes panCsNodeOrbitFour {
    from {
        transform: translate(-50%, -50%) rotate(270deg) translateY(-92px) rotate(-270deg);
    }
    to {
        transform: translate(-50%, -50%) rotate(630deg) translateY(-92px) rotate(-630deg);
    }
}

@keyframes panCsFloat {
    0%, 100% {
        transform: translateY(0) rotateY(0deg);
    }
    50% {
        transform: translateY(-8px) rotateY(7deg);
    }
}

@keyframes panCsFloatLabel {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-5px);
    }
}

@media (min-width: 1500px) {
    .pan-cs-container {
        width: min(1320px, calc(100% - 64px));
    }

    .pan-cs-grid {
        gap: 24px;
    }

    .pan-cs-card {
        padding: 28px;
    }
}

@media (max-width: 1050px) {
    .pan-core-services {
        padding: 82px 0;
    }

    .pan-cs-heading {
        grid-template-columns: 1fr;
        gap: 17px;
    }

    .pan-cs-heading > p {
        max-width: 650px;
    }

    .pan-cs-featured {
        grid-template-columns: minmax(0, 1fr) minmax(200px, .8fr);
        padding: 40px;
    }

    .pan-cs-grid,
    .pan-cs-secondary-grid,
    .pan-cs-maintenance-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .pan-cs-card {
        padding: 23px;
    }

    .pan-cs-category-heading > p {
        max-width: 380px;
    }
}

@media (max-width: 700px) {
    .pan-core-services {
        padding: 68px 0;
    }

    .pan-cs-container {
        width: calc(100% - 32px);
    }

    .pan-cs-heading {
        gap: 15px;
        margin-bottom: 32px;
    }

    .pan-cs-heading h2 {
        font-size: clamp(33px, 8vw, 46px);
        letter-spacing: -1.5px;
    }

    .pan-cs-heading > p {
        font-size: 14px;
    }

    .pan-cs-featured {
        grid-template-columns: 1fr;
        gap: 5px;
        min-height: auto;
        padding: 29px 24px 14px;
        border-radius: 22px;
    }

    .pan-cs-featured h3 {
        margin-top: 17px;
        font-size: clamp(29px, 7.5vw, 39px);
        letter-spacing: -1.2px;
    }

    .pan-cs-featured-content > p {
        font-size: 13px;
    }

    .pan-cs-visual {
        min-height: 225px;
        margin-top: 5px;
    }

    .pan-cs-orbit-one {
        width: 190px;
        height: 190px;
    }

    .pan-cs-orbit-two {
        width: 145px;
        height: 145px;
    }

    .pan-cs-orbit-three {
        width: 102px;
        height: 102px;
    }

    .pan-cs-center-mark {
        width: 86px;
        height: 86px;
        padding: 0;
        border: none;
        border-radius: 0;
        background: transparent;
        box-shadow: none;
    }

    .pan-cs-center-mark img {
        border: none;
        border-radius: 0;
        background: transparent;
        box-shadow: none;
    }

    .pan-cs-orbit-node {
        width: 36px;
        height: 36px;
        padding: 9px;
        border-radius: 12px;
    }

    .pan-cs-category-heading {
        align-items: flex-start;
        flex-direction: column;
        gap: 10px;
        margin-top: 58px;
    }

    .pan-cs-category-heading h3 {
        font-size: 29px;
        letter-spacing: -.8px;
    }

    .pan-cs-category-heading > p {
        max-width: 600px;
    }

    .pan-cs-grid,
    .pan-cs-secondary-grid,
    .pan-cs-maintenance-grid {
        gap: 13px;
    }

    .pan-cs-card {
        min-height: 290px;
        padding: 21px;
        border-radius: 17px;
    }

    .pan-cs-card-top {
        margin-bottom: 20px;
    }

    .pan-cs-card h4 {
        font-size: 18px;
    }

    .pan-cs-card > p {
        font-size: 12px;
    }

    .pan-cs-bottom-cta {
        align-items: flex-start;
        flex-direction: column;
        gap: 20px;
        margin-top: 48px;
        padding: 24px;
    }

    .pan-cs-bottom-cta h3 {
        font-size: 25px;
    }

    .pan-cs-bottom-cta > .pan-cs-cta {
        width: 100%;
    }
}

@media (max-width: 460px) {
    .pan-cs-grid,
    .pan-cs-secondary-grid,
    .pan-cs-maintenance-grid {
        grid-template-columns: 1fr;
    }

    .pan-cs-card {
        min-height: 0;
        padding: 23px;
    }

    .pan-cs-card-top {
        margin-bottom: 18px;
    }

    .pan-cs-card h4 {
        font-size: 20px;
    }

    .pan-cs-card > p {
        margin-bottom: 20px;
        font-size: 13px;
    }

    .pan-cs-outcome {
        margin-top: 0;
    }

    .pan-cs-float-label {
        padding: 8px 10px;
        font-size: 9px;
    }

    .pan-cs-float-top {
        right: -3px;
    }

    .pan-cs-float-bottom {
        left: -3px;
    }

    .pan-cs-cta {
        min-height: 46px;
    }
}

@media (hover: none) {
    .pan-cs-card:hover {
        transform: none;
    }

    .pan-cs-card:hover .pan-cs-icon {
        transform: none;
    }
}

@media (prefers-reduced-motion: reduce) {
    .pan-core-services *,
    .pan-core-services *::before,
    .pan-core-services *::after {
        scroll-behavior: auto !important;
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
    }

    .pan-cs-orbit-node {
        animation: none !important;
    }
}
</style>











<section class="hero" id="top">

<canvas id="panatomics-three-canvas" class="hero-three-canvas" aria-hidden="true"></canvas>

<div class="container hero-grid">

<div class="hero-copy">

<div class="ptz-hero-kicker"><span aria-hidden="true"></span> TECHNOLOGY · AUTOMATION · GROWTH</div>
<h1 class="hero-title" data-aos="zoom-in" data-aos-duration="700" data-aos-easing="ease-out-cubic">Build smarter.<br/><span class="line-two">Move with <span class="text-gradient typewriter-word" id="panatomicsTypewriter" data-words="clarity.|confidence.|purpose.|momentum." aria-label="clarity.">clarity.</span><span class="typewriter-cursor" aria-hidden="true"></span></span></h1>

<p class="hero-description" data-aos="zoom-in-up" data-aos-duration="700" data-aos-easing="ease-out-cubic">From high-performing websites and mobile apps to CRM, automation and digital marketing — Patrozen brings the technology and strategy your business needs to move forward.</p>

<div class="hero-actions"><a class="button button-primary" data-aos="zoom-in-down" data-aos-duration="700" data-aos-easing="ease-out-cubic" href="{{ $landingPrimaryUrl }}">{{ $landingPrimaryLabel }} <svg fill="none" height="15" stroke="currentColor" stroke-width="2" viewbox="0 0 24 24" width="15"><path d="M5 12h14m-6-6 6 6-6 6"></path></svg></a><a class="button" data-aos="zoom-in-left" data-aos-duration="700" data-aos-easing="ease-out-cubic" href="#client-relationships"><svg fill="none" height="15" stroke="currentColor" stroke-width="1.8" viewbox="0 0 24 24" width="15"><path d="m9 18 6-6-6-6"></path></svg>Explore our solutions</a></div>

<div class="hero-proof hero-proof-honest"><strong data-aos="zoom-in-right" data-aos-duration="650" data-aos-easing="ease-out-cubic">Built around your workflow</strong><span> · Designed for everyday coordination</span></div></div>

<div class="hero-footnote"><svg fill="none" height="14" stroke="currentColor" stroke-width="2" viewbox="0 0 24 24" width="14"><path d="m5 12 4 4L19 6"></path></svg>A clearer way to coordinate people, projects, and progress.</div>

</div>

<div aria-label="Subtle animated particle field" class="hero-particle-field">

<canvas aria-hidden="true" data-aos="zoom-out" data-aos-duration="650" data-aos-easing="ease-out-cubic" id="panatomics-particles"></canvas>

<div class="hero-particle-caption">Less friction · More focus · Better work</div>

</div>

</div>

</section>

<section class="section service-suite" id="services">
    <div class="container">

        <!-- Section Heading -->
        <div class="expanded-section-heading services-heading">
            <div>
                <span class="section-label">Services &amp; solutions</span>
                <h2 class="section-title">
                    Digital solutions.<span class="text-gradient"> Built to move you forward.</span>
                </h2>
            </div>

            <p class="section-copy">
                Explore our development capabilities, then compare the available plans in one transparent table.
            </p>
        </div>

        @php
            $serviceList = collect($services ?? [])
                ->filter(fn ($service) => (bool) $service->is_active)
                ->values();

            $servicePlanLists = $serviceList->map(fn ($service) =>
                collect($service->pricingPlans ?? [])
                    ->where('is_active', true)
                    ->sortBy('price')
                    ->values()
            );

            $maxPlanRows = max(
                1,
                (int) $servicePlanLists->map(fn ($plans) => $plans->count())->max()
            );

            $formatServicePrice = function ($amount, $currency = 'INR') {
                $currency = $currency ?: 'INR';

                return ($currency === 'INR' ? '₹' : $currency . ' ')
                    . number_format((float) $amount, 0);
            };
        @endphp

        @if ($serviceList->isNotEmpty())


            <!-- Open, sculptural service showcase. All service content comes from the existing catalog. -->
            <div class="ptz-sculpture">
                <div class="ptz-sculpture-head">
                    <span>CAPABILITIES / {{ str_pad($serviceList->count(), 2, '0', STR_PAD_LEFT) }}</span>
                    <a href="#service-plan-comparison">Compare pricing <span aria-hidden="true">↓</span></a>
                </div>
                @foreach ($serviceList as $serviceIndex => $service)
                    @php
                        $showcasePlans = $servicePlanLists->get($serviceIndex, collect());
                        $showcaseStarting = $showcasePlans->min('price') ?? $service->starting_price;
                        $showcaseCurrency = $showcasePlans->first()?->currency ?? $service->currency ?? 'INR';
                        $showcaseShape = $serviceIndex % 4;
                    @endphp
                    <article class="ptz-sculpture-row">
                        <div class="ptz-sculpture-visual ptz-shape-{{ $showcaseShape }}" aria-hidden="true">
                            <div class="ptz-sculpture-grid"></div>
                            <div class="ptz-sculpture-orbit ptz-orbit-a"></div>
                            <div class="ptz-sculpture-orbit ptz-orbit-b"></div>
                            <div class="ptz-sculpture-object">
                                <svg viewBox="0 0 240 190" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
                                    <defs>
                                        <linearGradient id="ptz-metal-{{ $service->id }}" x1="15" y1="10" x2="200" y2="170" gradientUnits="userSpaceOnUse"><stop stop-color="#efffd0"/><stop offset=".42" stop-color="#94bf72"/><stop offset="1" stop-color="#284938"/></linearGradient>
                                        <linearGradient id="ptz-glass-{{ $service->id }}" x1="35" y1="25" x2="205" y2="175" gradientUnits="userSpaceOnUse"><stop stop-color="#426e50"/><stop offset="1" stop-color="#102021"/></linearGradient>
                                    </defs>
                                    @if ($showcaseShape === 0)
                                        <path d="M26 55 52 32 215 50 215 148 188 170 26 151Z" fill="#182e28" stroke="#80ae75"/>
                                        <path d="m26 55 162 18 27-23M188 73v97" stroke="#b4d891"/>
                                        <path d="m26 55 162 18v78L26 133Z" fill="url(#ptz-glass-{{ $service->id }})" stroke="url(#ptz-metal-{{ $service->id }})" stroke-width="2"/>
                                        <path d="m26 55 162 18v15L26 70Z" fill="#85aa72"/><circle cx="37" cy="64" r="2" fill="#102021"/><circle cx="44" cy="65" r="2" fill="#102021"/>
                                        <path d="m76 92-13 11 13 14m55-18 13 14-13 11m-16-34-14 36" stroke="#d9f99d" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                                    @elseif ($showcaseShape === 1)
                                        <path d="M77 18 145 30Q160 33 160 48V153Q160 165 148 172L136 179 67 164Q57 162 57 148V38Q57 24 77 18Z" fill="#284938" stroke="#8fbf79"/>
                                        <path d="M69 25 133 36Q145 39 145 51V164Q145 177 133 174L69 161Q58 159 58 146V38Q58 22 69 25Z" fill="url(#ptz-metal-{{ $service->id }})"/>
                                        <path d="M69 33 133 44Q137 45 137 51V162Q137 167 132 166L71 154Q65 153 65 146V40Q65 32 69 33Z" fill="url(#ptz-glass-{{ $service->id }})"/>
                                        <path d="m91 42 21 4" stroke="#d9f99d" stroke-width="3" stroke-linecap="round"/><rect x="78" y="65" width="46" height="39" rx="8" transform="rotate(9 78 65)" fill="#b4d891" fill-opacity=".75"/><path d="m87 82 8 9 15-14M78 118l47 9m-47 4 31 6" stroke="#d9f99d" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M166 68 202 58 218 81 181 93Z" fill="#b4d891" stroke="#d9f99d"/><path d="m181 93 37-12v31l-37 13-15-24V68" fill="#315b43" stroke="#8fbf79"/>
                                    @elseif ($showcaseShape === 2)
                                        <path d="m31 69 90-36 88 34-89 39Z" fill="url(#ptz-metal-{{ $service->id }})"/><path d="m31 69 89 37v68l-89-36Z" fill="url(#ptz-glass-{{ $service->id }})" stroke="#8fbf79"/><path d="m120 106 89-39v68l-89 39Z" fill="#335e45" stroke="#8fbf79"/>
                                        <path d="m66 55 89 36v31l-21 9V100L45 63" fill="#e4fbb8" fill-opacity=".75"/><path d="m92 45 88 34" stroke="#254332" stroke-width="2"/><path d="m49 110 36 15m-36-4 23 10" stroke="#c5e4a3" stroke-width="3" stroke-linecap="round"/>
                                        <path d="M94 36V29a26 26 0 0 1 52 0v7" stroke="#d9f99d" stroke-width="5" stroke-linecap="round"/>
                                    @else
                                        <path d="m120 19 84 48-84 49-84-49Z" fill="url(#ptz-metal-{{ $service->id }})"/><path d="m36 67 84 49v24L36 91Z" fill="#284938" stroke="#9dc486"/><path d="m120 116 84-49v24l-84 49Z" fill="#416f4d" stroke="#9dc486"/>
                                        <path d="m36 104 84 48 84-48v23l-84 49-84-49Z" fill="url(#ptz-glass-{{ $service->id }})" stroke="#8fbf79"/><path d="M120 152v24" stroke="#8fbf79"/>
                                        <path d="m82 61 22 29 16-34 15 34 23-29" stroke="#173024" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                                    @endif
                                </svg>
                            </div>
                            <span class="ptz-sculpture-coordinate">FIG. {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <div class="ptz-sculpture-copy">
                            <span class="ptz-sculpture-category"><span aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }} / </span>{{ $service->category?->name ?? 'Service' }}</span>
                            <h3><a href="{{ route('services.show', $service->slug) }}">{{ $service->name }}</a></h3>
                            <p>{{ \Illuminate\Support\Str::limit(strip_tags($service->tagline ?: ($service->description ?? '')), 180) }}</p>
                            <div class="ptz-sculpture-actions">
                                <div class="ptz-sculpture-price">
                                    @if (!is_null($showcaseStarting))
                                        <small>Starting from</small>
                                        <strong>{{ $formatServicePrice($showcaseStarting, $showcaseCurrency) }}</strong>
                                    @else
                                        <strong>Request pricing</strong>
                                    @endif
                                </div>
                                <a class="ptz-sculpture-link" href="#contact" aria-label="Request a quote for {{ $service->name }}">Request a quote <span aria-hidden="true">↗</span></a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <details class="ptz-fold" id="service-plan-comparison"><summary><span><strong>Compare all pricing plans</strong><small>View inclusions, delivery timelines and prices</small></span><span class="ptz-fold-icon" aria-hidden="true"></span></summary><div class="ptz-fold-body"><div class="ptz-compare-intro">
                <span class="section-label">Plans &amp; pricing</span>
                <h3>Compare services side by side.</h3>
                <p>Explore the current plans, inclusions and delivery timelines.</p>
            </div>

            <!-- Main Comparison Table -->
            <p class="ptz-table-scroll-note">Swipe or scroll horizontally to compare all services.</p>
            <div class="service-compare-table-wrap" role="region" aria-label="Service pricing comparison" tabindex="0">
                <table class="service-compare-table" style="--ptz-service-count: {{ $serviceList->count() }};">
                    <thead>
                        <tr>
                            <th scope="col" class="compare-row-label">
                                <span class="table-heading-eyebrow">OVERVIEW</span>
                                <strong>Service details</strong>
                            </th>

                            @foreach ($serviceList as $service)
                                <th scope="col">
                                    <span class="compare-service-category">
                                        {{ $service->category?->name ?? 'Service' }}
                                    </span>

                                    <strong class="compare-service-name">
                                        {{ $service->name }}
                                    </strong>

                                    <p class="compare-service-description">
                                        {{ \Illuminate\Support\Str::limit(
                                            strip_tags($service->tagline ?: ($service->description ?? 'Professional solutions tailored to your business.')),
                                            180
                                        ) }}
                                    </p>
                                </th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody>
                        <!-- Starting Price -->
                        <tr class="compare-starting-row">
                            <th class="compare-row-label">Starting price</th>

                            @foreach ($serviceList as $serviceIndex => $service)
                                @php
                                    $plans = $servicePlanLists->get($serviceIndex, collect());
                                    $starting = $plans->min('price') ?? $service->starting_price;
                                @endphp

                                <td data-service-name="{{ $service->name }}">
                                    @if (!is_null($starting))
                                        <strong class="compare-starting-price">
                                            {{ $formatServicePrice($starting, $service->currency ?? 'INR') }}
                                        </strong>
                                        <span class="compare-price-caption">Starting from</span>
                                    @else
                                        <span class="compare-unavailable">Contact for pricing</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>

                        <!-- Pricing Plans -->
                        @for ($planIndex = 0; $planIndex < $maxPlanRows; $planIndex++)
                            <tr>
                                <th class="compare-row-label">


                                    {{ ['Plan 1', 'Plan 2', 'Plan 3'][$planIndex] ?? 'Plan ' . ($planIndex + 1) }}
                                </th>

                                @foreach ($serviceList as $serviceIndex => $service)
                                    @php
                                        $plans = $servicePlanLists->get($serviceIndex, collect());
                                        $plan = $plans->get($planIndex);
                                    @endphp

                                    <td data-service-name="{{ $service->name }}">
                                        @if ($plan)
                                            <div class="compare-plan-name">
                                                {{ $plan->name }}

                                                @if ($plan->is_featured)
                                                    <span class="compare-popular">Popular</span>
                                                @endif
                                            </div>

                                            <div class="compare-plan-price">
                                                {{ $formatServicePrice(
                                                    $plan->price,
                                                    $plan->currency ?? $service->currency ?? 'INR'
                                                ) }}
                                            </div>

                                            @if ($plan->compare_at_price && $plan->compare_at_price > $plan->price)
                                                <del class="compare-old-price">
                                                    {{ $formatServicePrice(
                                                        $plan->compare_at_price,
                                                        $plan->currency ?? $service->currency ?? 'INR'
                                                    ) }}
                                                </del>
                                            @endif

                                            <div class="compare-plan-meta">
                                                <span>Delivery</span>
                                                <strong>
                                                    {{ $plan->delivery_days ? $plan->delivery_days . ' days' : 'To be agreed' }}
                                                </strong>
                                            </div>

                                            <div class="compare-plan-meta">
                                                <span>Revisions</span>
                                                <strong>
                                                    {{ $plan->unlimited_revisions ? 'Unlimited' : ($plan->revision_limit ?? 'To be agreed') }}
                                                </strong>
                                            </div>

                                            @if (is_array($plan->features) && count($plan->features))
                                                <ul class="compare-features">
                                                    @foreach (array_slice($plan->features, 0, 5) as $feature)
                                                        @php
                                                            $featureText = is_array($feature)
                                                                ? ($feature['name'] ?? $feature['title'] ?? '')
                                                                : $feature;
                                                        @endphp

                                                        @if (filled($featureText))
                                                            <li>
                                                                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                                                    <path d="m4 10 4 4 8-8"
                                                                          stroke="currentColor"
                                                                          stroke-width="1.8"
                                                                          stroke-linecap="round"
                                                                          stroke-linejoin="round"/>
                                                                </svg>
                                                                <span>{{ $featureText }}</span>
                                                            </li>
                                                        @endif
                                                    @endforeach
                                                </ul>
                                            @endif
                                        @else
                                            <span class="compare-unavailable">Not available</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endfor

                        <!-- One Quote Button Per Service -->
                        <tr class="compare-cta-row">
                            <th class="compare-row-label">Next step</th>

                            @foreach ($serviceList as $service)
                                <td data-service-name="{{ $service->name }}">
                                    <a class="compare-choose"
                                       href="#contact"
                                       aria-label="Request a quote for {{ $service->name }}">
                                        <span>Request a quote</span>
                                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                            <path d="M4 10h12m-5-5 5 5-5 5"
                                                  stroke="currentColor"
                                                  stroke-width="1.8"
                                                  stroke-linecap="round"
                                                  stroke-linejoin="round"/>
                                        </svg>
                                    </a>
                                </td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
</div></details>



        @else
            <p class="service-empty-state">
                Services are coming soon. Published and active services will appear here automatically.
            </p>
        @endif

        <p class="section-footnote">
            Plan details, deliverables and delivery timelines depend on the confirmed scope.
            Contact us for a tailored proposal.
        </p>

    </div>
</section>

<section class="pan-core-services" id="digital-marketing">
    <div class="pan-cs-container">

        <header class="pan-cs-heading">
            <div class="pan-cs-heading-copy">
                <span class="pan-cs-label">END-TO-END DIGITAL GROWTH</span>
                <h2>Digital marketing solutions <span>built around your goals.</span></h2>
            </div>
            <p>From search visibility and content strategy to social media growth and website maintenance, Patrozen helps businesses build a stronger digital presence.</p>
        </header>

        <div class="pan-cs-featured">
            <div class="pan-cs-featured-content">
                <span class="pan-cs-eyebrow"><span class="pan-cs-live-dot"></span> DIGITAL GROWTH, CONNECTED</span>
                <h3>One clear strategy. Multiple ways to grow.</h3>
                <p>Bring search, content, social media, and website performance together with services shaped around your business priorities.</p>
                <a href="#contact" class="pan-cs-cta">Discuss your goals <span>↗</span></a>
            </div>

            <div class="pan-cs-visual" aria-hidden="true">
                <div class="pan-cs-orbit pan-cs-orbit-one"></div>
                <div class="pan-cs-orbit pan-cs-orbit-two"></div>
                <div class="pan-cs-orbit pan-cs-orbit-three"></div>

                <div class="pan-cs-center-mark">
                    <img src="{{ asset('images/patrozen-logo.svg') }}" alt="Patrozen Logo" width="180" height="39" loading="lazy" decoding="async">
                </div>

                <span class="pan-cs-orbit-node pan-cs-node-one">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M3 17 9 11l4 4 8-9"/>
                        <path d="M15 6h6v6"/>
                    </svg>
                </span>

                <span class="pan-cs-orbit-node pan-cs-node-two">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="10.8" cy="10.8" r="6.8"/>
                        <path d="m16 16 4.5 4.5"/>
                    </svg>
                </span>

                <span class="pan-cs-orbit-node pan-cs-node-three">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M4 19V5M4 19h16"/>
                        <path d="m7 15 3-4 3 2 5-7"/>
                    </svg>
                </span>

                <span class="pan-cs-orbit-node pan-cs-node-four">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 3 20 6v5c0 5-3.4 8.2-8 10-4.6-1.8-8-5-8-10V6z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                </span>

                <span class="pan-cs-float-label pan-cs-float-top">Search visibility</span>
                <span class="pan-cs-float-label pan-cs-float-bottom">Sustainable growth</span>
            </div>
        </div>

        <details class="ptz-fold ptz-marketing-fold"><summary><span><strong>SEO Services</strong><small>Build a stronger search foundation, reach the right audience, and measure progress with clear reporting.</small></span><span class="ptz-fold-count">11 services</span><span class="ptz-fold-icon" aria-hidden="true"></span></summary><div class="ptz-fold-body"><div class="ptz-marketing-list">
            <article class="ptz-marketing-row"><div class="ptz-marketing-index" aria-hidden="true"><span>01</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <circle cx="10.8" cy="10.8" r="6.8"/>
                            <path d="m16 16 4.5 4.5M8 11h5M10.5 8.5v5"/>
                        </svg>
                    </div><div class="ptz-marketing-title"><h4>SEO Services</h4><small>Organic visibility</small></div><p>Increase organic traffic with search engine optimization strategies tailored to your audience and business goals.</p><a href="{{ route('services.show', 'seo-services') }}" class="pan-cs-link">Explore SEO <span>↗</span></a></article>

            <article class="ptz-marketing-row"><div class="ptz-marketing-index" aria-hidden="true"><span>02</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path d="M4 20V5M4 20h16"/>
                            <path d="m7 15 3-4 3 2 5-7"/>
                            <circle cx="18" cy="6" r="2"/>
                        </svg>
                    </div><div class="ptz-marketing-title"><h4>SEO Audits</h4><small>Actionable insights</small></div><p>Identify website SEO issues, review search performance, and prioritize improvements with an actionable audit.</p><a href="{{ route('services.show', 'seo-audits') }}" class="pan-cs-link">Audit your website <span>↗</span></a></article>

            <article class="ptz-marketing-row"><div class="ptz-marketing-index" aria-hidden="true"><span>03</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path d="M5 3h10l4 4v14H5z"/>
                            <path d="M14 3v5h5M8 12h8M8 16h6"/>
                        </svg>
                    </div><div class="ptz-marketing-title"><h4>Content SEO</h4><small>Relevant content</small></div><p>Build optimized content around search intent, relevant keywords, and the questions your customers are asking.</p><a href="{{ route('services.show', 'content-seo') }}" class="pan-cs-link">Plan content SEO <span>↗</span></a></article>

            <article class="ptz-marketing-row"><div class="ptz-marketing-index" aria-hidden="true"><span>04</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path d="M3 4h18v16H3zM3 9h18M8 9v11M8 14h13"/>
                        </svg>
                    </div><div class="ptz-marketing-title"><h4>Ecommerce SEO</h4><small>Product discovery</small></div><p>Improve product and category page discoverability with ecommerce-focused keyword and technical optimization.</p><a href="{{ route('services.show', 'ecommerce-seo') }}" class="pan-cs-link">Grow ecommerce SEO <span>↗</span></a></article>

            <article class="ptz-marketing-row"><div class="ptz-marketing-index" aria-hidden="true"><span>05</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path d="M10 13a5 5 0 0 0 7.1 0l2-2a5 5 0 0 0-7.1-7.1l-1.1 1.1"/>
                            <path d="M14 11a5 5 0 0 0-7.1 0l-2 2a5 5 0 0 0 7.1 7.1l1.1-1.1"/>
                        </svg>
                    </div><div class="ptz-marketing-title"><h4>Link Building</h4><small>Relevant authority</small></div><p>Develop a backlink strategy focused on relevant websites, useful resources, and sustainable domain authority.</p><a href="{{ route('services.show', 'link-building') }}" class="pan-cs-link">Build authority <span>↗</span></a></article>

            <article class="ptz-marketing-row"><div class="ptz-marketing-index" aria-hidden="true"><span>06</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/>
                            <circle cx="12" cy="10" r="2.5"/>
                        </svg>
                    </div><div class="ptz-marketing-title"><h4>Local SEO</h4><small>Local discovery</small></div><p>Improve local search presence and business profile consistency to help nearby customers find your services.</p><a href="{{ route('services.show', 'local-seo') }}" class="pan-cs-link">Improve local SEO <span>↗</span></a></article>

            <article class="ptz-marketing-row"><div class="ptz-marketing-index" aria-hidden="true"><span>07</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path d="M4 4h16v16H4z"/>
                            <path d="M8 8h8M8 12h6M8 15h8"/>
                        </svg>
                    </div><div class="ptz-marketing-title"><h4>On-Page SEO</h4><small>Page relevance</small></div><p>Optimize page titles, headings, internal links, and content structure to improve search relevance.</p><a href="{{ route('services.show', 'on-page-seo') }}" class="pan-cs-link">Optimize your pages <span>↗</span></a></article>

            <article class="ptz-marketing-row"><div class="ptz-marketing-index" aria-hidden="true"><span>08</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path d="M12 3v3M12 18v3M3 12h3M18 12h3"/>
                            <circle cx="12" cy="12" r="6"/>
                            <path d="m9.5 12 1.7 1.7 3.5-3.5"/>
                        </svg>
                    </div><div class="ptz-marketing-title"><h4>Technical SEO</h4><small>Healthy foundations</small></div><p>Address crawlability, indexation, site architecture, and technical issues affecting search visibility.</p><a href="{{ route('services.show', 'technical-seo') }}" class="pan-cs-link">Fix technical SEO <span>↗</span></a></article>

            <article class="ptz-marketing-row"><div class="ptz-marketing-index" aria-hidden="true"><span>09</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path d="M4 4h16v16H4z"/>
                            <path d="M8 8h8v8H8zM4 9h4M16 15h4M9 4v4M15 16v4"/>
                        </svg>
                    </div><div class="ptz-marketing-title"><h4>Schema SEO</h4><small>Structured data</small></div><p>Implement structured data to help search engines understand your pages and support eligible rich results.</p><a href="{{ route('services.show', 'schema-seo') }}" class="pan-cs-link">Improve structured data <span>↗</span></a></article>

            <article class="ptz-marketing-row"><div class="ptz-marketing-index" aria-hidden="true"><span>10</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path d="M4 19V5M4 19h16"/>
                            <rect x="7" y="12" width="3" height="4" rx=".5"/>
                            <rect x="12" y="9" width="3" height="7" rx=".5"/>
                            <rect x="17" y="6" width="3" height="10" rx=".5"/>
                        </svg>
                    </div><div class="ptz-marketing-title"><h4>SEO Reporting</h4><small>Measurable progress</small></div><p>Track rankings, organic traffic, and search performance with clear reporting and ongoing progress reviews.</p><a href="{{ route('services.show', 'seo-reporting') }}" class="pan-cs-link">Track performance <span>↗</span></a></article>

            <article class="ptz-marketing-row"><div class="ptz-marketing-index" aria-hidden="true"><span>11</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path d="M4 4h16v16H4z"/>
                            <path d="M8 8h8M8 12h5"/>
                            <circle cx="16" cy="15" r="3"/>
                            <path d="m18.2 17.2 2 2"/>
                        </svg>
                    </div><div class="ptz-marketing-title"><h4>Google Search Console</h4><small>Search health</small></div><p>Monitor indexing, search queries, click performance, and crawl issues using Google Search Console.</p><a href="{{ route('services.show', 'google-search-console') }}" class="pan-cs-link">Monitor search health <span>↗</span></a></article>
        </div></div></details>

        <details class="ptz-fold ptz-marketing-fold"><summary><span><strong>Build your digital presence</strong><small>Create valuable content and build meaningful connections with your audience across digital channels.</small></span><span class="ptz-fold-count">2 services</span><span class="ptz-fold-icon" aria-hidden="true"></span></summary><div class="ptz-fold-body"><div class="ptz-marketing-list">
            <article class="ptz-marketing-row"><div class="ptz-marketing-index" aria-hidden="true"><span>12</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path d="M5 3h10l4 4v14H5z"/>
                            <path d="M14 3v5h5M8 12h8M8 16h8"/>
                        </svg>
                    </div><div class="ptz-marketing-title"><h4>Content Marketing</h4><small>Content that connects</small></div><p>Plan and create useful content that answers audience questions, supports your brand, and encourages conversions.</p><a href="{{ route('services.show', 'content-marketing') }}" class="pan-cs-link">Build your content strategy <span>↗</span></a></article>

            <article class="ptz-marketing-row"><div class="ptz-marketing-index" aria-hidden="true"><span>13</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <rect x="3" y="3" width="18" height="18" rx="5"/>
                            <circle cx="12" cy="12" r="4"/>
                            <circle cx="17.5" cy="6.5" r="1"/>
                        </svg>
                    </div><div class="ptz-marketing-title"><h4>Social Media Marketing</h4><small>Audience engagement</small></div><p>Grow brand awareness through organic content, audience engagement, and paid social media campaigns.</p><a href="{{ route('services.show', 'social-media-marketing') }}" class="pan-cs-link">Grow on social media <span>↗</span></a></article>
        </div></div></details>

        <details class="ptz-fold ptz-marketing-fold"><summary><span><strong>Keep your website performing</strong><small>Maintain a reliable, secure, and up-to-date website that supports your wider digital strategy.</small></span><span class="ptz-fold-count">1 service</span><span class="ptz-fold-icon" aria-hidden="true"></span></summary><div class="ptz-fold-body"><div class="ptz-marketing-list">
            <article class="ptz-marketing-row"><div class="ptz-marketing-index" aria-hidden="true"><span>14</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path d="M12 3 20 6v5c0 5-3.4 8.2-8 10-4.6-1.8-8-5-8-10V6z"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                    </div><div class="ptz-marketing-title"><h4>Website Maintenance</h4><small>Security & reliability</small></div><p>Keep your website secure, fast, and up to date with regular updates, performance checks, and technical support.</p><a href="{{ route('services.show', 'website-maintenance') }}" class="pan-cs-link">Maintain your website <span>↗</span></a></article>
        </div></div></details>

        <div class="pan-cs-bottom-cta">
            <div>
                <span class="pan-cs-category-kicker">READY TO GET STARTED?</span>
                <h3>Let's build your next stage of growth.</h3>
                <p>Tell us what you're working toward. We'll help you identify the services that fit your business goals.</p>
            </div>
            <a href="#contact" class="pan-cs-cta">Let's talk <span>↗</span></a>
        </div>
    </div>
</section>

<section class="section ptz-flow-section" id="workflow-map"><div class="container">
<div class="expanded-section-heading"><div><span class="section-label">HOW WE WORK</span><h2 class="section-title">From idea to <span class="text-gradient">impact.</span></h2></div><p class="section-copy">Explore each stage of a typical project. The final process is tailored to the agreed scope.</p></div>
@php $workflowSteps = collect(config('patrozen-workflow.steps', []))->values(); @endphp
@if ($workflowSteps->isNotEmpty())
<div class="ptz-flow" data-ptz-flow style="--ptz-steps: {{ $workflowSteps->count() }}">
<div class="ptz-flow-track" role="group" aria-label="Project workflow stages"><div class="ptz-flow-rail" aria-hidden="true"><span></span></div>
@foreach ($workflowSteps as $i => $step)
<button type="button" class="ptz-flow-node" data-step="{{ $i }}" aria-controls="ptz-flow-stage-{{ $i }}" aria-expanded="true"><span class="ptz-flow-orb">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span><strong>{{ $step['title'] }}</strong><small>{{ $step['subtitle'] }}</small></button>
@endforeach
</div>
<div class="ptz-flow-panels">
@foreach ($workflowSteps as $i => $step)
<div class="ptz-flow-stage" id="ptz-flow-stage-{{ $i }}" data-stage="{{ $i }}"><div><span class="section-label">STAGE {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span><h3>{{ $step['title'] }}</h3><p>{{ $step['description'] }}</p></div><div class="ptz-flow-output"><small>Expected outcome</small><strong>{{ $step['output'] }}</strong></div></div>
@endforeach
</div></div>
@endif
</div></section>

<section class="section panatomics-testimonials" id="testimonials">
    <div class="container">

        <div class="pt-heading">
            <div class="pt-heading-main">
                <span class="pt-eyebrow">
                    <span class="pt-eyebrow-line"></span>
                    CLIENT EXPERIENCES
                </span>

                <h2 class="pt-title"
                    data-aos="zoom-out-up"
                    data-aos-duration="700"
                    data-aos-easing="ease-out-cubic">
                    Good work builds trust.<br>
                    <span>Great partnerships build growth.</span>
                </h2>
            </div>

            <p class="pt-intro"
               data-aos="zoom-out-down"
               data-aos-duration="700"
               data-aos-easing="ease-out-cubic">
                At Patrozen, we bring strategy, design and technology together
                to help businesses create better digital experiences, improve
                workflows and build solutions around their goals.
            </p>
        </div>

        <div class="pt-grid">
            @foreach (array_slice($testimonials, 0, 2, true) as $index => $testimonial)
                <article class="pt-card"
                         data-aos="fade-up"
                         data-aos-delay="{{ ($index % 3) * 100 }}"
                         data-aos-duration="700"
                         data-aos-once="true">

                    <div class="pt-card-top">
                        <span class="pt-quote" aria-hidden="true">“</span>
                        <span class="pt-number">
                            {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                        </span>
                    </div>

                    <span class="pt-service">
                        {{ $testimonial['service'] }}
                    </span>

                    <p class="pt-review">
                        {{ $testimonial['review'] }}
                    </p>

                    <div class="pt-author">
                        <div class="pt-avatar">
                            {{ $testimonial['initials'] }}
                        </div>

                        <div class="pt-author-info">
                            <h3>{{ $testimonial['name'] }}</h3>

                            <p class="pt-location">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M20 10C20 15 12 22 12 22S4 15 4 10A8 8 0 1 1 20 10Z"
                                          stroke="currentColor"
                                          stroke-width="1.8"/>
                                    <circle cx="12" cy="10" r="2.5"
                                            stroke="currentColor"
                                            stroke-width="1.8"/>
                                </svg>
                                {{ $testimonial['location'] }}
                            </p>
                        </div>

                        <span class="pt-google-icon" title="Google">
                            <svg viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path fill="#4285F4" d="M43.6 24.5c0-1.4-.1-2.8-.4-4.1H24v7.8h11a9.4 9.4 0 0 1-4.1 6.2l6.6 5.1c3.9-3.6 6.1-8.8 6.1-15Z"/>
                                <path fill="#34A853" d="M24 44c5.5 0 10.1-1.8 13.5-4.9l-6.6-5.1c-1.8 1.2-4.1 1.9-6.9 1.9-5.3 0-9.8-3.6-11.4-8.4l-6.8 5.2A20.4 20.4 0 0 0 24 44Z"/>
                                <path fill="#FBBC05" d="M12.6 27.5a12 12 0 0 1 0-7.1l-6.8-5.2a20.1 20.1 0 0 0 0 17.5l6.8-5.2Z"/>
                                <path fill="#EA4335" d="M24 12c3 0 5.7 1 7.8 3.1l5.8-5.8C34.1 6 29.5 4 24 4A20.4 20.4 0 0 0 5.8 15.2l6.8 5.2C14.2 15.6 18.7 12 24 12Z"/>
                            </svg>
                        </span>
                    </div>
                </article>
            @endforeach
        </div>
        @if (count($testimonials) > 2)
        <details class="ptz-fold"><summary><span><strong>More client experiences</strong></span><span class="ptz-fold-count">{{ count($testimonials) - 2 }} more</span><span class="ptz-fold-icon" aria-hidden="true"></span></summary><div class="ptz-fold-body"><div class="pt-grid">
        @foreach (array_slice($testimonials, 2, null, true) as $index => $testimonial)
                <article class="pt-card"
                         data-aos="fade-up"
                         data-aos-delay="{{ ($index % 3) * 100 }}"
                         data-aos-duration="700"
                         data-aos-once="true">

                    <div class="pt-card-top">
                        <span class="pt-quote" aria-hidden="true">“</span>
                        <span class="pt-number">
                            {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                        </span>
                    </div>

                    <span class="pt-service">
                        {{ $testimonial['service'] }}
                    </span>

                    <p class="pt-review">
                        {{ $testimonial['review'] }}
                    </p>

                    <div class="pt-author">
                        <div class="pt-avatar">
                            {{ $testimonial['initials'] }}
                        </div>

                        <div class="pt-author-info">
                            <h3>{{ $testimonial['name'] }}</h3>

                            <p class="pt-location">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M20 10C20 15 12 22 12 22S4 15 4 10A8 8 0 1 1 20 10Z"
                                          stroke="currentColor"
                                          stroke-width="1.8"/>
                                    <circle cx="12" cy="10" r="2.5"
                                            stroke="currentColor"
                                            stroke-width="1.8"/>
                                </svg>
                                {{ $testimonial['location'] }}
                            </p>
                        </div>

                        <span class="pt-google-icon" title="Google">
                            <svg viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path fill="#4285F4" d="M43.6 24.5c0-1.4-.1-2.8-.4-4.1H24v7.8h11a9.4 9.4 0 0 1-4.1 6.2l6.6 5.1c3.9-3.6 6.1-8.8 6.1-15Z"/>
                                <path fill="#34A853" d="M24 44c5.5 0 10.1-1.8 13.5-4.9l-6.6-5.1c-1.8 1.2-4.1 1.9-6.9 1.9-5.3 0-9.8-3.6-11.4-8.4l-6.8 5.2A20.4 20.4 0 0 0 24 44Z"/>
                                <path fill="#FBBC05" d="M12.6 27.5a12 12 0 0 1 0-7.1l-6.8-5.2a20.1 20.1 0 0 0 0 17.5l6.8-5.2Z"/>
                                <path fill="#EA4335" d="M24 12c3 0 5.7 1 7.8 3.1l5.8-5.8C34.1 6 29.5 4 24 4A20.4 20.4 0 0 0 5.8 15.2l6.8 5.2C14.2 15.6 18.7 12 24 12Z"/>
                            </svg>
                        </span>
                    </div>
                </article>
            @endforeach
        </div></div></details>
        @endif
        <div hidden>
        </div>



    </div>
</section>

<section class="section ptz-explore-section" id="explore-more"><div class="container"><div class="expanded-section-heading"><div><span class="section-label">EXPLORE MORE</span><h2 class="section-title">The thinking <span class="text-gradient">behind the work.</span></h2></div><p class="section-copy">Explore the details that matter to your team, whenever you need them.</p></div><details class="ptz-fold ptz-secondary-fold"><summary><span><strong>Our approach, trust & working principles</strong><small>How we think about good software and delivery</small></span><span class="ptz-fold-icon" aria-hidden="true"></span></summary><div class="ptz-secondary-body"><section class="section manifesto-section" id="manifesto">
<div class="container manifesto-layout">
<div class="manifesto-stamp"><span>THE PATROZEN<br/>POINT OF VIEW</span><strong data-aos="fade-down-left" data-aos-duration="650" data-aos-easing="ease-out-cubic">Work<br/>should<br/><em data-aos="fade-down-right" data-aos-duration="650" data-aos-easing="ease-out-cubic">flow.</em></strong><span class="stamp-orbit">LESS FRICTION · MORE FOCUS</span></div>
<div class="manifesto-copy"><span class="section-label">Our point of view</span><h2 class="section-title" data-aos="flip-up" data-aos-duration="700" data-aos-easing="ease-out-cubic">Tools should make the work feel <span class="text-gradient">lighter.</span></h2><p class="section-copy" data-aos="flip-down" data-aos-duration="700" data-aos-easing="ease-out-cubic">The best systems do not ask teams to become experts in another complicated tool. They make the next step easier to see, the owner easier to identify, and the bigger picture easier to understand.</p><div class="manifesto-points"><div><b>01</b><span><strong data-aos="flip-left" data-aos-duration="650" data-aos-easing="ease-out-cubic">Make it understandable</strong><small data-aos="flip-right" data-aos-duration="650" data-aos-easing="ease-out-cubic">Clear language beats needless complexity.</small></span></div><div><b>02</b><span><strong data-aos="slide-up" data-aos-duration="650" data-aos-easing="ease-out-cubic">Keep people in context</strong><small data-aos="slide-down" data-aos-duration="650" data-aos-easing="ease-out-cubic">Work is easier when decisions and ownership are visible.</small></span></div><div><b>03</b><span><strong data-aos="slide-left" data-aos-duration="650" data-aos-easing="ease-out-cubic">Improve one step at a time</strong><small data-aos="slide-right" data-aos-duration="650" data-aos-easing="ease-out-cubic">Useful progress matters more than a big-bang rollout.</small></span></div></div></div>
</div>
</section><section class="section trust-section" id="trust">
<div class="container">
<div class="expanded-section-heading"><div><span class="section-label">A considered approach</span><h2 class="section-title" data-aos="fade-up-left" data-aos-duration="700" data-aos-easing="ease-out-cubic">Clarity includes <span class="text-gradient">how work is handled.</span></h2></div><p class="section-copy" data-aos="fade-up-right" data-aos-duration="700" data-aos-easing="ease-out-cubic">Good software should make its boundaries understandable. Confirm the exact security, privacy, and data-handling arrangements for your deployment before relying on them.</p></div>
<div class="trust-grid">
<article class="trust-card" data-aos="fade-down-left" data-aos-delay="0" data-aos-duration="700" data-aos-easing="ease-out-cubic" data-aos-once="true"><span class="trust-icon">◈</span><h3 data-aos="fade-down-right" data-aos-duration="700" data-aos-easing="ease-out-cubic">Role-aware access</h3><p data-aos="flip-up" data-aos-duration="700" data-aos-easing="ease-out-cubic">Plan who needs access to each part of the workspace and align permissions with responsibilities.</p></article>
<article class="trust-card" data-aos="flip-down" data-aos-delay="80" data-aos-duration="700" data-aos-easing="ease-out-cubic" data-aos-once="true"><span class="trust-icon">⌕</span><h3 data-aos="flip-left" data-aos-duration="700" data-aos-easing="ease-out-cubic">Clear data practices</h3><p data-aos="flip-right" data-aos-duration="700" data-aos-easing="ease-out-cubic">Agree what information is collected, who can see it, how it is retained, and how requests are handled.</p></article>
<article class="trust-card" data-aos="slide-up" data-aos-delay="160" data-aos-duration="700" data-aos-easing="ease-out-cubic" data-aos-once="true"><span class="trust-icon">↗</span><h3 data-aos="slide-down" data-aos-duration="700" data-aos-easing="ease-out-cubic">Defined implementation</h3><p data-aos="slide-left" data-aos-duration="700" data-aos-easing="ease-out-cubic">Confirm scope, dependencies, ownership, and support expectations before rollout.</p></article>
<article class="trust-card" data-aos="slide-right" data-aos-delay="240" data-aos-duration="700" data-aos-easing="ease-out-cubic" data-aos-once="true"><span class="trust-icon">◎</span><h3 data-aos="zoom-in" data-aos-duration="700" data-aos-easing="ease-out-cubic">Transparent communication</h3><p data-aos="zoom-in-up" data-aos-duration="700" data-aos-easing="ease-out-cubic">Keep decisions, limitations, and next steps visible instead of hiding them behind vague promises.</p></article>
</div>
<div class="trust-disclaimer"><span aria-hidden="true">ⓘ</span><p data-aos="zoom-in-down" data-aos-duration="700" data-aos-easing="ease-out-cubic">Security certifications, uptime guarantees, and compliance claims are not displayed unless verified for the actual product and hosting environment.</p></div>
</div>
</section><section class="section service-principles-section" id="principles">
<div class="container">
<div class="expanded-section-heading"><div><span class="section-label">Our working principles</span><h2 class="section-title" data-aos="zoom-out-left" data-aos-duration="700" data-aos-easing="ease-out-cubic">A better system starts with <span class="text-gradient">better decisions.</span></h2></div><p class="section-copy" data-aos="zoom-out-right" data-aos-duration="700" data-aos-easing="ease-out-cubic">A polished interface is not enough. The way a system is introduced and maintained matters just as much.</p></div>
<div class="principle-grid"><article data-aos="fade" data-aos-delay="0" data-aos-duration="700" data-aos-easing="ease-out-cubic" data-aos-once="true"><span>01</span><h3 data-aos="fade-up" data-aos-duration="700" data-aos-easing="ease-out-cubic">Useful before impressive</h3><p data-aos="fade-down" data-aos-duration="700" data-aos-easing="ease-out-cubic">Prioritize the problems your team actually needs to solve.</p></article><article data-aos="fade-left" data-aos-delay="80" data-aos-duration="700" data-aos-easing="ease-out-cubic" data-aos-once="true"><span>02</span><h3 data-aos="fade-right" data-aos-duration="700" data-aos-easing="ease-out-cubic">Simple by default</h3><p data-aos="fade-up-left" data-aos-duration="700" data-aos-easing="ease-out-cubic">Keep steps, labels, and decisions understandable.</p></article><article data-aos="fade-up-right" data-aos-delay="160" data-aos-duration="700" data-aos-easing="ease-out-cubic" data-aos-once="true"><span>03</span><h3 data-aos="fade-down-left" data-aos-duration="700" data-aos-easing="ease-out-cubic">Honest about limits</h3><p data-aos="fade-down-right" data-aos-duration="700" data-aos-easing="ease-out-cubic">Confirm capability and scope before making commitments.</p></article><article data-aos="flip-up" data-aos-delay="240" data-aos-duration="700" data-aos-easing="ease-out-cubic" data-aos-once="true"><span>04</span><h3 data-aos="flip-down" data-aos-duration="700" data-aos-easing="ease-out-cubic">Built to be improved</h3><p data-aos="flip-left" data-aos-duration="700" data-aos-easing="ease-out-cubic">Use feedback to refine the process as needs change.</p></article></div>
</div>
</section></div></details><details class="ptz-fold ptz-secondary-fold"><summary><span><strong>Business solutions & measurable outcomes</strong><small>Client relationships, operations and roles</small></span><span class="ptz-fold-icon" aria-hidden="true"></span></summary><div class="ptz-secondary-body"><section class="section feature-detail-section" id="client-relationships">
<div class="container feature-detail-grid">
<div class="feature-detail-copy"><span class="section-label">Client relationships</span><h2 class="section-title" data-aos="fade-right" data-aos-duration="700" data-aos-easing="ease-out-cubic">Make every client conversation <span class="text-gradient">count.</span></h2><p class="section-copy" data-aos="fade-up-left" data-aos-duration="700" data-aos-easing="ease-out-cubic">Give your team a consistent way to track conversations, understand commitments, and follow through without relying on scattered notes or memory.</p><ul class="check-list"><li data-aos="fade-up-right" data-aos-duration="700" data-aos-easing="ease-out-cubic" data-aos-once="true">Keep key contact details in one agreed place</li><li data-aos="fade-down-left" data-aos-duration="700" data-aos-easing="ease-out-cubic" data-aos-once="true">Make follow-ups and next steps easier to spot</li><li data-aos="fade-down-right" data-aos-duration="700" data-aos-easing="ease-out-cubic" data-aos-once="true">Connect relationship context to ongoing work</li><li data-aos="flip-up" data-aos-duration="700" data-aos-easing="ease-out-cubic" data-aos-once="true">Set expectations before automating any process</li></ul><a class="button button-primary" data-aos="flip-down" data-aos-duration="700" data-aos-easing="ease-out-cubic" href="#contact">Discuss client workflows <span aria-hidden="true">↗</span></a></div>
<div class="relationship-visual"><div class="relationship-visual-top"><span>RELATIONSHIP JOURNEY</span><span class="relationship-mini-pill">A clearer view</span></div><div class="relationship-track"><div class="relationship-track-line"></div><div class="relationship-stage"><span>01</span><div><strong data-aos="flip-left" data-aos-duration="650" data-aos-easing="ease-out-cubic">First contact</strong><small data-aos="flip-right" data-aos-duration="650" data-aos-easing="ease-out-cubic">Capture the context</small></div><b>↘</b></div><div class="relationship-stage"><span>02</span><div><strong data-aos="slide-up" data-aos-duration="650" data-aos-easing="ease-out-cubic">Follow-up</strong><small data-aos="slide-down" data-aos-duration="650" data-aos-easing="ease-out-cubic">Agree the next step</small></div><b>↗</b></div><div class="relationship-stage"><span>03</span><div><strong data-aos="slide-left" data-aos-duration="650" data-aos-easing="ease-out-cubic">Active work</strong><small data-aos="slide-right" data-aos-duration="650" data-aos-easing="ease-out-cubic">Keep commitments visible</small></div><b>◎</b></div><div class="relationship-stage"><span>04</span><div><strong data-aos="zoom-in" data-aos-duration="650" data-aos-easing="ease-out-cubic">Long-term trust</strong><small data-aos="zoom-in-up" data-aos-duration="650" data-aos-easing="ease-out-cubic">Close the loop</small></div><b>✓</b></div></div><div class="relationship-bottom"><span class="relationship-bottom-mark">P</span><span><strong data-aos="zoom-in-down" data-aos-duration="650" data-aos-easing="ease-out-cubic">Context stays connected</strong><small data-aos="zoom-in-left" data-aos-duration="650" data-aos-easing="ease-out-cubic">Illustrative workflow concept — not a live customer record</small></span></div></div>
</div>
</section><section class="section operations-section" id="operations">
<div class="container">
<div class="expanded-section-heading"><div><span class="section-label">Operations &amp; delivery</span><h2 class="section-title" data-aos="zoom-in-right" data-aos-duration="700" data-aos-easing="ease-out-cubic">Fewer dropped handovers. <span class="text-gradient">Clearer ownership.</span></h2></div><p class="section-copy" data-aos="zoom-out" data-aos-duration="700" data-aos-easing="ease-out-cubic">When a task crosses from one person or team to another, the next step should not depend on someone remembering to ask.</p></div>
<div class="operations-grid"><article class="operations-card operations-card-dark" data-aos="zoom-out-up" data-aos-delay="0" data-aos-duration="700" data-aos-easing="ease-out-cubic" data-aos-once="true"><span class="operations-index">01 — VISIBILITY</span><div class="operations-illustration"><span class="op-line"></span><span class="op-dot op-dot-one"></span><span class="op-dot op-dot-two"></span><span class="op-dot op-dot-three"></span><span class="op-chip op-chip-one">Owner</span><span class="op-chip op-chip-two">Next step</span></div><h3 data-aos="zoom-out-down" data-aos-duration="700" data-aos-easing="ease-out-cubic">Know where work stands</h3><p data-aos="zoom-out-left" data-aos-duration="700" data-aos-easing="ease-out-cubic">Make status and next action understandable without a long chain of messages.</p></article><article class="operations-card" data-aos="zoom-out-right" data-aos-delay="80" data-aos-duration="700" data-aos-easing="ease-out-cubic" data-aos-once="true"><span class="operations-index">02 — HANDOVERS</span><div class="handover-illustration"><span>A</span><i>→</i><span>B</span><i>→</i><span>C</span></div><h3 data-aos="fade" data-aos-duration="700" data-aos-easing="ease-out-cubic">Pass context along</h3><p data-aos="fade-up" data-aos-duration="700" data-aos-easing="ease-out-cubic">Keep the important details attached when work moves between people.</p></article><article class="operations-card" data-aos="fade-down" data-aos-delay="160" data-aos-duration="700" data-aos-easing="ease-out-cubic" data-aos-once="true"><span class="operations-index">03 — FOLLOW-THROUGH</span><div class="followup-illustration"><span>✓</span><span>✓</span><span class="followup-pending">…</span></div><h3 data-aos="fade-left" data-aos-duration="700" data-aos-easing="ease-out-cubic">Close the loop</h3><p data-aos="fade-right" data-aos-duration="700" data-aos-easing="ease-out-cubic">Make outstanding actions easier to notice and completed work easier to confirm.</p></article></div>
</div>
</section><section class="section roles-section" id="roles">
<div class="container">
<div class="expanded-section-heading"><div><span class="section-label">Designed around people</span><h2 class="section-title" data-aos="fade-up-left" data-aos-duration="700" data-aos-easing="ease-out-cubic">One business. <span class="text-gradient">Different points of view.</span></h2></div><p class="section-copy" data-aos="fade-up-right" data-aos-duration="700" data-aos-easing="ease-out-cubic">Teams need different levels of detail. A useful workspace gives each role relevant context without making everyone navigate the same clutter.</p></div>
<div class="roles-list"><article data-aos="fade-down-left" data-aos-delay="0" data-aos-duration="700" data-aos-easing="ease-out-cubic" data-aos-once="true"><span class="role-avatar role-avatar-purple">L</span><div><h3 data-aos="fade-down-right" data-aos-duration="700" data-aos-easing="ease-out-cubic">Leadership</h3><p data-aos="flip-up" data-aos-duration="700" data-aos-easing="ease-out-cubic">Understand priorities, ownership, and where attention may be needed.</p></div><span class="role-arrow">↗</span></article><article data-aos="flip-down" data-aos-delay="80" data-aos-duration="700" data-aos-easing="ease-out-cubic" data-aos-once="true"><span class="role-avatar role-avatar-mint">O</span><div><h3 data-aos="flip-left" data-aos-duration="700" data-aos-easing="ease-out-cubic">Operations</h3><p data-aos="flip-right" data-aos-duration="700" data-aos-easing="ease-out-cubic">Coordinate active work, handovers, and everyday follow-through.</p></div><span class="role-arrow">↗</span></article><article data-aos="slide-up" data-aos-delay="160" data-aos-duration="700" data-aos-easing="ease-out-cubic" data-aos-once="true"><span class="role-avatar role-avatar-peach">C</span><div><h3 data-aos="slide-down" data-aos-duration="700" data-aos-easing="ease-out-cubic">Client-facing teams</h3><p data-aos="slide-left" data-aos-duration="700" data-aos-easing="ease-out-cubic">Keep conversations, commitments, and next steps connected.</p></div><span class="role-arrow">↗</span></article><article data-aos="slide-right" data-aos-delay="240" data-aos-duration="700" data-aos-easing="ease-out-cubic" data-aos-once="true"><span class="role-avatar role-avatar-blue">I</span><div><h3 data-aos="zoom-in" data-aos-duration="700" data-aos-easing="ease-out-cubic">Individual contributors</h3><p data-aos="zoom-in-up" data-aos-duration="700" data-aos-easing="ease-out-cubic">See what matters today and understand how work fits together.</p></div><span class="role-arrow">↗</span></article></div>
</div>
</section><section class="section outcomes-section" id="outcomes">
<div class="container outcomes-panel"><div class="outcomes-heading"><span class="section-label">What better coordination looks like</span><h2 class="section-title" data-aos="slide-left" data-aos-duration="700" data-aos-easing="ease-out-cubic">Measure what <span class="text-gradient">actually improves.</span></h2><p class="section-copy" data-aos="slide-right" data-aos-duration="700" data-aos-easing="ease-out-cubic">Instead of promising made-up performance numbers, agree on a baseline and look for meaningful change in the work itself.</p></div><div class="outcome-list"><div><span class="outcome-symbol">↘</span><span><strong data-aos="zoom-in" data-aos-duration="650" data-aos-easing="ease-out-cubic">Less chasing</strong><small data-aos="zoom-in-up" data-aos-duration="650" data-aos-easing="ease-out-cubic">Track repeated status requests and follow-up effort.</small></span></div><div><span class="outcome-symbol">◎</span><span><strong data-aos="zoom-in-down" data-aos-duration="650" data-aos-easing="ease-out-cubic">Clearer ownership</strong><small data-aos="zoom-in-left" data-aos-duration="650" data-aos-easing="ease-out-cubic">Check whether people know who owns the next step.</small></span></div><div><span class="outcome-symbol">↗</span><span><strong data-aos="zoom-in-right" data-aos-duration="650" data-aos-easing="ease-out-cubic">More visible progress</strong><small data-aos="zoom-out" data-aos-duration="650" data-aos-easing="ease-out-cubic">Make work status easier to understand across the team.</small></span></div><div><span class="outcome-symbol">✓</span><span><strong data-aos="zoom-out-up" data-aos-duration="650" data-aos-easing="ease-out-cubic">More consistent follow-through</strong><small data-aos="zoom-out-down" data-aos-duration="650" data-aos-easing="ease-out-cubic">Review how often commitments reach a clear close.</small></span></div></div></div>
</section></div></details><details class="ptz-fold ptz-secondary-fold"><summary><span><strong>Guides, resources & getting started</strong><small>Practical preparation for your first conversation</small></span><span class="ptz-fold-icon" aria-hidden="true"></span></summary><div class="ptz-secondary-body"><section class="section resource-section" id="resources">
<div class="container">
<div class="expanded-section-heading"><div><span class="section-label">Guides &amp; resources</span><h2 class="section-title" data-aos="zoom-out-right" data-aos-duration="700" data-aos-easing="ease-out-cubic">Useful thinking for <span class="text-gradient">better work.</span></h2></div><p class="section-copy" data-aos="fade" data-aos-duration="700" data-aos-easing="ease-out-cubic">Use these practical prompts to start a better conversation about how your team works today and what you would like to improve.</p></div>
<div class="resource-grid">
<article class="resource-card resource-card-featured" data-aos="fade-up" data-aos-delay="0" data-aos-duration="700" data-aos-easing="ease-out-cubic" data-aos-once="true"><span class="resource-type">WORKSHEET / 10 MIN</span><div class="resource-art resource-art-purple"><span class="resource-art-mark">01</span><span class="resource-art-line"></span><span class="resource-art-dot"></span></div><h3 data-aos="fade-down" data-aos-duration="700" data-aos-easing="ease-out-cubic">Map your current workflow</h3><p data-aos="fade-left" data-aos-duration="700" data-aos-easing="ease-out-cubic">Identify the people, tools, handovers, and recurring delays in one everyday process.</p><a data-aos="fade-right" data-aos-duration="700" data-aos-easing="ease-out-cubic" href="#contact">Use this as a starting point <span aria-hidden="true">↗</span></a></article>
<article class="resource-card" data-aos="fade-up-left" data-aos-delay="80" data-aos-duration="700" data-aos-easing="ease-out-cubic" data-aos-once="true"><span class="resource-type">CHECKLIST / TEAM</span><div class="resource-art resource-art-mint"><span class="resource-art-check">✓</span><span class="resource-art-bars"><i></i><i></i><i></i></span></div><h3 data-aos="fade-up-right" data-aos-duration="700" data-aos-easing="ease-out-cubic">Clarify ownership</h3><p data-aos="fade-down-left" data-aos-duration="700" data-aos-easing="ease-out-cubic">Ask who owns each next step, who needs to know, and how completion is confirmed.</p><a data-aos="fade-down-right" data-aos-duration="700" data-aos-easing="ease-out-cubic" href="#contact">Talk through the checklist <span aria-hidden="true">↗</span></a></article>
<article class="resource-card" data-aos="flip-up" data-aos-delay="160" data-aos-duration="700" data-aos-easing="ease-out-cubic" data-aos-once="true"><span class="resource-type">DISCUSSION / LEADERSHIP</span><div class="resource-art resource-art-peach"><span class="resource-art-circle"></span><span class="resource-art-circle small"></span><span class="resource-art-cross">+</span></div><h3 data-aos="flip-down" data-aos-duration="700" data-aos-easing="ease-out-cubic">Choose useful success signals</h3><p data-aos="flip-left" data-aos-duration="700" data-aos-easing="ease-out-cubic">Agree on observable improvements before selecting tools or setting targets.</p><a data-aos="flip-right" data-aos-duration="700" data-aos-easing="ease-out-cubic" href="#contact">Define your measures <span aria-hidden="true">↗</span></a></article>
</div>
<p class="section-footnote" data-aos="slide-up" data-aos-duration="700" data-aos-easing="ease-out-cubic">These are starting-point concepts, not downloadable resources or promises of measured outcomes.</p>
</div>
</section><section class="section contact-prep-section" id="contact-prep">
<div class="container contact-prep-panel"><div class="contact-prep-symbol">P<span>✳</span></div><div><span class="section-label">Make the first conversation useful</span><h2 class="section-title" data-aos="slide-down" data-aos-duration="700" data-aos-easing="ease-out-cubic">Bring the messy version. <span class="text-gradient">We can start there.</span></h2><p class="section-copy" data-aos="slide-left" data-aos-duration="700" data-aos-easing="ease-out-cubic">You do not need a perfect brief. Tell us what is hard to coordinate, what you already use, and what a better day would look like.</p></div><a class="button button-primary" data-aos="slide-right" data-aos-duration="700" data-aos-easing="ease-out-cubic" href="#contact">Start a conversation <span aria-hidden="true">↗</span></a></div>
</section></div></details><details class="ptz-fold ptz-secondary-fold"><summary><span><strong>Explore all website pages</strong><small>Complete public page directory</small></span><span class="ptz-fold-icon" aria-hidden="true"></span></summary><div class="ptz-secondary-body"><section class="section pan-route-directory" id="all-pages">
    <div class="container">
        <div class="pan-route-heading">
            <div>
                <span class="section-label">Explore Patrozen</span>
                <h2 class="section-title">Every page. <span class="text-gradient">One place to start.</span></h2>
            </div>
            <p class="section-copy">A simple directory to reach every public page, service, resource and policy without searching through cards.</p>
        </div>
        <div class="pan-route-plain-grid">
            <div class="pan-route-plain-group"><span>01 / Services</span><h3>Services &amp; solutions</h3><a href="{{ route('services.index') }}">All services</a><a href="{{ route('service-categories.index') }}">Service categories</a><a href="{{ route('industries.index') }}">Industries we serve</a><a href="{{ route('pricing') }}">Pricing &amp; plans</a><a href="{{ route('how-we-work') }}">Our delivery process</a><a href="{{ route('contact') }}">Request a consultation</a></div>
            <div class="pan-route-plain-group"><span>02 / Work</span><h3>Projects &amp; collaboration</h3><a href="{{ route('case-studies.index') }}">Case studies</a><a href="{{ route('portfolio') }}">Portfolio</a><a href="{{ route('testimonials') }}">Client testimonials</a><a href="{{ route('team.index') }}">Meet the team</a><a href="{{ route('careers') }}">Careers</a><a href="{{ route('contact') }}">Business collaboration</a></div>
            <div class="pan-route-plain-group"><span>03 / Knowledge</span><h3>Blogs &amp; resources</h3><a href="{{ route('blog.index') }}">Latest articles</a><a href="{{ route('faq') }}">Frequently asked questions</a><a href="{{ route('sitemap') }}">Website sitemap</a><a href="{{ route('about') }}">About Patrozen</a><a href="{{ route('how-we-work') }}">How we work</a><a href="{{ route('contact') }}">Ask a question</a></div>
            <div class="pan-route-plain-group"><span>04 / Policies</span><h3>Policies &amp; information</h3><a href="{{ route('privacy') }}">Privacy policy</a><a href="{{ route('terms') }}">Terms &amp; conditions</a><a href="{{ route('cookies') }}">Cookie policy</a><a href="{{ route('refund') }}">Refund policy</a><a href="{{ route('faq') }}">Customer FAQs</a><a href="{{ route('contact') }}">Policy questions</a></div>
            <div class="pan-route-plain-group"><span>05 / Account</span><h3>Your workspace</h3><a href="{{ route('register') }}">Create an account</a><a href="{{ route('login') }}">Sign in</a><a href="{{ route('dashboard') }}">Open dashboard</a><a href="{{ route('contact') }}">Get support</a></div>
        </div>
    </div>
</section></div></details></div></section>

<section class="section questions-section" id="questions">
<div class="container questions-layout"><div><span class="section-label">Before you begin</span><h2 class="section-title" data-aos="flip-right" data-aos-duration="700" data-aos-easing="ease-out-cubic">Good questions lead to <span class="text-gradient">better setups.</span></h2><p class="section-copy" data-aos="slide-up" data-aos-duration="700" data-aos-easing="ease-out-cubic">You do not need every answer before starting. These are useful things to clarify together.</p></div><div class="question-stack"><details data-aos="slide-down" data-aos-duration="700" data-aos-easing="ease-out-cubic"><summary data-aos="slide-left" data-aos-duration="700" data-aos-easing="ease-out-cubic">What should we prepare before a first conversation?<span>+</span></summary><p data-aos="slide-right" data-aos-duration="700" data-aos-easing="ease-out-cubic">A rough outline of your current workflow, the tools involved, recurring blockers, and the result you want to improve is enough.</p></details><details data-aos="zoom-in" data-aos-duration="700" data-aos-easing="ease-out-cubic"><summary data-aos="zoom-in-up" data-aos-duration="700" data-aos-easing="ease-out-cubic">Can we start with one team or process?<span>+</span></summary><p data-aos="zoom-in-down" data-aos-duration="700" data-aos-easing="ease-out-cubic">Yes. A focused pilot is often a practical way to validate the workflow before widening the scope.</p></details><details data-aos="zoom-in-left" data-aos-duration="700" data-aos-easing="ease-out-cubic"><summary data-aos="zoom-in-right" data-aos-duration="700" data-aos-easing="ease-out-cubic">Will existing tools need to be replaced?<span>+</span></summary><p data-aos="zoom-out" data-aos-duration="700" data-aos-easing="ease-out-cubic">Not necessarily. First map what each tool does and confirm which connections or changes are practical.</p></details><details data-aos="zoom-out-up" data-aos-duration="700" data-aos-easing="ease-out-cubic"><summary data-aos="zoom-out-down" data-aos-duration="700" data-aos-easing="ease-out-cubic">How do we know if it is working?<span>+</span></summary><p data-aos="zoom-out-left" data-aos-duration="700" data-aos-easing="ease-out-cubic">Agree on a baseline and a small set of observable signals, such as fewer status requests or clearer task ownership.</p></details></div></div>
</section>

<section class="cta-section" id="contact">
<div class="container"><div class="cta-card"><div class="cta-copy"><h2 class="cta-title" data-aos="fade-left" data-aos-duration="700" data-aos-easing="ease-out-cubic">Give your best work a better place to happen.</h2><p class="cta-description" data-aos="fade-right" data-aos-duration="700" data-aos-easing="ease-out-cubic">Connect the people, projects, and information that move your business forward. Start with a clearer workspace and build from there.</p></div><div class="cta-actions"><a class="button" data-aos="fade-up-left" data-aos-duration="700" data-aos-easing="ease-out-cubic" href="{{ $landingPrimaryUrl }}">{{ $landingPrimaryLabel }} <svg fill="none" height="14" stroke="currentColor" stroke-width="2" viewbox="0 0 24 24" width="14"><path d="M5 12h14m-6-6 6 6-6 6"></path></svg></a><button class="button secondary" data-aos="fade-up-right" data-aos-duration="700" data-aos-easing="ease-out-cubic" onclick="openContactModal()" type="button">Talk to the team</button><div class="cta-footnote">No obligation · Start with a conversation</div></div></div></div>
</section>



</main>
<footer class="site-footer" data-aos="zoom-in" data-aos-duration="650" data-aos-easing="ease-out-cubic">
<div class="container"><div class="footer-grid">
<div class="footer-brand"><a class="brand footer-brand-logo-link" data-aos="zoom-in-up" data-aos-duration="650" data-aos-easing="ease-out-cubic" href="{{ url('/') }}" aria-label="Patrozen home"><img class="footer-brand-logo" src="{{ asset('images/patrozen-logo.svg') }}?v=1" alt="Patrozen" width="180" height="39" loading="lazy" decoding="async"></a><p class="footer-brand-copy" data-aos="zoom-in-down" data-aos-duration="650" data-aos-easing="ease-out-cubic">A more connected way to manage relationships, coordinate work, and understand the business behind it all.</p><div class="footer-socials"><a aria-label="LinkedIn" class="social-link" data-aos="zoom-in-left" data-aos-duration="650" data-aos-easing="ease-out-cubic" href="#linkedin" onclick="showToast('Social link','Connect your official LinkedIn URL before publishing.');return false"><svg fill="currentColor" height="14" viewbox="0 0 24 24" width="14"><path d="M5.2 3A2.2 2.2 0 1 1 5.2 7.4 2.2 2.2 0 0 1 5.2 3ZM3.3 9h3.8v12H3.3zM9.4 9H13v1.6h.1A4 4 0 0 1 16.7 8.7c4 0 4.7 2.6 4.7 6V21h-3.8v-5.6c0-1.3 0-3-1.9-3s-2.2 1.4-2.2 2.9V21H9.7z"></path></svg></a><a aria-label="X" class="social-link" data-aos="zoom-in-right" data-aos-duration="650" data-aos-easing="ease-out-cubic" href="#x" onclick="showToast('Social link','Connect your official social profile before publishing.');return false"><svg fill="currentColor" height="14" viewbox="0 0 24 24" width="14"><path d="M18.9 2H22l-6.8 7.8L23.2 22h-6.3L12 14.6 5.6 22H2.4l7.3-8.4L1.9 2h6.5l4.5 6.8zm-1.1 17.8h1.7L7.4 4.1H5.6z"></path></svg></a><a aria-label="Instagram" class="social-link" data-aos="zoom-out" data-aos-duration="650" data-aos-easing="ease-out-cubic" href="#instagram" onclick="showToast('Social link','Connect your official social profile before publishing.');return false"><svg fill="none" height="14" stroke="currentColor" stroke-width="1.8" viewbox="0 0 24 24" width="14"><rect height="18" rx="5" width="18" x="3" y="3"></rect><circle cx="12" cy="12" r="4"></circle><circle cx="17.5" cy="6.5" fill="currentColor" r=".8"></circle></svg></a></div></div>
<div><h3 class="footer-column-title">Explore</h3><div class="footer-links"><a href="{{ route('services.index') }}">Services</a><a href="{{ route('service-categories.index') }}">Service categories</a><a href="{{ route('industries.index') }}">Industries</a><a href="{{ route('case-studies.index') }}">Case studies</a><a href="{{ route('blog.index') }}">Blog &amp; insights</a><a href="{{ route('team.index') }}">Our team</a></div></div>
<div><h3 class="footer-column-title">Company</h3><div class="footer-links"><a href="{{ route('about') }}">About us</a><a href="{{ route('how-we-work') }}">How we work</a><a href="{{ route('portfolio') }}">Portfolio</a><a href="{{ route('testimonials') }}">Testimonials</a><a href="{{ route('careers') }}">Careers</a><a href="{{ route('contact') }}">Contact</a></div></div>
<div><h3 class="footer-column-title">Get started</h3><div class="footer-links"><a href="{{ route('login') }}">Log in</a><a href="{{ route('register') }}">Create account</a><a href="{{ route('dashboard') }}">Dashboard</a><a href="{{ route('pricing') }}">Plans &amp; pricing</a><a href="{{ route('faq') }}">Help &amp; FAQs</a><a href="{{ route('sitemap') }}">Sitemap</a></div></div>
</div><div class="footer-bottom"><span>© {{ now()->format('Y') }} Patrozen. Built for better business.</span><div class="footer-bottom-links"><a href="{{ route('privacy') }}">Privacy policy</a><a href="{{ route('terms') }}">Terms &amp; conditions</a><a href="{{ route('cookies') }}">Cookie policy</a><a href="{{ route('refund') }}">Refund policy</a></div></div></div>
</footer>
<button aria-label="Back to top" class="back-to-top" data-aos="flip-up" data-aos-duration="650" data-aos-easing="ease-out-cubic" id="backToTop" onclick="window.scrollTo({top:0,behavior:'smooth'})" type="button"><svg fill="none" height="17" stroke="currentColor" stroke-width="1.8" viewbox="0 0 24 24" width="17"><path d="m18 15-6-6-6 6"></path></svg></button>
<div aria-atomic="true" aria-live="polite" class="toast-region" id="toastRegion"></div>
<div class="modal-backdrop" id="contactModal" onclick="closeContactBackdrop(event)"><section aria-labelledby="contactModalTitle" aria-modal="true" class="modal" role="dialog"><div class="modal-top"><div><h2 class="modal-title" data-aos="flip-down" data-aos-duration="700" data-aos-easing="ease-out-cubic" id="contactModalTitle">Let's talk about your workflow.</h2><p class="modal-copy" data-aos="flip-left" data-aos-duration="700" data-aos-easing="ease-out-cubic">Share a few details and we'll prepare your enquiry. This demo form needs a Laravel endpoint before it can deliver messages.</p></div><button aria-label="Close contact form" class="modal-close" data-aos="flip-right" data-aos-duration="700" data-aos-easing="ease-out-cubic" onclick="closeContactModal()" type="button"><svg fill="none" height="14" stroke="currentColor" stroke-width="2" viewbox="0 0 24 24" width="14"><path d="m6 6 12 12M18 6 6 18"></path></svg></button></div><form class="modal-form" data-aos="slide-up" data-aos-duration="700" data-aos-easing="ease-out-cubic" id="contactForm" onsubmit="submitContact(event)"><label class="form-label" data-aos="slide-down" data-aos-duration="700" data-aos-easing="ease-out-cubic">Your name<input autocomplete="name" class="form-control" data-aos="slide-left" data-aos-duration="700" data-aos-easing="ease-out-cubic" maxlength="100" name="name" placeholder="Full name" required=""/></label><label class="form-label" data-aos="slide-right" data-aos-duration="700" data-aos-easing="ease-out-cubic">Work email<input autocomplete="email" class="form-control" data-aos="zoom-in" data-aos-duration="700" data-aos-easing="ease-out-cubic" maxlength="150" name="email" placeholder="you@company.com" required="" type="email"/></label><label class="form-label" data-aos="zoom-in-up" data-aos-duration="700" data-aos-easing="ease-out-cubic">What would you like to improve?<select class="form-control" data-aos="zoom-in-down" data-aos-duration="700" data-aos-easing="ease-out-cubic" name="interest" required=""><option value="">Choose a focus area</option><option>Client management</option><option>Project coordination</option><option>Team visibility</option><option>Business reporting</option><option>Custom workflow</option></select></label><label class="form-label" data-aos="zoom-in-left" data-aos-duration="700" data-aos-easing="ease-out-cubic">A little context<textarea class="form-control" data-aos="zoom-in-right" data-aos-duration="700" data-aos-easing="ease-out-cubic" maxlength="1500" name="message" placeholder="Tell us about your team and what you're trying to coordinate."></textarea></label><button class="button button-primary" data-aos="zoom-out" data-aos-duration="700" data-aos-easing="ease-out-cubic" type="submit">Prepare my enquiry <svg fill="none" height="14" stroke="currentColor" stroke-width="2" viewbox="0 0 24 24" width="14"><path d="M5 12h14m-6-6 6 6-6 6"></path></svg></button><p class="modal-privacy" data-aos="zoom-out-up" data-aos-duration="700" data-aos-easing="ease-out-cubic">Your information should only be collected after a privacy notice and server-side handling are configured.</p></form></section></div>
<script>
const landingState={theme:'light',billing:'monthly',menuOpen:false};
const landingById=id=>document.getElementById(id);
function showToast(title,message){const region=landingById('toastRegion');if(!region)return;const toast=document.createElement('div');toast.className='toast';const icon=document.createElement('span');icon.className='toast-icon';icon.innerHTML='<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m5 12 4 4L19 6"/></svg>';const copy=document.createElement('span');copy.style.minWidth='0';const heading=document.createElement('span');heading.className='toast-title block';heading.textContent=title;const body=document.createElement('span');body.className='toast-copy block';body.textContent=message;copy.append(heading,body);const close=document.createElement('button');close.type='button';close.className='ml-auto text-slate-400';close.setAttribute('aria-label','Dismiss');close.textContent='×';close.addEventListener('click',()=>toast.remove());toast.append(icon,copy,close);region.appendChild(toast);window.setTimeout(()=>{if(toast.isConnected){toast.style.opacity='0';toast.style.transform='translateX(12px)';window.setTimeout(()=>toast.remove(),220)}},4500)}
function initTheme(){const theme='dark';try{localStorage.setItem('panatomics-theme','dark')}catch(error){}document.documentElement.dataset.theme=theme;landingState.theme=theme;updateThemeIcon()}
function updateThemeIcon(){const icon=landingById('themeIcon');if(!icon)return;icon.innerHTML=document.documentElement.dataset.theme==='dark'?'<path d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z"/>':'<circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/>'}
function toggleTheme(){const next=document.documentElement.dataset.theme==='dark'?'light':'dark';document.documentElement.dataset.theme=next;landingState.theme=next;try{localStorage.setItem('panatomics-theme',next)}catch(error){}updateThemeIcon();showToast('Appearance updated',next==='dark'?'Dark mode is enabled.':'Light mode is enabled.')}
function toggleMobileMenu(){const menu=landingById('mobileMenu');const button=landingById('menuToggle');const opening=!menu.classList.contains('open');menu.classList.toggle('open',opening);button.setAttribute('aria-expanded',String(opening));button.setAttribute('aria-label',opening?'Close navigation menu':'Open navigation menu');landingState.menuOpen=opening;button.innerHTML=opening?'<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m6 6 12 12M18 6 6 18"/></svg>':'<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7h16M4 12h16M4 17h16"/></svg>'}
function closeMobileMenu(){const menu=landingById('mobileMenu');if(menu)menu.classList.remove('open');const button=landingById('menuToggle');if(button){button.setAttribute('aria-expanded','false');button.setAttribute('aria-label','Open navigation menu');button.innerHTML='<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7h16M4 12h16M4 17h16"/></svg>'}landingState.menuOpen=false}
function setBilling(billing){landingState.billing=billing;document.querySelectorAll('[data-billing]').forEach(button=>button.classList.toggle('active',button.dataset.billing===billing));document.querySelectorAll('.plan-amount').forEach(element=>{const raw=Number(element.dataset[billing]);element.textContent=new Intl.NumberFormat('en-IN',{maximumFractionDigits:0}).format(raw)});landingById('billingSaving').textContent=billing==='yearly'?'Yearly savings applied':'Save 2 months'}
function toggleFaq(button){const item=button.closest('.faq-item');const opening=!item.classList.contains('open');document.querySelectorAll('.faq-item').forEach(other=>{other.classList.remove('open');other.querySelector('.faq-question')?.setAttribute('aria-expanded','false')});if(opening){item.classList.add('open');button.setAttribute('aria-expanded','true')}}
function openContactModal(event){if(event)event.preventDefault();closeMobileMenu();landingById('contactModal')?.classList.add('open');document.body.style.overflow='hidden';window.setTimeout(()=>landingById('contactModal')?.querySelector('input')?.focus(),100)}
function closeContactModal(){landingById('contactModal')?.classList.remove('open');document.body.style.overflow=''}
function closeContactBackdrop(event){if(event.target===landingById('contactModal'))closeContactModal()}
function submitContact(event){event.preventDefault();const form=event.currentTarget;if(!form.reportValidity())return;const values=Object.fromEntries(new FormData(form).entries());closeContactModal();form.reset();showToast('Enquiry preview prepared','Thanks, '+values.name+'. Connect this form to a Laravel controller and mail workflow to deliver the enquiry.')}
function bindHeader(){const header=landingById('siteHeader');const back=landingById('backToTop');const update=()=>{const scrolled=window.scrollY>18;header?.classList.toggle('scrolled',scrolled);back?.classList.toggle('show',window.scrollY>650)};window.addEventListener('scroll',update,{passive:true});update()}
function initReveal(){const elements=document.querySelectorAll('.reveal,.reveal-left,.reveal-right');if(!('IntersectionObserver'in window)){elements.forEach(element=>element.classList.add('visible'));return}const observer=new IntersectionObserver(entries=>entries.forEach(entry=>{if(entry.isIntersecting){entry.target.classList.add('visible');observer.unobserve(entry.target)}}),{threshold:.12,rootMargin:'0px 0px -35px 0px'});elements.forEach(element=>observer.observe(element))}
function bindKeyboard(){document.addEventListener('keydown',event=>{if(event.key==='Escape'){closeMobileMenu();closeContactModal()}});document.addEventListener('click',event=>{const menu=landingById('mobileMenu');const toggle=landingById('menuToggle');if(landingState.menuOpen&&!menu.contains(event.target)&&!toggle.contains(event.target))closeMobileMenu()})}
document.addEventListener('DOMContentLoaded',()=>{initTheme();bindHeader();initReveal();bindKeyboard()});
</script>


<script src="https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const sectionSelectors = [
        '.section-label', '.section-title', '.section-copy',
        '.features-head', '.expanded-section-heading', '.showcase-heading',
        '.feature-card', '.service-suite-card', '.solution-card',
        '.trust-card', '.quote-card', '.resource-card', '.price-card',
        '.workflow-step', '.workflow-map', '.integration-item',
        '.faq-item', '.faq-question', '.faq-answer', '.cta-card',
        '.contact-prep-panel', '.contact-prep-copy', '.pricing-contact-visual',
        '.manifesto-stamp', '.outcomes-panel', '.reviews-panel',
        '.principle-chip', '.trusted-copy', '.trusted-logos',
        '.footer-grid > *', '.footer-bottom', 'form', 'figure',
        '.showcase-card', '.showcase-image', '.showcase-copy',
        '.stat-card', '.metric-card', '.process-step', '.timeline-item'
    ];

    // All built-in AOS 2.3.4 effects. Effects are distributed across page sections and cards.
    const allAosEffects = [
        'fade', 'fade-up', 'fade-down', 'fade-left', 'fade-right',
        'fade-up-left', 'fade-up-right', 'fade-down-left', 'fade-down-right',
        'flip-up', 'flip-down', 'flip-left', 'flip-right',
        'slide-up', 'slide-down', 'slide-left', 'slide-right',
        'zoom-in', 'zoom-in-up', 'zoom-in-down', 'zoom-in-left', 'zoom-in-right',
        'zoom-out', 'zoom-out-up', 'zoom-out-down', 'zoom-out-left', 'zoom-out-right'
    ];
    let effectIndex = 0;

    // Add scroll reveals by section, keeping motion purposeful instead of animating every tiny node.
    document.querySelectorAll('main section, body > section, footer').forEach(function (section, sectionIndex) {
        if (!section.hasAttribute('data-aos')) {
            section.setAttribute('data-aos', 'fade-up');
            section.setAttribute('data-aos-duration', '650');
            section.setAttribute('data-aos-once', 'true');
            section.setAttribute('data-aos-anchor-placement', 'top-bottom');
        }

        sectionSelectors.forEach(function (selector) {
            section.querySelectorAll(selector).forEach(function (element, elementIndex) {
                if (element.closest('.lead-modal-backdrop')) return;
                if (!element.hasAttribute('data-aos')) {
                    const effect = allAosEffects[effectIndex % allAosEffects.length];
                    effectIndex++;
                    element.setAttribute('data-aos', effect);
                    element.setAttribute('data-aos-duration', '620');
                    element.setAttribute('data-aos-once', 'true');
                    const staggerable = element.matches(
                        '.feature-card,.service-suite-card,.solution-card,.trust-card,.quote-card,.resource-card,.price-card,.faq-item,.principle-chip,.process-step,.timeline-item'
                    );
                    if (staggerable) {
                        element.setAttribute('data-aos-delay', String(Math.min((elementIndex % 5) * 75, 300)));
                    }
                }
            });
        });
    });

    if (window.AOS && !reduceMotion) {
        AOS.init({
            once: true,
            mirror: false,
            duration: 650,
            easing: 'cubic-bezier(.22,1,.36,1)',
            offset: 70,
            anchorPlacement: 'top-bottom',
            disable: false,
            throttleDelay: 80,
            debounceDelay: 50
        });
        AOS.refreshHard();
        window.addEventListener('load', function () { AOS.refreshHard(); }, { once: true });
        window.addEventListener('resize', function () {
            window.clearTimeout(window.__panAosResize);
            window.__panAosResize = window.setTimeout(function () { AOS.refresh(); }, 180);
        }, { passive: true });
    } else {
        document.querySelectorAll('[data-aos]').forEach(function (element) {
            element.style.opacity = '1';
            element.style.transform = 'none';
        });
    }
});
</script>
<div aria-hidden="true" class="lead-modal-backdrop" id="leadModalBackdrop">
<section aria-labelledby="leadModalTitle" aria-modal="true" class="lead-modal" role="dialog">
<button aria-label="Close enquiry form" class="lead-modal-close" data-aos="zoom-out-down" data-aos-duration="650" data-aos-easing="ease-out-cubic" id="leadModalClose" type="button">×</button>
<div class="lead-modal-head"><span class="lead-modal-eyebrow">Let's talk about your workflow</span><h2 data-aos="zoom-out-left" data-aos-duration="650" data-aos-easing="ease-out-cubic" id="leadModalTitle">Let’s talk about your project.</h2><p data-aos="zoom-out-right" data-aos-duration="650" data-aos-easing="ease-out-cubic">Share a few details and our team will get back to you to understand your requirements and discuss the next steps.</p></div>
<form class="lead-form" id="leadCaptureForm" action="{{ route('instant-contact.store') }}" method="POST">
@csrf
<div class="lead-field"><label for="leadName">Your name *</label><input autocomplete="name" id="leadName" name="name" maxlength="100" placeholder="Full name" required></div>
<div class="lead-field"><label for="leadPhone">Phone number *</label><input autocomplete="tel" id="leadPhone" name="phone" type="tel" inputmode="tel" maxlength="20" placeholder="+91 98765 43210" required></div>
<div class="lead-field"><label for="leadEmail">Email address</label><input autocomplete="email" id="leadEmail" name="email" type="email" maxlength="150" placeholder="you@example.com"></div>
<div class="lead-field"><label for="leadPurpose">What do you need help with? *</label><select id="leadPurpose" name="service" required><option value="">Choose a service</option><option value="Business Operations">Business Operations</option><option value="Website Development">Website Development</option><option value="Mobile App Development">Mobile App Development</option><option value="Shopify Development">Shopify Development</option><option value="Workflow Automation">Workflow Automation</option><option value="Other">Other</option></select></div>
<div class="lead-form-success" id="leadFormSuccess" role="status" aria-live="polite"></div>
<div class="lead-form-actions"><button class="button button-primary" id="leadSubmitButton" type="submit">Request a callback <span aria-hidden="true">↗</span></button><span class="lead-form-note">We’ll only use these details to respond to your enquiry.</span></div>
</form>
</section>
</div>
<script>
(() => {
 const backdrop = document.getElementById('leadModalBackdrop');
 if (!backdrop) return;

 const closeButton = document.getElementById('leadModalClose');
 const form = document.getElementById('leadCaptureForm');
 const success = document.getElementById('leadFormSuccess');
 const submitButton = document.getElementById('leadSubmitButton');
 const purposeField = document.getElementById('leadPurpose');
 const nameField = document.getElementById('leadName');

 let previousFocus = null;
 let autoTimer = null;
 let autoOpenCount = Number(sessionStorage.getItem('panLeadAutoOpenCount') || 0);
 let submitted = sessionStorage.getItem('panLeadSubmitted') === '1';
 let manuallyOpened = false;

 function openLeadModal(purpose, isAutomatic = false) {
  if (submitted || backdrop.classList.contains('open')) return;
  if (isAutomatic && autoOpenCount >= 2) return;

  previousFocus = document.activeElement;
  if (purpose && purposeField) purposeField.value = purpose;
  backdrop.classList.add('open');
  backdrop.setAttribute('aria-hidden', 'false');
  document.body.classList.add('lead-modal-open');

  if (isAutomatic) {
   autoOpenCount += 1;
   sessionStorage.setItem('panLeadAutoOpenCount', String(autoOpenCount));
  } else {
   manuallyOpened = true;
   window.clearTimeout(autoTimer);
  }

  window.setTimeout(() => nameField && nameField.focus({ preventScroll: true }), 350);
 }

 function scheduleAutomaticOpen(delay) {
  if (submitted || autoOpenCount >= 2 || manuallyOpened) return;
  window.clearTimeout(autoTimer);
  autoTimer = window.setTimeout(() => {
   if (!document.hidden && !backdrop.classList.contains('open')) {
    openLeadModal('', true);
   } else if (!submitted && autoOpenCount < 2 && !manuallyOpened) {
    scheduleAutomaticOpen(15000);
   }
  }, delay);
 }

 function closeLeadModal() {
  if (!backdrop.classList.contains('open')) return;
  backdrop.classList.remove('open');
  backdrop.setAttribute('aria-hidden', 'true');
  document.body.classList.remove('lead-modal-open');
  if (previousFocus && previousFocus.focus) previousFocus.focus();

  // After the first automatic popup is dismissed, show one gentle reminder
  // two minutes later. Never interrupt a visitor while the tab is hidden.
  if (!submitted && autoOpenCount === 1 && !manuallyOpened) {
   scheduleAutomaticOpen(120000);
  }
 }

 document.querySelectorAll('a[href="#contact"], a[href="#contact-prep"], [data-open-lead]').forEach(el => {
  el.addEventListener('click', event => {
   event.preventDefault();
   openLeadModal(el.getAttribute('data-lead-purpose') || '', false);
  });
 });

 if (closeButton) closeButton.addEventListener('click', closeLeadModal);
 backdrop.addEventListener('click', event => {
  if (event.target === backdrop) closeLeadModal();
 });
 document.addEventListener('keydown', event => {
  if (event.key === 'Escape' && backdrop.classList.contains('open')) closeLeadModal();
 });

 form.addEventListener('submit', async event => {
  event.preventDefault();
  if (!form.reportValidity()) return;

  const originalText = submitButton.innerHTML;
  submitButton.disabled = true;
  submitButton.innerHTML = '<span class="lead-submit-spinner" aria-hidden="true"></span> Sending request…';
  success.classList.remove('show', 'error');
  success.textContent = '';

  try {
   const response = await fetch(form.action, {
    method: 'POST',
    headers: {
     'Accept': 'application/json',
     'X-Requested-With': 'XMLHttpRequest',
     'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value
    },
    credentials: 'same-origin',
    body: new FormData(form)
   });
   const data = await response.json().catch(() => ({}));
   if (!response.ok) {
    let message = data.message || 'Please check your details and try again.';
    if (data.errors) message = Object.values(data.errors).flat().join(' ');
    throw new Error(message);
   }

   submitted = true;
   sessionStorage.setItem('panLeadSubmitted', '1');
   window.clearTimeout(autoTimer);
   success.textContent = data.message || 'Thank you. Your enquiry has been received. Our team will contact you shortly.';
   success.classList.add('show');
   form.reset();
   window.setTimeout(closeLeadModal, 2600);
  } catch (error) {
   success.textContent = error.message || 'We could not send your request. Please try again.';
   success.classList.add('show', 'error');
  } finally {
   submitButton.disabled = false;
   submitButton.innerHTML = originalText;
  }
 });

 // First visit: random delay between 15 and 60 seconds.
 // Returning visits in the same tab session won't be repeatedly interrupted.
 if (!submitted && autoOpenCount === 0) {
  scheduleAutomaticOpen(15000 + Math.floor(Math.random() * 45001));
 }
})();
</script>
<script>
(() => {
 const canvas = document.getElementById('panatomics-particles');
 if (!canvas) return;
 const stage = canvas.parentElement;
 const ctx = canvas.getContext('2d', { alpha: true });
 if (!ctx) return;

 const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
 const finePointer = window.matchMedia('(pointer: fine)').matches;
 let w = 1, h = 1, dpr = 1, points = [], raf = 0, frame = 0;
 let visible = true;

 function resize() {
  const r = stage.getBoundingClientRect();
  w = Math.max(1, r.width);
  h = Math.max(1, r.height);
  dpr = Math.min(window.devicePixelRatio || 1, 1.25);
  canvas.width = Math.round(w * dpr);
  canvas.height = Math.round(h * dpr);
  ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

  // Fewer particles on small screens and touch devices keeps the hero smooth.
  const target = Math.min(finePointer ? 92 : 52, Math.max(30, Math.floor(w / (finePointer ? 11 : 15))));
  points = Array.from({ length: target }, () => ({
   x: Math.random() * w,
   y: h * (.18 + Math.random() * .64),
   vx: (Math.random() - .5) * .16,
   vy: (Math.random() - .5) * .08,
   r: Math.random() * 1.15 + .3,
   phase: Math.random() * 6.28
  }));
  if (reduced) draw();
 }

 function draw() {
  if (!visible && !reduced) { raf = 0; return; }
  ctx.clearRect(0, 0, w, h);
  const t = frame * .014;

  for (let i = 0; i < points.length; i++) {
   const p = points[i];
   if (!reduced) {
    p.x += p.vx;
    p.y += p.vy;
   }
   if (p.x < 0) p.x = w;
   if (p.x > w) p.x = 0;
   if (p.y < h * .12 || p.y > h * .88) p.vy *= -1;

   // Compare only nearby points; this avoids the previous heavy all-pairs loop.
   for (let j = i + 1; j < points.length; j++) {
    const q = points[j];
    const dx = p.x - q.x, dy = p.y - q.y;
    if (Math.abs(dx) > 38 || Math.abs(dy) > 38) continue;
    const dist2 = dx * dx + dy * dy;
    if (dist2 < 38 * 38) {
     const alpha = (1 - Math.sqrt(dist2) / 38) * .17;
     ctx.beginPath();
     ctx.moveTo(p.x, p.y);
     ctx.lineTo(q.x, q.y);
     ctx.strokeStyle = 'rgba(255,255,255,' + alpha + ')';
     ctx.lineWidth = .55;
     ctx.stroke();
    }
   }

   const alpha = .25 + (Math.sin(t + p.phase) + 1) * .23;
   ctx.beginPath();
   ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
   ctx.fillStyle = 'rgba(255,255,255,' + alpha + ')';
   ctx.fill();
   if (i % 11 === 0) {
    ctx.beginPath();
    ctx.arc(p.x, p.y, p.r * 3.2, 0, Math.PI * 2);
    ctx.fillStyle = 'rgba(255,255,255,.045)';
    ctx.fill();
   }
  }

  frame++;
  if (!reduced && visible) raf = requestAnimationFrame(draw);
 }

 function start() {
  if (!reduced && visible && !raf) raf = requestAnimationFrame(draw);
 }
 function stop() {
  if (raf) cancelAnimationFrame(raf);
  raf = 0;
 }

 resize();
 if (!reduced) start();

 document.addEventListener('visibilitychange', () => {
  visible = !document.hidden;
  if (visible) start(); else stop();
 });

 if ('IntersectionObserver' in window) {
  const observer = new IntersectionObserver(entries => {
   visible = entries.some(entry => entry.isIntersecting) && !document.hidden;
   if (visible) start(); else stop();
  }, { threshold: 0.01 });
  observer.observe(stage);
 }

 let resizeTimer;
 window.addEventListener('resize', () => {
  window.clearTimeout(resizeTimer);
  resizeTimer = window.setTimeout(() => { resize(); start(); }, 120);
 }, { passive: true });
})();
</script>

<style id="panatomics-advanced-motion">
.hero{position:relative;isolation:isolate;background:#0b1314!important;color:#f5f7f2}
.hero-three-canvas{position:absolute;inset:0;width:100%;height:100%;z-index:0;pointer-events:none;opacity:.72}
.hero .container,.hero .hero-grid,.hero .hero-copy,.hero .hero-particle-field{position:relative;z-index:1}
.hero:before{z-index:0!important;right:-8%;top:-28%;width:min(80vw,980px);height:min(80vw,980px);background:radial-gradient(circle,rgba(106,92,255,.23),transparent 68%)!important}
.hero:after{z-index:0!important;left:8%;bottom:-58%;width:min(68vw,760px);height:min(68vw,760px);background:radial-gradient(circle,rgba(48,210,174,.11),transparent 68%)!important}
.hero-title{text-wrap:balance}
.hero-description{text-wrap:pretty}
.typewriter-word{display:inline-block;min-width:2ch;white-space:nowrap}
.typewriter-cursor{display:inline-block;width:3px;height:.82em;margin-left:.08em;vertical-align:-.02em;background:#a9f4d7;border-radius:3px;animation:pan-cursor-blink 1s steps(2,start) infinite}
@keyframes pan-cursor-blink{to{visibility:hidden}}
[data-aos]{will-change:opacity,transform}
.aos-animate{will-change:auto}
.feature-card,.service-suite-card,.solution-card,.trust-card,.quote-card,.resource-card,.price-card,.showcase-card,.faq-item{transform:translateZ(0);backface-visibility:hidden}
@media(max-width:760px){.hero-three-canvas{opacity:.48}.hero{overflow:hidden}.hero-title{position:relative}.hero-particle-field{z-index:1}}
@media(prefers-reduced-motion:reduce){
 *,*::before,*::after{scroll-behavior:auto!important;animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important}
 [data-aos]{opacity:1!important;transform:none!important}
 .hero-three-canvas{display:none!important}
}
</style>
<script>
(function () {
  'use strict';


  const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function initTypewriter() {
    const target = document.getElementById('panatomicsTypewriter');
    if (!target || reducedMotion) return;
    const words = (target.getAttribute('data-words') || 'sync.|in focus.|in motion.|ready to grow.').split('|').filter(Boolean);
    if (!words.length) return;
    let wordIndex = 0, charIndex = words[0].length, deleting = false, timer = null;
    const pause = ms => new Promise(resolve => { timer = window.setTimeout(resolve, ms); });
    async function tick() {
      if (!target.isConnected || document.hidden) { timer = window.setTimeout(tick, 500); return; }
      const word = words[wordIndex];
      if (!deleting) {
        charIndex = Math.min(charIndex + 1, word.length);
        target.textContent = word.slice(0, charIndex);
        if (charIndex === word.length) {
          await pause(1550);
          deleting = true;
        }
      } else {
        charIndex = Math.max(0, charIndex - 1);
        target.textContent = word.slice(0, charIndex);
        if (charIndex === 0) {
          deleting = false;
          wordIndex = (wordIndex + 1) % words.length;
          await pause(220);
        }
      }
      timer = window.setTimeout(tick, deleting ? 42 : 82);
    }
    timer = window.setTimeout(tick, 1400);
    document.addEventListener('visibilitychange', function () {
      if (document.hidden && timer) window.clearTimeout(timer);
    });
  }

  function initThreeHero() {
    const canvas = document.getElementById('panatomics-three-canvas');
    const hero = canvas && canvas.closest('.hero');
    if (!canvas || !hero || !window.THREE || reducedMotion) return;

    const THREE = window.THREE;
    let renderer, scene, camera, particleCloud, wireSphere, frameId = 0, visible = true;
    let width = 1, height = 1, pointerX = 0, pointerY = 0, targetX = 0, targetY = 0;
    const isSmall = window.matchMedia('(max-width: 700px)').matches;
    const particleCount = isSmall ? 460 : 1180;

    try {
      renderer = new THREE.WebGLRenderer({
        canvas,
        alpha: true,
        antialias: false,
        powerPreference: 'low-power',
        premultipliedAlpha: true
      });
      renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.35));
      renderer.setClearColor(0x0b1314, 0);
      scene = new THREE.Scene();
      camera = new THREE.PerspectiveCamera(45, 1, 0.1, 100);
      camera.position.z = 10;

      const positions = new Float32Array(particleCount * 3);
      const colors = new Float32Array(particleCount * 3);
      for (let i = 0; i < particleCount; i++) {
        // Fill the complete hero viewport, not just a small sphere behind one side.
        positions[i * 3] = (Math.random() - .5) * 18;
        positions[i * 3 + 1] = (Math.random() - .5) * 9;
        positions[i * 3 + 2] = -3.5 + Math.random() * 5.5;
        const shade = Math.random();
        if (shade > .66) {
          colors[i * 3] = 1; colors[i * 3 + 1] = .36 + Math.random() * .18; colors[i * 3 + 2] = .10;
        } else if (shade > .31) {
          colors[i * 3] = .92; colors[i * 3 + 1] = .93; colors[i * 3 + 2] = .96;
        } else {
          colors[i * 3] = .42; colors[i * 3 + 1] = .44; colors[i * 3 + 2] = .48;
        }
      }
      const particleGeometry = new THREE.BufferGeometry();
      particleGeometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
      particleGeometry.setAttribute('color', new THREE.BufferAttribute(colors, 3));
      const particleMaterial = new THREE.PointsMaterial({
        size: isSmall ? .034 : .042,
        vertexColors: true,
        transparent: true,
        opacity: .86,
        depthWrite: false,
        sizeAttenuation: true
      });
      particleCloud = new THREE.Points(particleGeometry, particleMaterial);
      particleCloud.position.set(0, 0, -1.2);
      scene.add(particleCloud);

      const sphereGeometry = new THREE.IcosahedronGeometry(2.65, 2);
      const sphereMaterial = new THREE.MeshBasicMaterial({
        color: 0xd9f99d,
        wireframe: true,
        transparent: true,
        opacity: .105,
        depthWrite: false
      });
      wireSphere = new THREE.Mesh(sphereGeometry, sphereMaterial);
      wireSphere.position.set(0, 0, -1.5);
      scene.add(wireSphere);

      const glowGeometry = new THREE.SphereGeometry(1.25, 24, 16);
      const glowMaterial = new THREE.MeshBasicMaterial({
        color: 0xd9f99d,
        transparent: true,
        opacity: .075,
        depthWrite: false
      });
      const glow = new THREE.Mesh(glowGeometry, glowMaterial);
      glow.position.copy(wireSphere.position);
      scene.add(glow);

      function resize() {
        const rect = hero.getBoundingClientRect();
        width = Math.max(1, rect.width);
        height = Math.max(1, rect.height);
        renderer.setSize(width, height, false);
        camera.aspect = width / height;
        camera.fov = width < 620 ? 58 : 45;
        camera.updateProjectionMatrix();
        particleCloud.position.x = 0;
        wireSphere.position.x = particleCloud.position.x;
        glow.position.x = particleCloud.position.x;
      }
      function render() {
        frameId = 0;
        if (!visible || document.hidden) return;
        const time = performance.now() * .00012;
        targetX += (pointerX - targetX) * .018;
        targetY += (pointerY - targetY) * .018;
        particleCloud.rotation.y = time + targetX * .09;
        particleCloud.rotation.x = Math.sin(time * 1.7) * .08 + targetY * .06;
        wireSphere.rotation.y = -time * .65 + targetX * .08;
        wireSphere.rotation.x = time * .42 + targetY * .05;
        glow.scale.setScalar(1 + Math.sin(time * 3) * .035);
        renderer.render(scene, camera);
        frameId = window.requestAnimationFrame(render);
      }
      function start() {
        if (visible && !document.hidden && !frameId) frameId = window.requestAnimationFrame(render);
      }
      function stop() {
        if (frameId) window.cancelAnimationFrame(frameId);
        frameId = 0;
      }

      resize();
      start();
      window.addEventListener('resize', function () {
        window.clearTimeout(window.__panThreeResize);
        window.__panThreeResize = window.setTimeout(function () { resize(); start(); }, 180);
      }, { passive: true });
      hero.addEventListener('pointermove', function (event) {
        const rect = hero.getBoundingClientRect();
        pointerX = ((event.clientX - rect.left) / Math.max(rect.width, 1) - .5) * 2;
        pointerY = ((event.clientY - rect.top) / Math.max(rect.height, 1) - .5) * 2;
      }, { passive: true });
      document.addEventListener('visibilitychange', function () {
        visible = !document.hidden;
        if (visible) start(); else stop();
      });
      if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(function (entries) {
          visible = entries.some(entry => entry.isIntersecting);
          if (visible) start(); else stop();
        }, { threshold: 0.01 });
        observer.observe(hero);
      }
      window.addEventListener('pagehide', function () {
        stop();
        particleGeometry.dispose();
        particleMaterial.dispose();
        sphereGeometry.dispose();
        sphereMaterial.dispose();
        glowGeometry.dispose();
        glowMaterial.dispose();
        renderer.dispose();
      }, { once: true });
    } catch (error) {
      // If WebGL is unavailable, the CSS glow and lightweight 2D particle field remain.
      if (renderer) renderer.dispose();
      canvas.style.display = 'none';
    }
  }

  document.addEventListener('DOMContentLoaded', function () {
    initTypewriter();
    initThreeHero();
  });
})();
</script>


<script id="panatomics-copy-polish">
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('main p, section p, footer p').forEach(function (p) {
    if (!p.closest('.hero-proof') && !p.closest('.announcement') && !p.closest('button')) {
      p.classList.add('copy-measure-guard');
    }
  });
});
</script>
<style>
.copy-measure-guard{max-width:72ch;text-wrap:pretty}
.section .section-copy + p{margin-top:14px}
</style>

<script id="panatomics-3d-card-interaction">
document.addEventListener('DOMContentLoaded', function () {
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches ||
      !window.matchMedia('(pointer: fine)').matches) return;
  const cards = document.querySelectorAll(
    '.feature-card,.service-suite-card,.solution-card,.trust-card,.quote-card,.resource-card,.showcase-card,.price-card,.workflow-step,.stat-card,.metric-card'
  );
  cards.forEach(function (card) {
    card.addEventListener('pointermove', function (event) {
      const rect = card.getBoundingClientRect();
      const x = (event.clientX - rect.left) / rect.width;
      const y = (event.clientY - rect.top) / rect.height;
      const rotateY = (x - .5) * 3.5;
      const rotateX = (.5 - y) * 3;
      card.style.transform = 'perspective(1000px) translateY(-4px) rotateX(' + rotateX.toFixed(2) + 'deg) rotateY(' + rotateY.toFixed(2) + 'deg)';
    }, { passive: true });
    card.addEventListener('pointerleave', function () {
      card.style.transform = '';
    }, { passive: true });
  });
});
</script>


<script id="panatomics-section-depth">
document.addEventListener('DOMContentLoaded', function () {
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const finePointer = window.matchMedia('(pointer: fine)').matches;
  const sections = document.querySelectorAll('main section, body>section');
  sections.forEach(function(section, index){
    section.classList.add('pan-3d-section');
    section.style.setProperty('--pan-section-index', index);
    const container = section.querySelector(':scope > .container, :scope .container');
    if (container) container.classList.add('pan-3d-content');
    section.querySelectorAll(
      '.feature-card,.service-suite-card,.solution-card,.trust-card,.quote-card,.resource-card,.price-card,.showcase-card,.workflow-step,.stat-card,.metric-card,.process-step,.timeline-item,.faq-item'
    ).forEach(function(card, cardIndex){
      card.classList.add('pan-3d-card');
      card.style.setProperty('--pan-card-index', cardIndex);
      if (!card.hasAttribute('data-aos')) {
        card.setAttribute('data-aos', 'fade-up');
        card.setAttribute('data-aos-once', 'true');
        card.setAttribute('data-aos-duration', '620');
      }
    });
  });
  if (reduced || !finePointer) return;

  document.querySelectorAll('.pan-3d-card').forEach(function(card){
    let rect = null;
    card.addEventListener('pointermove', function(event){
      rect = rect || card.getBoundingClientRect();
      const x = (event.clientX - rect.left) / Math.max(rect.width,1);
      const y = (event.clientY - rect.top) / Math.max(rect.height,1);
      const rx = (0.5-y)*3.2, ry = (x-0.5)*4;
      card.style.transform = 'perspective(1100px) translateY(-4px) rotateX('+rx.toFixed(2)+'deg) rotateY('+ry.toFixed(2)+'deg)';
      card.style.setProperty('--pan-glare-x', (x*100)+'%');
      card.style.setProperty('--pan-glare-y', (y*100)+'%');
    }, {passive:true});
    card.addEventListener('pointerleave', function(){
      rect = null;
      card.style.transform = '';
    }, {passive:true});
    card.addEventListener('pointerenter', function(){ rect = card.getBoundingClientRect(); }, {passive:true});
  });
});
</script>


<style id="panatomics-3d-contrast-fix">
:root{
--pan-3d-shadow:0 22px 48px rgba(24,31,66,.12),0 5px 12px rgba(24,31,66,.06);
--pan-3d-shadow-hover:0 32px 65px rgba(24,31,66,.18),0 12px 24px rgba(24,31,66,.09);
--pan-readable:#171b2c;
--pan-readable-muted:#566079;
}
html[data-theme="dark"]{
--pan-3d-shadow:0 22px 48px rgba(0,0,0,.28),0 5px 12px rgba(0,0,0,.18);
--pan-3d-shadow-hover:0 32px 65px rgba(0,0,0,.4),0 12px 24px rgba(0,0,0,.25);
--pan-readable:#f1f3ff;
--pan-readable-muted:#b9c2d9;
}
body{width:100%;max-width:100%;overflow-x:clip}
main,section,header,footer{min-width:0}
.section,.section-sm,.trusted,.pricing-wrap,.cta-section,.site-footer,.showcase-section{
position:relative;
isolation:isolate;
}
.section:not(.workflow):not(.pricing-wrap):not(.cta-section)::before,
.section-sm:not(.workflow):not(.pricing-wrap):not(.cta-section)::before{
content:"";
position:absolute;
z-index:-1;
inset:18px 0;
pointer-events:none;
background:radial-gradient(ellipse at 8% 12%,rgba(98,88,245,.045),transparent 38%),radial-gradient(ellipse at 92% 88%,rgba(55,201,154,.045),transparent 35%);
}
.feature-card,.solution-card,.quote-card,.price-card,.showcase-card,.workflow-visual,.pricing-contact-visual,.faq-contact,.cta-card,.dashboard-window,.hero-photo-main,.hero-photo-small,.modal,.faq-item,.window-panel,.window-stat,.window-table,.workflow-metric,.workflow-chart{
transform-style:preserve-3d;
backface-visibility:hidden;
}
.feature-card,.solution-card,.quote-card,.price-card,.showcase-card,.workflow-visual,.pricing-contact-visual,.faq-contact,.dashboard-window,.hero-photo-main,.hero-photo-small,.window-panel,.window-stat,.window-table,.workflow-metric,.workflow-chart{
box-shadow:var(--pan-3d-shadow);
transition:transform .32s cubic-bezier(.2,.8,.2,1),box-shadow .32s,border-color .32s,background .32s;
}
.feature-card:hover,.solution-card:hover,.quote-card:hover,.price-card:hover,.showcase-card:hover{
transform:translateY(-7px) rotateX(1.5deg) rotateY(-1deg);
box-shadow:var(--pan-3d-shadow-hover);
}
.feature-card:before,.solution-card:before,.quote-card:before,.price-card:before,.showcase-card:before{
content:"";
position:absolute;
inset:0;
border-radius:inherit;
pointer-events:none;
background:linear-gradient(135deg,rgba(255,255,255,.2),transparent 32%,transparent 72%,rgba(98,88,245,.045));
opacity:.8;
}
.feature-card,.solution-card,.quote-card,.price-card{isolation:isolate}
.feature-icon,.step-number,.window-stat,.workflow-metric,.principle-chip,.solution-tag,.popular-badge,.announcement,.button,.theme-toggle,.menu-toggle{
transition:transform .25s ease,box-shadow .25s ease,filter .25s ease;
}
.button:hover,.theme-toggle:hover,.menu-toggle:hover{transform:translateY(-2px) translateZ(8px)}
.section-title,.feature-title,.solution-title,.plan-name,.quote-name,.showcase-copy h3,.workflow-visual-title,.faq-question,.footer-column-title{
color:var(--text);
overflow-wrap:anywhere;
}
.section-copy,.feature-copy,.solution-copy,.plan-copy,.quote-role,.showcase-copy p,.pricing-note,.faq-answer,.footer-brand-copy,.footer-links a,.trusted-copy{
color:var(--muted);
}
.text-gradient{
display:inline;
color:var(--primary);
background-image:linear-gradient(105deg,#5146df 0%,#6658ed 48%,#168a70 100%);
-webkit-background-clip:text;
background-clip:text;
-webkit-text-fill-color:transparent;
}
html[data-theme="dark"] .text-gradient{
background-image:linear-gradient(105deg,#b4afff 0%,#c2bcff 48%,#75e6c4 100%);
}
.workflow .section-title,.workflow .step-title,.workflow .workflow-visual-title,.workflow .outcome-value,.workflow .workflow-bottom strong{color:#fff}
.workflow .section-copy,.workflow .step-copy,.workflow .workflow-bottom,.workflow .outcome-label{color:#c4cbe0}
.workflow .workflow-metric-label{color:#c4cbe0}
.workflow .workflow-metric-value{color:#fff}
.solution-card.primary-solution{color:#171b2c}
.solution-card.primary-solution .solution-title{color:#171b2c}
.solution-card.primary-solution .solution-copy{color:#4d5670}
html[data-theme="dark"] .solution-card.primary-solution .solution-title{color:#f1f3ff}
html[data-theme="dark"] .solution-card.primary-solution .solution-copy{color:#c0c6dc}
.cta-card .cta-title,.cta-card .button{color:#fff}
.cta-card .button:not(.secondary){color:#4f43d7}
.site-footer .brand-word,.site-footer .footer-column-title{color:var(--text)}
.photo-caption,.photo-tag,.pricing-image-note{
color:#171b2c;
text-shadow:none;
}
.photo-caption strong,.photo-tag,.pricing-image-note strong{color:#171b2c}
html[data-theme="dark"] .photo-caption strong,html[data-theme="dark"] .photo-tag,html[data-theme="dark"] .pricing-image-note strong{color:#f1f3ff}
.hero-title,.hero-description,.section-title,.section-copy,.feature-title,.feature-copy,.solution-title,.solution-copy,.quote-text,.plan-name,.plan-copy,.faq-question,.faq-answer,.cta-title,.cta-description,.footer-brand-copy{
overflow-wrap:anywhere;
word-break:normal;
}
.feature-card,.solution-card,.quote-card,.price-card,.showcase-card,.workflow-visual,.pricing-contact-visual,.cta-card,.faq-contact{min-width:0}
.showcase-image img,.hero-photo-main img,.hero-photo-small img,.pricing-contact-visual>img{display:block}
.showcase-image:after{z-index:0}
.showcase-number,.photo-caption,.photo-tag,.pricing-image-note{z-index:2}
.hero-photo-composition{perspective:1400px}
.hero-photo-main{transform:rotateY(-2deg) rotateX(1deg);transform-origin:center}
.hero-photo-small-top{transform:rotate(3deg) translateZ(24px)}
.hero-photo-small-bottom{transform:rotate(-3deg) translateZ(20px)}
.pricing-contact-visual{transform:perspective(1200px) rotateY(-1deg)}
.workflow-visual{transform:perspective(1200px) rotateY(-1deg)}
.feature-card:nth-child(3n+1),.price-card:nth-child(3n+1){transform-origin:left center}
.feature-card:nth-child(3n),.price-card:nth-child(3n){transform-origin:right center}
input,textarea,select{color:var(--text)}
input::placeholder,textarea::placeholder{color:var(--muted);opacity:1}
button:disabled{opacity:.6;cursor:not-allowed}
@media(max-width:900px){
.feature-card:hover,.solution-card:hover,.quote-card:hover,.price-card:hover,.showcase-card:hover{transform:translateY(-4px)}
.hero-photo-main,.pricing-contact-visual,.workflow-visual{transform:none}
}
@media(max-width:620px){
.section,.section-sm{overflow:clip}
.feature-card,.solution-card,.quote-card,.price-card,.showcase-card{border-radius:17px}
.feature-card:hover,.solution-card:hover,.quote-card:hover,.price-card:hover,.showcase-card:hover{transform:translateY(-3px)}
.hero-photo-composition{perspective:none;min-height:420px}
.hero-photo-main{inset:22px 48px 25px 0;transform:none;border-radius:20px}
.hero-photo-small{border-width:4px;border-radius:16px}
.hero-photo-small-top{width:40%;height:145px;transform:rotate(2deg)}
.hero-photo-small-bottom{width:37%;height:145px;transform:rotate(-2deg)}
.hero-note-card{max-width:calc(100% - 10px);left:0;bottom:42px;padding:11px}
.photo-caption{left:12px;right:12px;bottom:12px;padding:10px}
.photo-caption strong,.hero-note-card strong,.pricing-image-note strong{font-size:11px}
.photo-caption small,.hero-note-card small,.pricing-image-note small{font-size:9px}
.pricing-contact-visual{min-height:330px}
.cta-card{box-shadow:0 18px 38px rgba(76,64,208,.22)}
}
@media(max-width:370px){
.hero-photo-composition{min-height:360px}
.hero-photo-small-top,.hero-photo-small-bottom{height:120px}
.hero-note-card{bottom:28px}
}
@media(prefers-reduced-motion:reduce){
.feature-card,.solution-card,.quote-card,.price-card,.showcase-card,.workflow-visual,.pricing-contact-visual,.dashboard-window,.hero-photo-main,.hero-photo-small{transition:none!important;transform:none!important;animation:none!important}
}
</style>


<style id="panatomics-sequence-counter-motion">
.pan-sequence-item{opacity:0;transform:translate3d(0,24px,0) scale(.97);filter:blur(3px);transition:opacity .65s cubic-bezier(.2,.8,.2,1),transform .65s cubic-bezier(.2,.8,.2,1),filter .65s ease;transition-delay:var(--sequence-delay,0ms)}
.pan-sequence-item.pan-sequence-visible{opacity:1;transform:translate3d(0,0,0) scale(1);filter:blur(0)}
.pan-sequence-item .step-number,.pan-sequence-item .workflow-map-icon{transition:transform .5s cubic-bezier(.2,.8,.2,1),box-shadow .5s ease}
.pan-sequence-item.pan-sequence-visible .step-number,.pan-sequence-item.pan-sequence-visible .workflow-map-icon{transform:translateZ(18px) scale(1.04);box-shadow:0 12px 26px rgba(98,88,245,.22)}
.pan-counting{font-variant-numeric:tabular-nums;will-change:contents}
@media(prefers-reduced-motion:reduce){.pan-sequence-item{opacity:1;transform:none;filter:none;transition:none}.pan-counting{will-change:auto}}
</style>
<script id="panatomics-sequence-counter-motion-script">
(function(){
  const reduced=window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  function prepareSequentialItems(){
    const groups=[
      {parent:'.workflow-steps',children:':scope > .workflow-step'},
      {parent:'.workflow-map',children:':scope > .workflow-step'},
      {parent:'.workflow-map-grid',children:':scope .workflow-map-card'},
      {parent:'.process-steps',children:':scope > .process-step'},
      {parent:'.timeline',children:':scope > .timeline-item'},
      {parent:'.timeline-list',children:':scope > .timeline-item'},
      {parent:'.steps-grid',children:':scope > .step-card'},
      {parent:'.workflow-grid',children:':scope > .workflow-step'}
    ];
    const observed=new Set();
    groups.forEach(function(group){
      document.querySelectorAll(group.parent).forEach(function(parent){
        let items=[];
        try{items=Array.from(parent.querySelectorAll(group.children)).filter(function(item){return item.closest(group.parent)===parent})}catch(error){}
        if(!items.length)return;
        items.forEach(function(item,index){
          if(observed.has(item))return;
          observed.add(item);
          item.classList.add('pan-sequence-item');
          item.style.setProperty('--sequence-delay',Math.min(index*240,1200)+'ms');
          item.dataset.sequenceIndex=String(index+1);
        });
      });
    });
    document.querySelectorAll('.workflow-steps > .workflow-step,.workflow-map .workflow-step,.process-step,.timeline-item').forEach(function(item,index){
      if(!observed.has(item)){
        item.classList.add('pan-sequence-item');
        item.style.setProperty('--sequence-delay',Math.min(index*220,1100)+'ms');
        observed.add(item);
      }
    });
    if(reduced){observed.forEach(function(item){item.classList.add('pan-sequence-visible')});return}
    if(!('IntersectionObserver'in window)){observed.forEach(function(item){item.classList.add('pan-sequence-visible')});return}
    const observer=new IntersectionObserver(function(entries){
      entries.forEach(function(entry){
        if(!entry.isIntersecting)return;
        const item=entry.target;
        const siblings=Array.from(item.parentElement.children).filter(function(sibling){return sibling.classList.contains('pan-sequence-item')});
        siblings.forEach(function(sibling,index){window.setTimeout(function(){sibling.classList.add('pan-sequence-visible')},Math.min(index*180,1000))});
        observer.unobserve(item);
      });
    },{threshold:.16,rootMargin:'0px 0px -35px 0px'});
    observed.forEach(function(item){observer.observe(item)});
  }
  function parseCounter(text){
    const value=text.trim();
    if(!value||!/[0-9]/.test(value))return null;
    if(!/^[-+]?[$₹€£]?\s*\d[\d,]*(?:\.\d+)?\s*(?:%|°|\+|k|K|m|M|x|X|\/.*)?$/.test(value))return null;
    const match=value.match(/^([-+]?[$₹€£]?\s*)([\d,]+(?:\.\d+)?)(.*)$/);
    if(!match)return null;
    const numeric=Number(match[2].replace(/,/g,''));
    if(!Number.isFinite(numeric)||numeric===0)return null;
    return {prefix:match[1],number:numeric,suffix:match[3],decimals:(match[2].split('.')[1]||'').length,original:value};
  }
  function animateCounter(element){
    if(element.dataset.panCounterDone==='true')return;
    const parsed=parseCounter(element.textContent);
    if(!parsed)return;
    element.dataset.panCounterDone='true';
    element.dataset.panCounterTarget=String(parsed.number);
    element.classList.add('pan-counting');
    if(reduced)return;
    const duration=parsed.number>=1000?1900:1350;
    const start=performance.now();
    const formatter=new Intl.NumberFormat('en-US',{minimumFractionDigits:parsed.decimals,maximumFractionDigits:parsed.decimals});
    function frame(now){
      const progress=Math.min((now-start)/duration,1);
      const eased=1-Math.pow(1-progress,4);
      const current=parsed.number*eased;
      element.textContent=parsed.prefix+formatter.format(progress===1?parsed.number:current)+parsed.suffix;
      if(progress<1)requestAnimationFrame(frame);
      else element.textContent=parsed.original;
    }
    element.textContent=parsed.prefix+formatter.format(0)+parsed.suffix;
    requestAnimationFrame(frame);
  }
  function prepareCounters(){
    const selectors=['.stat-value','.metric-value','.outcome-number','.workflow-metric-value','.outcome-value','.window-stat-value','.stat-number','.counter-value','.count-up','.dashboard-stat-value'];
    const elements=new Set();
    selectors.forEach(function(selector){document.querySelectorAll(selector).forEach(function(element){elements.add(element)})});
    if(!elements.size)return;
    if(reduced||!('IntersectionObserver'in window)){elements.forEach(animateCounter);return}
    const observer=new IntersectionObserver(function(entries){entries.forEach(function(entry){if(entry.isIntersecting){animateCounter(entry.target);observer.unobserve(entry.target)}})},{threshold:.45});
    elements.forEach(function(element){if(parseCounter(element.textContent))observer.observe(element)});
  }
  function start(){prepareSequentialItems();prepareCounters()}
  if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',start,{once:true});else start();
})();
</script>


<style id="panatomics-section-first-motion">
html{scroll-behavior:smooth}
.reveal,.reveal-left,.reveal-right,.reveal.visible,.reveal-left.visible,.reveal-right.visible{opacity:1!important;transform:none!important;filter:none!important;transition:none!important}
.pan-section-motion{opacity:0;transform:perspective(1400px) translate3d(0,42px,-35px) rotateX(3deg) scale(.975);transform-origin:50% 0;filter:blur(5px);transition:opacity .8s cubic-bezier(.2,.8,.2,1),transform .9s cubic-bezier(.2,.8,.2,1),filter .8s ease;will-change:opacity,transform,filter}
.pan-section-motion.pan-section-visible{opacity:1;transform:perspective(1400px) translate3d(0,0,0) rotateX(0) scale(1);filter:blur(0)}
.pan-panel-motion{opacity:0;transform:perspective(1100px) translate3d(0,30px,-18px) rotateX(5deg) scale(.965);transform-origin:50% 0;filter:blur(2px);transition:opacity .65s cubic-bezier(.2,.8,.2,1),transform .75s cubic-bezier(.2,.8,.2,1),filter .65s ease;transition-delay:var(--pan-panel-delay,0ms)}
.pan-panel-motion.pan-panel-visible{opacity:1;transform:perspective(1100px) translate3d(0,0,0) rotateX(0) scale(1);filter:blur(0)}
.pan-section-motion .pan-sequence-item,.pan-section-motion .pan-sequence-item.pan-sequence-visible{opacity:1!important;transform:none!important;filter:none!important;transition:none!important}
.pan-section-motion .pan-sequence-item .step-number,.pan-section-motion .pan-sequence-item .workflow-map-icon{transform:none!important}
@media(hover:hover){.pan-panel-motion{transform-style:preserve-3d}.pan-panel-motion.pan-panel-visible:hover{transform:perspective(1100px) translate3d(0,-5px,8px) rotateX(0) scale(1.005);box-shadow:0 22px 55px rgba(26,34,65,.12)}}
@media(prefers-reduced-motion:reduce){.pan-section-motion,.pan-panel-motion{opacity:1!important;transform:none!important;filter:none!important;transition:none!important;will-change:auto}.pan-section-motion *{scroll-behavior:auto!important}}
</style>
<style id="panatomics-aos-50-effects">
/* 50 custom AOS-compatible effects. Each effect resolves to the element's natural layout position. */
html:not(.panatomics-reduced-motion) [data-aos^="pan-motion-"] { opacity:0; transition-property:opacity,transform,filter; transition-duration:850ms; transition-timing-function:cubic-bezier(.22,.75,.25,1); backface-visibility:hidden; }
html:not(.panatomics-reduced-motion) [data-aos^="pan-motion-"] { transform-origin:50% 50%; }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-01"] { transform:translate3d(0,34px,0); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-01"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-02"] { transform:translate3d(0,-34px,0); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-02"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-03"] { transform:translate3d(-34px,0,0); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-03"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-04"] { transform:translate3d(34px,0,0); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-04"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-05"] { transform:scale(.88); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-05"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-06"] { transform:scale(1.08); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-06"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-07"] { transform:translate3d(0,22px,0) scale(.94); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-07"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-08"] { transform:translate3d(0,-22px,0) scale(.94); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-08"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-09"] { transform:translate3d(-22px,0,0) scale(.94); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-09"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-10"] { transform:translate3d(22px,0,0) scale(.94); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-10"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-11"] { transform:rotate(-5deg) scale(.96); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-11"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-12"] { transform:rotate(5deg) scale(.96); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-12"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-13"] { transform:rotateX(14deg) translate3d(0,18px,0); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-13"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-14"] { transform:rotateX(-14deg) translate3d(0,-18px,0); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-14"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-15"] { transform:rotateY(14deg) translate3d(-18px,0,0); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-15"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-16"] { transform:rotateY(-14deg) translate3d(18px,0,0); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-16"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-17"] { transform:perspective(900px) rotateX(10deg) translate3d(0,24px,0); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-17"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-18"] { transform:perspective(900px) rotateY(-10deg) translate3d(24px,0,0); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-18"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-19"] { transform:translate3d(-18px,18px,0) scale(.96); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-19"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-20"] { transform:translate3d(18px,18px,0) scale(.96); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-20"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-21"] { transform:translate3d(-18px,-18px,0) scale(.96); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-21"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-22"] { transform:translate3d(18px,-18px,0) scale(.96); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-22"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-23"] { transform:translate3d(0,0,24px) scale(.94); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-23"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-24"] { transform:translate3d(0,0,-24px) scale(.94); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-24"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-25"] { transform:skewY(4deg) translate3d(0,18px,0); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-25"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-26"] { transform:skewY(-4deg) translate3d(0,18px,0); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-26"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-27"] { transform:skewX(4deg) translate3d(18px,0,0); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-27"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-28"] { transform:skewX(-4deg) translate3d(-18px,0,0); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-28"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-29"] { transform:rotate(3deg) translate3d(0,20px,0); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-29"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-30"] { transform:rotate(-3deg) translate3d(0,20px,0); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-30"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-31"] { transform:scale(.92) translate3d(-12px,0,0); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-31"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-32"] { transform:scale(.92) translate3d(12px,0,0); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-32"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-33"] { transform:scale(.92) translate3d(0,-12px,0); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-33"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-34"] { transform:scale(.92) translate3d(0,12px,0); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-34"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-35"] { transform:perspective(800px) rotateX(-8deg) scale(.96); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-35"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-36"] { transform:perspective(800px) rotateY(8deg) scale(.96); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-36"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-37"] { transform:perspective(800px) rotateY(-8deg) scale(.96); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-37"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-38"] { transform:translate3d(0,26px,0) rotateX(5deg); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-38"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-39"] { transform:translate3d(0,-26px,0) rotateX(-5deg); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-39"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-40"] { transform:translate3d(-26px,0,0) rotateY(-5deg); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-40"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-41"] { transform:translate3d(26px,0,0) rotateY(5deg); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-41"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-42"] { transform:translate3d(0,16px,0) scale(.9) rotate(-2deg); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-42"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-43"] { transform:translate3d(0,16px,0) scale(.9) rotate(2deg); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-43"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-44"] { transform:translate3d(-16px,12px,0) rotate(-2deg); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-44"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-45"] { transform:translate3d(16px,12px,0) rotate(2deg); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-45"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-46"] { transform:translate3d(0,-16px,0) scale(1.04); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-46"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-47"] { transform:translate3d(0,16px,0) scale(1.04); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-47"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-48"] { transform:rotateX(8deg) rotateY(-4deg) translate3d(0,18px,0); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-48"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-49"] { transform:rotateX(-8deg) rotateY(4deg) translate3d(0,18px,0); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-49"].aos-animate { opacity:1; transform:none; filter:blur(0); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-50"] { transform:scale(.9) translate3d(0,8px,0) rotateX(3deg); filter:blur(2px); }
html:not(.panatomics-reduced-motion) [data-aos="pan-motion-50"].aos-animate { opacity:1; transform:none; filter:blur(0); }
@media(prefers-reduced-motion:reduce){[data-aos^="pan-motion-"]{opacity:1!important;transform:none!important;filter:none!important;transition:none!important;}}
</style>
<style id="panatomics-aos-runtime-fix">
/* Do not globally override AOS transforms/opacity: AOS needs its own initial and animated states. */
html:not(.panatomics-reduced-motion) [data-aos] { will-change: opacity, transform; }
html:not(.panatomics-reduced-motion) [data-aos].aos-animate { will-change: auto; }
@media (prefers-reduced-motion: reduce) {
  [data-aos] { opacity: 1 !important; transform: none !important; filter: none !important; transition: none !important; }
}
</style>
<script id="panatomics-aos-runtime-fix-script">
(function () {
  'use strict';
  var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reduceMotion) document.documentElement.classList.add('panatomics-reduced-motion');

  function startAos() {
    var elements = document.querySelectorAll('[data-aos]');
    if (reduceMotion) {
      elements.forEach(function (el) { el.classList.add('aos-animate'); });
      return;
    }
    if (window.AOS && typeof window.AOS.init === 'function') {
      window.AOS.init({
        once: true,
        mirror: false,
        duration: 700,
        easing: 'ease-out-cubic',
        offset: 80,
        anchorPlacement: 'top-bottom',
        disable: false,
        throttleDelay: 80,
        debounceDelay: 50
      });
      window.AOS.refreshHard();
      window.addEventListener('load', function () { window.AOS && window.AOS.refreshHard(); }, { once: true });
      return;
    }
    /* Fallback: animate into view if the AOS CDN is blocked or unavailable. */
    var styleId = 'panatomics-aos-fallback-styles';
    if (!document.getElementById(styleId)) {
      var style = document.createElement('style');
      style.id = styleId;
      style.textContent = '[data-aos]:not(.aos-animate){opacity:0;transition:opacity .7s ease,transform .7s ease}[data-aos="fade-up"]:not(.aos-animate){transform:translate3d(0,28px,0)}[data-aos="fade-down"]:not(.aos-animate){transform:translate3d(0,-28px,0)}[data-aos="fade-left"]:not(.aos-animate){transform:translate3d(28px,0,0)}[data-aos="fade-right"]:not(.aos-animate){transform:translate3d(-28px,0,0)}[data-aos].aos-animate{opacity:1;transform:none}';
      document.head.appendChild(style);
    }
    if (!('IntersectionObserver' in window)) {
      elements.forEach(function (el) { el.classList.add('aos-animate'); });
      return;
    }
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('aos-animate');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });
    elements.forEach(function (el) { observer.observe(el); });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', startAos, { once: true });
  else startAos();
})();
</script>
<script id="panatomics-section-first-motion-script">
(function(){
  const reduced=window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  function revealNow(element,className){element.classList.add(className)}
  function setup(){
    const sections=Array.from(document.querySelectorAll('main > section, main section.section, main section.trusted, main section.cta-section')).filter(function(section){return !section.closest('footer')});
    const uniqueSections=Array.from(new Set(sections));
    const panelsSelector='.feature-card,.solution-card,.quote-card,.price-card,.showcase-card,.workflow-step,.workflow-map-card,.process-step,.step-card,.timeline-item,.manifesto-points > div,.principle-chip,.outcome,.workflow-metric,.stat-card,.metric-card,.pricing-contact-visual,.workflow-visual,.dashboard-window,.faq-item';
    const allPanels=new Set();
    uniqueSections.forEach(function(section){
      section.classList.add('pan-section-motion');
      section.querySelectorAll(panelsSelector).forEach(function(panel){
        if(panel.closest('section')!==section && panel.closest('section')!==null)return;
        if(allPanels.has(panel))return;
        allPanels.add(panel);
        panel.classList.add('pan-panel-motion');
      });
    });
    const panelParents=new Set();
    allPanels.forEach(function(panel){if(panel.parentElement)panelParents.add(panel.parentElement)});
    panelParents.forEach(function(parent){
      const siblings=Array.from(parent.children).filter(function(child){return child.classList.contains('pan-panel-motion')});
      siblings.forEach(function(panel,index){panel.style.setProperty('--pan-panel-delay',Math.min(index*115,690)+'ms')});
    });
    if(reduced||!('IntersectionObserver'in window)){
      uniqueSections.forEach(function(section){revealNow(section,'pan-section-visible')});
      allPanels.forEach(function(panel){revealNow(panel,'pan-panel-visible')});
      return;
    }
    const sectionObserver=new IntersectionObserver(function(entries){entries.forEach(function(entry){if(!entry.isIntersecting)return;revealNow(entry.target,'pan-section-visible');sectionObserver.unobserve(entry.target)})},{threshold:.08,rootMargin:'0px 0px -45px 0px'});
    uniqueSections.forEach(function(section){sectionObserver.observe(section)});
    const panelObserver=new IntersectionObserver(function(entries){entries.forEach(function(entry){if(!entry.isIntersecting)return;const panel=entry.target;const parent=panel.parentElement;const siblings=parent?Array.from(parent.children).filter(function(child){return child.classList.contains('pan-panel-motion')}):[panel];siblings.forEach(function(sibling,index){window.setTimeout(function(){sibling.classList.add('pan-panel-visible')},Math.min(index*115,690))});panelObserver.unobserve(panel)})},{threshold:.12,rootMargin:'0px 0px -30px 0px'});
    allPanels.forEach(function(panel){panelObserver.observe(panel)});
  }
  if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',setup,{once:true});else setup();
})();
</script>


<style id="panatomics-workflow-overflow-sequence">
html,body{width:100%;max-width:100%;overflow-x:clip!important}
*,*::before,*::after{box-sizing:border-box}
main,main section,.container,.workflow-grid,.workflow-copy,.workflow-visual,.workflow-map-section,.workflow-map{min-width:0;max-width:100%}
.workflow,.workflow-map-section{position:relative;width:100%;max-width:100%;overflow:clip!important;contain:layout paint}
.workflow:before{right:clamp(-170px,-12vw,-35px);max-width:100vw;pointer-events:none}
.workflow-grid{grid-template-columns:minmax(0,.88fr) minmax(0,1.12fr);gap:clamp(24px,5vw,75px)}
.workflow-copy,.workflow-visual{width:100%;min-width:0}
.workflow-visual{overflow:hidden;overflow:clip;padding:clamp(15px,2.5vw,25px)}
.workflow-metric-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
.workflow-metric,.workflow-chart,.workflow-chart *{min-width:0;max-width:100%}
.workflow-bars{width:100%;min-width:0;overflow:hidden;gap:clamp(4px,1vw,9px)}
.workflow-bar{min-width:0;max-width:100%}
.workflow-bottom{flex-wrap:wrap;overflow-wrap:anywhere}
.workflow-steps{min-width:0;width:100%}
.workflow-steps>.workflow-step{width:100%;min-width:0;grid-template-columns:42px minmax(0,1fr);overflow-wrap:anywhere}
.workflow-step h3,.workflow-step p,.workflow-copy h2,.workflow-copy p{overflow-wrap:anywhere;word-break:normal}
.workflow-map{grid-template-columns:repeat(4,minmax(0,1fr));width:100%;gap:clamp(10px,1.5vw,18px)}
.workflow-map>article{min-width:0;width:100%;overflow:hidden;overflow-wrap:anywhere;padding-inline:clamp(14px,1.7vw,24px)}
.workflow-map>article h3,.workflow-map>article p{overflow-wrap:anywhere}
.workflow-map-line{max-width:80%;pointer-events:none}
.pan-workflow-reveal{opacity:0;transform:perspective(1200px) translate3d(0,38px,-28px) rotateX(5deg) scale(.97);filter:blur(3px);transition:opacity .78s cubic-bezier(.2,.8,.2,1),transform .9s cubic-bezier(.2,.8,.2,1),filter .78s ease;transition-delay:var(--workflow-delay,0ms);will-change:opacity,transform,filter;backface-visibility:hidden}
.pan-workflow-reveal.pan-workflow-visible{opacity:1;transform:perspective(1200px) translate3d(0,0,0) rotateX(0) scale(1);filter:blur(0)}
.workflow .workflow-steps>.workflow-step.pan-workflow-reveal,.workflow .workflow-visual.pan-workflow-reveal,.workflow .outcome.pan-workflow-reveal,.workflow-map>article.pan-workflow-reveal{position:relative}
@media(max-width:1100px){.workflow-grid{gap:clamp(22px,4vw,42px)}.workflow-map{grid-template-columns:repeat(2,minmax(0,1fr))}.workflow-map-line{display:none}}
@media(max-width:900px){.workflow-grid{grid-template-columns:minmax(0,1fr);gap:30px}.workflow-copy{max-width:100%}.workflow-visual{width:100%;max-width:680px;margin-inline:auto}.workflow-map{grid-template-columns:repeat(2,minmax(0,1fr))}.outcomes{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:620px){.workflow{padding-inline:0}.workflow-grid{gap:26px}.workflow-copy,.workflow-visual{min-width:0}.workflow-visual{padding:14px;border-radius:18px}.workflow-visual-head{align-items:flex-start;flex-wrap:wrap}.workflow-metric-grid{gap:8px}.workflow-metric{padding:10px}.workflow-metric-value{font-size:clamp(17px,5vw,22px);overflow-wrap:anywhere}.workflow-chart{padding:11px}.workflow-bars{height:76px}.workflow-bottom{align-items:flex-start}.workflow-bottom span,.workflow-bottom strong{overflow-wrap:anywhere}.workflow-steps>.workflow-step{grid-template-columns:38px minmax(0,1fr);gap:12px;padding-bottom:22px}.workflow-step:not(:last-child):before{left:18px}.step-number{width:38px;height:38px}.outcomes{grid-template-columns:repeat(2,minmax(0,1fr));column-gap:10px}.outcome{min-width:0;padding-inline:8px}.outcome-value{font-size:clamp(23px,7vw,30px);overflow-wrap:anywhere}.outcome-label{overflow-wrap:anywhere}.workflow-map{grid-template-columns:minmax(0,1fr);gap:14px;margin-top:30px}.workflow-map>article{padding:18px!important}.workflow-map-icon{margin-top:0}.workflow-map>article .workflow-step{top:18px;right:18px}}
@media(max-width:370px){.workflow-metric-grid{grid-template-columns:minmax(0,1fr)}.workflow-visual{padding:11px}.workflow-metric{padding:12px}.workflow-map>article{padding:15px!important}.outcomes{grid-template-columns:minmax(0,1fr)}.outcome,.outcome:nth-child(odd){padding:0;border-right:0}}
@media(prefers-reduced-motion:reduce){.pan-workflow-reveal,.pan-workflow-reveal.pan-workflow-visible{opacity:1!important;transform:none!important;filter:none!important;transition:none!important;will-change:auto}}
</style>
<script id="panatomics-workflow-sequence-script">
(function(){
  const reduced=window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  function setupWorkflowMotion(){
    const sections=Array.from(document.querySelectorAll('.workflow, .workflow-map-section'));
    const panels=new Set();
    sections.forEach(function(section){
      if(section.classList.contains('workflow')){
        section.querySelectorAll('.workflow-steps > .workflow-step, .workflow-visual, .outcomes > .outcome').forEach(function(panel){panels.add(panel)});
      }
      if(section.classList.contains('workflow-map-section')){
        section.querySelectorAll('.workflow-map > article').forEach(function(panel){panels.add(panel)});
      }
    });
    const parentGroups=new Map();
    panels.forEach(function(panel){
      panel.classList.add('pan-workflow-reveal');
      const parent=panel.parentElement;
      if(!parentGroups.has(parent))parentGroups.set(parent,[]);
      parentGroups.get(parent).push(panel);
    });
    parentGroups.forEach(function(items){items.forEach(function(item,index){item.style.setProperty('--workflow-delay',Math.min(index*180,900)+'ms')})});
    function reveal(panel){panel.classList.add('pan-workflow-visible')}
    if(reduced||!('IntersectionObserver'in window)){panels.forEach(reveal);return}
    const observer=new IntersectionObserver(function(entries){
      entries.forEach(function(entry){
        if(!entry.isIntersecting)return;
        const panel=entry.target;
        const siblings=parentGroups.get(panel.parentElement)||[panel];
        siblings.forEach(function(sibling,index){window.setTimeout(function(){reveal(sibling)},Math.min(index*180,900))});
        observer.unobserve(panel);
      });
    },{threshold:.12,rootMargin:'0px 0px -35px 0px'});
    panels.forEach(function(panel){observer.observe(panel)});
  }
  if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',setupWorkflowMotion,{once:true});else setupWorkflowMotion();
})();
</script>



<!-- Panatomics AI Chat Assistant -->
<style>
#panChatFab{position:fixed;right:24px;bottom:24px;z-index:9997;display:flex;align-items:center;gap:10px;border:0;border-radius:999px;padding:15px 21px;background:linear-gradient(135deg,#6258f5,#4539d5);color:#fff;font:inherit;font-weight:750;box-shadow:0 12px 35px rgba(69,57,213,.32);cursor:pointer;transition:transform .2s,box-shadow .2s}
#panChatFab:hover{transform:translateY(-3px);box-shadow:0 16px 40px rgba(69,57,213,.4)}
#panChatNotice{position:fixed;right:24px;bottom:88px;z-index:9998;display:none;align-items:center;gap:12px;width:min(360px,calc(100vw - 32px));padding:14px 13px 14px 16px;border:1px solid #e8e9f4;border-radius:16px;background:#fff;color:#202438;box-shadow:0 14px 42px rgba(22,28,65,.18);font-family:inherit;animation:panChatNoticeIn .25s ease both}
#panChatNotice.show{display:flex;animation:panChatNoticeIn .3s ease both,panChatNoticePulse 2.8s ease-in-out 1s 2}
@keyframes panChatNoticePulse{0%,100%{box-shadow:0 14px 42px rgba(22,28,65,.18)}50%{box-shadow:0 16px 48px rgba(85,73,232,.34)}}
@keyframes panChatNoticeIn{from{opacity:0;transform:translateY(9px)}to{opacity:1;transform:translateY(0)}}
.pan-chat-notice-copy{display:flex;flex:1;min-width:0;flex-direction:column;gap:3px}
.pan-chat-notice-copy strong{font-size:12px;font-weight:800;color:#252944}
.pan-chat-notice-copy span{font-size:11px;line-height:1.5;color:#626980}
#panChatNoticeOpen{flex-shrink:0;border:0;border-radius:9px;padding:9px 11px;background:#5549e8;color:#fff;font-size:11px;font-weight:750;cursor:pointer}
#panChatNoticeClose{align-self:flex-start;border:0;background:transparent;color:#8a8fa2;font-size:19px;line-height:1;cursor:pointer;padding:0 2px}
#panChatFab svg{width:21px;height:21px;flex-shrink:0}
#panChatPanel{position:fixed;right:24px;top:96px;bottom:92px;z-index:10001;width:min(410px,calc(100vw - 28px));height:auto;max-height:calc(100dvh - 188px);min-height:220px;display:none;flex-direction:column;overflow:hidden;border:1px solid #e4e7f2;border-radius:23px;background:#fff;color:#171b2c;box-shadow:0 24px 80px rgba(17,24,55,.24);font-family:inherit}
#panChatPanel.open{display:flex;animation:panChatIn .22s ease both}
@keyframes panChatIn{from{opacity:0;transform:translateY(12px) scale(.98)}to{opacity:1;transform:translateY(0) scale(1)}}
.pan-chat-header{display:flex;align-items:center;gap:11px;padding:17px 18px;background:linear-gradient(120deg,#6258f5,#4539d5);color:#fff}
.pan-chat-avatar{width:42px;height:42px;display:grid;place-items:center;flex-shrink:0;overflow:hidden;border:1px solid rgba(255,255,255,.3);border-radius:13px;background:#fff;padding:3px}.pan-chat-avatar img{display:block;width:100%;height:100%;object-fit:contain;border-radius:9px}
.pan-chat-heading{flex:1;min-width:0}
.pan-chat-heading strong{display:block;font-size:14px;font-weight:800}
.pan-chat-heading small{display:flex;align-items:center;gap:6px;margin-top:3px;color:rgba(255,255,255,.82);font-size:11px}
.pan-chat-online{width:7px;height:7px;border-radius:50%;background:#71edb7;box-shadow:0 0 0 3px rgba(113,237,183,.16)}
#panChatClose{width:32px;height:32px;border:0;border-radius:9px;background:rgba(255,255,255,.13);color:#fff;font-size:23px;line-height:1;cursor:pointer}
#panChatMessages{flex:1;min-height:0;display:flex;flex-direction:column;gap:13px;overflow-y:auto;padding:18px 15px;background:#f8f9fd;scroll-behavior:smooth}
.pan-chat-welcome{align-self:flex-start;max-width:88%;padding:13px 14px;border:1px solid #e9eaf3;border-radius:5px 15px 15px 15px;background:#fff;color:#34394d;font-size:12px;line-height:1.7;box-shadow:0 3px 12px rgba(25,32,65,.04)}
.pan-chat-message{max-width:86%;padding:11px 13px;border-radius:15px;font-size:12px;line-height:1.7;white-space:pre-wrap;overflow-wrap:anywhere;animation:panChatMessageIn .18s ease both}
@keyframes panChatMessageIn{from{opacity:0;transform:translateY(5px)}to{opacity:1;transform:translateY(0)}}
.pan-chat-message.user{align-self:flex-end;border-bottom-right-radius:5px;background:#6258f5;color:#fff}
.pan-chat-message.assistant{align-self:flex-start;border:1px solid #e9eaf3;border-bottom-left-radius:5px;background:#fff;color:#34394d;box-shadow:0 3px 12px rgba(25,32,65,.04)}
.pan-chat-message.error{border-color:#ffd9d9;background:#fff7f7;color:#a83232}
.pan-chat-time{display:block;margin-top:5px;font-size:9px;opacity:.65;text-align:right}
.pan-chat-typing{align-self:flex-start;display:flex;align-items:center;gap:5px;padding:12px 14px;border:1px solid #e9eaf3;border-radius:5px 14px 14px 14px;background:#fff}
.pan-chat-typing i{width:6px;height:6px;border-radius:50%;background:#8c86ed;animation:panChatDot 1s infinite ease-in-out}
.pan-chat-typing i:nth-child(2){animation-delay:.15s}.pan-chat-typing i:nth-child(3){animation-delay:.3s}
@keyframes panChatDot{0%,60%,100%{transform:translateY(0);opacity:.5}30%{transform:translateY(-4px);opacity:1}}
.pan-chat-compose{display:flex;align-items:flex-end;gap:9px;padding:13px;border-top:1px solid #eceef5;background:#fff}
#panChatInput{flex:1;min-width:0;max-height:112px;min-height:43px;resize:none;padding:12px 13px;border:1px solid #e2e5ef;border-radius:13px;outline:0;background:#f8f9fc;color:#202438;font:inherit;font-size:12px;line-height:1.5}
#panChatInput:focus{border-color:#8b83ff;box-shadow:0 0 0 3px rgba(98,88,245,.1)}
#panChatInput::placeholder{color:#9298aa}
#panChatSend{width:43px;height:43px;display:grid;place-items:center;flex-shrink:0;border:0;border-radius:13px;background:linear-gradient(135deg,#6258f5,#4539d5);color:#fff;cursor:pointer;transition:opacity .2s,transform .2s}
#panChatSend:hover{transform:translateY(-1px)}
#panChatSend:disabled{opacity:.45;cursor:not-allowed;transform:none}
#panChatSend svg{width:18px;height:18px}
.pan-chat-footer{padding:0 14px 10px;background:#fff;color:#969bad;font-size:9px;text-align:center}
@media(max-width:600px){
 #panChatFab{right:14px;bottom:14px;padding:13px 16px;font-size:13px}
 #panChatNotice{right:14px;bottom:78px;width:calc(100vw - 28px)}
 #panChatPanel{right:8px;top:82px;bottom:82px;width:calc(100vw - 16px);height:auto;max-height:calc(100dvh - 164px);min-height:210px;border-radius:20px}
 .pan-chat-header{padding:14px 15px}
 #panChatMessages{padding:15px 12px}
 .pan-chat-compose{padding:10px}
}
@media(prefers-reduced-motion:reduce){#panChatPanel.open,.pan-chat-message{animation:none!important}#panChatMessages{scroll-behavior:auto}}
</style>

<button id="panChatFab" type="button" aria-haspopup="dialog" aria-controls="panChatPanel" aria-expanded="false">
 <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z"/></svg>
 Chat with Panatomics AI
</button>

<div id="panChatNotice" role="status" aria-live="polite">
 <div class="pan-chat-notice-copy">
  <strong>Need help growing your business?</strong>
  <span>Website, app, Shopify or digital solutions — our team is here to help. Tap to chat with Panatomics.</span>
 </div>
 <button id="panChatNoticeOpen" type="button">Chat now</button>
 <button id="panChatNoticeClose" type="button" aria-label="Dismiss message">×</button>
</div>

<section id="panChatPanel" role="dialog" aria-label="Panatomics AI chat assistant" aria-hidden="true">
 <header class="pan-chat-header">
  <div class="pan-chat-avatar"><img src="{{ asset('images/logo.png') }}" alt="Panatomics logo" width="42" height="42" loading="lazy" decoding="async"></div>
  <div class="pan-chat-heading"><strong>Panatomics AI</strong><small><span class="pan-chat-online"></span> Here to help you</small></div>
  <button id="panChatClose" type="button" aria-label="Close chat">×</button>
 </header>
 <div id="panChatMessages" role="log" aria-live="polite" aria-relevant="additions">
  <div class="pan-chat-welcome" id="panChatWelcome">Hi there! 👋 Welcome to Panatomics. I can help you explore our services, understand our process, or answer questions about your business needs. What would you like to know?</div>
 </div>
 <form id="panChatForm" class="pan-chat-compose">
  <textarea id="panChatInput" rows="1" maxlength="4000" placeholder="Type your message..." aria-label="Type your message"></textarea>
  <button id="panChatSend" type="submit" aria-label="Send message">
   <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
  </button>
 </form>
 <div class="pan-chat-footer">Panatomics AI may make mistakes. Please avoid sharing sensitive information.</div>
</section>

<script>
(function(){
 'use strict';
 const fab=document.getElementById('panChatFab');
 const panel=document.getElementById('panChatPanel');
 const closeBtn=document.getElementById('panChatClose');
 const notice=document.getElementById('panChatNotice');
 const noticeOpen=document.getElementById('panChatNoticeOpen');
 const noticeClose=document.getElementById('panChatNoticeClose');
 const form=document.getElementById('panChatForm');
 const input=document.getElementById('panChatInput');
 const sendBtn=document.getElementById('panChatSend');
 const messagesEl=document.getElementById('panChatMessages');
 const welcomeEl=document.getElementById('panChatWelcome');
 if(!fab||!panel||!form||!input||!sendBtn||!messagesEl)return;

 const API_URL='/ai/chat';
 const history=[];
 let isRequesting=false;
 let typingEl=null;
 let audioContext=null;
 let audioUnlocked=false;
 let notificationPending=false;

 function openPanel(focusInput){
  panel.classList.add('open');
  panel.setAttribute('aria-hidden','false');
  fab.setAttribute('aria-expanded','true');
  if(focusInput!==false)window.setTimeout(()=>input.focus(),180);
 }

 // Audio must be unlocked during a real user gesture in Chrome/Safari.
 // Reuse one AudioContext; creating a new one repeatedly can leave it suspended.
 function ensureAudioContext(){
  const AudioContextClass=window.AudioContext||window.webkitAudioContext;
  if(!AudioContextClass)return null;
  if(!audioContext)audioContext=new AudioContextClass();
  return audioContext;
 }

 function playNotificationSound(){
  const ctx=ensureAudioContext();
  if(!ctx||ctx.state!=='running'){
   notificationPending=true;
   return false;
  }

  try{
   const now=ctx.currentTime;
   // Distinctive, longer rising three-note chime.
   const notes=[
    {freq:587.33,start:0,duration:.34,volume:.11},
    {freq:739.99,start:.24,duration:.40,volume:.12},
    {freq:880.00,start:.52,duration:.68,volume:.13}
   ];

   notes.forEach(note=>{
    const osc=ctx.createOscillator();
    const overtone=ctx.createOscillator();
    const gain=ctx.createGain();
    const overtoneGain=ctx.createGain();

    osc.type='sine';
    osc.frequency.setValueAtTime(note.freq,now+note.start);
    overtone.type='sine';
    overtone.frequency.setValueAtTime(note.freq*2,now+note.start);

    gain.gain.setValueAtTime(.0001,now+note.start);
    gain.gain.exponentialRampToValueAtTime(note.volume,now+note.start+.035);
    gain.gain.setValueAtTime(note.volume,now+note.start+note.duration*.55);
    gain.gain.exponentialRampToValueAtTime(.0001,now+note.start+note.duration);

    overtoneGain.gain.setValueAtTime(.0001,now+note.start);
    overtoneGain.gain.exponentialRampToValueAtTime(.018,now+note.start+.04);
    overtoneGain.gain.exponentialRampToValueAtTime(.0001,now+note.start+note.duration);

    osc.connect(gain);
    gain.connect(ctx.destination);
    overtone.connect(overtoneGain);
    overtoneGain.connect(ctx.destination);

    osc.start(now+note.start);
    overtone.start(now+note.start);
    osc.stop(now+note.start+note.duration+.03);
    overtone.stop(now+note.start+note.duration+.03);
   });
   notificationPending=false;
   return true;
  }catch(error){
   console.warn('Panatomics notification sound failed:',error);
   notificationPending=true;
   return false;
  }
 }

 function unlockNotificationAudio(){
  try{
   const ctx=ensureAudioContext();
   if(!ctx)return;

   // resume() is called synchronously from the gesture handler.
   const resumed=ctx.state==='suspended'?ctx.resume():Promise.resolve();
   Promise.resolve(resumed).then(()=>{
    audioUnlocked=ctx.state==='running';
    if(audioUnlocked&&notificationPending){
     playNotificationSound();
    }
   }).catch(error=>{
    console.warn('Panatomics audio could not be unlocked:',error);
   });
  }catch(error){
   console.warn('Panatomics audio is unavailable:',error);
  }
 }
 // Show a proactive invitation only. The chat panel stays closed
 // until the visitor chooses "Chat now" or the floating chat button.
 function showChatNotice(){
  window.setTimeout(()=>{
   if(panel.classList.contains('open'))return;
   if(notice)notice.classList.add('show');

   // Queue the chime. Chrome blocks audible autoplay until the visitor
   // interacts with the page; the first tap/click/keypress will play it.
   notificationPending=true;
   ensureAudioContext();
  },1200);
 }
 function closePanel(){
  panel.classList.remove('open');
  panel.setAttribute('aria-hidden','true');
  fab.setAttribute('aria-expanded','false');
 }
 function scrollToBottom(){messagesEl.scrollTop=messagesEl.scrollHeight;}
 function addMessage(role,text,isError){
  const bubble=document.createElement('div');
  bubble.className='pan-chat-message '+(isError?'error':role);
  bubble.textContent=text;
  const time=document.createElement('span');
  time.className='pan-chat-time';
  time.textContent=new Intl.DateTimeFormat([], {hour:'numeric',minute:'2-digit'}).format(new Date());
  bubble.appendChild(time);
  messagesEl.appendChild(bubble);
  scrollToBottom();
  return bubble;
 }

 // Render backend-provided 2-character chunks sequentially.
 // Never put the complete AI reply into the bubble before this animation.
 function addTypingMessage(chunks){
  const bubble=document.createElement('div');
  bubble.className='pan-chat-message assistant';
  const textNode=document.createTextNode('');
  const time=document.createElement('span');
  time.className='pan-chat-time';
  bubble.appendChild(textNode);
  messagesEl.appendChild(bubble);

  const reduced=window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if(reduced){
   textNode.textContent=chunks.join('');
   time.textContent=new Intl.DateTimeFormat([], {hour:'numeric',minute:'2-digit'}).format(new Date());
   bubble.appendChild(time);
   scrollToBottom();
   return Promise.resolve(bubble);
  }

  return new Promise(resolve=>{
   let index=0;
   function revealNext(){
    if(index<chunks.length){
     textNode.appendData(chunks[index]);
     index++;
     scrollToBottom();
     window.setTimeout(revealNext,55);
    }else{
     time.textContent=new Intl.DateTimeFormat([], {hour:'numeric',minute:'2-digit'}).format(new Date());
     bubble.appendChild(time);
     scrollToBottom();
     resolve(bubble);
    }
   }
   revealNext();
  });
 }
 function showTyping(){
  typingEl=document.createElement('div');
  typingEl.className='pan-chat-typing';
  typingEl.setAttribute('aria-label','Panatomics AI is typing');
  typingEl.innerHTML='<i></i><i></i><i></i>';
  messagesEl.appendChild(typingEl);
  scrollToBottom();
 }
 function hideTyping(){if(typingEl){typingEl.remove();typingEl=null;}}
 async function askAI(){
  const payload={messages:history};
  const headers={'Content-Type':'application/json','Accept':'application/json'};
  const csrf=document.querySelector('meta[name="csrf-token"]');
  if(csrf&&csrf.content)headers['X-CSRF-TOKEN']=csrf.content;
  const response=await fetch(API_URL,{
   method:'POST',
   headers,
   credentials:'same-origin',
   body:JSON.stringify(payload)
  });
  const raw=await response.text();
  let data={};
  try{data=raw?JSON.parse(raw):{};}catch(_){data={message:raw};}
  if(!response.ok)throw new Error(data.message||'AI request failed ('+response.status+').');
  if(typeof data.reply!=='string'||!data.reply.trim())throw new Error(data.message||'The AI service returned an empty answer.');

  const answer=data.reply.trim();
  // Use Laravel's reply_chunks (2 characters each).
  // Fallback supports older deployments that only return reply.
  let chunks=Array.isArray(data.reply_chunks)&&data.reply_chunks.length
   ? data.reply_chunks.filter(chunk=>typeof chunk==='string'&&chunk.length>0)
   : [];
  if(!chunks.length){
   const chars=Array.from(answer);
   for(let i=0;i<chars.length;i+=2)chunks.push(chars.slice(i,i+2).join(''));
  }
  return {answer,chunks};
 }
 async function sendMessage(text){
  if(isRequesting||!text.trim())return;
  const clean=text.trim();
  isRequesting=true;
  if(welcomeEl&&welcomeEl.isConnected)welcomeEl.remove();
  sendBtn.disabled=true;
  input.disabled=true;
  addMessage('user',clean,false);
  history.push({role:'user',content:clean});
  showTyping();
  try{
   const result=await askAI();
   if(!result||!result.answer)return;
   history.push({role:'assistant',content:result.answer});
   if(history.length>40)history.splice(0,history.length-40);
   hideTyping();
   playNotificationSound();
   await addTypingMessage(result.chunks);
  }catch(error){
   hideTyping();
   history.pop();
   addMessage('assistant',error.message||'I could not connect right now. Please try again.',true);
   console.error('Panatomics AI chat error:',error);
  }finally{
   isRequesting=false;
   sendBtn.disabled=false;
   input.disabled=false;
   input.focus();
  }
 }
 // First genuine interaction anywhere on the page unlocks and plays
 // the queued chime. This does not open the chat panel.
 document.addEventListener('pointerdown',unlockNotificationAudio,{once:true,passive:true});
 document.addEventListener('touchend',unlockNotificationAudio,{once:true,passive:true});
 document.addEventListener('keydown',unlockNotificationAudio,{once:true});
 fab.addEventListener('click',()=>{
  if(notice)notice.classList.remove('show');
  openPanel(true);
 });
 closeBtn.addEventListener('click',closePanel);
 if(noticeOpen)noticeOpen.addEventListener('click',()=>{
  if(notice)notice.classList.remove('show');
  openPanel(true);
 });
 if(noticeClose)noticeClose.addEventListener('click',()=>{
  if(notice)notice.classList.remove('show');
 });
 showChatNotice();
 document.addEventListener('keydown',event=>{
  if(event.key==='Escape'&&panel.classList.contains('open'))closePanel();
 });
 form.addEventListener('submit',event=>{
  event.preventDefault();
  const value=input.value;
  if(!value.trim()||isRequesting)return;
  input.value='';
  input.style.height='auto';
  sendMessage(value);
 });
 input.addEventListener('input',()=>{
  input.style.height='auto';
  input.style.height=Math.min(input.scrollHeight,112)+'px';
 });
 input.addEventListener('keydown',event=>{
  if(event.key==='Enter'&&!event.shiftKey){
   event.preventDefault();
   form.requestSubmit();
  }
 });
})();
</script>

<script>
function toggleServicePricing(button) {
    const wrapper = button.closest('.service-pricing-details');
    if (!wrapper) return;
    const panel = wrapper.querySelector('.service-pricing-panel');
    if (!panel) return;
    const isOpening = panel.hidden;
    panel.hidden = !isOpening;
    button.setAttribute('aria-expanded', String(isOpening));
    wrapper.classList.toggle('is-open', isOpening);
    const label = button.querySelector('span:first-child');
    if (label) label.textContent = isOpening ? 'Hide pricing & plans' : 'View pricing & plans';
}
</script>

<script id="panatomics-aos-50-sequence">
(function () {
  'use strict';
  var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var effects = Array.from({length: 50}, function (_, i) { return 'pan-motion-' + String(i + 1).padStart(2, '0'); });
  /* Do not animate the entire section wrapper: reveal its contents individually. */
  var sequenceSelectors = [
    'main > section .container > *',
    'main section article', 'main section .feature-card', 'main section .solution-card',
    'main section .workflow-step', 'main section .process-step', 'main section .step-card',
    'main section .quote-card', 'main section .price-card', 'main section .faq-item',
    'main section table', 'main section table thead tr', 'main section table tbody tr', 'main section table tfoot tr'
  ].join(',');
  function siblingIndex(el) {
    if (!el || !el.parentElement) return 0;
    var siblings = Array.from(el.parentElement.children).filter(function (s) {
      return s.matches && s.matches(sequenceSelectors) && !s.closest('[data-aos-sequence-ignore]');
    });
    var index = siblings.indexOf(el);
    return index < 0 ? 0 : index;
  }
  function applySequence(root) {
    if (reduced || !root || !root.querySelectorAll) return;
    var nodes = [];
    if (root.nodeType === 1 && root.matches && root.matches(sequenceSelectors)) nodes.push(root);
    root.querySelectorAll(sequenceSelectors).forEach(function (el) { nodes.push(el); });
    var seen = new Set();
    nodes = nodes.filter(function (el) {
      if (seen.has(el) || el.closest('[data-aos-sequence-ignore]')) return false;
      seen.add(el); return true;
    });
    nodes.forEach(function (el, index) {
      /* Keep elements hidden until their own scroll-triggered AOS reveal. */
      var effectIndex = (index + siblingIndex(el)) % effects.length;
      el.setAttribute('data-aos', effects[effectIndex]);
      el.setAttribute('data-aos-duration', '900');
      el.setAttribute('data-aos-easing', 'ease-out-cubic');
      el.setAttribute('data-aos-once', 'true');
      el.setAttribute('data-aos-offset', '110');
      var row = el.matches('tr') ? el : null;
      var groupIndex = row ? Array.from(row.parentElement.children).filter(function (r) { return r.matches('tr'); }).indexOf(row) : siblingIndex(el);
      /* One-by-one stagger: 140ms between sibling elements, capped to avoid a long wait. */
      el.setAttribute('data-aos-delay', String(Math.min(Math.max(groupIndex, 0) * 140, 980)));
    });
    if (window.AOS && typeof window.AOS.refreshHard === 'function') window.AOS.refreshHard();
  }
  function init() {
    applySequence(document);
    if ('MutationObserver' in window && document.body) {
      var timer = null;
      var observer = new MutationObserver(function (mutations) {
        var added = [];
        mutations.forEach(function (m) { m.addedNodes.forEach(function (n) { if (n.nodeType === 1) added.push(n); }); });
        if (added.length) {
          window.clearTimeout(timer);
          timer = window.setTimeout(function () {
            added.forEach(applySequence);
            if (window.AOS && typeof window.AOS.refreshHard === 'function') window.AOS.refreshHard();
          }, 160);
        }
      });
      observer.observe(document.body, {childList:true, subtree:true});
    }
    if (window.AOS && typeof window.AOS.refreshHard === 'function') window.AOS.refreshHard();
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init, {once:true});
  else init();
})();
</script>
<style id="panatomics-table-aos-styles">
/* Table-specific reveal effects; table layout and column sizing remain unchanged. */
html:not(.panatomics-reduced-motion) table[data-aos],
html:not(.panatomics-reduced-motion) table thead tr[data-aos],
html:not(.panatomics-reduced-motion) table tbody tr[data-aos],
html:not(.panatomics-reduced-motion) table tfoot tr[data-aos] {
  will-change: opacity, transform;
}
html:not(.panatomics-reduced-motion) table[data-aos] { transition-property: opacity, transform; }
@media (prefers-reduced-motion: reduce) {
  table[data-aos], table tr[data-aos] { opacity: 1 !important; transform: none !important; transition: none !important; }
}
</style>
<script id="panatomics-table-aos-script">
(function () {
  'use strict';
  var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var rowEffects = ['fade-up', 'fade-left', 'fade-right', 'zoom-in'];

  function decorateTable(table) {
    if (!table || table.tagName !== 'TABLE' || table.dataset.panatomicsTableAos === 'done') return;
    table.dataset.panatomicsTableAos = 'done';

    if (!table.hasAttribute('data-aos')) {
      table.setAttribute('data-aos', 'fade-up');
      table.setAttribute('data-aos-duration', '700');
      table.setAttribute('data-aos-once', 'true');
    }

    var headerRows = table.querySelectorAll('thead tr');
    headerRows.forEach(function (row) {
      if (!row.hasAttribute('data-aos')) {
        row.setAttribute('data-aos', 'fade-down');
        row.setAttribute('data-aos-duration', '600');
        row.setAttribute('data-aos-once', 'true');
      }
    });

    var bodyRows = table.querySelectorAll('tbody tr');
    bodyRows.forEach(function (row, index) {
      if (!row.hasAttribute('data-aos')) {
        row.setAttribute('data-aos', rowEffects[index % rowEffects.length]);
        row.setAttribute('data-aos-duration', '600');
        row.setAttribute('data-aos-once', 'true');
      }
      if (!row.hasAttribute('data-aos-delay')) {
        row.setAttribute('data-aos-delay', String((index % 4) * 70));
      }
    });

    if (window.AOS && typeof window.AOS.refreshHard === 'function' && !reduced) {
      window.AOS.refreshHard();
    }
  }

  function scanTables(root) {
    if (!root) return;
    if (root.nodeType === 1 && root.matches && root.matches('table')) decorateTable(root);
    if (root.querySelectorAll) root.querySelectorAll('table').forEach(decorateTable);
  }

  function init() {
    scanTables(document);
    /* Handle tables rendered later by AJAX, Livewire, DataTables, or other scripts. */
    if ('MutationObserver' in window && document.body) {
      var observer = new MutationObserver(function (mutations) {
        mutations.forEach(function (mutation) {
          mutation.addedNodes.forEach(function (node) {
            if (node.nodeType === 1) scanTables(node);
          });
        });
      });
      observer.observe(document.body, { childList: true, subtree: true });
    }
    if (window.AOS && typeof window.AOS.refreshHard === 'function' && !reduced) {
      window.AOS.refreshHard();
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init, { once: true });
  } else {
    init();
  }
})();
</script>


<style id="panatomics-final-hero-header-gap-fix">
html body main > section.hero {
    margin-top: -26px !important;
    padding-top: 176px !important;
    background-color: #0b1314 !important;
}
@media (max-width: 900px) {
    html body main > section.hero {
        margin-top: -30px !important;
        padding-top: 160px !important;
        background-color: #0b1314 !important;
    }
}
@media (max-width: 620px) {
    html body main > section.hero {
        margin-top: -34px !important;
        padding-top: 136px !important;
        background-color: #0b1314 !important;
    }
}
@media (max-width: 380px) {
    html body main > section.hero {
        margin-top: -36px !important;
        padding-top: 132px !important;
    }
}
</style>

<style id="panatomics-header-hero-gap-final-fix">
html, body {
    margin: 0 !important;
    padding-top: 0 !important;
}
#panatomics-header {
    position: fixed !important;
    top: 0 !important;
    margin-top: 0 !important;
    padding-top: 0 !important;
    transform: none !important;
}
#panatomics-header .pan-hdr-announce {
    display: none !important;
    height: 0 !important;
    min-height: 0 !important;
    margin: 0 !important;
    padding: 0 !important;
    border: 0 !important;
}
#panatomics-header .pan-hdr-dock {
    margin-top: 0 !important;
    top: 0 !important;
}
html body main section.hero,
html body section.hero {
    margin-top: -26px !important;
    background-color: #0b1314 !important;
}
@media (max-width: 900px) {
    html body main section.hero,
    html body section.hero {
        margin-top: -26px !important;
        padding-top: 160px !important;
    }
}
@media (max-width: 620px) {
    html body main section.hero,
    html body section.hero {
        margin-top: -26px !important;
        padding-top: 136px !important;
    }
}
@media (max-width: 380px) {
    html body main section.hero,
    html body section.hero {
        padding-top: 132px !important;
    }
}
</style>


<style id="panatomics-hero-animation-conflict-fix">
.hero{position:relative;isolation:isolate;overflow:hidden}
.hero-three-canvas{position:absolute!important;inset:0!important;display:block;width:100%!important;height:100%!important;z-index:0!important;pointer-events:none!important}
.hero:before,.hero:after{pointer-events:none!important}
.hero .container,.hero .hero-grid{position:relative;z-index:2}
.hero .hero-copy{position:relative;z-index:3;transform-style:preserve-3d}
.hero-particle-field{position:relative;z-index:1;isolation:isolate}
#panatomics-particles{position:relative;z-index:0;display:block;width:100%;height:100%}
.hero-particle-caption{z-index:1;pointer-events:none}
.hero-title[data-aos],.hero-description[data-aos],.hero-actions [data-aos],.hero-proof [data-aos]{will-change:opacity,transform}
.hero-title .text-gradient{display:inline-block;background-size:220% 100%;background-repeat:repeat-x;animation:hero-gradient-shift 9s ease-in-out infinite}
.typewriter-cursor{animation:pan-cursor-blink 1s steps(2,start) infinite}
@keyframes hero-gradient-shift{0%,100%{background-position:0% 50%}50%{background-position:100% 50%}}
@keyframes pan-cursor-blink{to{visibility:hidden}}
@media(max-width:760px){
.hero-three-canvas{opacity:.48!important}
.hero .hero-copy{transform-style:flat}
.hero-particle-field{z-index:1}
}
@media(prefers-reduced-motion:reduce){
.hero-title .text-gradient,.typewriter-cursor{animation:none!important}
.hero-title[data-aos],.hero-description[data-aos],.hero-actions [data-aos],.hero-proof [data-aos]{opacity:1!important;transform:none!important;will-change:auto!important}
}
</style>


<style id="panatomics-dark-card-background-fix">
:root{
    --pan-dark-bg:#0b1314;
    --pan-dark-surface:#111e1f;
    --pan-dark-surface-raised:#1c2d2c;
    --pan-dark-border:#344542;
    --pan-dark-text:#f5f7f2;
    --pan-dark-muted:#b1bdb5;
    --pan-dark-blue:#d9f99d;
    --pan-dark-orange:#b4d58a;
    --pan-dark-green:#34d399;
}
#industries.industries-section,
#testimonials.panatomics-testimonials{
    background:var(--pan-dark-bg)!important;
    color:var(--pan-dark-text)!important;
}
#industries .industries-heading h2,
#testimonials .pt-title,
#testimonials .pt-author-info h3{
    color:var(--pan-dark-text)!important;
}
#industries .industries-heading p,
#testimonials .pt-intro,
#testimonials .pt-review{
    color:var(--pan-dark-muted)!important;
}
#industries .industry-card{
    background:linear-gradient(145deg,#1c2d2c 0%,#111e1f 58%,#13243b 100%)!important;
    border:1px solid var(--pan-dark-border)!important;
    box-shadow:0 12px 30px rgba(0,0,0,.22)!important;
}
#industries .industry-card:hover{
    border-color:rgba(217,249,157,.65)!important;
    box-shadow:0 18px 38px rgba(217,249,157,.18)!important;
}
#industries .industry-art{
    background:linear-gradient(145deg,#1e3552,#1c2d2c)!important;
    border-color:#395475!important;
}
#industries .industry-name{color:#f5f7f2!important}
#industries .industries-footer{
    background:var(--pan-dark-surface)!important;
    border-color:var(--pan-dark-border)!important;
}
#industries .industries-footer h3{color:var(--pan-dark-text)!important}
#industries .industries-footer p{color:var(--pan-dark-muted)!important}
#testimonials .pt-card{
    background:linear-gradient(145deg,#1c2d2c 0%,#111e1f 58%,#152324 100%)!important;
    border-color:var(--pan-dark-border)!important;
    box-shadow:0 12px 32px rgba(0,0,0,.23)!important;
}
#testimonials .pt-card:hover{
    border-color:rgba(217,249,157,.65)!important;
    box-shadow:0 20px 42px rgba(217,249,157,.16)!important;
}
#testimonials .pt-service{
    background:rgba(217,249,157,.12)!important;
    color:#c2d8a7!important;
    border-color:rgba(217,249,157,.3)!important;
}
#testimonials .pt-avatar{
    background:rgba(217,249,157,.13)!important;
    color:#c2d8a7!important;
    border-color:rgba(217,249,157,.3)!important;
}
#testimonials .pt-author{border-color:var(--pan-dark-border)!important}
#testimonials .pt-location{color:#a1afa6!important}
#testimonials .pt-quote{color:#d9f99d!important}
#testimonials .pt-number{color:#87988c!important}
#services .service-compare-table-wrap{
    background:var(--pan-dark-surface)!important;
    border-color:var(--pan-dark-border)!important;
    box-shadow:0 14px 38px rgba(0,0,0,.25)!important;
}
#services .service-compare-table{
    background:var(--pan-dark-surface)!important;
    color:var(--pan-dark-text)!important;
    border-color:var(--pan-dark-border)!important;
}
#services .service-compare-table th,
#services .service-compare-table td{
    background:var(--pan-dark-surface)!important;
    color:var(--pan-dark-text)!important;
    border-color:var(--pan-dark-border)!important;
}
#services .service-compare-table thead th,
#services .service-compare-table thead th:first-child{
    background:linear-gradient(135deg,#1d3760,#1c2d2c)!important;
    color:#f8fbff!important;
    border-color:#344d70!important;
}
#services .service-compare-table tbody tr:nth-child(even) td,
#services .service-compare-table tbody tr:nth-child(even) .compare-row-label{
    background:#152137!important;
}
#services .service-compare-table tbody tr:nth-child(odd) td,
#services .service-compare-table tbody tr:nth-child(odd) .compare-row-label{
    background:#101a2c!important;
}
#services .service-compare-table tbody tr:hover td,
#services .service-compare-table tbody tr:hover .compare-row-label{
    background:#1b2d48!important;
}
#services .service-compare-table .compare-row-label{
    background:#1c2d2c!important;
    color:#dbeafe!important;
}
#services .service-compare-table .compare-service-name,
#services .service-compare-table .compare-plan-price{color:#f8fbff!important}
#services .service-compare-table a.compare-choose{
    background:linear-gradient(135deg,#8cae61,#1d4ed8)!important;
    border-color:#9ec574!important;
    color:#fff!important;
}
#services .service-compare-table a.compare-choose:hover{
    background:linear-gradient(135deg,#b4d58a,#95b96a)!important;
    border-color:#b4d58a!important;
}
#services .service-compare-table svg{color:var(--pan-dark-green)}
@media(prefers-reduced-motion:reduce){
    #industries .industry-card,#testimonials .pt-card{transition:none!important}
}
</style>

<style id="panatomics-dark-theme-final-overrides">
#implementation.implementation-section{background:#0b1314!important;color:#f5f7f2!important;--impl-ink:#f5f7f2;--impl-muted:#aab9b0;--impl-accent:#d9f99d;border-top:1px solid #1d2b42;border-bottom:1px solid #1d2b42}
#implementation .implementation-heading h2{color:#f5f7f2!important}
#implementation .implementation-heading h2 span{background:linear-gradient(100deg,#d9f99d 0%,#f5f7f2 38%,#b4d58a 72%,#4ade80 100%);-webkit-background-clip:text;background-clip:text;color:transparent!important}
#implementation .implementation-heading>p{color:#aab9b0!important}
#implementation .implementation-label,#implementation .step-kicker{color:#d9f99d!important}
#implementation .implementation-path-base{stroke:#263852!important;opacity:1}
#implementation .implementation-content h3{color:#f5f7f2!important}
#implementation .implementation-content p{color:#aab9b0!important}
#implementation .step-detail{color:#c2d8a7!important}
#implementation .implementation-shape{background:linear-gradient(145deg,#172b48,#111e1f)!important;border-color:#435b50!important;color:#d9f99d!important;box-shadow:0 16px 38px rgba(0,0,0,.28),0 0 0 1px rgba(217,249,157,.08)!important}
#implementation .shape-number{color:#b4d58a!important}
#implementation .shape-icon{color:#d9f99d!important}
#implementation .implementation-mobile-line{background:#263852!important}
#implementation .implementation-mobile-line-progress{background:linear-gradient(180deg,#d9f99d,#b4d58a,#4ade80)!important}
#services .service-compare-table-wrap{background:#101b1c!important;border-color:#344542!important;box-shadow:0 16px 42px rgba(0,0,0,.3)!important}
#services .service-compare-table{background:#101b1c!important;color:#f5f7f2!important;border-color:#344542!important}
#services .service-compare-table th,#services .service-compare-table td{color:#e0e9df!important;border-color:#344542!important}
#services .service-compare-table thead th,#services .service-compare-table thead th:first-child{background:linear-gradient(135deg,#2b4035,#1c2d2c)!important;color:#fff!important;border-color:#3c587b!important}
#services .service-compare-table tbody tr:nth-child(odd) td{background:#111e1f!important}
#services .service-compare-table tbody tr:nth-child(even) td{background:#182828!important}
#services .service-compare-table tbody tr:hover td{background:#1a2e4a!important}
#services .service-compare-table .compare-row-label,#services .service-compare-table tbody tr:nth-child(even) .compare-row-label{background:#1a2a43!important;color:#e2f9bd!important}
#services .service-compare-table .compare-service-category{color:#b4d58a!important}
#services .service-compare-table .compare-service-name{color:#f5f7f2!important}
#services .service-compare-table .compare-service-description{color:#aab9b0!important}
#services .service-compare-table .compare-starting-price,#services .service-compare-table .compare-plan-price{color:#d9f99d!important}
#services .service-compare-table .compare-old-price,#services .service-compare-table .compare-plan-meta{color:#aab9b0!important}
#services .service-compare-table .compare-features{color:#e0e9df!important}
#services .service-compare-table .compare-features li svg{color:#4ade80!important}
#services .service-compare-table .compare-popular{background:rgba(217,249,157,.15)!important;color:#c2d8a7!important;border-color:rgba(217,249,157,.38)!important}
#services .service-compare-table .compare-unavailable{color:#94a3b8!important}
#services .service-compare-table .compare-cta-row th,#services .service-compare-table .compare-cta-row td{background:#1c2d2c!important;border-top-color:#9ec574!important}
#services .service-compare-table .compare-cta-row .compare-row-label{background:#1e3554!important;color:#e2f9bd!important}
#services .service-compare-table a.compare-choose{background:linear-gradient(135deg,#8cae61,#1d4ed8)!important;color:#fff!important;border-color:#9ec574!important}
#services .service-compare-table a.compare-choose:hover{background:linear-gradient(135deg,#b4d58a,#95b96a)!important;border-color:#b4d58a!important}
#services .service-cost-note{background:#101b1c!important;color:#e0e9df!important;border-color:#344542!important}
#services .service-cost-note-heading{background:linear-gradient(120deg,#1c2d2c,#142035)!important;border-bottom-color:#344542!important}
#services .service-cost-note-heading h3{color:#f5f7f2!important}
#services .service-cost-note-heading p{color:#b1bdb5!important}
#services .service-cost-icon{background:rgba(217,249,157,.13)!important;color:#b4d58a!important;border-color:rgba(217,249,157,.32)!important}
#services .service-cost-table{background:#101b1c!important;color:#e0e9df!important}
#services .service-cost-table thead th{background:#203332!important;color:#d9f99d!important;border-color:#344542!important}
#services .service-cost-table td{background:#101b1c!important;color:#b1bdb5!important;border-color:#26364d!important}
#services .service-cost-table tbody tr:nth-child(even) td{background:#152324!important}
#services .service-cost-table tbody tr:hover td{background:#203332!important}
#services .service-cost-table td:first-child{color:#c2d8a7!important}
#services .service-cost-disclaimer{background:#111e1f!important;color:#9fb0c8!important;border-top-color:#344542!important}
#services .service-compare-table a.compare-choose svg{color:#fff!important}
@media(max-width:620px){#implementation .implementation-section{padding-inline:14px}#services .service-cost-note-heading{background:#1c2d2c!important}#services .service-cost-table tbody td:first-child{color:#c2d8a7!important}#services .service-cost-table tbody td:last-child{color:#b1bdb5!important}}
</style>

<style id="panatomics-final-visibility-fix">
:root{--pan-dark-bg:#0b1314;--pan-dark-surface:#111e1f;--pan-dark-surface-raised:#182828;--pan-dark-border:#344542;--pan-dark-text:#f5f7f2;--pan-dark-muted:#b1bdb5;--pan-dark-blue:#d9f99d;--pan-dark-orange:#c2d8a7;--pan-dark-green:#4ade80}
#implementation.implementation-section,#implementation.implementation-section *{text-shadow:none}
#implementation.implementation-section{background:#0b1314!important;color:#f5f7f2!important}
#implementation .implementation-heading h2,#implementation .implementation-content h3{color:#f5f7f2!important}
#implementation .implementation-heading>p,#implementation .implementation-content p{color:#bdc9bf!important}
#implementation .implementation-label,#implementation .step-kicker{color:#d9f99d!important}
#implementation .step-detail{color:#c2d8a7!important}
#implementation .implementation-shape{background:linear-gradient(145deg,#172b48,#111e1f)!important;border-color:#435b50!important;color:#d9f99d!important}
#implementation .shape-number{color:#c2d8a7!important}
#implementation .shape-icon{color:#d9f99d!important}
#services .service-compare-table-wrap{background:#0e191a!important;border:1px solid #344542!important}
#services .service-compare-table,#services .service-compare-table tbody{background:#0e191a!important;color:#f5f7f2!important}
#services .service-compare-table th,#services .service-compare-table td{color:#e0e9df!important;border-color:#344542!important}
#services .service-compare-table thead th,#services .service-compare-table thead th:first-child{background:linear-gradient(135deg,#2b4035,#1c2d2c)!important;color:#fff!important}
#services .service-compare-table .table-heading-eyebrow{color:#d9f99d!important}
#services .service-compare-table .compare-service-category{color:#c2d8a7!important;background:rgba(217,249,157,.12)!important;border-color:rgba(217,249,157,.3)!important}
#services .service-compare-table .compare-service-name{color:#fff!important}
#services .service-compare-table .compare-service-description{color:#bdc9bf!important}
#services .service-compare-table tbody tr:nth-child(odd) td{background:#111e1f!important}
#services .service-compare-table tbody tr:nth-child(even) td{background:#182828!important}
#services .service-compare-table tbody tr:hover td{background:#263a35!important}
#services .service-compare-table .compare-row-label,#services .service-compare-table tbody tr:nth-child(even) .compare-row-label{background:#203332!important;color:#e2f9bd!important}
#services .service-compare-table .compare-starting-price,#services .service-compare-table .compare-plan-price{color:#d9f99d!important;font-weight:800!important}
#services .service-compare-table .compare-price-caption{color:#c2d8a7!important}
#services .service-compare-table .compare-plan-name{color:#f5f7f2!important}
#services .service-compare-table .compare-plan-meta{color:#bdc9bf!important}
#services .service-compare-table .compare-plan-meta span{color:#c2d8a7!important}
#services .service-compare-table .compare-plan-meta strong{color:#f5f7f2!important}
#services .service-compare-table .compare-old-price{color:#aab9b0!important}
#services .service-compare-table .compare-features{color:#e0e9df!important}
#services .service-compare-table .compare-features li{color:#e0e9df!important}
#services .service-compare-table .compare-features li svg{color:#4ade80!important;stroke:#4ade80!important}
#services .service-compare-table .compare-popular{background:rgba(217,249,157,.15)!important;color:#c2d8a7!important;border-color:rgba(217,249,157,.4)!important}
#services .service-compare-table .compare-unavailable{color:#aab9b0!important}
#services .service-compare-table .compare-cta-row th,#services .service-compare-table .compare-cta-row td{background:#1c2d2c!important;border-top-color:#9ec574!important}
#services .service-compare-table .compare-cta-row .compare-row-label{background:#1e3554!important;color:#e2f9bd!important}
#services .service-compare-table a.compare-choose{background:linear-gradient(135deg,#8cae61,#1d4ed8)!important;color:#fff!important;border-color:#d9f99d!important}
#services .service-compare-table a.compare-choose:hover{background:linear-gradient(135deg,#b4d58a,#95b96a)!important;border-color:#b4d58a!important}
#services .service-compare-table a.compare-choose span{color:#fff!important}
#services .service-compare-table a.compare-choose svg{color:#fff!important;stroke:#fff!important}
#services .service-cost-note{background:#101b1c!important;color:#e0e9df!important;border-color:#344542!important}
#services .service-cost-note-heading{background:linear-gradient(120deg,#1c2d2c,#142035)!important;border-bottom:1px solid #344542!important}
#services .service-cost-note-heading h3{color:#fff!important}
#services .service-cost-note-heading p{color:#bdc9bf!important}
#services .service-cost-icon{background:rgba(217,249,157,.13)!important;color:#c2d8a7!important;border-color:rgba(217,249,157,.32)!important}
#services .service-cost-table-wrap{background:#101b1c!important;border-color:#344542!important}
#services .service-cost-table{background:#101b1c!important;color:#e0e9df!important;border-color:#344542!important}
#services .service-cost-table thead th{background:#203332!important;color:#d9f99d!important;border-color:#344542!important}
#services .service-cost-table th,#services .service-cost-table td{border-color:#344542!important}
#services .service-cost-table td{background:#101b1c!important;color:#bdc9bf!important}
#services .service-cost-table tbody tr:nth-child(even) td{background:#152324!important}
#services .service-cost-table tbody tr:hover td{background:#203332!important}
#services .service-cost-table td:first-child{color:#c2d8a7!important;font-weight:800!important}
#services .service-cost-table td:last-child{color:#bdc9bf!important}
#services .service-cost-disclaimer{background:#111e1f!important;color:#aab9b0!important;border-color:#344542!important}
#services .service-plan-table-wrap{background:#101b1c!important;border-color:#344542!important}
#services .service-plan-table{background:#101b1c!important;color:#e0e9df!important}
#services .service-plan-table th{background:#203332!important;color:#d9f99d!important;border-color:#344542!important}
#services .service-plan-table td{background:#111e1f!important;color:#e0e9df!important;border-color:#344542!important}
#services .service-plan-table tbody tr:hover{background:#203332!important}
#services .service-plan-table-name{color:#fff!important}
#services .service-plan-table-description{color:#b1bdb5!important}
#services .service-plan-table-price strong{color:#d9f99d!important}
#services .service-plan-table-price del{color:#aab9b0!important}
#services .service-plan-table-features{color:#e0e9df!important}
#services .service-plan-table-more{color:#c2d8a7!important}
@media(max-width:620px){#services .service-cost-table-wrap{overflow-x:auto!important}#services .service-cost-table{min-width:520px!important}#services .service-cost-table td:first-child{color:#c2d8a7!important}#services .service-cost-table td:last-child{color:#bdc9bf!important}#services .service-compare-table{min-width:700px!important}}
</style>

<style id="panatomics-global-dark-color-system-v4">
:root{--bg:#0b1314;--surface:#111e1f;--surface-soft:#182828;--text:#f5f7f2;--muted:#b1bdb5;--line:#344542;--primary:#d9f99d;--primary-deep:#8cae61;--primary-soft:#263a28;--pan-blue:#d9f99d;--pan-white:#f5f7f2;--pan-orange:#c2d8a7;--pan-green:#4ade80}
html,html[data-theme="dark"]{color-scheme:dark;background:#0b1314}
body{background:#0b1314!important;color:#f5f7f2!important}
main,section:not(.workflow):not(.cta-card),.section,.section-sm{color:#f5f7f2}
section:not(.workflow):not(.cta-section),.section:not(.workflow),.section-sm{scroll-margin-top:100px}
section h1,section h2,section h3,section h4,section h5,section h6,.section-title,.hero-title,.feature-title,.solution-title,.plan-name,.modal-title,.footer-column-title{color:#f5f7f2!important}
section p,.section-copy,.hero-description,.feature-copy,.solution-copy,.quote-text,.plan-copy,.faq-answer,.modal-copy,.footer-brand-copy,.footer-links a,.footer-bottom,.showcase-copy p{color:#b1bdb5!important}
section .section-label,.section-label,.showcase-eyebrow,.feature-link,.footer-links a:hover,.footer-bottom-links a:hover{color:#d9f99d!important}
section h1 span,section h2 span,.hero-title .text-gradient,.section-title .text-gradient,.showcase-copy h3 span,.feature-title span{background:linear-gradient(100deg,#d9f99d 0%,#f5f7f2 38%,#b4d58a 70%,#4ade80 100%);-webkit-background-clip:text;background-clip:text;color:transparent!important}
section a:not(.button):not(.compare-choose):not(.social-link){color:#d9f99d}
section a:not(.button):not(.compare-choose):not(.social-link):hover{color:#c2d8a7}
.feature-card,.quote-card,.price-card,.solution-card,.faq-contact,.modal,.toast,.dashboard-window,.window-panel,.window-stat,.window-table,.showcase-card,.pricing-contact-visual,.faq-item,.pricing-toggle,.pricing-toggle button,.trusted,.site-footer{background-color:#111e1f!important;color:#f5f7f2!important;border-color:#344542}
.feature-card:hover,.quote-card:hover,.price-card:hover,.solution-card:hover,.showcase-card:hover{border-color:#799764!important;box-shadow:0 20px 55px rgba(0,0,0,.3),0 0 0 1px rgba(217,249,157,.08)}
.feature-icon,.activity-dot,.window-project-icon,.pricing-image-note-icon,.faq-plus{background:#263a28!important;color:#d9f99d!important}
.feature-icon.mint,.float-icon,.hero-note-icon{background:rgba(74,222,128,.14)!important;color:#4ade80!important}
.feature-icon.blue{background:rgba(217,249,157,.14)!important;color:#d9f99d!important}
.feature-icon.peach,.feature-icon.gold,.feature-icon.pink{background:rgba(217,249,157,.14)!important;color:#c2d8a7!important}
.badge,.announcement-pill,.solution-tag,.popular-badge{background:rgba(217,249,157,.14)!important;color:#c2d8a7!important;border-color:rgba(217,249,157,.35)!important}
.button:not(.button-primary):not(.button-dark),.theme-toggle,.menu-toggle,.social-link,.modal-close{background:#182828!important;color:#f5f7f2!important;border-color:#435b50!important}
.button-primary,.button-primary span{background:linear-gradient(120deg,#8cae61,#9ec574)!important;color:#fff!important;border-color:#d9f99d!important}
.button-primary:hover{background:linear-gradient(120deg,#95b96a,#b4d58a)!important;border-color:#b4d58a!important}
.button-dark{background:#263a28!important;color:#f5f7f2!important;border-color:#435b50!important}
.workflow{background:#0e191a!important;color:#f5f7f2!important}
.workflow .section-title,.workflow .step-title,.workflow .workflow-visual-title{color:#f5f7f2!important}
.workflow .section-copy,.workflow .step-copy,.workflow .workflow-bottom{color:#b1bdb5!important}
.workflow .section-label{color:#d9f99d!important}
.workflow .step-number{background:#203332!important;color:#d9f99d!important;border-color:#435b50!important}
.workflow .workflow-step.active .step-number{background:#8cae61!important;color:#fff!important;border-color:#d9f99d!important}
.workflow .workflow-metric,.workflow .workflow-chart,.workflow .workflow-visual{background:#111e1f!important;border-color:#344542!important}
.workflow .workflow-metric-label{color:#b1bdb5!important}
.workflow .workflow-metric-change,.workflow .live-label{color:#4ade80!important}
.workflow .outcome-value{color:#d9f99d!important}
.workflow .outcome:nth-child(2) .outcome-value,.workflow .outcome:nth-child(4) .outcome-value{color:#c2d8a7!important}
.workflow .outcome-label{color:#b1bdb5!important}
.solution-card.primary-solution{background:linear-gradient(145deg,#1c2d2c,#111e1f)!important;color:#f5f7f2!important;border-color:#435b50!important}
.solution-card.primary-solution .solution-title{color:#f5f7f2!important}
.solution-card.primary-solution .solution-copy{color:#b1bdb5!important}
.solution-list svg,.plan-features svg,.solution-list .icon-check{color:#4ade80!important}
.plan-price,.plan-amount,.plan-currency{color:#d9f99d!important}
.pricing-toggle button{color:#b1bdb5!important}
.pricing-toggle button.active{background:#2b4035!important;color:#d9f99d!important}
.pricing-toggle span,.window-stat-foot,.float-positive,.hero-footnote svg{color:#4ade80!important}
.quote-stars,.proof-stars{color:#c2d8a7!important}
.quote-role,.proof-copy,.trusted-copy{color:#b1bdb5!important}
.quote-avatar.blue{background:linear-gradient(145deg,#8cae61,#1e40af)!important}
.quote-avatar.green{background:linear-gradient(145deg,#4ade80,#15803d)!important}
.cta-card{background:linear-gradient(120deg,#1d4ed8 0%,#3730a3 58%,#7c2d12 100%)!important;color:#fff!important}
.cta-card .cta-title{color:#fff!important}
.cta-card .cta-description,.cta-card .cta-footnote{color:#e0e7ff!important}
.site-footer .brand-word,.site-footer .footer-column-title{color:#f5f7f2!important}
.site-footer .brand-caption,.site-footer .footer-brand-copy,.site-footer .footer-bottom{color:#b1bdb5!important}
.form-control{background:#0e191a!important;color:#f5f7f2!important;border-color:#435b50!important}
.form-control::placeholder{color:#93a4bc!important}
.form-label{color:#d9f99d!important}
.form-control:focus{border-color:#d9f99d!important;box-shadow:0 0 0 3px rgba(217,249,157,.16)!important}
.toast-title{color:#f5f7f2!important}
.toast-copy{color:#b1bdb5!important}
@media(max-width:900px){.mobile-menu{background:#111e1f!important;border-color:#344542!important}.mobile-menu a{color:#f5f7f2!important;border-color:#344542!important}.mobile-menu a:hover{color:#d9f99d!important}}
@media(prefers-reduced-motion:reduce){section h1 span,section h2 span{animation:none!important}}
</style>


<style id="panatomics-universal-text-contrast-v5">
:root{color-scheme:dark;--bg:#0b1314;--surface:#111e1f;--surface-soft:#182828;--text:#f5f7f2;--muted:#b1bdb5;--line:#344542;--primary:#d9f99d;--primary-deep:#8cae61;--primary-soft:#263a28;--pan-blue:#d9f99d;--pan-white:#f5f7f2;--pan-orange:#c2d8a7;--pan-green:#4ade80}
html,html[data-theme="dark"],body{background:#0b1314!important;color:#f5f7f2!important;color-scheme:dark}
body,main,main *,section,section *{text-shadow:none}
main,section,article,.section,.section-sm,.container{color:#f5f7f2}
main h1,main h2,main h3,main h4,main h5,main h6,section h1,section h2,section h3,section h4,section h5,section h6,article h1,article h2,article h3,article h4,article h5,article h6,.section-title,.hero-title,.feature-title,.solution-title,.plan-name,.modal-title,.footer-column-title,.showcase-copy h3,.pricing-contact-copy h2,.faq-question,.workflow-visual-title{color:#f5f7f2!important}
main p,section p,article p,.section-copy,.hero-description,.feature-copy,.solution-copy,.quote-text,.plan-copy,.faq-answer,.modal-copy,.footer-brand-copy,.footer-links a,.footer-bottom,.showcase-copy p,.hero-footnote,.proof-copy,.trusted-copy,.outcome-label,.step-copy,.workflow-bottom,.pricing-note,.plan-period,.plan-includes,.quote-role,.photo-caption small,.photo-tag,.pricing-image-note small,.service-description,.service-card p,.service-plan-table-description{color:#b1bdb5!important}
.section-label,.showcase-eyebrow,.feature-link,.form-label,.principle-chip,.solution-tag,.plan-price,.plan-amount,.plan-currency,.service-category,.service-compare-table thead th,.service-cost-table thead th,.service-plan-table th{color:#d9f99d!important}
main a:not(.button):not(.compare-choose):not(.social-link),section a:not(.button):not(.compare-choose):not(.social-link),article a:not(.button){color:#d9f99d}
main a:not(.button):not(.compare-choose):not(.social-link):hover,section a:not(.button):not(.compare-choose):not(.social-link):hover,article a:not(.button):hover{color:#c2d8a7}
.text-gradient,section h1 .text-gradient,section h2 .text-gradient,.hero-title span,.section-title span,.showcase-copy h3 span{background:linear-gradient(100deg,#d9f99d 0%,#f5f7f2 35%,#b4d58a 68%,#4ade80 100%)!important;-webkit-background-clip:text!important;background-clip:text!important;color:transparent!important}
section h1 span:not(.text-gradient),section h2 span:not(.text-gradient){color:#d9f99d}
section h1 span:nth-child(2n),section h2 span:nth-child(2n){color:#c2d8a7}
section h1 span:nth-child(3n),section h2 span:nth-child(3n){color:#4ade80}
.feature-card,.quote-card,.price-card,.solution-card,.faq-contact,.modal,.toast,.dashboard-window,.window-panel,.window-stat,.window-table,.showcase-card,.pricing-contact-visual,.faq-item,.pricing-toggle,.trusted,.site-footer,.service-card,.service-plan-card,.service-compare-card,.service-cost-note,.service-cost-table-wrap,.service-plan-table-wrap{background-color:#111e1f!important;color:#f5f7f2!important;border-color:#344542!important}
.feature-card *, .quote-card *, .price-card *, .solution-card *, .faq-contact *, .showcase-card *, .service-card *, .service-plan-card *{border-color:#344542}
.feature-card:hover,.quote-card:hover,.price-card:hover,.solution-card:hover,.showcase-card:hover{border-color:#799764!important;box-shadow:0 20px 55px rgba(0,0,0,.3),0 0 0 1px rgba(217,249,157,.08)}
.feature-icon,.activity-dot,.window-project-icon,.pricing-image-note-icon,.faq-plus,.principle-check{background:#263a28!important;color:#d9f99d!important}
.feature-icon.mint,.float-icon,.hero-note-icon,.quote-avatar.green{background:rgba(74,222,128,.14)!important;color:#4ade80!important}
.feature-icon.blue{background:rgba(217,249,157,.14)!important;color:#d9f99d!important}
.feature-icon.peach,.feature-icon.gold,.feature-icon.pink,.photo-caption-mark{background:rgba(217,249,157,.14)!important;color:#c2d8a7!important}
.badge,.announcement-pill,.solution-tag,.popular-badge{background:rgba(217,249,157,.14)!important;color:#c2d8a7!important;border-color:rgba(217,249,157,.35)!important}
.button:not(.button-primary):not(.button-dark),.theme-toggle,.menu-toggle,.social-link,.modal-close{background:#182828!important;color:#f5f7f2!important;border-color:#435b50!important}
.button-primary,.button-primary span,.compare-choose{background:linear-gradient(120deg,#8cae61,#9ec574)!important;color:#fff!important;border-color:#d9f99d!important}
.button-primary:hover,.compare-choose:hover{background:linear-gradient(120deg,#95b96a,#b4d58a)!important;border-color:#b4d58a!important}
.button-dark{background:#263a28!important;color:#f5f7f2!important;border-color:#435b50!important}
.workflow{background:#0e191a!important;color:#f5f7f2!important}
.workflow .section-title,.workflow .step-title,.workflow .workflow-visual-title,.workflow h1,.workflow h2,.workflow h3{color:#f5f7f2!important}
.workflow .section-copy,.workflow .step-copy,.workflow .workflow-bottom,.workflow p{color:#b1bdb5!important}
.workflow .section-label{color:#d9f99d!important}
.workflow .step-number{background:#203332!important;color:#d9f99d!important;border-color:#435b50!important}
.workflow .workflow-step.active .step-number{background:#8cae61!important;color:#fff!important;border-color:#d9f99d!important}
.workflow .workflow-metric,.workflow .workflow-chart,.workflow .workflow-visual{background:#111e1f!important;border-color:#344542!important}
.workflow .workflow-metric-label{color:#b1bdb5!important}
.workflow .workflow-metric-change,.workflow .live-label,.solution-list svg,.plan-features svg,.solution-list .icon-check,.window-stat-foot,.float-positive{color:#4ade80!important}
.workflow .outcome-value{color:#d9f99d!important}.workflow .outcome:nth-child(2) .outcome-value,.workflow .outcome:nth-child(4) .outcome-value{color:#c2d8a7!important}.workflow .outcome-label{color:#b1bdb5!important}
.solution-card.primary-solution{background:linear-gradient(145deg,#1c2d2c,#111e1f)!important;color:#f5f7f2!important;border-color:#435b50!important}
.solution-card.primary-solution .solution-title{color:#f5f7f2!important}.solution-card.primary-solution .solution-copy{color:#b1bdb5!important}
.plan-price,.plan-amount,.plan-currency,.plan-price strong{color:#d9f99d!important}.plan-price del,.plan-period{color:#aab9b0!important}
.pricing-toggle button{color:#b1bdb5!important}.pricing-toggle button.active{background:#2b4035!important;color:#d9f99d!important}.pricing-toggle span{color:#4ade80!important}
.quote-stars,.proof-stars,.service-cost-icon{color:#c2d8a7!important}.quote-role,.proof-copy,.trusted-copy{color:#b1bdb5!important}
.cta-card{background:linear-gradient(120deg,#1d4ed8 0%,#3730a3 58%,#7c2d12 100%)!important;color:#fff!important}.cta-card *{color:#fff!important}.cta-card .cta-description,.cta-card .cta-footnote{color:#e0e7ff!important}
.site-footer .brand-word,.site-footer .footer-column-title{color:#f5f7f2!important}.site-footer .brand-caption,.site-footer .footer-brand-copy,.site-footer .footer-bottom{color:#b1bdb5!important}
.form-control{background:#0e191a!important;color:#f5f7f2!important;border-color:#435b50!important}.form-control::placeholder{color:#93a4bc!important}.form-label{color:#d9f99d!important}.form-control:focus{border-color:#d9f99d!important;box-shadow:0 0 0 3px rgba(217,249,157,.16)!important}
.toast-title{color:#f5f7f2!important}.toast-copy{color:#b1bdb5!important}
#services table,#services table *{border-color:#344542!important}
#services table{background:#101b1c!important;color:#e0e9df!important}
#services table thead th,#services table th{background:#203332!important;color:#d9f99d!important}
#services table td{background:#111e1f!important;color:#e0e9df!important}
#services table tbody tr:nth-child(even) td{background:#152324!important}
#services table tbody tr:hover td{background:#203332!important}
#services table td strong,#services table th strong{color:#fff!important}
#services table td del,#services table del{color:#aab9b0!important}
#services table td:first-child{color:#c2d8a7!important}
#services table .text-success,#services table .text-green,#services table .included,#services table .check,.text-success,.text-green{color:#4ade80!important}
#services table .text-primary,#services table .text-blue,.text-primary,.text-blue{color:#d9f99d!important}
#services table .text-warning,#services table .text-orange,.text-warning,.text-orange{color:#c2d8a7!important}
#services .service-compare-table .compare-row-label{background:#182828!important;color:#c2d8a7!important}
#services .service-compare-table .compare-unavailable{color:#aab9b0!important}
#services .service-compare-table .compare-cta-row th,#services .service-compare-table .compare-cta-row td{background:#1c2d2c!important;color:#f5f7f2!important;border-top-color:#9ec574!important}
#services .service-cost-note{background:#101b1c!important;color:#e0e9df!important;border-color:#344542!important}
#services .service-cost-note-heading{background:#1c2d2c!important;border-bottom:1px solid #344542!important}
#services .service-cost-note-heading h3{color:#fff!important}#services .service-cost-note-heading p{color:#bdc9bf!important}
#services .service-cost-table thead th,#services .service-plan-table th{background:#203332!important;color:#d9f99d!important}
#services .service-cost-table td:first-child,#services .service-plan-table-more{color:#c2d8a7!important}
#services .service-plan-table td,#services .service-cost-table td{color:#e0e9df!important}
#services .service-plan-table-name{color:#fff!important}#services .service-plan-table-price strong{color:#d9f99d!important}
.photo-caption,.photo-tag,.pricing-image-note{background:rgba(16,27,46,.94)!important;color:#f5f7f2!important;border-color:rgba(217,249,157,.25)!important}
.photo-caption strong,.photo-tag strong,.pricing-image-note strong{color:#fff!important}.photo-caption small,.photo-tag small,.pricing-image-note small{color:#b1bdb5!important}
@media(max-width:900px){.mobile-menu{background:#111e1f!important;border-color:#344542!important}.mobile-menu a{color:#f5f7f2!important;border-color:#344542!important}.mobile-menu a:hover{color:#d9f99d!important}}
@media(max-width:620px){#services .service-cost-table-wrap{overflow-x:auto!important}#services .service-cost-table{min-width:520px!important}#services .service-compare-table{min-width:700px!important}}
@media(prefers-reduced-motion:reduce){section h1 span,section h2 span{animation:none!important}}
</style>
<style id="panatomics-responsive-restoration">
html,body{width:100%;max-width:100%;overflow-x:clip}
*,*::before,*::after{box-sizing:border-box}
img,video,svg,canvas{max-width:100%}
main,section,article,.container,.section,.section-sm,.hero-grid,.hero-copy,.hero-visual,.hero-photo-composition,.feature-card,.solution-card,.quote-card,.price-card,.showcase-card,.workflow-grid,.workflow-copy,.workflow-visual,.faq-layout,.faq-list,.cta-card,.cta-copy,.cta-actions,.footer-grid,.footer-column,.pricing-contact-layout,.pricing-contact-copy,.pricing-contact-visual,.industry-grid,.industry-cards,.service-grid,.service-cards,.service-compare-table-wrap,.service-cost-table-wrap{min-width:0;max-width:100%}
.service-compare-table-wrap,.service-cost-table-wrap,.service-plan-table-wrap{width:100%;max-width:100%;overflow-x:auto!important;overscroll-behavior-inline:contain;-webkit-overflow-scrolling:touch}
.service-compare-table,.service-cost-table,.service-plan-table{max-width:none}
@media(max-width:1100px){
.container{width:calc(100% - 48px)}
.hero-grid{gap:34px}
.desktop-nav{gap:15px}
.workflow-grid{gap:34px}
.faq-layout{gap:38px}
.footer-grid{gap:28px}
.showcase-grid{gap:15px}
}
@media(max-width:900px){
.container{width:min(calc(100% - 40px),760px)}
.desktop-nav{display:none!important}
.menu-toggle{display:grid!important}
.header-inner{gap:12px}
.brand{min-width:0}
.header-actions{margin-left:auto;min-width:0}
.hero{min-height:0;padding-top:125px;padding-bottom:70px}
.hero-grid,.workflow-grid,.pricing-contact-layout,.faq-layout{grid-template-columns:minmax(0,1fr)!important}
.hero-copy{max-width:100%;padding-bottom:0}
.hero-visual,.hero-photo-composition,.workflow-visual,.pricing-contact-visual{width:100%;max-width:100%;margin-inline:auto}
.hero-photo-composition{min-height:clamp(360px,62vw,530px)}
.features-head{display:block}
.feature-grid,.testimonial-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
.solutions-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
.pricing-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
.showcase-heading{grid-template-columns:minmax(0,1fr)}
.showcase-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
.showcase-card-large{grid-column:1/-1}
.footer-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
.footer-brand{grid-column:1/-1}
.cta-card{grid-template-columns:minmax(0,1fr)}
.cta-actions{width:100%;max-width:440px}
.trusted-inner{grid-template-columns:minmax(0,1fr)}
.trusted-logos{grid-template-columns:repeat(3,minmax(0,1fr))}
.principles-row{justify-content:flex-start}
.outcomes{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media(max-width:620px){
.container{width:calc(100% - 32px)}
.section{padding-block:64px}
.section-sm{padding-block:48px}
.site-header,.site-header.scrolled{height:66px}
.header-inner{gap:8px}
.brand{gap:8px}
.brand-symbol{width:36px;height:36px}
.brand-word{font-size:16px}
.brand-caption{font-size:7px;letter-spacing:1px}
.header-actions{gap:6px}
.header-actions .login-link{display:none!important}
.header-actions .button-primary{min-height:38px;padding-inline:10px;font-size:10px}
.theme-toggle,.menu-toggle{width:36px;height:36px;flex-shrink:0}
.mobile-menu{top:66px;max-height:calc(100dvh - 66px);overflow-y:auto}
.hero{padding:102px 0 48px}
.hero-grid{gap:24px}
.hero-title{font-size:clamp(38px,10.8vw,58px);letter-spacing:-2.5px;line-height:1.06;overflow-wrap:anywhere}
.hero-description{font-size:14px}
.hero-actions{gap:8px;flex-wrap:wrap}
.hero-actions .button{flex:1 1 140px;min-width:0;padding-inline:10px;font-size:10px}
.hero-photo-composition{min-height:350px}
.hero-photo-main{inset:14px 42px 24px 0;border-radius:20px}
.hero-photo-small-top{height:130px}
.hero-photo-small-bottom{height:130px}
.hero-note-card{left:0;max-width:calc(100% - 8px);bottom:38px;padding:10px}
.trusted-logos{grid-template-columns:repeat(3,minmax(0,1fr));gap:16px 8px}
.trusted-logo{font-size:10px;white-space:normal;text-align:center}
.feature-grid,.solutions-grid,.testimonial-grid,.pricing-grid,.showcase-grid,.footer-grid{grid-template-columns:minmax(0,1fr)!important}
.showcase-card-large,.footer-brand{grid-column:auto}
.feature-card{min-height:0;padding:22px}
.solution-card{min-height:300px;padding:22px}
.quote-card,.price-card{padding:22px}
.showcase-image,.showcase-card-large .showcase-image{height:220px}
.workflow-grid{gap:26px}
.workflow-visual{padding:13px}
.workflow-metric-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
.workflow-metric{min-width:0;padding:10px}
.workflow-metric-value{font-size:clamp(17px,5vw,22px);overflow-wrap:anywhere}
.workflow-bars{gap:5px}
.outcomes{grid-template-columns:repeat(2,minmax(0,1fr));gap:20px 8px}
.outcome{min-width:0;padding-inline:8px}
.outcome-value{font-size:clamp(23px,7vw,30px);overflow-wrap:anywhere}
.faq-layout{gap:28px}
.faq-question{gap:10px;font-size:12px}
.cta-section{padding:12px 0 58px}
.cta-card{grid-template-columns:minmax(0,1fr);padding:28px 20px;gap:20px}
.cta-title{font-size:clamp(29px,8.5vw,36px);letter-spacing:-1px}
.cta-actions{max-width:none;flex-direction:row;flex-wrap:wrap}
.cta-actions .button{flex:1 1 135px;min-width:0;padding-inline:10px}
.footer-grid{gap:25px 18px}
.footer-bottom{align-items:flex-start;flex-direction:column;gap:12px}
.footer-bottom-links{flex-wrap:wrap;gap:12px}
.pricing-contact-layout{gap:26px}
.pricing-contact-visual{min-height:280px}
#services .service-compare-table-wrap,#services .service-cost-table-wrap,#services .service-plan-table-wrap{overflow-x:auto!important;max-width:100%!important}
#services .service-compare-table{min-width:700px!important;width:700px!important}
#services .service-cost-table{min-width:520px!important;width:520px!important}
#services .service-plan-table{min-width:620px!important;width:620px!important}
}
@media(max-width:380px){
.container{width:calc(100% - 26px)}
.brand-caption{display:none}
.header-actions .button-primary{padding-inline:8px;font-size:9px}
.hero-title{font-size:37px;letter-spacing:-2px}
.hero-photo-composition{min-height:300px}
.hero-photo-main{inset:12px 34px 22px 0}
.hero-photo-small-top{height:112px}
.hero-photo-small-bottom{height:112px}
.hero-actions .button{flex-basis:100%}
.workflow-metric-grid,.outcomes{grid-template-columns:minmax(0,1fr)}
.workflow-visual{padding:10px}
.outcome,.outcome:nth-child(odd){padding:0;border-right:0}
.solution-list{grid-template-columns:minmax(0,1fr)}
.cta-actions .button{flex-basis:100%}
}
@media(prefers-reduced-motion:reduce){.reveal,.reveal-left,.reveal-right{opacity:1!important;transform:none!important}}
</style>


<style id="panatomics-mobile-table-cards-and-color-balance">
:root{--pan-blue:#d9f99d;--pan-orange:#c2d8a7;--pan-green:#4ade80;--pan-white:#f5f7f2;--pan-muted:#b1bdb5}
.section-label,.showcase-eyebrow,.feature-link,.principle-chip,.service-category{color:var(--pan-blue)!important}
.section-title .text-gradient,.hero-title .text-gradient,.showcase-copy h3 .text-gradient{background:linear-gradient(100deg,#d9f99d 0%,#f5f7f2 35%,#b4d58a 68%,#4ade80 100%)!important;-webkit-background-clip:text!important;background-clip:text!important;color:transparent!important}
.hero-title span:not(.text-gradient),.section-title span:not(.text-gradient){color:var(--pan-blue)!important}
.hero-title span:nth-of-type(2n),.section-title span:nth-of-type(2n){color:var(--pan-orange)!important}
.hero-title span:nth-of-type(3n),.section-title span:nth-of-type(3n){color:var(--pan-green)!important}
.feature-card:nth-child(3n+1) .feature-icon{background:rgba(217,249,157,.14)!important;color:#d9f99d!important}
.feature-card:nth-child(3n+2) .feature-icon{background:rgba(217,249,157,.14)!important;color:#c2d8a7!important}
.feature-card:nth-child(3n) .feature-icon{background:rgba(74,222,128,.14)!important;color:#4ade80!important}
.feature-card:nth-child(3n+1) .feature-title,.showcase-card:nth-child(3n+1) .showcase-eyebrow{color:#d9f99d!important}
.feature-card:nth-child(3n+2) .feature-title,.showcase-card:nth-child(3n+2) .showcase-eyebrow{color:#c2d8a7!important}
.feature-card:nth-child(3n) .feature-title,.showcase-card:nth-child(3n) .showcase-eyebrow{color:#4ade80!important}
.solution-card:nth-child(odd) .solution-tag{background:rgba(217,249,157,.14)!important;color:#d9f99d!important}
.solution-card:nth-child(even) .solution-tag{background:rgba(217,249,157,.14)!important;color:#c2d8a7!important}
.plan-name{color:#d9f99d!important}.price-card:nth-child(2) .plan-name{color:#c2d8a7!important}.price-card:nth-child(3) .plan-name{color:#4ade80!important}
.plan-features li svg,.solution-list svg{color:#4ade80!important}
.quote-card:nth-child(3n+1) .quote-stars{color:#d9f99d!important}.quote-card:nth-child(3n+2) .quote-stars{color:#c2d8a7!important}.quote-card:nth-child(3n) .quote-stars{color:#4ade80!important}
.workflow .outcome:nth-child(3n+1) .outcome-value{color:#d9f99d!important}.workflow .outcome:nth-child(3n+2) .outcome-value{color:#c2d8a7!important}.workflow .outcome:nth-child(3n) .outcome-value{color:#4ade80!important}
.faq-item:nth-child(3n+1) .faq-plus{color:#d9f99d!important}.faq-item:nth-child(3n+2) .faq-plus{color:#c2d8a7!important}.faq-item:nth-child(3n) .faq-plus{color:#4ade80!important}
#services .compare-starting-price,#services .compare-plan-price,#services .service-plan-table-price strong{color:#d9f99d!important}
#services .compare-popular{background:rgba(217,249,157,.14)!important;color:#c2d8a7!important;border-color:rgba(217,249,157,.35)!important}
#services .service-compare-table .compare-row-label{color:#c2d8a7!important}
#services .service-plan-table-more,#services .service-cost-table td:first-child{color:#c2d8a7!important}
#services .service-plan-table-features li::marker{color:#4ade80!important}
#services .service-cost-note-title{color:#d9f99d!important}
#services .service-cost-disclaimer{color:#b1bdb5!important}
@media(max-width:620px){
#services .service-compare-table-wrap,#services .service-cost-table-wrap,#services .service-plan-table-wrap{overflow:visible!important;width:100%!important;max-width:100%!important;border:0!important;box-shadow:none!important;background:transparent!important}
#services .service-compare-table{display:none!important}
#services .pan-mobile-service-cards{display:grid;grid-template-columns:minmax(0,1fr);gap:14px;width:100%;max-width:100%}
#services .pan-mobile-service-card{min-width:0;overflow:hidden;border:1px solid #344542;border-radius:16px;background:linear-gradient(145deg,#182828,#101b1c);box-shadow:0 12px 28px rgba(0,0,0,.18)}
#services .pan-mobile-service-card-head{padding:18px 16px 15px;background:linear-gradient(120deg,rgba(217,249,157,.2),rgba(217,249,157,.08));border-bottom:1px solid #344542}
#services .pan-mobile-service-card-head .compare-service-category{color:#c2d8a7!important;font-size:10px;font-weight:800;letter-spacing:1.2px;text-transform:uppercase}
#services .pan-mobile-service-card-head .compare-service-name{display:block;margin-top:5px;color:#f5f7f2!important;font-size:19px;line-height:1.3;overflow-wrap:anywhere}
#services .pan-mobile-service-card-head .compare-service-description{margin:8px 0 0;color:#b1bdb5!important;font-size:12px;line-height:1.65}
#services .pan-mobile-service-card-body{display:grid;gap:0;padding:5px 15px}
#services .pan-mobile-service-detail{display:grid;grid-template-columns:minmax(0,.78fr) minmax(0,1.22fr);gap:12px;align-items:start;padding:12px 0;border-bottom:1px solid #2b3d3a}
#services .pan-mobile-service-detail:last-child{border-bottom:0}
#services .pan-mobile-service-label{color:#d9f99d!important;font-size:11px;font-weight:800;line-height:1.5;overflow-wrap:anywhere}
#services .pan-mobile-service-value{min-width:0;color:#e2e8f0!important;font-size:12px;line-height:1.65;overflow-wrap:anywhere;word-break:normal}
#services .pan-mobile-service-value strong{color:#d9f99d!important}
#services .pan-mobile-service-value .compare-plan-name{color:#c2d8a7!important}
#services .pan-mobile-service-value .compare-features{display:block;margin:0;padding-left:17px;color:#e0e9df!important}
#services .pan-mobile-service-value .compare-features li::marker{color:#4ade80!important}
#services .pan-mobile-service-value .compare-plan-meta,#services .pan-mobile-service-value .compare-old-price{color:#b1bdb5!important}
#services .pan-mobile-service-value .compare-unavailable{color:#b1bdb5!important}
#services .pan-mobile-service-value .compare-choose{max-width:100%;white-space:normal!important}
#services .service-plan-table{display:block!important;width:100%!important;min-width:0!important;max-width:100%!important;border-collapse:separate!important;border-spacing:0!important}
#services .service-plan-table thead{display:none!important}
#services .service-plan-table tbody{display:grid!important;grid-template-columns:minmax(0,1fr)!important;gap:12px!important;width:100%!important}
#services .service-plan-table tbody tr{display:grid!important;grid-template-columns:minmax(0,1fr) minmax(0,1fr)!important;width:100%!important;min-width:0!important;overflow:hidden;border:1px solid #344542!important;border-radius:14px!important;background:#111e1f!important}
#services .service-plan-table tbody tr td{display:block!important;min-width:0!important;padding:11px!important;border-bottom:1px solid #2b3d3a!important;background:transparent!important;color:#e0e9df!important;white-space:normal!important;overflow-wrap:anywhere}
#services .service-plan-table tbody tr td:before{content:attr(data-label);display:block;margin-bottom:6px;color:#d9f99d!important;font-size:9px;font-weight:800;letter-spacing:.5px;text-transform:uppercase}
#services .service-plan-table tbody tr td:first-child,#services .service-plan-table tbody tr td:nth-child(5){grid-column:1/-1!important}
#services .service-plan-table tbody tr td:last-child{grid-column:1/-1!important;display:flex!important;align-items:center!important;flex-wrap:wrap!important;gap:8px!important;border-bottom:0!important}
#services .service-plan-table tbody tr td:last-child:before{margin:0 8px 0 0}
#services .service-plan-table-name{color:#f5f7f2!important;white-space:normal!important;overflow-wrap:anywhere}
#services .service-plan-table-description{max-width:none!important;color:#b1bdb5!important}
#services .service-plan-table-features{min-width:0!important;padding-left:16px!important;color:#e0e9df!important;overflow-wrap:anywhere}
#services .service-plan-table-price strong{color:#d9f99d!important}
#services .service-plan-table-more{color:#c2d8a7!important}
#services .service-cost-note{width:100%!important;max-width:100%!important}
#services .service-cost-note table{display:block!important;width:100%!important;max-width:100%!important}
#services .service-cost-note table tbody{display:grid!important;grid-template-columns:minmax(0,1fr)!important;gap:0!important;width:100%!important}
#services .service-cost-note table tr{display:grid!important;grid-template-columns:minmax(0,1fr)!important;width:100%!important;padding:11px 14px;border-bottom:1px solid #344542!important;background:transparent!important}
#services .service-cost-note table td{display:block!important;width:100%!important;padding:3px 0!important;border:0!important;background:transparent!important;overflow-wrap:anywhere}
#services .service-cost-note table td:first-child{color:#c2d8a7!important;font-size:12px}
#services .service-cost-note table td:last-child{color:#e0e9df!important;font-size:12px}
}
@media(min-width:621px){#services .pan-mobile-service-cards{display:none!important}}
</style>
<script>
(function(){
function buildServiceMobileCards(){
var root=document.querySelector('#services');
if(!root)return;
var table=root.querySelector('.service-compare-table');
var wrap=root.querySelector('.service-compare-table-wrap');
if(table&&wrap&&!wrap.querySelector('.pan-mobile-service-cards')){
var heads=Array.from(table.querySelectorAll('thead tr:first-child th'));
var rows=Array.from(table.querySelectorAll('tbody tr'));
var cards=document.createElement('div');
cards.className='pan-mobile-service-cards';
heads.slice(1).forEach(function(head,columnIndex){
var card=document.createElement('article');
card.className='pan-mobile-service-card';
var cardHead=document.createElement('div');
cardHead.className='pan-mobile-service-card-head';
cardHead.innerHTML=head.innerHTML;
card.appendChild(cardHead);
var body=document.createElement('div');
body.className='pan-mobile-service-card-body';
rows.forEach(function(row){
var cells=Array.from(row.children);
var labelCell=cells[0];
var valueCell=cells[columnIndex+1];
if(!labelCell||!valueCell)return;
var detail=document.createElement('div');
detail.className='pan-mobile-service-detail';
var label=document.createElement('div');
label.className='pan-mobile-service-label';
label.textContent=labelCell.textContent.trim();
var value=document.createElement('div');
value.className='pan-mobile-service-value';
value.innerHTML=valueCell.innerHTML;
detail.appendChild(label);
detail.appendChild(value);
body.appendChild(detail);
});
card.appendChild(body);
cards.appendChild(card);
});
wrap.appendChild(cards);
}
root.querySelectorAll('.service-plan-table').forEach(function(planTable){
var headers=Array.from(planTable.querySelectorAll('thead th')).map(function(th){return th.textContent.trim()});
planTable.querySelectorAll('tbody tr').forEach(function(row){
Array.from(row.children).forEach(function(cell,index){
if(cell.tagName==='TD'&&!cell.hasAttribute('data-label'))cell.setAttribute('data-label',headers[index]||'Details');
});
});
});
}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',buildServiceMobileCards);else buildServiceMobileCards();
window.addEventListener('resize',buildServiceMobileCards,{passive:true});
})();
</script>

<style id="panatomics-mobile-table-layout-v2">
@media(max-width:620px){
#services .pan-mobile-service-cards{grid-template-columns:minmax(0,1fr)!important;gap:16px!important}
#services .pan-mobile-service-card{border-radius:18px!important;background:#0c1728!important}
#services .pan-mobile-service-card-head{padding:17px 16px!important}
#services .pan-mobile-service-card-body{padding:7px 13px 12px!important;gap:9px!important}
#services .pan-mobile-service-detail{display:flex!important;flex-direction:column!important;align-items:stretch!important;gap:6px!important;padding:11px 12px!important;border:1px solid #2b3d3a!important;border-radius:11px!important;background:rgba(255,255,255,.025)!important}
#services .pan-mobile-service-label{font-size:9px!important;letter-spacing:.7px!important;text-transform:uppercase!important;color:#d9f99d!important}
#services .pan-mobile-service-value{width:100%!important;font-size:12px!important;line-height:1.7!important;overflow-wrap:anywhere!important}
#services .pan-mobile-service-value .compare-features{display:grid!important;gap:6px!important;padding-left:17px!important}
#services .pan-mobile-service-value .compare-plan-meta{display:block!important;margin-top:5px!important}
#services .pan-mobile-service-value .compare-choose{display:inline-flex!important;align-items:center!important;justify-content:center!important;margin-top:5px!important;padding:9px 12px!important}
#services .service-plan-table-wrap{overflow:visible!important}
#services .service-plan-table{display:block!important;min-width:0!important;width:100%!important;table-layout:auto!important}
#services .service-plan-table tbody{display:grid!important;grid-template-columns:minmax(0,1fr)!important;gap:14px!important;width:100%!important}
#services .service-plan-table tbody tr{display:flex!important;flex-direction:column!important;gap:0!important;width:100%!important;min-width:0!important;overflow:hidden!important;border:1px solid #344542!important;border-radius:16px!important;background:linear-gradient(145deg,#132139,#0d1728)!important}
#services .service-plan-table tbody tr td{display:grid!important;grid-template-columns:minmax(82px,.72fr) minmax(0,1.28fr)!important;align-items:start!important;gap:12px!important;width:100%!important;min-width:0!important;padding:12px 13px!important;border-bottom:1px solid #2b3d3a!important;background:transparent!important;color:#e0e9df!important;font-size:11px!important;white-space:normal!important;overflow-wrap:anywhere!important}
#services .service-plan-table tbody tr td:before{display:block!important;grid-column:1!important;grid-row:1!important;margin:2px 0 0!important;color:#d9f99d!important;font-size:9px!important;line-height:1.5!important;letter-spacing:.45px!important}
#services .service-plan-table tbody tr td:first-child{display:block!important;padding:15px!important;background:linear-gradient(110deg,rgba(217,249,157,.16),rgba(217,249,157,.08))!important;border-bottom:1px solid #344542!important}
#services .service-plan-table tbody tr td:first-child:before{margin-bottom:7px!important}
#services .service-plan-table tbody tr td:nth-child(5){display:block!important}
#services .service-plan-table tbody tr td:nth-child(5):before{margin-bottom:8px!important}
#services .service-plan-table tbody tr td:last-child{display:flex!important;align-items:center!important;flex-wrap:wrap!important;gap:9px!important;border-bottom:0!important;padding:13px!important}
#services .service-plan-table tbody tr td:last-child:before{margin:0 4px 0 0!important}
#services .service-plan-table-name{font-size:15px!important;line-height:1.4!important;color:#f5f7f2!important;white-space:normal!important;overflow-wrap:anywhere!important}
#services .service-plan-table-description{margin-top:6px!important;font-size:11px!important;line-height:1.6!important;color:#b1bdb5!important}
#services .service-plan-table-price{white-space:normal!important}
#services .service-plan-table-price strong{font-size:15px!important;line-height:1.4!important;color:#d9f99d!important}
#services .service-plan-table-price del{font-size:10px!important}
#services .service-plan-table-features{display:grid!important;gap:7px!important;min-width:0!important;padding-left:16px!important;margin:0!important;color:#e0e9df!important;line-height:1.6!important;overflow-wrap:anywhere!important}
#services .service-plan-table-more{margin-left:-16px!important;color:#c2d8a7!important}
#services .service-plan-table-button{min-height:38px!important;padding:0 15px!important;font-size:11px!important}
#services .service-cost-note table{display:block!important;width:100%!important;min-width:0!important}
#services .service-cost-note table tbody{display:block!important;width:100%!important}
#services .service-cost-note table tr{display:grid!important;grid-template-columns:minmax(0,1fr)!important;gap:5px!important;padding:12px 14px!important;border:1px solid #2b3d3a!important;border-radius:10px!important;margin-bottom:8px!important;background:rgba(255,255,255,.025)!important}
#services .service-cost-note table td{display:block!important;width:100%!important;padding:0!important;min-width:0!important;line-height:1.65!important}
#services .service-cost-note table td:first-child{font-weight:800!important;color:#c2d8a7!important}
#services .service-cost-note table td:last-child{color:#e0e9df!important}
}
</style>


<style id="panatomics-mobile-readable-type-v3">
@media(max-width:620px){
#services .pan-mobile-service-card-head{font-size:20px!important;line-height:1.35!important;font-weight:800!important;padding:20px 18px!important}
#services .pan-mobile-service-card-body{padding:10px 14px 15px!important;gap:11px!important}
#services .pan-mobile-service-detail{gap:7px!important;padding:13px 14px!important}
#services .pan-mobile-service-label{font-size:12px!important;line-height:1.45!important;letter-spacing:.45px!important;font-weight:800!important}
#services .pan-mobile-service-value{font-size:15px!important;line-height:1.7!important;color:#f1f5f9!important}
#services .pan-mobile-service-value p,#services .pan-mobile-service-value li,#services .pan-mobile-service-value span{font-size:inherit!important;line-height:inherit!important}
#services .pan-mobile-service-value .compare-features{gap:9px!important;padding-left:20px!important}
#services .pan-mobile-service-value .compare-choose{font-size:14px!important;min-height:42px!important;padding:10px 15px!important}
#services .service-plan-table tbody tr td{font-size:14px!important;line-height:1.7!important;grid-template-columns:minmax(95px,.75fr) minmax(0,1.25fr)!important;gap:12px!important;padding:14px!important}
#services .service-plan-table tbody tr td:before{font-size:12px!important;line-height:1.5!important;letter-spacing:.2px!important;font-weight:800!important}
#services .service-plan-table tbody tr td:first-child{padding:17px!important}
#services .service-plan-table-name{font-size:19px!important;line-height:1.45!important}
#services .service-plan-table-description{font-size:14px!important;line-height:1.7!important}
#services .service-plan-table-price strong{font-size:20px!important;line-height:1.4!important}
#services .service-plan-table-price del{font-size:13px!important}
#services .service-plan-table-features{font-size:14px!important;line-height:1.75!important;gap:9px!important;padding-left:19px!important}
#services .service-plan-table-button{font-size:14px!important;min-height:44px!important;padding:0 17px!important}
#services .service-cost-note table tr{padding:14px 15px!important;gap:7px!important}
#services .service-cost-note table td:first-child{font-size:14px!important;line-height:1.55!important}
#services .service-cost-note table td:last-child{font-size:14px!important;line-height:1.75!important}
}
@media(min-width:621px) and (max-width:900px){
#services .service-compare-table th,#services .service-compare-table td{font-size:13px!important;line-height:1.6!important;padding:12px!important}
}
</style>


<style id="panatomics-lead-modal-premium-v2">
/* A more authentic, professional enquiry experience */
.lead-modal-backdrop{
 background:rgba(13,25,43,.68)!important;
 backdrop-filter:blur(12px)!important;
 padding:20px!important;
}
.lead-modal{
 width:min(100%,620px)!important;
 border:1px solid #dbe4ed!important;
 border-radius:22px!important;
 background:#fff!important;
 color:#17263b!important;
 box-shadow:0 34px 110px rgba(8,22,42,.34)!important;
 overflow:hidden!important;
}
.lead-modal:before{
 content:"";display:block;height:6px;
 background:linear-gradient(90deg,#0f766e 0%,#0e7490 52%,#2563eb 100%);
}
.lead-modal-head{
 padding:27px 32px 22px!important;
 background:linear-gradient(135deg,#f0fdfa 0%,#f3f8fc 58%,#eff6ff 100%)!important;
 border-bottom:1px solid #e2eaf1!important;
}
.lead-modal-eyebrow{
 color:#0f766e!important;
 font-size:10px!important;letter-spacing:1.25px!important;
}
.lead-modal-head h2{
 color:#14283d!important;
 font-size:clamp(25px,4vw,33px)!important;
 letter-spacing:-1.1px!important;
 line-height:1.16!important;
}
.lead-modal-head p{
 max-width:490px;color:#607286!important;font-size:13px!important;
}
.lead-modal-close{
 top:19px!important;right:20px!important;
 border:1px solid #d8e2ea!important;border-radius:50%!important;
 background:#fff!important;color:#526579!important;
 box-shadow:0 3px 12px rgba(15,35,55,.07)!important;
}
.lead-modal-close:hover{background:#e8f5f3!important;color:#0f766e!important;border-color:#9bd5ca!important}
.lead-form{
 gap:17px 16px!important;
 padding:25px 32px 29px!important;
 background:#fff!important;
}
.lead-field label{
 color:#263b50!important;font-size:11px!important;
 font-weight:800!important;letter-spacing:.1px!important;
}
.lead-field input,.lead-field select,.lead-field textarea{
 min-height:49px!important;padding:12px 14px!important;
 border:1px solid #d6e0e9!important;border-radius:10px!important;
 background:#fbfdff!important;color:#172b40!important;
 font-size:13px!important;box-shadow:inset 0 1px 2px rgba(15,35,55,.025)!important;
 transition:border-color .2s,box-shadow .2s,background .2s!important;
}
.lead-field input::placeholder{color:#9aa8b6!important}
.lead-field input:hover,.lead-field select:hover{border-color:#9bb8c7!important}
.lead-field input:focus,.lead-field select:focus,.lead-field textarea:focus{
 border-color:#0f8b80!important;background:#fff!important;
 box-shadow:0 0 0 4px rgba(15,139,128,.11)!important;outline:0!important;
}
.lead-form-actions{padding-top:3px!important;gap:12px!important}
.lead-form-actions .button-primary{
 min-height:49px!important;padding:0 22px!important;border:0!important;
 border-radius:10px!important;
 background:linear-gradient(120deg,#0f766e,#0e7490)!important;
 color:#fff!important;font-size:12px!important;
 box-shadow:0 8px 20px rgba(15,118,110,.2)!important;
}
.lead-form-actions .button-primary:hover{
 background:linear-gradient(120deg,#115e59,#155e75)!important;
 box-shadow:0 11px 25px rgba(15,118,110,.26)!important;
}
.lead-form-actions .button-primary:disabled{opacity:.7;cursor:wait;transform:none}
.lead-form-note{
 display:flex;align-items:center;gap:7px;color:#718295!important;
 font-size:10px!important;
}
.lead-form-note:before{content:"✓";display:grid;place-items:center;width:17px;height:17px;flex:0 0 17px;border-radius:50%;background:#e7f7f1;color:#168568;font-weight:900}
.lead-form-success{
 border:1px solid #a8dfc9!important;background:#effaf5!important;
 color:#176b50!important;border-radius:10px!important;padding:13px 15px!important;
}
.lead-form-success.error{
 border-color:#f1b8b8!important;background:#fff3f3!important;color:#a52d37!important;
}
.lead-submit-spinner{
 display:inline-block;width:14px;height:14px;margin-right:7px;
 border:2px solid rgba(255,255,255,.45);border-top-color:#fff;
 border-radius:50%;vertical-align:-2px;animation:lead-spin .7s linear infinite;
}
@keyframes lead-spin{to{transform:rotate(360deg)}}
@media(max-width:560px){
 .lead-modal-backdrop{padding:10px!important}
 .lead-modal{width:100%!important;max-height:94dvh!important;border-radius:18px!important}
 .lead-modal-head{padding:23px 20px 18px!important}
 .lead-modal-head h2{font-size:26px!important;margin-right:34px!important}
 .lead-form{grid-template-columns:1fr!important;padding:20px!important;gap:14px!important}
 .lead-field-full,.lead-form-actions,.lead-form-success{grid-column:1!important}
 .lead-form-actions{align-items:stretch!important}
 .lead-form-actions .button{width:100%!important}
}
@media(prefers-reduced-motion:reduce){
 .lead-modal,.lead-modal-backdrop,.lead-submit-spinner{animation:none!important;transition:none!important}
}
</style>


<style id="panatomics-hero-compact-layout">
.hero{min-height:0!important;padding-top:clamp(112px,10vw,148px)!important;padding-bottom:clamp(34px,4vw,58px)!important}
.hero .hero-grid{gap:clamp(24px,3vw,42px)!important}
.hero .hero-particle-field{margin-top:clamp(12px,1.8vw,24px)!important}
@media(max-width:760px){.hero{padding-top:104px!important;padding-bottom:34px!important}.hero .hero-grid{gap:20px!important}.hero .hero-particle-field{margin-top:12px!important}}
@media(max-width:420px){.hero{padding-top:94px!important;padding-bottom:28px!important}}
</style>

<style id="panatomics-universal-responsive-hardening">
:root{overflow-x:clip;scrollbar-gutter:stable}
html,body{max-width:100%;overflow-x:clip}
body{min-width:320px}
*,*::before,*::after{box-sizing:border-box}
img,picture,video,iframe,canvas,svg{max-width:100%}
img,video{height:auto}
button,input,select,textarea{max-width:100%}
input,select,textarea{min-width:0}
pre,code{white-space:pre-wrap;overflow-wrap:anywhere}
main,header,footer,section,article,aside,nav,form,fieldset,.container,.row,.grid,.hero-grid,.hero-copy,.hero-visual,.hero-photo-composition,.showcase-grid,.showcase-card,.workflow-grid,.workflow-visual,.pricing-grid,.pricing-contact-layout,.faq-layout,.cta-card,.footer-grid,.footer-column,.pan-hdr-inner,.pan-hdr-nav,.pan-hdr-nav-item,.pan-hdr-mega-menu,.pan-hdr-mega-inner,.pan-hdr-service-group{min-width:0}
.container{width:min(calc(100% - 48px),1280px);margin-inline:auto}
section{scroll-margin-top:100px}
.section-title,.hero-title,.cta-title,h1,h2,h3,h4,p,a,button,label,small,strong,span{overflow-wrap:break-word}
.hero-grid>*{min-width:0}
.hero-photo-composition{width:100%;max-width:100%}
.hero-photo-main,.hero-photo-small{max-width:100%}
.hero-actions,.header-actions,.cta-actions,.footer-bottom-links{flex-wrap:wrap}
.hero-actions>*{min-width:0}
#panatomics-header{max-width:100%;width:100%}
#panatomics-header .pan-hdr-inner{width:min(calc(100% - 40px),1280px);max-width:100%;margin-inline:auto}
#panatomics-header .pan-hdr-links{min-width:0;flex-wrap:nowrap}
#panatomics-header .pan-hdr-nav-item{min-width:0}
#panatomics-header .pan-hdr-nav-trigger{white-space:nowrap}
#panatomics-header .pan-hdr-mega-menu{max-width:calc(100vw - 24px)}
#panatomics-header .pan-hdr-mega-inner{min-width:0;max-width:100%}
#panatomics-header .pan-hdr-mega-wide{grid-template-columns:repeat(2,minmax(0,1fr))}
#panatomics-header .pan-hdr-service-group a{min-width:0;overflow-wrap:anywhere}
.table-wrap,.table-responsive,.service-compare-table-wrap,.service-cost-table-wrap,.service-plan-table-wrap{max-width:100%;overflow-x:auto;overscroll-behavior-inline:contain;-webkit-overflow-scrolling:touch}
table{max-width:100%}
iframe{width:100%}
@media(min-width:1600px){.container{width:min(calc(100% - 80px),1440px)}.hero-grid{gap:clamp(48px,5vw,90px)}}
@media(max-width:1200px){.container{width:calc(100% - 48px)}.hero-grid{gap:32px}.section{padding-block:clamp(64px,8vw,100px)}#panatomics-header .pan-hdr-links{gap:clamp(8px,1.2vw,16px)}#panatomics-header .pan-hdr-nav-trigger{font-size:clamp(10px,.95vw,12px)}}
@media(max-width:960px){#panatomics-header .pan-hdr-links{display:none!important}#panatomics-header .pan-hdr-mobile-toggle{display:grid!important}#panatomics-header .pan-hdr-mega-menu{display:none!important}.hero{min-height:0}.hero-grid{grid-template-columns:minmax(0,1fr)!important}.hero-copy{max-width:760px}.hero-visual{max-width:720px;margin-inline:auto}.showcase-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.showcase-card-large{grid-column:1/-1}.pricing-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.footer-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:768px){.container{width:calc(100% - 36px)}.section{padding-block:64px}.section-sm{padding-block:48px}.hero{padding-top:108px;padding-bottom:44px}.hero-title{font-size:clamp(38px,8.5vw,62px);letter-spacing:clamp(-2.8px,-.45vw,-1px)}.hero-description{font-size:clamp(14px,2vw,16px)}.hero-photo-composition{min-height:clamp(300px,72vw,480px)}.feature-grid,.solutions-grid,.testimonial-grid,.showcase-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.workflow-grid,.faq-layout,.pricing-contact-layout{grid-template-columns:minmax(0,1fr)!important}.workflow-visual,.pricing-contact-visual{width:100%;max-width:100%}.cta-card{grid-template-columns:minmax(0,1fr)}.cta-actions{width:100%;max-width:none}.trusted-logos{grid-template-columns:repeat(3,minmax(0,1fr))}.mobile-menu{max-height:calc(100dvh - 66px);overflow-y:auto;overscroll-behavior:contain}.mobile-menu a{overflow-wrap:anywhere}}
@media(max-width:620px){body{font-size:14px}.container{width:calc(100% - 30px)}.section{padding-block:54px}.section-sm{padding-block:42px}.section-title{font-size:clamp(28px,8vw,40px);line-height:1.14;letter-spacing:-1px}.site-header,.site-header.scrolled{height:64px}.header-inner{gap:7px}.brand{min-width:0;gap:7px}.brand-word{font-size:15px}.brand-caption{display:none}.header-actions{gap:5px}.header-actions .button-primary{min-height:36px;padding-inline:9px;font-size:9px}.theme-toggle,.menu-toggle{width:35px;height:35px}.mobile-menu{top:64px;max-height:calc(100dvh - 64px);padding:12px 16px 20px}.hero{padding-top:94px;padding-bottom:38px}.hero-grid{gap:22px}.hero-title{font-size:clamp(35px,10.5vw,52px);letter-spacing:-2px;line-height:1.06}.hero-actions{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}.hero-actions .button{width:100%;min-width:0;padding-inline:8px;white-space:normal;text-align:center}.hero-photo-composition{min-height:clamp(270px,78vw,360px)}.hero-photo-main{inset:12px 34px 22px 0}.hero-photo-small-top,.hero-photo-small-bottom{height:clamp(95px,29vw,130px)}.hero-note-card{left:0;bottom:28px;max-width:calc(100% - 5px);padding:9px}.trusted-logos{grid-template-columns:repeat(2,minmax(0,1fr));gap:14px 8px}.trusted-logo{white-space:normal;text-align:center}.feature-grid,.solutions-grid,.testimonial-grid,.pricing-grid,.showcase-grid,.footer-grid{grid-template-columns:minmax(0,1fr)!important}.showcase-card-large,.footer-brand{grid-column:auto}.feature-card,.solution-card,.quote-card,.price-card{min-width:0}.solution-card{min-height:0}.solution-graphic{opacity:.35}.showcase-image,.showcase-card-large .showcase-image{height:clamp(180px,58vw,240px)}.workflow-metric-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.workflow-metric{min-width:0}.workflow-bottom{flex-wrap:wrap}.outcomes{grid-template-columns:repeat(2,minmax(0,1fr))}.outcome{min-width:0}.pricing-grid{gap:12px}.price-card{padding:20px}.faq-question{font-size:12px}.faq-answer{overflow-wrap:anywhere}.cta-card{padding:26px 18px}.cta-title{font-size:clamp(27px,8vw,34px)}.cta-actions{display:grid;grid-template-columns:repeat(2,minmax(0,1fr))}.cta-actions .button{min-width:0;white-space:normal;text-align:center}.footer-grid{gap:22px}.footer-bottom{align-items:flex-start;flex-direction:column}.footer-bottom-links{gap:10px 14px}.back-to-top{right:12px;bottom:12px}.modal{width:min(100%,520px);max-height:calc(100dvh - 28px);overflow-y:auto;padding:20px}.modal-form{min-width:0}.form-control{min-width:0}#services .service-compare-table-wrap,#services .service-cost-table-wrap,#services .service-plan-table-wrap{width:100%;overflow-x:auto!important}#services .service-compare-table{min-width:700px!important}#services .service-cost-table{min-width:520px!important}#services .service-plan-table{min-width:620px!important}}
@media(max-width:420px){.container{width:calc(100% - 24px)}.header-actions .button-primary{padding-inline:7px}.hero-title{font-size:clamp(33px,10vw,42px)}.hero-actions{grid-template-columns:minmax(0,1fr)}.hero-photo-composition{min-height:285px}.hero-photo-main{inset:10px 27px 20px 0}.hero-photo-small-top,.hero-photo-small-bottom{height:100px}.workflow-metric-grid,.outcomes{grid-template-columns:minmax(0,1fr)}.cta-actions{grid-template-columns:minmax(0,1fr)}.footer-grid{grid-template-columns:minmax(0,1fr)!important}.footer-brand{grid-column:auto}.pricing-toggle{max-width:100%;flex-wrap:wrap}.pricing-toggle button{min-width:0}}
@media(max-width:360px){body{min-width:320px}.container{width:calc(100% - 20px)}.brand-symbol{width:32px;height:32px}.brand-word{font-size:14px}.header-actions .button-primary{font-size:8px}.theme-toggle,.menu-toggle{width:33px;height:33px}.hero-title{font-size:32px}.hero-description{font-size:13px}.hero-photo-composition{min-height:260px}.window-content{padding:8px}.window-stat-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.workflow-visual{padding:9px}.workflow-metric{padding:9px}}
@media(orientation:landscape) and (max-height:500px) and (max-width:960px){.site-header,.site-header.scrolled{height:58px}.mobile-menu{top:58px;max-height:calc(100dvh - 58px)}.hero{padding-top:82px;padding-bottom:30px}.hero-photo-composition{min-height:260px}.modal-backdrop{align-items:start;overflow-y:auto}.modal{max-height:calc(100dvh - 24px);overflow-y:auto}}
@media(prefers-reduced-motion:reduce){html{scroll-behavior:auto!important}*,*::before,*::after{scroll-behavior:auto!important;animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important}}
</style>

<link rel="stylesheet" href="{{ asset('css/patrozen-theme.css') }}?v=20261216-9">
<script defer src="{{ asset('js/patrozen-workflow.js') }}?v=20261216-9"></script>
</body>
</html>


<style id="panatomics-lead-modal-visibility-fix">
html body #leadModalBackdrop{
  position:fixed!important;inset:0!important;z-index:2147483000!important;
  align-items:center!important;justify-content:center!important;
}
html body #leadModalBackdrop.open{
  display:flex!important;visibility:visible!important;opacity:1!important;
  pointer-events:auto!important;
}
html body #leadModalBackdrop:not(.open){
  display:none!important;visibility:hidden!important;pointer-events:none!important;
}
html body.lead-modal-open{overflow:hidden!important}
html body #leadModalBackdrop .lead-modal{
  position:relative!important;visibility:visible!important;opacity:1!important;
  transform:none!important;max-height:calc(100dvh - 24px)!important;
  overflow-y:auto!important;margin:auto!important;
}
</style>
<script id="panatomics-lead-modal-runtime-fix">
(function () {
  function bootLeadModal() {
    const backdrop = document.getElementById('leadModalBackdrop');
    if (!backdrop || backdrop.dataset.runtimeReady === '1') return;
    backdrop.dataset.runtimeReady = '1';

    const close = document.getElementById('leadModalClose');
    const form = document.getElementById('leadCaptureForm');
    const name = document.getElementById('leadName');
    if (!form) return;

    const safeGet = key => { try { return sessionStorage.getItem(key); } catch (_) { return null; } };
    const safeSet = (key, value) => { try { sessionStorage.setItem(key, value); } catch (_) {} };
    let count = parseInt(safeGet('panLeadAutoOpenCount') || '0', 10);
    if (!Number.isFinite(count) || count < 0) count = 0;
    let submitted = safeGet('panLeadSubmitted') === '1';
    let manual = false;
    let timer = null;

    function show(manualOpen) {
      if (submitted || backdrop.classList.contains('open')) return;
      if (!manualOpen && count >= 2) return;
      backdrop.classList.add('open');
      backdrop.setAttribute('aria-hidden', 'false');
      document.body.classList.add('lead-modal-open');
      if (manualOpen) {
        manual = true;
        clearTimeout(timer);
      } else {
        count++;
        safeSet('panLeadAutoOpenCount', String(count));
      }
      setTimeout(() => { try { name && name.focus({preventScroll:true}); } catch (_) {} }, 250);
    }

    function hide() {
      backdrop.classList.remove('open');
      backdrop.setAttribute('aria-hidden', 'true');
      document.body.classList.remove('lead-modal-open');
      if (!submitted && count === 1 && !manual) {
        clearTimeout(timer);
        timer = setTimeout(() => { if (!document.hidden) show(false); }, 120000);
      }
    }

    if (close) close.addEventListener('click', hide);
    backdrop.addEventListener('click', e => { if (e.target === backdrop) hide(); });
    document.addEventListener('keydown', e => {
      if (e.key === 'Escape' && backdrop.classList.contains('open')) hide();
    });
    document.querySelectorAll('a[href="#contact"],a[href="#contact-prep"],[data-open-lead]').forEach(el => {
      el.addEventListener('click', e => {
        e.preventDefault();
        const purpose = el.getAttribute('data-lead-purpose');
        const select = document.getElementById('leadPurpose');
        if (purpose && select) select.value = purpose;
        show(true);
      });
    });

    // Ensure old broken/closed states do not leave the backdrop inaccessible.
    backdrop.classList.remove('open');
    backdrop.setAttribute('aria-hidden', 'true');

    if (!submitted && count === 0) {
      const delay = 5000 + Math.floor(Math.random() * 5001);
      timer = setTimeout(() => {
        if (!document.hidden) show(false);
        else timer = setTimeout(() => show(false), 10000);
      }, delay);
    }

    form.addEventListener('submit', async function (e) {
      e.preventDefault();
      if (!form.reportValidity()) return;
      const btn = document.getElementById('leadSubmitButton');
      const success = document.getElementById('leadFormSuccess');
      const original = btn ? btn.innerHTML : '';
      if (btn) { btn.disabled = true; btn.textContent = 'Sending request…'; }
      if (success) { success.className = 'lead-form-success'; success.textContent = ''; }
      try {
        const token = form.querySelector('input[name="_token"]');
        const response = await fetch(form.action, {
          method:'POST', credentials:'same-origin',
          headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest','X-CSRF-TOKEN':token ? token.value : ''},
          body:new FormData(form)
        });
        const data = await response.json().catch(() => ({}));
        if (!response.ok) {
          let msg = data.message || 'Please check your details and try again.';
          if (data.errors) msg = Object.values(data.errors).flat().join(' ');
          throw new Error(msg);
        }
        submitted = true;
        safeSet('panLeadSubmitted','1');
        clearTimeout(timer);
        const googleAdsId = @json($googleAdsId);
        const googleAdsConversionLabel = @json($googleAdsConversionLabel);
        const googleAnalyticsId = @json($googleAnalyticsId);
        if (typeof window.gtag === 'function') {
          if (googleAdsId && googleAdsConversionLabel) {
            window.gtag('event', 'conversion', {send_to: `${googleAdsId}/${googleAdsConversionLabel}`});
          }
          if (googleAnalyticsId) {
            window.gtag('event', 'generate_lead', {event_category: 'engagement', event_label: 'website_lead_form'});
          }
        }
        if (success) { success.textContent = data.message || 'Thank you! Your enquiry has been received.'; success.classList.add('show'); }
        form.reset();
        setTimeout(hide, 2500);
      } catch (err) {
        if (success) { success.textContent = err.message || 'Unable to send. Please try again.'; success.classList.add('show','error'); }
      } finally {
        if (btn) { btn.disabled = false; btn.innerHTML = original; }
      }
    });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', bootLeadModal, {once:true});
  else bootLeadModal();
})();
</script>
