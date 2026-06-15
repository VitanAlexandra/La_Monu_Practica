@extends('admin.auth-layout')

@section('title', 'Resetează parola')

@section('content')
<div class="card">
    <h2 style="margin-bottom:16px;">Resetează parola</h2>

    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <ul style="margin:0; padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.password.update') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <div class="form-group">
            <label for="email">Adresa de email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required autofocus>
            @error('email')<div class="error-message">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="password">Parola nouă</label>
            <input id="password" type="password" name="password" required>
            @error('password')<div class="error-message">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirmare parolă</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required>
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-primary">Salvează parola</button>
        </div>

    </form>
</div>
@endsection
