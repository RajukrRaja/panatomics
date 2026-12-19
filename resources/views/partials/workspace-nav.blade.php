<nav class="ws-nav" aria-label="Workspace">
@foreach([['Overview','dashboard'],['Users','admin.users.index'],['Leads','admin.leads.index'],['Upcoming follow-ups','admin.leads.upcoming-follow-ups'],['Overdue follow-ups','admin.leads.overdue-follow-ups'],['Projects & tasks','admin.projects.index'],['Invoices','admin.invoices.index'],['Pending invoices','admin.invoices.pending'],['Paid invoices','admin.invoices.paid'],['Blog management','admin.blog.index'],['Services','admin.services.index'],['Service categories','admin.service-categories.index'],['Pricing plans','admin.pricing-plans.index'],['Service packages','admin.service-packages.index']] as [$label,$name])
@if($name === 'dashboard' || auth()->user()->role === 'admin')
<a href="{{ route($name) }}" @if(request()->routeIs($name)) aria-current="page" @endif>{{ $label }}</a>
@endif
@endforeach
<a href="{{ route('account') }}" @if(request()->routeIs('account')) aria-current="page" @endif>My account</a>
<a href="{{ route('home') }}">Public website</a>
<form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="ws-logout">Sign out</button></form>
</nav>