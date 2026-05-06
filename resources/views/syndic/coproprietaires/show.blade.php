@extends('components.syndic-layout')

@section('title', $coproprietaire->fullName)
@section('page-title', $coproprietaire->fullName)
@section('breadcrumb', 'Copropriétaires')

@section('header-actions')
<a href="{{ route('syndic.coproprietaires.edit', $coproprietaire) }}" class="btn btn-secondary">Modifier</a>
@endsection

@section('content')
<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px">
    <div>
        <div class="card" style="padding:20px;margin-bottom:20px">
            <h3 style="font-size:14px;font-weight:700;color:#0F172A;margin-bottom:16px">Informations</h3>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                <div>
                    <p style="font-size:11px;color:#64748B;text-transform:uppercase;margin-bottom:4px">Email</p>
                    <p style="font-size:13px;color:#1E293B">{{ $coproprietaire->email }}</p>
                </div>
                <div>
                    <p style="font-size:11px;color:#64748B;text-transform:uppercase;margin-bottom:4px">Téléphone</p>
                    <p style="font-size:13px;color:#1E293B">{{ $coproprietaire->phone ?? '-' }}</p>
                </div>
                <div>
                    <p style="font-size:11px;color:#64748B;text-transform:uppercase;margin-bottom:4px">CIN</p>
                    <p style="font-size:13px;color:#1E293B">{{ $coproprietaire->national_id ?? '-' }}</p>
                </div>
                <div>
                    <p style="font-size:11px;color:#64748B;text-transform:uppercase;margin-bottom:4px">Appartements</p>
                    <p style="font-size:13px;color:#1E293B">{{ $coproprietaire->apartments->count() }}</p>
                </div>
            </div>
        </div>

        <div class="card" style="padding:20px">
            <h3 style="font-size:14px;font-weight:700;color:#0F172A;margin-bottom:16px">Mes appartements</h3>
            @forelse($coproprietaire->apartments as $apt)
            <div style="padding:10px 0;border-bottom:1px solid #F1F5F9">
                <p style="font-weight:600">{{ $apt->label }}</p>
                <p style="font-size:12px;color:#64748B">{{ $apt->residence->name ?? '' }}</p>
            </div>
            @empty
            <p style="font-size:13px;color:#94A3B8">Aucun appartement</p>
            @endforelse
        </div>
    </div>

    <div>
        <div class="card" style="padding:20px;margin-bottom:20px">
            <h3 style="font-size:14px;font-weight:700;color:#0F172A;margin-bottom:16px">Solde</h3>
            <div style="margin-bottom:12px">
                <p style="font-size:12px;color:#64748B">Total dû</p>
                <p style="font-size:24px;font-weight:700 {{ $coproprietaire->hasDebt ? 'color:#DC2626' : 'color:#059669' }}">
                    {{ number_format($coproprietaire->totalBalance, 2, ',', ' ') }} MAD
                </p>
            </div>
            <div>
                <p style="font-size:12px;color:#64748B">Total payé</p>
                <p style="font-size:24px;font-weight:700;color:#059669">
                    {{ number_format($coproprietaire->totalPaid, 2, ',', ' ') }} MAD
                </p>
            </div>
        </div>

        <div class="card" style="padding:20px">
            <h3 style="font-size:14px;font-weight:700;color:#0F172A;margin-bottom:16px">Derniers paiements</h3>
            @forelse($coproprietaire->paiements->take(5) as $p)
            <div style="padding:10px 0;border-bottom:1px solid #F1F5F9">
                <div style="display:flex;justify-content:space-between">
                    <span style="font-size:12px">{{ $p->payment_date->format('d/m/Y') }}</span>
                    <span style="font-weight:600;color:#059669">{{ number_format($p->amount_paid, 2, ',', ' ') }} MAD</span>
                </div>
            </div>
            @empty
            <p style="font-size:13px;color:#94A3B8">Aucun paiement</p>
            @endforelse
        </div>
    </div>
</div>
@endsection