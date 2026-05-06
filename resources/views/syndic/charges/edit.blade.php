@extends('components.syndic-layout')

@section('title', 'Modifier - ' . $charge->title)
@section('page-title', 'Modifier charge')
@section('breadcrumb', 'Charges / Modifier')

@section('content')
<div style="max-width:600px">
    <div class="card" style="padding:24px">
        <form method="POST" action="{{ route('syndic.charges.update', $charge) }}">
            @csrf @method('PUT')
            <div style="margin-bottom:16px">
                <label class="form-label">Résidence</label>
                <select name="residence_id" class="form-input" required>
                    @foreach($residences as $res)
                        <option value="{{ $res->id }}" {{ old('residence_id', $charge->residence_id) == $res->id ? 'selected' : '' }}>{{ $res->name }}</option>
                    @endforeach
                </select>
            </div>
            <div style="margin-bottom:16px">
                <label class="form-label">Titre</label>
                <input type="text" name="title" class="form-input" value="{{ old('title', $charge->title) }}" required>
            </div>
            <div style="margin-bottom:16px">
                <label class="form-label">Montant total (MAD)</label>
                <input type="number" name="total_amount" class="form-input" value="{{ old('total_amount', $charge->total_amount) }}" required min="0" step="0.01">
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
                <div>
                    <label class="form-label">Type de distribution</label>
                    <select name="distribution_type" class="form-input" required>
                        <option value="quota" {{ old('distribution_type', $charge->distribution_type) == 'quota' ? 'selected' : '' }}>Par quote-part</option>
                        <option value="equal" {{ old('distribution_type', $charge->distribution_type) == 'equal' ? 'selected' : '' }}>Parts égales</option>
                        <option value="manual" {{ old('distribution_type', $charge->distribution_type) == 'manual' ? 'selected' : '' }}>Manuelle</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Statut</label>
                    <select name="status" class="form-input">
                        <option value="draft" {{ $charge->status == 'draft' ? 'selected' : '' }}>Brouillon</option>
                        <option value="active" {{ $charge->status == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="closed" {{ $charge->status == 'closed' ? 'selected' : '' }}>Clôturée</option>
                    </select>
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
                <div>
                    <label class="form-label">Période début</label>
                    <input type="date" name="period_start" class="form-input" value="{{ old('period_start', $charge->period_start->format('Y-m-d')) }}" required>
                </div>
                <div>
                    <label class="form-label">Période fin</label>
                    <input type="date" name="period_end" class="form-input" value="{{ old('period_end', $charge->period_end->format('Y-m-d')) }}" required>
                </div>
            </div>
            <div style="margin-bottom:16px">
                <label class="form-label">Date d'échéance</label>
                <input type="date" name="due_date" class="form-input" value="{{ old('due_date', $charge->due_date->format('Y-m-d')) }}" required>
            </div>
            <div style="margin-bottom:16px">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-input" rows="3">{{ old('description', $charge->description) }}</textarea>
            </div>
            <div style="display:flex;gap:12px">
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="{{ route('syndic.charges.show', $charge) }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection