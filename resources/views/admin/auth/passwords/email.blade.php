@extends('admin.auth-layout')

@section('title', 'Recuperare parolă')

@section('content')
<div class="card">
    <h2 style="margin-bottom:16px;">Recuperare parolă</h2>

    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.password.email') }}">
        @csrf

        <div class="form-group">
            <label for="email">Adresa de email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email')<div class="error-message">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-primary">Trimite email de resetare</button>
        </div>

        <div style="margin-top: 8px; font-size:13px; color:#6f5d4b;">
            <a href="{{ route('admin.login') }}">Înapoi la autentificare</a>
        </div>
    </form>
</div>
@endsection
