@extends('components.syndic-layout')

@section('title', 'Modifier - ' . $coproprietaire->fullName)
@section('page-title', 'Modifier copropriétaire')
@section('breadcrumb', 'Copropriétaires / Modifier')

@section('content')
<div style="max-width:600px">
    <div class="card" style="padding:24px">
        <form method="POST" action="{{ route('syndic.coproprietaires.update', $coproprietaire) }}">
            @csrf @method('PUT')
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
                <div>
                    <label class="form-label">Prénom</label>
                    <input type="text" name="first_name" class="form-input" value="{{ old('first_name', $coproprietaire->first_name) }}" required>
                </div>
                <div>
                    <label class="form-label">Nom</label>
                    <input type="text" name="last_name" class="form-input" value="{{ old('last_name', $coproprietaire->last_name) }}" required>
                </div>
            </div>
            <div style="margin-bottom:16px">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-input" value="{{ old('email', $coproprietaire->email) }}" required>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
                <div>
                    <label class="form-label">Téléphone</label>
                    <input type="text" name="phone" class="form-input" value="{{ old('phone', $coproprietaire->phone) }}">
                </div>
                <div>
                    <label class="form-label">CIN / Passeport</label>
                    <input type="text" name="national_id" class="form-input" value="{{ old('national_id', $coproprietaire->national_id) }}">
                </div>
            </div>
            <div style="margin-bottom:16px">
                <label class="form-label">Adresse</label>
                <textarea name="address" class="form-input" rows="2">{{ old('address', $coproprietaire->address) }}</textarea>
            </div>
            <div style="margin-bottom:20px">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-input" rows="2">{{ old('notes', $coproprietaire->notes) }}</textarea>
            </div>
            <div style="display:flex;gap:12px">
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="{{ route('syndic.coproprietaires.show', $coproprietaire) }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection