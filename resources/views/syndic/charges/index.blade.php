@extends('components.syndic-layout')

@section('title', 'Charges')
@section('page-title', 'Charges')
@section('breadcrumb', 'Finances')

@section('header-actions')
<a href="{{ route('syndic.charges.create') }}" class="btn btn-primary">
    <svg style="width:15px;height:15px" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
    Nouvelle charge
</a>
@endsection

@section('content')
<div class="card" style="padding:20px">
    @if($charges->isEmpty())
        <div style="text-align:center;padding:40px">
            <p style="font-size:14px;color:#64748B;margin-bottom:16px">Aucune charge trouvée.</p>
            <a href="{{ route('syndic.charges.create') }}" class="btn btn-primary">Créer une charge</a>
        </div>
    @else
    <table style="width:100%;border-collapse:collapse">
        <thead>
            <tr class="table-head">
                <th>Titre</th>
                <th>Résidence</th>
                <th>Montant</th>
                <th>Échéance</th>
                <th>Distribution</th>
                <th>Statut</th>
                <th style="text-align:right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($charges as $charge)
            <tr class="table-row">
                <td><p style="font-weight:600">{{ $charge->title }}</p></td>
                <td>{{ $charge->residence->name ?? '-' }}</td>
                <td>{{ $charge->totalAmountFormatted }}</td>
                <td>{{ $charge->due_date->format('d/m/Y') }}</td>
                <td>{{ $charge->distributionTypeLabel }}</td>
                <td>
                    <span class="badge badge-{{ $charge->statusColor }}">{{ $charge->statusLabel }}</span>
                    @if($charge->isOverdue)
                        <span class="badge badge-red">En retard</span>
                    @endif
                </td>
                <td style="text-align:right">
                    <a href="{{ route('syndic.charges.show', $charge) }}" class="btn btn-secondary" style="padding:6px 12px">Voir</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div style="margin-top:16px">{{ $charges->links() }}</div>
    @endif
</div>
@endsection