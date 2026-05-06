@extends('components.syndic-layout')

@section('title', 'Rapports')
@section('page-title', 'Rapports PDF')
@section('breadcrumb', 'Finances')

@section('content')
<div style="max-width:800px">
    <div class="card" style="padding:24px">
        <h2 style="font-size:18px;font-weight:700;color:#0F172A;margin-bottom:16px">Génération de rapports</h2>
        <p style="font-size:14px;color:#64748B;margin-bottom:24px">Générez des rapports PDF pour le suivi de vos finances.</p>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
            <div style="padding:20px;background:#F8FAFC;border-radius:12px;text-align:center">
                <div style="font-size:32px;margin-bottom:12px">📊</div>
                <h3 style="font-size:14px;font-weight:600;margin-bottom:8px">Rapport financier</h3>
                <p style="font-size:12px;color:#64748B;margin-bottom:12px">Résumé des charges et paiements</p>
                <span class="badge badge-blue">Bientôt disponible</span>
            </div>

            <div style="padding:20px;background:#F8FAFC;border-radius:12px;text-align:center">
                <div style="font-size:32px;margin-bottom:12px">👥</div>
                <h3 style="font-size:14px;font-weight:600;margin-bottom:8px">Liste copropriétaires</h3>
                <p style="font-size:12px;color:#64748B;margin-bottom:12px">Export des données</p>
                <span class="badge badge-blue">Bientôt disponible</span>
            </div>
        </div>
    </div>
</div>
@endsection