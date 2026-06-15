<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setările Site-ului</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container py-5">
    <h1>Setările Site-ului</h1>

    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <table class="table table-bordered mt-4">
        <thead>
        <tr>
            <th>ID</th>
            <th>Nume</th>
            <th>Valoare</th>
            <th>Acțiune</th>
        </tr>
        </thead>
        <tbody>
        @foreach($settings as $setting)
            <tr>
                <form method="POST" action="{{ route('site-settings.update', $setting) }}">
                    @csrf
                    @method('PUT')
                    <td>{{ $setting->id }}</td>
                    <td><input type="text" name="name" class="form-control" value="{{ $setting->name }}"></td>
                    <td><input type="text" name="value" class="form-control" value="{{ $setting->value }}"></td>
                    <td><button type="submit" class="btn btn-primary btn-sm">Salvează</button></td>
                </form>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
</body>
</html>
