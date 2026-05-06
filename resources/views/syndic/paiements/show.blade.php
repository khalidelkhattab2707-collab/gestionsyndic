@extends('components.syndic-layout')

@section('title', 'Paiement - ' . $paiement->receipt_number)
@section('page-title', 'Paiement')
@section('breadcrumb', 'Paiements')

@section('content')
<div style="max-width:600px">
    <div class="card" style="padding:24px">
        <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:24px">
            <div>
                <h2 style="font-size:20px;font-weight:800;color:#0F172A;margin-bottom:4px">Reçu de paiement</h2>
                <p style="font-size:14px;color:#64748B">{{ $paiement->receipt_number }}</p>
            </div>
            <span class="badge badge-green">Confirmé</span>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:24px">
            <div>
                <p style="font-size:11px;color:#64748B;text-transform:uppercase;margin-bottom:4px">Copropriétaire</p>
                <p style="font-size:14px;font-weight:600">{{ $paiement->coproprietaire->fullName ?? 'N/A' }}</p>
            </div>
            <div>
                <p style="font-size:11px;color:#64748B;text-transform:uppercase;margin-bottom:4px">Charge</p>
                <p style="font-size:14px;font-weight:600">{{ $paiement->chargeCoproprietaire->charge->title ?? 'N/A' }}</p>
            </div>
            <div>
                <p style="font-size:11px;color:#64748B;text-transform:uppercase;margin-bottom:4px">Montant payé</p>
                <p style="font-size:24px;font-weight:800;color:#059669">{{ $paiement->amountPaidFormatted }}</p>
            </div>
            <div>
                <p style="font-size:11px;color:#64748B;text-transform:uppercase;margin-bottom:4px">Date</p>
                <p style="font-size:14px;font-weight:600">{{ $paiement->payment_date->format('d/m/Y') }}</p>
            </div>
            <div>
                <p style="font-size:11px;color:#64748B;text-transform:uppercase;margin-bottom:4px">Méthode</p>
                <p style="font-size:14px">{{ $paiement->paymentMethodLabel }}</p>
            </div>
            <div>
                <p style="font-size:11px;color:#64748B;text-transform:uppercase;margin-bottom:4px">Référence</p>
                <p style="font-size:14px">{{ $paiement->reference ?? '-' }}</p>
            </div>
        </div>

        @if($paiement->notes)
        <div style="padding:16px;background:#F8FAFC;border-radius:12px">
            <p style="font-size:11px;color:#64748B;text-transform:uppercase;margin-bottom:4px">Notes</p>
            <p style="font-size:13px">{{ $paiement->notes }}</p>
        </div>
        @endif

        <div style="margin-top:24px;display:flex;gap:12px">
            <a href="{{ route('syndic.paiements.index') }}" class="btn btn-secondary">Retour</a>
        </div>
    </div>
</div>
@endsection