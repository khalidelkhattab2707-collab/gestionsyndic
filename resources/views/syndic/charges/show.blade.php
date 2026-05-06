@extends('components.syndic-layout')

@section('title', $charge->title)
@section('page-title', $charge->title)
@section('breadcrumb', 'Charges')

@section('header-actions')
<div style="display:flex;gap:8px">
    @if($charge->status === 'draft')
        <form method="POST" action="{{ route('syndic.charges.distribute', $charge) }}">
            @csrf
            <button type="submit" class="btn btn-success">Distribuer</button>
        </form>
    @endif
    <a href="{{ route('syndic.charges.edit', $charge) }}" class="btn btn-secondary">Modifier</a>
</div>
@endsection

@section('content')
<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px">
    <div>
        <div class="card" style="padding:20px;margin-bottom:20px">
            <h3 style="font-size:14px;font-weight:700;color:#0F172A;margin-bottom:16px">Informations</h3>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                <div>
                    <p style="font-size:11px;color:#64748B;text-transform:uppercase;margin-bottom:4px">Montant total</p>
                    <p style="font-size:20px;font-weight:700;color:#0F172A">{{ $charge->totalAmountFormatted }}</p>
                </div>
                <div>
                    <p style="font-size:11px;color:#64748B;text-transform:uppercase;margin-bottom:4px">Échéance</p>
                    <p style="font-size:13px;color:#1E293B">{{ $charge->due_date->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p style="font-size:11px;color:#64748B;text-transform:uppercase;margin-bottom:4px">Distribution</p>
                    <p style="font-size:13px;color:#1E293B">{{ $charge->distributionTypeLabel }}</p>
                </div>
                <div>
                    <p style="font-size:11px;color:#64748B;text-transform:uppercase;margin-bottom:4px">Statut</p>
                    <span class="badge badge-{{ $charge->statusColor }}">{{ $charge->statusLabel }}</span>
                </div>
            </div>
            <div style="margin-top:16px">
                <p style="font-size:11px;color:#64748B;text-transform:uppercase;margin-bottom:4px">Période</p>
                <p style="font-size:13px;color:#1E293B">{{ $charge->period_start->format('d/m/Y') }} - {{ $charge->period_end->format('d/m/Y') }}</p>
            </div>
        </div>

        <div class="card" style="padding:20px">
            <h3 style="font-size:14px;font-weight:700;color:#0F172A;margin-bottom:16px">Répartitions</h3>
            @if($charge->repartitions->isEmpty())
                <p style="font-size:13px;color:#94A3B8;text-align:center;padding:20px">Aucune répartition</p>
            @else
            <table style="width:100%;border-collapse:collapse">
                <thead>
                    <tr class="table-head">
                        <th>Copropriétaire</th>
                        <th>Montant dû</th>
                        <th>Payé</th>
                        <th>Solde</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($charge->repartitions as $rep)
                    <tr class="table-row">
                        <td>{{ $rep->coproprietaire->fullName ?? 'N/A' }}</td>
                        <td>{{ $rep->amountDueFormatted }}</td>
                        <td>{{ $rep->amountPaidFormatted }}</td>
                        <td>{{ $rep->balanceFormatted }}</td>
                        <td><span class="badge badge-{{ $rep->statusColor }}">{{ $rep->statusLabel }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>

    <div>
        <div class="card" style="padding:20px;margin-bottom:20px">
            <h3 style="font-size:14px;font-weight:700;color:#0F172A;margin-bottom:16px">Recouvrement</h3>
            <div style="margin-bottom:12px">
                <p style="font-size:12px;color:#64748B">Collecté</p>
                <p style="font-size:20px;font-weight:700;color:#059669">{{ number_format($charge->totalCollected, 2, ',', ' ') }} MAD</p>
            </div>
            <div style="margin-bottom:12px">
                <p style="font-size:12px;color:#64748B">Reste à percevoir</p>
                <p style="font-size:20px;font-weight:700 color:#D97706">{{ number_format($charge->totalRemaining, 2, ',', ' ') }} MAD</p>
            </div>
            <div>
                <p style="font-size:12px;color:#64748B">Taux de recouvrement</p>
                <p style="font-size:20px;font-weight:700">{{ $charge->recoveryRate }}%</p>
                <div style="margin-top:8px;height:6px;background:#E2E8F0;border-radius:99px;overflow:hidden">
                    <div style="height:100%;width:{{ $charge->recoveryRate }}%;background:#059669;border-radius:99px"></div>
                </div>
            </div>
        </div>

        <div class="card" style="padding:20px">
            <h3 style="font-size:14px;font-weight:700;color:#0F172A;margin-bottom:16px">Sous-charges</h3>
            @forelse($charge->sousCharges as $sc)
            <div style="padding:10px 0;border-bottom:1px solid #F1F5F9">
                <div style="display:flex;justify-content:space-between">
                    <span style="font-size:13px">{{ $sc->label }}</span>
                    <span style="font-weight:600">{{ $sc->amountFormatted }}</span>
                </div>
            </div>
            @empty
            <p style="font-size:13px;color:#94A3B8">Aucune sous-charge</p>
            @endforelse
        </div>
    </div>
</div>
@endsection