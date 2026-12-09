@extends('layouts.app')
@section('content')
@php $u = auth()->user(); $pe = $errors->getBag('profile'); $pw = $errors->getBag('password'); @endphp
<h1>Settings</h1>
<div class="two eq">
<section class="card">
<h2>Profile</h2><span class="muted">Update your username and email</span>
<form method="POST" action="{{ route('settings.profile') }}" class="fg row" novalidate>@csrf @method('PUT')
<div><label for="su">Username</label><input class="in" id="su" name="username" maxlength="50" required value="{{ old('username', $u->username) }}"><p class="err">{{ $pe->first('username') }}</p></div>
<div><label for="se">Email</label><input class="in" id="se" name="email" type="email" required value="{{ old('email', $u->email) }}"><p class="err">{{ $pe->first('email') }}</p></div>
<div class="acts"><button class="btn">Save profile</button></div>
</form>
</section>
<section class="card">
<h2>Password</h2><span class="muted">Enter your current password to set a new one</span>
<form method="POST" action="{{ route('settings.password') }}" class="fg row" novalidate>@csrf @method('PUT')
<div><label for="cp">Current password</label><input class="in" id="cp" name="current_password" type="password" required autocomplete="current-password"><p class="err">{{ $pw->first('current_password') }}</p></div>
<div><label for="np">New password</label><input class="in" id="np" name="password" type="password" required minlength="6" autocomplete="new-password"><p class="err">{{ $pw->first('password') }}</p></div>
<div><label for="np2">Confirm new password</label><input class="in" id="np2" name="password_confirmation" type="password" required autocomplete="new-password"></div>
<div class="acts"><button class="btn">Change password</button></div>
</form>
</section>
</div>
@endsection
