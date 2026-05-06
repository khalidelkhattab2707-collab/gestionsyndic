@extends('components.syndic-layout')

@section('title', 'Nouveau paiement')
@section('page-title', 'Nouveau paiement')
@section('breadcrumb', 'Paiements / Créer')

@section('content')
<div style="max-width:600px">
    <div class="card" style="padding:24px">
        <form method="POST" action="{{ route('syndic.paiements.store') }}">
            @csrf
            <div style="margin-bottom:16px">
                <label class="form-label">Copropriétaire</label>
                <select name="coproprietaire_id" class="form-input" id="copro-select" required>
                    <option value="">Sélectionner...</option>
                </select>
            </div>
            <div style="margin-bottom:16px">
                <label class="form-label">Charge / Répartition</label>
                <select name="charge_coproprietaire_id" class="form-input" id="repartition-select" required>
                    <option value="">Sélectionner d'abord un copropriétaire...</option>
                </select>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
                <div>
                    <label class="form-label">Montant (MAD)</label>
                    <input type="number" name="amount_paid" class="form-input" value="{{ old('amount_paid') }}" required min="0" step="0.01">
                </div>
                <div>
                    <label class="form-label">Date de paiement</label>
                    <input type="date" name="payment_date" class="form-input" value="{{ old('payment_date', now()->format('Y-m-d')) }}" required>
                </div>
            </div>
            <div style="margin-bottom:16px">
                <label class="form-label">Méthode de paiement</label>
                <select name="payment_method" class="form-input" required>
                    <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Espèces</option>
                    <option value="virement" {{ old('payment_method') == 'virement' ? 'selected' : '' }}>Virement bancaire</option>
                    <option value="cheque" {{ old('payment_method') == 'cheque' ? 'selected' : '' }}>Chèque</option>
                    <option value="en_ligne" {{ old('payment_method') == 'en_ligne' ? 'selected' : '' }}>Paiement en ligne</option>
                </select>
            </div>
            <div style="margin-bottom:16px">
                <label class="form-label">Référence</label>
                <input type="text" name="reference" class="form-input" value="{{ old('reference') }}" placeholder="N° chèque, virement...">
            </div>
            <div style="margin-bottom:20px">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-input" rows="2">{{ old('notes') }}</textarea>
            </div>
            <div style="display:flex;gap:12px">
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="{{ route('syndic.paiements.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection