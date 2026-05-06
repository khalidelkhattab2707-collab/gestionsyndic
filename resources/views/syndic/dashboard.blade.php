@extends('components.syndic-layout')

@section('title', 'Tableau de bord')
@section('page-title', 'Tableau de bord')

@section('content')
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px">
    <div class="stat-card">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
            <p style="font-size:12px;font-weight:600;color:#64748B;text-transform:uppercase">Résidences</p>
            <div style="width:36px;height:36px;background:#EEF3FB;border-radius:10px;display:flex;align-items:center;justify-content:center">
                <svg style="width:18px;height:18px;color:#2B6ACD" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M2.25 12l8.954-8.955a1.5 1.5 0 012.092 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75"/></svg>
            </div>
        </div>
        <p style="font-size:28px;font-weight:800;color:#0F172A">{{ $stats['residences'] }}</p>
        <a href="{{ route('syndic.residences.index') }}" style="font-size:12px;color:#2B6ACD;text-decoration:none">Voir tout →</a>
    </div>

    <div class="stat-card">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
            <p style="font-size:12px;font-weight:600;color:#64748B;text-transform:uppercase">Copropriétaires</p>
            <div style="width:36px;height:36px;background:#EEF3FB;border-radius:10px;display:flex;align-items:center;justify-content:center">
                <svg style="width:18px;height:18px;color:#2B6ACD" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07"/></svg>
            </div>
        </div>
        <p style="font-size:28px;font-weight:800;color:#0F172A">{{ $stats['coproprietaires'] }}</p>
        <a href="{{ route('syndic.coproprietaires.index') }}" style="font-size:12px;color:#2B6ACD;text-decoration:none">Voir tout →</a>
    </div>

    <div class="stat-card">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
            <p style="font-size:12px;font-weight:600;color:#64748B;text-transform:uppercase">Charges actives</p>
            <div style="width:36px;height:36px;background:#FEF9C3;border-radius:10px;display:flex;align-items:center;justify-content:center">
                <svg style="width:18px;height:18px;color:#D97706" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08"/></svg>
            </div>
        </div>
        <p style="font-size:28px;font-weight:800;color:#0F172A">{{ $stats['charges_active'] }}</p>
        <a href="{{ route('syndic.charges.index') }}" style="font-size:12px;color:#2B6ACD;text-decoration:none">Voir tout →</a>
    </div>

    <div class="stat-card">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
            <p style="font-size:12px;font-weight:600;color:#64748B;text-transform:uppercase">Réclamations ouvertes</p>
            <div style="width:36px;height:36px;background:#FEE2E2;border-radius:10px;display:flex;align-items:center;justify-content:center">
                <svg style="width:18px;height:18px;color:#DC2626" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126z"/></svg>
            </div>
        </div>
        <p style="font-size:28px;font-weight:800;color:#0F172A">{{ $stats['reclamations_open'] }}</p>
        <a href="{{ route('syndic.reclamations.index') }}" style="font-size:12px;color:#2B6ACD;text-decoration:none">Voir tout →</a>
    </div>
</div>

