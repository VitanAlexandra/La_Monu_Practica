@extends('admin.layout')

@section('page-title', 'Detaliu Rezervare')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Detalii Rezervare</h2>
    </div>

    <div class="card-body" style="padding:24px;">
        <p><strong>Nume:</strong> {{ $reservation->name }}</p>
        <p><strong>Email:</strong> {{ $reservation->email }}</p>
        <p><strong>Telefon:</strong> {{ $reservation->phone }}</p>
        <p><strong>Eveniment:</strong> {{ $reservation->eventType?->name ?? '-' }}</p>
        <p><strong>Invitați:</strong> {{ $reservation->guests ?? '-' }}</p>
        <p><strong>Data eveniment:</strong> {{ $reservation->date ? \Carbon\Carbon::parse($reservation->date)->format('d.m.Y') : '-' }}</p>
        <p><strong>Mesaj:</strong><br>{{ $reservation->message ?? '-' }}</p>
        <p><strong>Status:</strong> {{ $reservation->status }}</p>
        <p><strong>Data cererii:</strong> {{ $reservation->created_at->format('d.m.Y H:i') }}</p>

        <div style="margin-top:18px; display:flex; gap:10px;">
            <a href="{{ route('admin.reservations.edit', $reservation) }}" class="btn btn-warning">Editează</a>
            <form action="{{ route('admin.reservations.destroy', $reservation) }}" method="POST" onsubmit="return confirm('Ești sigur?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger" type="submit">Șterge</button>
            </form>
            <a href="{{ route('admin.reservations.index') }}" class="btn btn-secondary">Înapoi</a>
        </div>
    </div>
</div>
@endsection
