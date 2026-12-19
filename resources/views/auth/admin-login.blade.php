<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex,nofollow">
  <meta name="theme-color" content="#111220">
  <title>Administrator sign-in | Patrozen</title>
  <link rel="icon" href="{{ asset('favicon.ico') }}">
  <link rel="stylesheet" href="{{ asset('css/admin-login.css') }}?v=1">
</head>
<body>
<main class="admin-signin">
  <aside class="admin-visual">
    <a class="admin-brand" href="{{ route('home') }}"><img src="{{ asset('images/patrozen-logo-light.svg') }}" alt="Patrozen" width="620" height="121"></a>
    <div class="admin-visual-copy">
      <h2>Manage your business from one place.</h2>
      <p>Projects, enquiries, services and client operations.</p>
    </div>
    <p class="admin-copyright">© {{ date('Y') }} Patrozen</p>
  </aside>
  <section class="admin-access" aria-labelledby="admin-title">
    <div class="admin-access-inner">
      <a class="admin-mobile-brand" href="{{ route('home') }}"><img src="{{ asset('images/patrozen-logo-light.svg') }}" alt="Patrozen" width="620" height="121"></a>
      <h1 id="admin-title">Administrator sign-in</h1>
      <p class="admin-description">Enter your authorized administrator credentials.</p>
      @if($signedIn)
        <div class="admin-alert" role="status">You are signed in to another account. Sign out before attempting administrator access.</div>
        <form method="POST" action="{{ route('logout') }}">@csrf
          <button type="submit" class="admin-submit">Sign out</button>
        </form>
      @else
        @if($errors->any())
          <div class="admin-alert" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
        @endif
        <form method="POST" action="{{ route('admin.login.store') }}" class="admin-form">
          @csrf
          <div class="admin-field">
            <label for="admin-email">Email address</label>
            <input id="admin-email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required maxlength="150" autofocus>
          </div>
          <div class="admin-field">
            <label for="admin-password">Password</label>
            <input id="admin-password" name="password" type="password" autocomplete="current-password" required maxlength="1024">
          </div>
          <button type="submit" class="admin-submit">Sign in as administrator</button>
        </form>
      @endif
      <div class="admin-footer"><a href="{{ route('login') }}">Client sign-in</a><a href="{{ route('home') }}">Back to website</a></div>
    </div>
  </section>
</main>
</body>
</html>
