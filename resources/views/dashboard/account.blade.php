@extends('layouts.admin')
@section('title','My account')
@section('page-title','My account')
@section('content')
<div class="ws-grid"><section class="ws-card"><h2>Profile</h2><form method="POST" action="{{ route('account.update') }}" class="ws-form">@csrf @method('PATCH')
<label>Name<input name="name" value="{{ old('name',$user->name) }}" required maxlength="100" autocomplete="name"></label>
<label>Email<input value="{{ $user->email }}" readonly></label>
<label>Phone<input name="phone" value="{{ old('phone',$user->phone) }}" autocomplete="tel" maxlength="20"></label>
<label>Company<input name="company_name" value="{{ old('company_name',$user->company_name) }}" maxlength="150"></label><button class="ws-btn">Save profile</button></form>
@if(!$user->hasVerifiedEmail())<form method="POST" action="{{ route('verification.send') }}">@csrf <button class="ws-btn secondary">Verify email</button></form>@else<p>Email verified.</p>@endif</section>
<section class="ws-card"><h2>Change password</h2><form method="POST" action="{{ route('account.password') }}" class="ws-form">@csrf @method('PATCH')
<label>Current password<input type="password" name="current_password" required autocomplete="current-password"></label><label>New password<input type="password" name="password" minlength="12" required autocomplete="new-password"></label><label>Confirm password<input type="password" name="password_confirmation" minlength="12" required autocomplete="new-password"></label><button class="ws-btn">Update password</button></form></section></div>
@endsection