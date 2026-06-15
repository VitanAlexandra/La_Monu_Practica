@extends('admin.layout')

@section('page-title', 'Galerie')

@section('content')
<style>
    .gallery-admin-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 24px;
        padding: 24px 28px;
        border: 1px solid #e7dcd1;
        border-radius: 22px;
        background: #fcf4e7;
        box-shadow: 0 16px 32px rgba(94, 68, 47, 0.07);
        margin-bottom: 24px;
    }

    .gallery-admin-top div {
        max-width: 68%;
    }

    .gallery-admin-top h2 {
        margin: 0;
        font-size: 30px;
        font-weight: 700;
        line-height: 1.05;
        color: #3c2b21;
        letter-spacing: -0.03em;
    }

    .gallery-admin-subtitle {
        margin: 10px 0 0;
        color: #6b5746;
        font-size: 15px;
        line-height: 1.75;
        max-width: 720px;
    }

    .gallery-admin-top .btn-primary-admin {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 12px 20px;
        border-radius: 999px;
        border: 1px solid rgba(118, 92, 73, 0.18);
        background: #6f583f;
        color: white;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        box-shadow: 0 10px 22px rgba(82, 58, 40, 0.12);
        transition: transform 0.18s ease, background 0.18s ease, box-shadow 0.18s ease;
    }

    .gallery-admin-top .btn-primary-admin:hover {
        background: #5e4c39;
        transform: translateY(-1px);
        box-shadow: 0 14px 28px rgba(79, 56, 37, 0.14);
    }

    @media (max-width: 900px) {
        .gallery-admin-top {
            flex-direction: column;
            align-items: stretch;
            padding: 20px;
        }

        .gallery-admin-top div {
            max-width: 100%;
        }

        .gallery-admin-top .btn-primary-admin {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 600px) {
        .gallery-admin-top {
            padding: 18px;
            gap: 16px;
        }

        .gallery-admin-top h2 {
            font-size: 26px;
        }

        .gallery-admin-subtitle {
            font-size: 14px;
            line-height: 1.7;
        }
    }
</style>

<div class="gallery-admin-top">
    <div>
        <h2>Galerie</h2>
        <p class="gallery-admin-subtitle">O pagină de galerie rafinată pentru imagini elegante. Adaugă și gestionează conținutul vizual într-un mod profesional și compact.</p>
    </div>
    <a href="{{ route('admin.gallery.create') }}" class="btn btn-primary-admin">
        <i class="fas fa-plus"></i>
        Adaugă imagine
    </a>
</div>

@if($galleries->count())
    <div class="gallery-admin-grid">
        @foreach($galleries as $gallery)
            <article class="gallery-card">
                <div class="gallery-card-image">
                    <img src="{{ asset($gallery->image) }}" alt="{{ $gallery->title }}">
                </div>
                <div class="gallery-card-body">
                    <div class="gallery-card-tag">{{ $gallery->category->name ?? 'N/A' }}</div>
                    <h3>{{ $gallery->title }}</h3>
                    <div class="gallery-card-status">
                        <span class="status-dot {{ $gallery->status ? 'status-active' : 'status-inactive' }}"></span>
                        <span>{{ $gallery->status ? 'Activ' : 'Inactiv' }}</span>
                    </div>
                </div>
                <div class="gallery-card-actions">
                    <a href="{{ route('admin.gallery.edit', $gallery) }}" class="btn btn-secondary-admin btn-sm">Editează</a>
                    <form action="{{ route('admin.gallery.destroy', $gallery) }}" method="POST" onsubmit="return confirm('Sigur vrei să ștergi această imagine?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger-admin btn-sm">Șterge</button>
                    </form>
                </div>
            </article>
        @endforeach
    </div>

    <div class="pagination">
        {{ $galleries->links('vendor.pagination.admin') }}
    </div>
@else
    <div class="gallery-empty-card">
        <h3>Galeria este goală</h3>
        <p>Adaugă prima imagine pentru a vedea conținutul afișat automat pe site.</p>
        <a href="{{ route('admin.gallery.create') }}" class="btn btn-primary-admin">Adaugă imagine</a>
    </div>
@endif
@endsection
