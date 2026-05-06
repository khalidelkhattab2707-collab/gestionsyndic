@extends('components.syndic-layout')

@section('title', 'Résidences')
@section('page-title', 'Résidences')
@section('breadcrumb', 'Gestion')

@section('header-actions')
<a href="{{ route('syndic.residences.create') }}" class="btn btn-primary">
    <svg style="width:15px;height:15px" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
    Nouvelle résidence
</a>
@endsection

@section('content')
<div class="card" style="padding:20px">
    @if($residences->isEmpty())
        <div style="text-align:center;padding:40px">
            <p style="font-size:14px;color:#64748B;margin-bottom:16px">Aucune résidence trouvée.</p>
            <a href="{{ route('syndic.residences.create') }}" class="btn btn-primary">Créer une résidence</a>
        </div>
    @else
    <table style="width:100%;border-collapse:collapse">
        <thead>
            <tr class="table-head">
                <th>Nom</th>
                <th>Ville</th>
                <th>Adresses</th>
                <th>Appartements</th>
                <th>Statut</th>
                <th style="text-align:right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($residences as $residence)
            <tr class="table-row">
                <td>
                    <p style="font-weight:600">{{ $residence->name }}</p>
                </td>
                <td>{{ $residence->city }}</td>
                <td>{{ $residence->fullAddress }}</td>
                <td>{{ $residence->apartments->count() }}</td>
                <td>
                    <span class="badge badge-{{ $residence->is_active ? 'green' : 'gray' }}">
                        {{ $residence->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td style="text-align:right">
                    <a href="{{ route('syndic.residences.show', $residence) }}" class="btn btn-secondary" style="padding:6px 12px">
                        <svg style="width:14px;height:14px" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Voir
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div style="margin-top:16px">{{ $residences->links() }}</div>
    @endif
</div>
@endsection