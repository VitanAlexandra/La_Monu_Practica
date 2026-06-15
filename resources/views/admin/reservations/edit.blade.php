@extends('admin.layout')

@section('page-title', 'Editează Rezervare')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Editează Rezervare</h2>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.reservations.update', $reservation) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px;">
                <div>
                    <label>Nume</label>
                    <input name="name" value="{{ old('name', $reservation->name) }}" class="form-control">
                </div>
                <div>
                    <label>Email</label>
                    <input name="email" value="{{ old('email', $reservation->email) }}" class="form-control">
                </div>
                <div>
                    <label>Telefon</label>
                    <input name="phone" value="{{ old('phone', $reservation->phone) }}" class="form-control">
                </div>
                <div>
                    <label>Invitați</label>
                    <input name="guests" value="{{ old('guests', $reservation->guests) }}" class="form-control">
                </div>
                <div>
                    <label>Tip Eveniment</label>
                    <select name="event_type_id" class="form-control">
                        <option value="">-- Alege --</option>
                        @foreach($eventTypes as $et)
                            <option value="{{ $et->id }}" @selected($reservation->event_type_id == $et->id)>{{ $et->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Data Eveniment</label>
                    <input name="date" value="{{ old('date', $reservation->date) }}" class="form-control" type="date">
                </div>
            </div>

            <div style="margin-top:12px;">
                <label>Mesaj</label>
                <textarea name="message" class="form-control">{{ old('message', $reservation->message) }}</textarea>
            </div>

            <div style="margin-top:12px;">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="nouă" @selected($reservation->status=='nouă')>Nouă</option>
                    <option value="contactat" @selected($reservation->status=='contactat')>Contactată</option>
                    <option value="confirmată" @selected($reservation->status=='confirmată')>Confirmată</option>
                    <option value="anulată" @selected($reservation->status=='anulată')>Anulată</option>
                </select>
            </div>

            <div style="margin-top:16px; display:flex; gap:8px;">
                <button class="btn btn-primary" type="submit">Salvează</button>
                <a href="{{ route('admin.reservations.index') }}" class="btn btn-secondary">Anulează</a>
            </div>
        </form>
    </div>
</div>
@endsection
