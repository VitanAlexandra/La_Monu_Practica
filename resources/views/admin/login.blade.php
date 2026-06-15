@extends('admin.auth-layout')

@section('title', 'Login - Panou Admin')

@section('content')
<div class="auth-card">
    <div class="auth-brand">
        <h1>LA MONU</h1>
        <p>Panou administrare</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <ul style="margin:0; padding-left:18px">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.login.post') }}" method="POST" autocomplete="off" spellcheck="false" novalidate>
        @csrf

        <!-- Anti-autofill fields: hidden/fake inputs placed before real inputs to discourage browser autofill -->
        <input type="text" name="__fake_user" id="__fake_user" value="" style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden;" autocomplete="username">
        <input type="password" name="__fake_pass" id="__fake_pass" value="" style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden;" autocomplete="current-password">

        <div class="form-group">
            <label for="login_email">Email</label>
            <input id="login_email" type="email" name="login_email" required autocomplete="off" autocapitalize="off" autocorrect="off" spellcheck="false">
            @error('login_email')<div class="error-message">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="password">Parolă</label>
            <input id="password" type="password" name="password" required autocomplete="current-password" autocapitalize="off" autocorrect="off" spellcheck="false">
            @error('password')<div class="error-message">{{ $message }}</div>@enderror
        </div>

        <div class="form-row" style="margin-bottom:14px">
            <label class="remember"><input type="checkbox" name="remember"> Ține-mă minte</label>
            <div><a href="{{ route('admin.password.request') }}" class="text-link">Ai uitat parola?</a></div>
        </div>

        <div style="margin-top:8px">
            <button type="submit" class="btn-primary">Intră în Panou</button>
        </div>
    </form>
</div>
@endsection
