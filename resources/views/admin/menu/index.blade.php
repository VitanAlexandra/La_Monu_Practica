@extends('admin.layout')

@section('page-title', 'Meniu')

@section('content')
<style>
    .menu-admin-top {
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

    .menu-admin-top-content {
        max-width: 68%;
    }

    .menu-admin-top h2 {
        margin: 0;
        font-size: 30px;
        font-weight: 700;
        color: #3c2b21;
        letter-spacing: -0.03em;
        line-height: 1.05;
    }

    .menu-admin-subtitle {
        margin: 10px 0 0;
        color: #6b5746;
        font-size: 15px;
        line-height: 1.75;
    }

    .add-item-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 12px 20px;
        border-radius: 999px;
        border: 1px solid rgba(118, 92, 73, 0.18);
        background: #6f583f;
        color: #fff;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        box-shadow: 0 10px 22px rgba(82, 58, 40, 0.12);
        transition: transform 0.18s ease, background 0.18s ease, box-shadow 0.18s ease;
    }

    .add-item-btn:hover {
        background: #5e4c39;
        transform: translateY(-1px);
        box-shadow: 0 14px 28px rgba(79, 56, 37, 0.14);
    }

    @media (max-width: 900px) {
        .menu-admin-top {
            flex-direction: column;
            align-items: stretch;
            padding: 20px;
        }

        .menu-admin-top-content {
            max-width: 100%;
        }

        .add-item-btn {
            width: 100%;
        }
    }

    @media (max-width: 600px) {
        .menu-admin-top {
            padding: 18px;
            gap: 16px;
        }

        .menu-admin-top h2 {
            font-size: 26px;
        }

        .menu-admin-subtitle {
            font-size: 14px;
        }
    }
</style>

<div class="menu-admin-top">
    <div class="menu-admin-top-content">
        <h2>Itemi Meniu</h2>
        <p class="menu-admin-subtitle">{{ $items->total() }} produse în listă</p>
    </div>
    <a href="{{ route('admin.menu.create') }}" class="btn btn-primary add-item-btn">
        <i class="fas fa-plus"></i>
        Adaugă item
    </a>
</div>

@if($items->count())
        <div class="menu-card-list">
            @foreach($items as $item)
                <div class="menu-item-card">
                    <div class="menu-item-image">
                        @if($item->image)
                            <img src="{{ asset($item->image) }}" alt="{{ $item->name }}">
                        @else
                            <div class="menu-item-no-image">Fără imagine</div>
                        @endif
                    </div>

                    <div class="menu-item-body">
                        <div class="menu-item-heading">
                            <div class="menu-item-name">{{ $item->name }}</div>
                            <div class="menu-item-price">{{ number_format($item->price, 2) }} MDL</div>
                        </div>

                        <div class="menu-item-footer">
                            <div class="menu-item-status">
                                @if($item->status)
                                    <span class="badge badge-success">Activ</span>
                                @else
                                    <span class="badge badge-danger">Inactiv</span>
                                @endif
                            </div>

                            <div class="menu-item-actions">
                                <a href="{{ route('admin.menu.edit', $item) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i>Editează</a>
                                <form action="{{ route('admin.menu.destroy', $item) }}" method="POST" class="menu-item-delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i>Șterge</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="menu-pagination">
            {{ $items->links('vendor.pagination.admin') }}
        </div>
    @else
        <p class="empty-menu-message">Nu sunt itemi de meniu încă.</p>
    @endif
</div>
@endsection
