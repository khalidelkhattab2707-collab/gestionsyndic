@extends('components.syndic-layout')

@section('title', 'Modifier - ' . $residence->name)
@section('page-title', 'Modifier résidence')
@section('breadcrumb', 'Résidences / Modifier')

@section('content')
<div style="max-width:600px">
    <div class="card" style="padding:24px">
        <form method="POST" action="{{ route('syndic.residences.update', $residence) }}">
            @csrf @method('PUT')
            <div style="margin-bottom:16px">
                <label class="form-label">Nom de la résidence</label>
                <input type="text" name="name" class="form-input" value="{{ old('name', $residence->name) }}" required>
            </div>
            <div style="margin-bottom:16px">
                <label class="form-label">Adresse</label>
                <input type="text" name="address" class="form-input" value="{{ old('address', $residence->address) }}" required>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
                <div>
                    <label class="form-label">Ville</label>
                    <input type="text" name="city" class="form-input" value="{{ old('city', $residence->city) }}" required>
                </div>
                <div>
                    <label class="form-label">Code postal</label>
                    <input type="text" name="postal_code" class="form-input" value="{{ old('postal_code', $residence->postal_code) }}">
                </div>
            </div>
            <div style="margin-bottom:16px">
                <label class="form-label">Nombre total d'appartements</label>
                <input type="number" name="total_apartments" class="form-input" value="{{ old('total_apartments', $residence->total_apartments) }}" required min="1">
            </div>
            <div style="margin-bottom:16px">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-input" rows="3">{{ old('description', $residence->description) }}</textarea>
            </div>
            <div style="margin-bottom:20px">
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
                    <input type="checkbox" name="is_active" value="1" {{ $residence->is_active ? 'checked' : '' }} style="width:16px;height:16px">
                    <span style="font-size:13px;color:#334155">Résidence active</span>
                </label>
            </div>
            <div style="display:flex;gap:12px">
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="{{ route('syndic.residences.show', $residence) }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection