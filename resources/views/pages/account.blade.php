@extends('layouts.app')
@section('title','Account settings')
@section('content')
<section class="section"><div class="container"><div class="mb-4"><a href="{{ route('dashboard') }}" class="text-decoration-none">← Dashboard</a><h1 class="mt-3">Account settings</h1><p class="text-secondary">Manage your personal information and security.</p></div><div class="row g-4">
<div class="col-lg-6"><div class="panel p-4 h-100"><h2 class="h4">Personal information</h2><form method="POST" action="{{ route('account.update') }}">@csrf @method('PATCH')
<label for="name" class="form-label mt-3">Full name</label><input id="name" name="name" class="form-control" required maxlength="100" value="{{ old('name',$user->name) }}">
<label for="email" class="form-label mt-3">Email address</label><input id="email" name="email" type="email" class="form-control" required value="{{ old('email',$user->email) }}">
<label for="profile-password" class="form-label mt-3">Confirm current password</label><input id="profile-password" name="current_password" type="password" autocomplete="current-password" class="form-control" required><button class="btn btn-primary mt-4">Save profile</button></form></div></div>
<div class="col-lg-6"><div class="panel p-4 h-100"><h2 class="h4">Change password</h2><form method="POST" action="{{ route('account.password') }}">@csrf @method('PUT')
<label for="current-password" class="form-label mt-3">Current password</label><input id="current-password" name="current_password" type="password" autocomplete="current-password" class="form-control" required>
<label for="new-password" class="form-label mt-3">New password</label><input id="new-password" name="password" type="password" autocomplete="new-password" minlength="8" maxlength="72" class="form-control" required>
<label for="confirm-password" class="form-label mt-3">Confirm new password</label><input id="confirm-password" name="password_confirmation" type="password" autocomplete="new-password" class="form-control" required><p class="small text-secondary mt-2">At least 8 characters. Changing your password revokes your API token.</p><button class="btn btn-primary mt-3">Update password</button></form></div></div>
</div></div></section>
@endsection
