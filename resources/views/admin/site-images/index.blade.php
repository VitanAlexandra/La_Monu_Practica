@extends('admin.layout')

@push('head')
    <link rel="stylesheet" href="{{ asset('admin/custom-site-images.css') }}">
@endpush

@section('page-title', 'Imagini site')

@section('content')
<div class="site-images-page">
    <div class="site-images-panel">
        <div class="site-images-header">
            <div>
                <h2 class="site-images-title">Imagini site</h2>
                <p class="site-images-subtitle">Actualizează imaginile hero pentru paginile principale fără a modifica codul.</p>
            </div>
        </div>

        <form action="{{ route('admin.site-images.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="site-images-grid">
                @foreach ($imageKeys as $key => $label)
                    @php
                        $image = $siteImages->get($key);
                        $previewUrl = $image && $image->image_path
                            ? asset('storage/' . $image->image_path)
                            : asset($fallbackImages[$key]);
                        $currentFilename = $image && $image->image_path ? basename($image->image_path) : 'Niciun fișier încărcat';
                    @endphp

                    <div class="site-image-card">
                        <div class="site-image-card-header">
                            <h3>{{ $label }}</h3>
                            <span>Hero principal</span>
                        </div>

                        <div class="site-image-preview">
                            <img src="{{ $previewUrl }}" alt="{{ $label }}" loading="lazy">
                        </div>

                        <div class="site-image-actions-row">
                            <label for="image_{{ $key }}" class="site-image-upload">
                                Schimbă imaginea
                                <input type="file" name="images[{{ $key }}]" id="image_{{ $key }}" accept="image/*">
                            </label>
                            <span class="site-image-filename" id="filename_{{ $key }}">{{ $currentFilename }}</span>
                        </div>

                        <p class="site-image-help">JPG, PNG sau WEBP recomandat. Imagine lată, calitate bună.</p>
                    </div>
                @endforeach
            </div>

            <div class="site-images-actions">
                <button type="submit" class="site-images-save">Salvează modificările</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.site-image-upload input[type=file]').forEach(function (input) {
            input.addEventListener('change', function () {
                var filenameSpan = document.getElementById('filename_' + this.id.replace('image_', ''));
                if (!filenameSpan) return;

                if (this.files && this.files.length > 0) {
                    filenameSpan.textContent = this.files[0].name;
                } else {
                    filenameSpan.textContent = 'Niciun fișier selectat';
                }
            });
        });
    });
</script>
@endpush
