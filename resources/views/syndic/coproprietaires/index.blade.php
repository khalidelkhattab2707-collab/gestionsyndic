@extends('components.syndic-layout')

@section('title', 'Copropriétaires')
@section('page-title', 'Copropriétaires')
@section('breadcrumb', 'Gestion')

@section('header-actions')
<a href="{{ route('syndic.coproprietaires.create') }}" class="btn btn-primary">
    <svg style="width:15px;height:15px" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
    Nouveau copropriétaire
</a>
@endsection

@section('content')
<div class="card" style="padding:20px">
    <form method="GET" style="margin-bottom:16px">
        <input type="text" name="search" class="form-input" placeholder="Rechercher par nom, email..." value="{{ request('search') }}">
    </form>
    @if($coproprietaires->isEmpty())
        <div style="text-align:center;padding:40px">
            <p style="font-size:14px;color:#64748B;margin-bottom:16px">Aucun copropriétaire trouvé.</p>
            <a href="{{ route('syndic.coproprietaires.create') }}" class="btn btn-primary">Ajouter</a>
        </div>
    @else
    <table style="width:100%;border-collapse:collapse">
        <thead>
            <tr class="table-head">
                <th>Nom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Appartements</th>
                <th>Solde</th>
                <th style="text-align:right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($coproprietaires as $copro)
            <tr class="table-row">
                <td>
                    <p style="font-weight:600">{{ $copro->fullName }}</p>
                </td>
                <td>{{ $copro->email }}</td>
                <td>{{ $copro->phone ?? '-' }}</td>
                <td>{{ $copro->apartments->count() }}</td>
                <td>
                    @if($copro->hasDebt)
                        <span class="badge badge-red">{{ number_format($copro->totalBalance, 2, ',', ' ') }} MAD</span>
                    @else
                        <span class="badge badge-green">Réglé</span>
                    @endif
                </td>
                <td style="text-align:right">
                    <a href="{{ route('syndic.coproprietaires.show', $copro) }}" class="btn btn-secondary" style="padding:6px 12px">Voir</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div style="margin-top:16px">{{ $coproprietaires->links() }}</div>
    @endif
</div>
@endsection