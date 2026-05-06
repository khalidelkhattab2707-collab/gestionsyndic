@extends('components.syndic-layout')

@section('title', 'Paiements')
@section('page-title', 'Paiements')
@section('breadcrumb', 'Finances')

@section('header-actions')
<a href="{{ route('syndic.paiements.create') }}" class="btn btn-primary">
    <svg style="width:15px;height:15px" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
    Nouveau paiement
</a>
@endsection

@section('content')
<div class="card" style="padding:20px">
    @if($paiements->isEmpty())
        <div style="text-align:center;padding:40px">
            <p style="font-size:14px;color:#64748B;margin-bottom:16px">Aucun paiement trouvé.</p>
            <a href="{{ route('syndic.paiements.create') }}" class="btn btn-primary">Enregistrer</a>
        </div>
    @else
    <table style="width:100%;border-collapse:collapse">
        <thead>
            <tr class="table-head">
                <th>N° Reçu</th>
                <th>Copropriétaire</th>
                <th>Charge</th>
                <th>Montant</th>
                <th>Date</th>
                <th>Méthode</th>
                <th style="text-align:right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($paiements as $p)
            <tr class="table-row">
                <td><span style="font-weight:600">{{ $p->receipt_number ?? '-' }}</span></td>
                <td>{{ $p->coproprietaire->fullName ?? 'N/A' }}</td>
                <td>{{ $p->chargeCoproprietaire->charge->title ?? 'N/A' }}</td>
                <td><span style="font-weight:700;color:#059669">{{ number_format($p->amount_paid, 2, ',', ' ') }} MAD</span></td>
                <td>{{ $p->payment_date->format('d/m/Y') }}</td>
                <td><span class="badge badge-blue">{{ $p->paymentMethodLabel }}</span></td>
                <td style="text-align:right">
                    <a href="{{ route('syndic.paiements.show', $p) }}" class="btn btn-secondary" style="padding:6px 12px">Voir</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div style="margin-top:16px">{{ $paiements->links() }}</div>
    @endif
</div>
@endsection