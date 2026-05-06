@extends('components.syndic-layout')

@section('title', 'Réclamations')
@section('page-title', 'Réclamations')
@section('breadcrumb', 'Communication')

@section('content')
<div class="card" style="padding:20px">
    @if($reclamations->isEmpty())
        <div style="text-align:center;padding:40px">
            <p style="font-size:14px;color:#64748B">Aucune réclamation trouvée.</p>
        </div>
    @else
    <table style="width:100%;border-collapse:collapse">
        <thead>
            <tr class="table-head">
                <th>Titre</th>
                <th>Résidence</th>
                <th>Copropriétaire</th>
                <th>Priorité</th>
                <th>Statut</th>
                <th>Date</th>
                <th style="text-align:right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reclamations as $rec)
            <tr class="table-row">
                <td><p style="font-weight:600">{{ $rec->title }}</p></td>
                <td>{{ $rec->residence->name ?? '-' }}</td>
                <td>{{ $rec->coproprietaire->fullName ?? 'N/A' }}</td>
                <td><span class="badge badge-{{ $rec->priorityColor }}">{{ $rec->priorityLabel }}</span></td>
                <td><span class="badge badge-{{ $rec->statusColor }}">{{ $rec->statusLabel }}</span></td>
                <td>{{ $rec->created_at->format('d/m/Y') }}</td>
                <td style="text-align:right">
                    <a href="{{ route('syndic.reclamations.show', $rec) }}" class="btn btn-secondary" style="padding:6px 12px">Voir</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div style="margin-top:16px">{{ $reclamations->links() }}</div>
    @endif
</div>
@endsection