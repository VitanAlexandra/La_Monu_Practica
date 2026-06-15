@extends('admin.layout')

@section('page-title', 'Editează Item Meniu')

@section('content')
<div class="gallery-form-card">
    <div class="gallery-form-header">
        <div>
            <span class="section-label">Meniu</span>
            <h2>Editează produs</h2>
            <p>Actualizează numele, prețul sau imaginea produsului.</p>
        </div>
    </div>

    <form action="{{ route('admin.menu.update', $menu) }}" method="POST" enctype="multipart/form-data" class="gallery-form" id="menuItemFormEdit">
        @csrf
        @method('PUT')

        <div class="gallery-form-row">
            <div class="form-group">
                <label for="name">Nume produs <span class="required">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name', $menu->name) }}" placeholder="Ex: Friptură de vită" required>
            </div>

            <div class="form-group">
                <label for="price">Preț MDL <span class="required">*</span></label>
                <input type="number" name="price" id="price" step="0.01" value="{{ old('price', $menu->price) }}" placeholder="Ex: 250.00" required>
            </div>
        </div>

        <div class="form-group">
            <label for="description">Descriere</label>
            <textarea name="description" id="description" placeholder="Descriere scurtă produs">{{ old('description', $menu->description) }}</textarea>
        </div>

        @if($menu->image)
            <div class="form-group">
                <label>Imagine actuală</label>
                <div class="current-image-preview">
                    <img src="{{ asset($menu->image) }}" alt="{{ $menu->name }}">
                </div>
            </div>
        @endif

        <div class="form-group">
            <label>Schimbă imagine</label>
            <div class="gallery-dropzone" id="menuImageDropzoneEdit">
                <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp">
                <div class="dropzone-content">
                    <svg class="dropzone-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M12 2l9 5v9c0 6.627-2.985 10-9 10S3 22.627 3 16V7l9-5z"/>
                        <path d="M12 12v6M9 15h6"/>
                    </svg>
                    <div class="dropzone-text">
                        <strong>Selectează imagine sau trage fișierul aici</strong>
                        <p>JPG, PNG, WEBP • max 100MB</p>
                    </div>
                    <div class="dropzone-filename" id="menuSelectedFileNameEdit">Niciun fișier selectat</div>
                </div>
            </div>
            <div class="image-preview" id="menuPreviewEdit"></div>
        </div>

        <div class="form-group form-switch-premium">
            <div class="switch-container">
                <label for="status" class="switch-label">Activ</label>
                <input type="hidden" name="status" value="0">
                <input type="checkbox" name="status" id="status" value="1" @checked(old('status', $menu->status)) class="switch-input">
                <label for="status" class="switch-toggle"></label>
            </div>
        </div>

        <div class="gallery-form-actions">
            <button type="submit" class="btn btn-primary-admin">
                <span class="btn-icon">💾</span>
                Salvează
            </button>
            <a href="{{ route('admin.menu.index') }}" class="btn btn-secondary-admin">Anulează</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
    const editDropzone = document.getElementById('menuImageDropzoneEdit');
    const editInput = document.getElementById('image');
    const editPreview = document.getElementById('menuPreviewEdit');
    const editSelectedFileName = document.getElementById('menuSelectedFileNameEdit');

    function updateEditDropzoneState(file) {
        if (!file) {
            editSelectedFileName.textContent = 'Niciun fișier selectat';
            editDropzone.classList.remove('file-selected');
            return;
        }

        editSelectedFileName.textContent = file.name;
        editDropzone.classList.add('file-selected');
    }

    function isImageFile(file) {
        if (!file) return false;
        if (file.type && file.type.startsWith('image/')) return true;
        return /^.+\.(jpg|jpeg|png|webp|svg|gif)$/i.test(file.name) || file.type === '';
    }

    function handleEditDropzoneFiles(files) {
        const file = files[0];
        if (!file) {
            updateEditDropzoneState(null);
            editPreview.innerHTML = '';
            return;
        }

        updateEditDropzoneState(file);
        if (!isImageFile(file)) {
            editPreview.innerHTML = '<div class="preview-error">Fișier invalid.</div>';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(event) {
            const image = new Image();
            image.onload = function() {
                editPreview.innerHTML = `<div class="preview-card"><img src="${event.target.result}" alt="Preview"></div>`;
            };
            image.onerror = function() {
                editPreview.innerHTML = '<div class="preview-error">Nu s-a putut afișa imaginea selectată.</div>';
            };
            image.src = event.target.result;
        };
        reader.readAsDataURL(file);
    }

    editDropzone.addEventListener('dragover', (event) => {
        event.preventDefault();
        event.stopPropagation();
        editDropzone.classList.add('drag-over');
    }, false);

    editDropzone.addEventListener('dragleave', (event) => {
        event.stopPropagation();
        editDropzone.classList.remove('drag-over');
    }, false);

    editDropzone.addEventListener('drop', (event) => {
        event.preventDefault();
        event.stopPropagation();
        editDropzone.classList.remove('drag-over');
        handleEditDropzoneFiles(event.dataTransfer.files);
    }, false);

    editInput.addEventListener('change', (event) => {
        event.stopPropagation();
        if (event.target && event.target.files && event.target.files.length > 0) {
            handleEditDropzoneFiles(event.target.files);
        }
    }, false);
</script>
@endpush
@endsection
