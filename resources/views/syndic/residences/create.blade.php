@extends('components.syndic-layout')

@section('title', 'Nouvelle résidence')
@section('page-title', 'Nouvelle résidence')
@section('breadcrumb', 'Résidences / Créer')

@section('content')
<div style="max-width:600px">
    <div class="card" style="padding:24px">
        <form method="POST" action="{{ route('syndic.residences.store') }}">
            @csrf
            <div style="margin-bottom:16px">
                <label class="form-label">Nom de la résidence</label>
                <input type="text" name="name" class="form-input" value="{{ old('name') }}" required placeholder="Résidence Les Jardins">
            </div>
            <div style="margin-bottom:16px">
                <label class="form-label">Adresse</label>
                <input type="text" name="address" class="form-input" value="{{ old('address') }}" required placeholder="123 Boulevard Mohammed V">
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
                <div>
                    <label class="form-label">Ville</label>
                    <input type="text" name="city" class="form-input" value="{{ old('city') }}" required placeholder="Casablanca">
                </div>
                <div>
                    <label class="form-label">Code postal</label>
                    <input type="text" name="postal_code" class="form-input" value="{{ old('postal_code') }}" placeholder="20250">
                </div>
            </div>
            <div style="margin-bottom:16px">
                <label class="form-label">Nombre total d'appartements</label>
                <input type="number" name="total_apartments" class="form-input" value="{{ old('total_apartments') }}" required min="1">
            </div>
            <div style="margin-bottom:16px">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-input" rows="3" placeholder="Description optionnelle...">{{ old('description') }}</textarea>
            </div>
            <div style="margin-bottom:20px">
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
                    <input type="checkbox" name="is_active" value="1" checked style="width:16px;height:16px">
                    <span style="font-size:13px;color:#334155">Résidence active</span>
                </label>
            </div>
            <div style="display:flex;gap:12px">
                <button type="submit" class="btn btn-primary">Créer la résidence</button>
                <a href="{{ route('syndic.residences.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection