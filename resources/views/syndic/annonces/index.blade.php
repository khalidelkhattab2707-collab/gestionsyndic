@extends('components.syndic-layout')

@section('title', 'Annonces')
@section('page-title', 'Annonces')
@section('breadcrumb', 'Communication')

@section('header-actions')
<a href="{{ route('syndic.annonces.create') }}" class="btn btn-primary">
    <svg style="width:15px;height:15px" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
    Nouvelle annonce
</a>
@endsection

@section('content')
<div class="card" style="padding:20px">
    @if($annonces->isEmpty())
        <div style="text-align:center;padding:40px">
            <p style="font-size:14px;color:#64748B;margin-bottom:16px">Aucune annonce trouvée.</p>
            <a href="{{ route('syndic.annonces.create') }}" class="btn btn-primary">Créer</a>
        </div>
    @else
    <table style="width:100%;border-collapse:collapse">
        <thead>
            <tr class="table-head">
                <th>Titre</th>
                <th>Type</th>
                <th>Résidence</th>
                <th>Statut</th>
                <th>Date</th>
                <th style="text-align:right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($annonces as $ann)
            <tr class="table-row">
                <td><p style="font-weight:600">{{ $ann->title }}</p></td>
                <td><span class="badge badge-{{ $ann->typeColor }}">{{ $ann->typeLabel }}</span></td>
                <td>{{ $ann->isGlobal ? 'Toutes' : ($ann->residence->name ?? '-') }}</td>
                <td>
                    @if($ann->is_published)
                        <span class="badge badge-green">Publiée</span>
                    @else
                        <span class="badge badge-gray">Brouillon</span>
                    @endif
                </td>
                <td>{{ $ann->created_at->format('d/m/Y') }}</td>
                <td style="text-align:right">
                    <a href="{{ route('syndic.annonces.show', $ann) }}" class="btn btn-secondary" style="padding:6px 12px">Voir</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div style="margin-top:16px">{{ $annonces->links() }}</div>
    @endif
</div>
@endsection