<div style="margin-bottom:24px;padding:20px;background:linear-gradient(135deg,#1C4483,#0D1F3C);border-radius:16px;color:#fff">
    <div style="display:flex;align-items:center;justify-content:space-between">
        <div>
            <p style="font-size:13px;opacity:.7;margin-bottom:4px">Revenus du mois</p>
            <p style="font-size:32px;font-weight:800">{{ number_format($monthlyRevenue, 2, ',', ' ') }} MAD</p>
        </div>
        <div style="text-align:right">
            <p style="font-size:12px;opacity:.6">{{ now()->format('F Y') }}</p>
            <a href="{{ route('syndic.paiements.index') }}" class="btn" style="background:rgba(255,255,255,.15);color:#fff;margin-top:8px">Voir les paiements</a>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
    <div class="card" style="padding:20px">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
            <h3 style="font-size:14px;font-weight:700;color:#0F172A">Réclamations récentes</h3>
            <a href="{{ route('syndic.reclamations.index') }}" style="font-size:12px;color:#2B6ACD;text-decoration:none">Voir tout</a>
        </div>
        @forelse($recentReclamations as $rec)
        <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid #F1F5F9">
            <div style="width:8px;height:8px;border-radius:50%;background:{{ $rec->priority === 'urgent' ? '#EF4444' : ($rec->priority === 'high' ? '#F59E0B' : '#3B82F6') }}"></div>
            <div style="flex:1">
                <p style="font-size:13px;font-weight:600;color:#1E293B">{{ $rec->title }}</p>
                <p style="font-size:11px;color:#64748B">{{ $rec->residence->name ?? 'N/A' }}</p>
            </div>
            <span class="badge badge-{{ $rec->statusColor }}">{{ $rec->statusLabel }}</span>
        </div>
        @empty
        <p style="font-size:13px;color:#94A3B8;text-align:center;padding:20px">Aucune réclamation</p>
        @endforelse
    </div>

    <div class="card" style="padding:20px">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
            <h3 style="font-size:14px;font-weight:700;color:#0F172A">Derniers paiements</h3>
            <a href="{{ route('syndic.paiements.index') }}" style="font-size:12px;color:#2B6ACD;text-decoration:none">Voir tout</a>
        </div>
        @forelse($recentPaiements as $paiement)
        <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid #F1F5F9">
            <div style="width:36px;height:36px;background:#DCFCE7;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px">
                💵
            </div>
            <div style="flex:1">
                <p style="font-size:13px;font-weight:600;color:#1E293B">{{ $paiement->coproprietaire->fullName ?? 'N/A' }}</p>
                <p style="font-size:11px;color:#64748B">{{ $paiement->chargeCoproprietaire->charge->title ?? 'N/A' }}</p>
            </div>
            <div style="text-align:right">
                <p style="font-size:13px;font-weight:700;color:#059669">{{ number_format($paiement->amount_paid, 2, ',', ' ') }} MAD</p>
                <p style="font-size:10px;color:#64748B">{{ $paiement->payment_date->format('d/m/Y') }}</p>
            </div>
        </div>
        @empty
        <p style="font-size:13px;color:#94A3B8;text-align:center;padding:20px">Aucun paiement</p>
        @endforelse
    </div>

    <div class="card" style="padding:20px">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
            <h3 style="font-size:14px;font-weight:700;color:#0F172A">Charges à échéance</h3>
            <a href="{{ route('syndic.charges.index') }}" style="font-size:12px;color:#2B6ACD;text-decoration:none">Voir tout</a>
        </div>
        @forelse($upcomingCharges as $charge)
        <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid #F1F5F9">
            <div style="width:36px;height:36px;background:#FEF9C3;border-radius:10px;display:flex;align-items:center;justify-content:center">
                <svg style="width:18px;height:18px;color:#D97706" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M6 6.878V6a2.25 2.25 0 012.25-2.25h7.5A2.25 2.25 0 0118 6v.878m-12 0c.235-.083.487-.128.75-.215h31.5c.263 0 .515.05.75.215m-12 0A2.25 2.25 0 004.5 9v.75m0 0v3.75c0 .621.504 1.125 1.125 1.125h9.75a1.125 1.125 0 001.125-1.125V9m-12 0c.235-.083.487-.128.75-.215h31.5c.263 0 .515.05.75.215M4.5 9v.75A2.25 2.25 0 006.75 12h9.75a2.25 2.25 0 012.25 2.25V9A2.25 2.25 0 0016.5 6.75h-12z"/></svg>
            </div>
            <div style="flex:1">
                <p style="font-size:13px;font-weight:600;color:#1E293B">{{ $charge->title }}</p>
                <p style="font-size:11px;color:#64748B">{{ $charge->residence->name ?? 'N/A' }}</p>
            </div>
            <div style="text-align:right">
                <p style="font-size:13px;font-weight:700;color:#D97706">{{ $charge->totalAmountFormatted }}</p>
                <p style="font-size:10px;color:#64748B">{{ $charge->due_date->diffForHumans() }}</p>
            </div>
        </div>
        @empty
        <p style="font-size:13px;color:#94A3B8;text-align:center;padding:20px">Aucune charge à échéance</p>
        @endforelse
    </div>

    <div class="card" style="padding:20px">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
            <h3 style="font-size:14px;font-weight:700;color:#0F172A">Annonces récentes</h3>
            <a href="{{ route('syndic.annonces.index') }}" style="font-size:12px;color:#2B6ACD;text-decoration:none">Voir tout</a>
        </div>
        @forelse($recentAnnonces as $annonce)
        <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid #F1F5F9">
            <div style="width:36px;height:36px;background:{{ $annonce->type === 'urgent' ? '#FEE2E2' : ($annonce->type === 'reunion' ? '#EDE9FE' : '#DBEAFE') }};border-radius:10px;display:flex;align-items:center;justify-content:center">
                <svg style="width:18px;height:18px;color:{{ $annonce->type === 'urgent' ? '#DC2626' : ($annonce->type === 'reunion' ? '#7C3AED' : '#2563EB') }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M10.34 15.84c-.196-.138-.396-.27-.6-.395a7.507 7.507 0 01-.25-.159 3.75 3.75 0 01-1.5-3.046v-.5a3.75 3.75 0 013.75-3.75h.375a3.75 3.75 0 013.75 3.75v.5a3.75 3.75 0 01-1.5 3.046 7.5 7.5 0 01-.25.159c-.204.124-.404.257-.6.395m-5.25 0A7.5 7.5 0 0012 16.5a7.5 7.5 0 002.16-.66M10.34 15.84V18m3.32-2.16V18m-6.66 0h10"/></svg>
            </div>
            <div style="flex:1">
                <p style="font-size:13px;font-weight:600;color:#1E293B">{{ $annonce->title }}</p>
                <p style="font-size:11px;color:#64748B">{{ $annonce->created_at->diffForHumans() }}</p>
            </div>
            <span class="badge badge-{{ $annonce->typeColor }}">{{ $annonce->typeLabel }}</span>
        </div>
        @empty
        <p style="font-size:13px;color:#94A3B8;text-align:center;padding:20px">Aucune annonce</p>
        @endforelse
    </div>
</div>
@endsection