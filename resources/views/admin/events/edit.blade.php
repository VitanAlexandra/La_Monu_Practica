@extends('admin.layout')

@section('page-title', 'Editează Eveniment')

@section('content')
<div class="card" style="background: #F9F3E8; border: 1px solid #E8DCC8; box-shadow: 0 12px 40px rgba(0,0,0,0.04);">
    <style>
        .service-form-header {
            color: #6B4F36;
            margin-bottom: 24px;
            font-size: 28px;
            letter-spacing: 0.02em;
        }

        .service-form {
            display: grid;
            gap: 20px;
        }

        .service-form-row {
            display: grid;
            gap: 8px;
        }

        .service-form-row label {
            font-weight: 600;
            color: #5E452E;
            font-size: 14px;
        }

        .service-form-row input[type="text"],
        .service-form-row input[type="number"],
        .service-form-row textarea {
            width: 100%;
            border: 1px solid #DAC9B5;
            border-radius: 12px;
            background: #FFF8F0;
            color: #4A3A2D;
            padding: 14px 16px;
            font-size: 14px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .service-form-row input[type="text"]:focus,
        .service-form-row input[type="number"]:focus,
        .service-form-row textarea:focus {
            outline: none;
            border-color: #B99E80;
            box-shadow: 0 0 0 4px rgba(217, 186, 152, 0.18);
        }

        .service-form-row textarea {
            min-height: 120px;
            resize: vertical;
        }

        .upload-card {
            border: 1px dashed #D4B483;
            border-radius: 16px;
            background: rgba(250, 244, 237, 0.9);
            padding: 24px 20px;
            display: grid;
            gap: 12px;
            text-align: center;
            cursor: pointer;
            transition: background 0.2s ease, border-color 0.2s ease;
        }

        .upload-card:hover {
            background: #FBF1E6;
            border-color: #C9A978;
        }

        .upload-card-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #F4E2CC;
            color: #8C6A4F;
            font-size: 18px;
        }

        .upload-card-title {
            font-size: 15px;
            color: #5E442F;
            font-weight: 600;
        }

        .upload-card-hint {
            font-size: 13px;
            color: #8B7460;
        }

        .upload-card input[type="file"] {
            display: none;
        }

        .image-upload-preview {
            display: none;
            justify-content: center;
            margin-top: 12px;
        }

        .image-upload-preview img {
            max-width: 140px;
            max-height: 140px;
            border-radius: 14px;
            object-fit: cover;
            border: 1px solid #E1C9B0;
        }

        .toggle-switch {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            border: 1px solid #DAC9B5;
            border-radius: 14px;
            background: #FFF8F0;
            justify-content: space-between;
        }

        .toggle-switch label {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #5E452E;
            font-weight: 600;
        }

        .switch {
            position: relative;
            display: inline-block;
            width: 44px;
            height: 24px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #D7B99B;
            border-radius: 999px;
            transition: 0.3s;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            border-radius: 50%;
            transition: 0.3s;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .switch input:checked + .slider {
            background-color: #C79A6D;
        }

        .switch input:checked + .slider:before {
            transform: translateX(20px);
        }

        .button-row {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            justify-content: flex-start;
            margin-top: 6px;
        }

        .button-save,
        .button-cancel {
            border-radius: 16px;
            padding: 12px 36px;
            font-size: 15px;
            font-weight: 600;
            min-width: 140px;
            height: 50px;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .button-save {
            background: linear-gradient(135deg, #D8B77A 0%, #C4A163 100%);
            color: #FFFFFF;
            border: none;
            box-shadow: 0 12px 28px rgba(216, 183, 122, 0.22);
        }

        .button-save:hover {
            background: linear-gradient(135deg, #E5C490 0%, #D1B878 100%);
            transform: translateY(-2px);
            box-shadow: 0 16px 36px rgba(216, 183, 122, 0.28);
        }

        .button-save:active {
            transform: translateY(0px);
            box-shadow: 0 8px 20px rgba(216, 183, 122, 0.18);
        }

        .button-cancel {
            background: rgba(255, 255, 255, 0.96);
            color: #7A624B;
            border: 1.5px solid #D8B77A;
            box-shadow: 0 8px 20px rgba(122, 98, 75, 0.08);
        }

        .button-cancel:hover {
            background: #F9F5F0;
            border-color: #C4A163;
            color: #5A4535;
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(122, 98, 75, 0.12);
        }

        .button-cancel:active {
            transform: translateY(0px);
            box-shadow: 0 6px 16px rgba(122, 98, 75, 0.08);
        }
    </style>
    <h2 class="service-form-header">Editează Tip de Eveniment</h2>

    <form action="{{ route('admin.events.update', $eventType) }}" method="POST" enctype="multipart/form-data" class="service-form">
        @csrf
        @method('PUT')

        <div class="service-form-row">
            <label for="name">Denumire</label>
            <input type="text" name="name" id="name" value="{{ old('name', $eventType->name) }}" required>
        </div>

        <div class="service-form-row">
            <label for="description">Descriere</label>
            <textarea name="description" id="description">{{ old('description', $eventType->description) }}</textarea>
        </div>

        <div class="service-form-row">
            <label>Imagine eveniment</label>
            <label class="upload-card" for="image">
                <span class="upload-card-icon">📷</span>
                <span class="upload-card-title">Alege imaginea evenimentului</span>
                <span class="upload-card-hint">JPG, PNG, WEBP, SVG</span>
                <input type="file" name="image" id="image" accept="image/png,image/jpeg,image/webp,image/svg+xml" />
            </label>

            @if($eventType->image_path)
                <div class="image-upload-preview" id="image_preview_container">
                    <img id="image_preview" src="{{ asset($eventType->image_path) }}" alt="Imagine curentă eveniment">
                </div>
                <div class="service-form-row">
                    <label class="toggle-switch" style="width: auto;">
                        <span>Șterge imaginea curentă</span>
                        <label class="switch">
                            <input type="checkbox" name="remove_image" value="1">
                            <span class="slider"></span>
                        </label>
                    </label>
                </div>
            @else
                <div class="image-upload-preview" id="image_preview_container" style="display: none;">
                    <img id="image_preview" alt="Previzualizare imagine eveniment">
                </div>
            @endif
        </div>

        <div class="service-form-row">
            <label for="sort_order">Ordine afișare</label>
            <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $eventType->sort_order) }}" min="0">
        </div>

        <input type="hidden" name="status" value="0">
        <div class="service-form-row">
            <div class="toggle-switch">
                <label for="status">Activ</label>
                <label class="switch">
                    <input type="checkbox" name="status" id="status" value="1" @if(old('status', $eventType->status)) checked @endif>
                    <span class="slider"></span>
                </label>
            </div>
        </div>

        <div class="button-row">
            <button type="submit" class="button-save">Salvează</button>
            <a href="{{ route('admin.events.index') }}" class="button-cancel">Anulează</a>
        </div>
    </form>

    <script>
        const imageInputEdit = document.getElementById('image');
        const imagePreviewEdit = document.getElementById('image_preview');
        const imagePreviewContainerEdit = document.getElementById('image_preview_container');

        if (imageInputEdit) {
            imageInputEdit.addEventListener('change', function () {
                const file = this.files[0];
                if (!file) {
                    @if(!$eventType->image_path)
                        imagePreviewContainerEdit.style.display = 'none';
                        imagePreviewEdit.src = '';
                    @endif
                    return;
                }
                imagePreviewEdit.src = URL.createObjectURL(file);
                imagePreviewContainerEdit.style.display = 'flex';
            });
        }
    </script>
</div>
@endsection
