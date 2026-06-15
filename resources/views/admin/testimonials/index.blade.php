@extends('admin.layout')

@section('page-title', 'Recenzii Clienți')

@section('content')
<style>
    .testimonial-page-card {
        background: #fff7f0;
        border: 1px solid rgba(190, 152, 110, 0.18);
        border-radius: 24px;
        box-shadow: 0 18px 40px rgba(34, 20, 8, 0.06);
        padding: 22px;
    }

    .testimonial-page-card .card-header {
        padding: 0;
        border: 0;
    }

    .testimonial-page-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 24px;
        padding-bottom: 14px;
        margin-bottom: 14px;
        border-bottom: 1px solid rgba(190, 152, 110, 0.22);
    }

    .testimonial-header-left {
        display: flex;
        flex-direction: column;
        gap: 10px;
        min-width: 0;
    }

    .testimonial-header-action {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        min-width: 180px;
    }

    .section-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 12px;
        border-radius: 999px;
        background: rgba(221, 196, 157, 0.22);
        color: #7a6753;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        max-width: fit-content;
    }

    .testimonial-page-header h2 {
        margin: 0;
        font-size: 24px;
        line-height: 1.08;
        color: #3b2e24;
        letter-spacing: -0.02em;
        max-width: 680px;
    }

    .testimonial-page-subtitle {
        margin: 0;
        color: #6d5c4a;
        font-size: 13px;
        line-height: 1.72;
        max-width: 700px;
    }

    .testimonial-btn-add {
        border-radius: 999px;
        padding: 9px 16px;
        font-size: 13px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        border: 1px solid rgba(170, 129, 79, 0.16);
        background: rgba(227, 204, 170, 0.18);
        color: #4f3f2c;
        box-shadow: 0 8px 18px rgba(45, 28, 15, 0.06);
    }

    .testimonial-btn-add:hover {
        background: rgba(227, 204, 170, 0.28);
    }

    .testimonial-btn-add i {
        color: #5b4734;
    }

    .testimonial-card-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        align-items: stretch;
    }

    .testimonial-card {
        background: #fff8f1;
        border: 1px solid rgba(194, 158, 114, 0.18);
        border-radius: 22px;
        box-shadow: 0 10px 24px rgba(34, 20, 8, 0.05);
        padding: 18px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        min-height: 100%;
    }

    .testimonial-card-header {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .testimonial-card-header h3 {
        margin: 0;
        font-size: 18px;
        line-height: 1.18;
        color: #3c2f25;
        font-weight: 800;
    }

    .testimonial-card-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 0;
    }

    .testimonial-badge-category,
    .testimonial-status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }

    .testimonial-badge-category {
        background: rgba(241, 233, 213, 0.88);
        color: #6f5c48;
        border: 1px solid rgba(209, 170, 114, 0.16);
    }

    .testimonial-status-badge {
        background: rgba(229, 240, 227, 0.92);
        color: #4f6f49;
        border: 1px solid rgba(88, 120, 89, 0.12);
    }

    .testimonial-status-inactive {
        background: rgba(248, 243, 238, 0.9);
        color: #7a6457;
        border-color: rgba(163, 134, 110, 0.14);
    }

    .testimonial-card-body {
        margin: 0;
        color: #5f4f41;
        font-size: 14px;
        line-height: 1.72;
        min-height: 108px;
        display: -webkit-box;
        -webkit-line-clamp: 5;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .testimonial-card-actions {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        align-items: end;
        margin-top: auto;
    }

    .testimonial-card-actions a,
    .testimonial-card-actions button {
        width: 100%;
    }

    .testimonial-card-actions form {
        margin: 0;
    }

    .testimonial-btn-edit,
    .testimonial-btn-delete {
        border-radius: 999px;
        padding: 9px 12px;
        font-size: 13px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
        border: 1px solid transparent;
        text-align: center;
    }

    .testimonial-btn-edit {
        background: rgba(246, 240, 230, 0.95);
        color: #5f4a35;
        border-color: rgba(184, 146, 104, 0.16);
    }

    .testimonial-btn-edit:hover {
        background: rgba(246, 240, 230, 1);
    }

    .testimonial-btn-delete {
        background: rgba(249, 238, 236, 0.95);
        color: #7b3f41;
        border-color: rgba(145, 74, 74, 0.14);
    }

    .testimonial-btn-delete:hover {
        background: rgba(249, 238, 236, 1);
    }

    .testimonial-btn-edit i,
    .testimonial-btn-delete i {
        color: #6e553f;
    }

    .testimonial-card-actions i {
        margin-right: 6px;
    }

    @media (max-width: 1280px) {
        .testimonial-card-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 780px) {
        .testimonial-page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
        }

        .testimonial-header-action {
            justify-content: flex-start;
            width: 100%;
        }

        .testimonial-btn-add {
            width: 100%;
        }

        .testimonial-card-grid {
            grid-template-columns: 1fr;
        }

        .testimonial-card {
            padding: 16px;
        }

        .testimonial-card-actions {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .testimonial-card-body {
            -webkit-line-clamp: 4;
        }
    }

    @media (max-width: 520px) {
        .testimonial-card-actions {
            grid-template-columns: 1fr;
        }
    }
</style>
<div class="card testimonial-page-card">
    <div class="card-header">
        <div class="testimonial-page-header">
            <div class="testimonial-header-left">
                <div class="section-pill">Recenzii Premium</div>
                <h2>Gestionare recenzii clienți</h2>
                <p class="testimonial-page-subtitle">Adaugă, editează și organizează recenziile clienților într-un registru premium, potrivit pentru atmosfera La Monu.</p>
            </div>
            <div class="testimonial-header-action">
                <a href="{{ route('admin.testimonials.create') }}" class="btn testimonial-btn-add"><i class="fas fa-plus"></i> Adaugă recenzie</a>
            </div>
        </div>
    </div>

    @if($testimonials->count())
        <div class="testimonial-card-grid">
            @foreach($testimonials as $testimonial)
                <article class="testimonial-card">
                    <div class="testimonial-card-header">
                        <div>
                            <h3>{{ $testimonial->name }}</h3>
                            <div class="testimonial-card-meta">
                                <span class="badge testimonial-badge-category">{{ $testimonial->event_type ?? 'Altul' }}</span>
                                <span class="badge testimonial-status-badge {{ $testimonial->status ? 'testimonial-status-active' : 'testimonial-status-inactive' }}">
                                    {{ $testimonial->status ? 'Activ' : 'Inactiv' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <p class="testimonial-card-body">{{ Str::limit($testimonial->text, 220) }}</p>

                    <div class="testimonial-card-actions">
                        <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="btn testimonial-btn-edit"><i class="fas fa-edit"></i>Editează</a>
                        <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn testimonial-btn-delete" onclick="return confirm('Ești sigur că vrei să ștergi această recenzie?')"><i class="fas fa-trash-alt"></i>Șterge</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="pagination">
            {{ $testimonials->links() }}
        </div>
    @else
        <div class="gallery-empty-card">
            <h3>Momentan nu există recenzii</h3>
            <p>Adaugă prima recenzie pentru a păstra un registru elegant și rafinat al experiențelor clienților.</p>
        </div>
    @endif
</div>
@endsection
