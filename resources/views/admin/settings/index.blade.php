@extends('admin.layout')

@section('page-title', 'Setări Site')

@section('content')
<div class="card">
    <h2 style="color: #8B6F47; margin-bottom: 20px;">Setări Site</h2>

    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="phone">Telefon:</label>
            <input type="tel" name="phone" id="phone" value="{{ $settingsArray['phone'] ?? '' }}" required>
        </div>

        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" value="{{ $settingsArray['email'] ?? '' }}" required>
        </div>

        <div class="form-group">
            <label for="address">Adresă:</label>
            <input type="text" name="address" id="address" value="{{ $settingsArray['address'] ?? '' }}" required>
        </div>

        <div class="form-group">
            <label for="schedule">Program:</label>
            <textarea name="schedule" id="schedule" placeholder="Luni - Vineri: 09:00 - 22:00&#10;Sâmbătă - Duminică: 10:00 - 23:00">{{ $settingsArray['schedule'] ?? '' }}</textarea>
        </div>

        <div class="form-group">
            <label for="facebook">Link Facebook:</label>
            <input type="url" name="facebook" id="facebook" placeholder="https://facebook.com/..." value="{{ $settingsArray['facebook'] ?? '' }}">
        </div>

        <div class="form-group">
            <label for="instagram">Link Instagram:</label>
            <input type="url" name="instagram" id="instagram" placeholder="https://instagram.com/..." value="{{ $settingsArray['instagram'] ?? '' }}">
        </div>

        <div class="form-group">
            <label for="tiktok">Link TikTok:</label>
            <input type="url" name="tiktok" id="tiktok" placeholder="https://tiktok.com/..." value="{{ $settingsArray['tiktok'] ?? '' }}">
        </div>

        <div class="form-group">
            <label for="google_maps">Link Google Maps:</label>
            <textarea name="google_maps" id="google_maps" placeholder="Embed code Google Maps">{{ $settingsArray['google_maps'] ?? '' }}</textarea>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-success">✅ Salvează Setări</button>
        </div>
    </form>
</div>
@endsection
