@extends('layouts.auth')

@section('title', 'Administrator Login')

@section('content')
    <span class="eyebrow">Secure access</span>
    <h2>Sign in to manage inventory</h2>
    <p>Use the administrator email address or username and your password.</p>

    <form method="POST" action="{{ route('login.attempt') }}">
        @csrf

        <div class="field">
            <label class="field-label" for="identity">Email address or username <span class="required">*</span></label>
            <input
                id="identity"
                name="identity"
                type="text"
                class="input {{ $errors->has('identity') ? 'is-invalid' : '' }}"
                value="{{ old('identity') }}"
                placeholder="admin@pickleball.local or admin"
                autocomplete="username"
                autofocus
                required
            >
            @error('identity')
                <p class="field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label class="field-label" for="password">Password <span class="required">*</span></label>
            <input
                id="password"
                name="password"
                type="password"
                class="input {{ $errors->has('password') ? 'is-invalid' : '' }}"
                placeholder="Enter your password"
                autocomplete="current-password"
                required
            >
            @error('password')
                <p class="field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <label class="checkbox-field" for="remember">
            <input id="remember" name="remember" type="checkbox" value="1" {{ old('remember') ? 'checked' : '' }}>
            Keep me signed in
        </label>

        <button type="submit" class="btn btn-primary">Sign in securely</button>
    </form>

    <div class="demo-credentials">
        <strong>Demonstration administrator</strong><br>
        Email: <code>admin@pickleball.local</code> &nbsp;·&nbsp; Username: <code>admin</code><br>
        Password: <code>Pickleball@123</code>
    </div>
@endsection
