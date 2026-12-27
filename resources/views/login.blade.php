@extends('layout')
@section('title','Sign in | CRM Lab')
@section('content')
<div class="panel login"><p class="eyebrow">Sales workspace</p><h1>Sign in</h1><p class="muted">Manage fictional enquiries and sales activity.</p>
<form method="post" action="{{ route('login') }}" class="stack">@csrf
<div><label for="email">Email</label><input id="email" name="email" value="{{ old('email') }}" type="email" required autocomplete="username"></div>
<div><label for="password">Password</label><input id="password" name="password" type="password" required autocomplete="current-password"></div>
<button>Sign in</button></form>
<p class="muted">Local seed accounts and credentials are documented in the README.</p></div>
@endsection
