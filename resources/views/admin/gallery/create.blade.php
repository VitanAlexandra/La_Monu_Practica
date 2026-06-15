@extends('admin.layout')

@section('page-title', 'Adaug Imagine - Galerie')

@section('content')
<div class="gallery-form-card">
    <div class="gallery-form-header">
        <div>
            <span class="section-label">Galerie</span>
            <h2>Adaugă imagine nouă</h2>
            <p>Alege o imagine, selectează categoria și public-o imediat în galeria de pe site.</p>
        </div>
    </div>

    <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" class="gallery-form" id="galleryFormCreate">
        @csrf

        <div class="gallery-form-row">
            <div class="form-group">
                <label for="title">Titlu imagine <span class="optional">(opțional)</span></label>
                <input type="text" name="title" id="title" value="{{ old('title') }}" placeholder="Ex: Decor masă principală">
            </div>

            <div class="form-group">
                <label for="category_id">Categorie <span class="required">*</span></label>
                <select name="category_id" id="category_id" required>
                    <option value="">Selectează categorie</option>
                    @forelse($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
                    @empty
                        <option value="" disabled>Nu există categorii disponibile</option>
                    @endforelse
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>Imagine <span class="required">*</span></label>
            <div class="gallery-dropzone" id="galleryDropzone">
                <input type="file" name="image" id="image" accept="image/*" required style="display: none;">
                <div class="dropzone-content">
                    <svg class="dropzone-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M12 2l9 5v9c0 6.627-2.985 10-9 10S3 22.627 3 16V7l9-5z"/>
                        <path d="M12 12v6M9 15h6"/>
                    </svg>
                    <div class="dropzone-text">
                        <strong>Trage imaginea aici sau click pentru a selecta</strong>
                        <p>JPG, PNG, WEBP • max 100MB</p>
                    </div>
                    <div class="dropzone-filename" id="gallerySelectedFileName">Niciun fișier selectat</div>
                </div>
            </div>
            <div class="image-preview" id="galleryPreview"></div>
        </div>

        <div class="form-group form-switch-premium">
            <div class="switch-container">
                <label for="status" class="switch-label">Activ</label>
                <input type="hidden" name="status" value="0">
                <input type="checkbox" name="status" id="status" value="1" @checked(old('status', 1)) class="switch-input">
                <label for="status" class="switch-toggle"></label>
            </div>
        </div>

        <div class="gallery-form-actions">
            <button type="submit" class="btn btn-primary-admin">
                <span class="btn-icon">💾</span>
                Salvează
            </button>
            <a href="{{ route('admin.gallery.index') }}" class="btn btn-secondary-admin">Anulează</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
    const dropzoneCreate = document.getElementById('galleryDropzone');
    const inputCreate = document.getElementById('image');
    const previewCreate = document.getElementById('galleryPreview');
    const selectedFileNameCreate = document.getElementById('gallerySelectedFileName');

    function updateDropzoneState(file) {
        if (!file) {
            selectedFileNameCreate.textContent = 'Niciun fișier selectat';
            dropzoneCreate.classList.remove('file-selected');
            return;
        }

        selectedFileNameCreate.textContent = file.name;
        dropzoneCreate.classList.add('file-selected');
    }

    function isImageFile(file) {
        if (!file) return false;
        if (file.type && file.type.startsWith('image/')) return true;
        return /^.+\.(jpg|jpeg|png|webp|svg|gif)$/i.test(file.name) || file.type === '';
    }

    function handleDropzoneFiles(files, previewTarget) {
        const file = files[0];
        if (!file) {
            updateDropzoneState(null);
            previewTarget.innerHTML = '';
            return;
        }

        updateDropzoneState(file);
        if (!isImageFile(file)) {
            previewTarget.innerHTML = '<div class="preview-error">Fișier invalid.</div>';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(event) {
            const image = new Image();
            image.onload = function() {
                previewTarget.innerHTML = `<div class="preview-card"><img src="${event.target.result}" alt="Preview"></div>`;
            };
            image.onerror = function() {
                previewTarget.innerHTML = '<div class="preview-error">Nu s-a putut afișa imaginea selectată.</div>';
            };
            image.src = event.target.result;
        };
        reader.readAsDataURL(file);
    }

    dropzoneCreate.addEventListener('click', (event) => {
        event.stopPropagation();
        inputCreate.click();
    }, false);

    dropzoneCreate.addEventListener('dragover', (event) => {
        event.preventDefault();
        event.stopPropagation();
        dropzoneCreate.classList.add('drag-over');
    }, false);

    dropzoneCreate.addEventListener('dragleave', (event) => {
        event.stopPropagation();
        dropzoneCreate.classList.remove('drag-over');
    }, false);

    dropzoneCreate.addEventListener('drop', (event) => {
        event.preventDefault();
        event.stopPropagation();
        dropzoneCreate.classList.remove('drag-over');
        handleDropzoneFiles(event.dataTransfer.files, previewCreate);
    }, false);

    inputCreate.addEventListener('change', (event) => {
        event.stopPropagation();
        if (event.target && event.target.files && event.target.files.length > 0) {
            handleDropzoneFiles(event.target.files, previewCreate);
        }
    }, false);
</script>
@endpush
@endsection
