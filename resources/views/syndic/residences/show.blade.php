@extends('components.syndic-layout')

@section('title', $residence->name)
@section('page-title', $residence->name)
@section('breadcrumb', 'Résidences')

@section('header-actions')
<div style="display:flex;gap:8px">
    <a href="{{ route('syndic.residences.edit', $residence) }}" class="btn btn-secondary">
        <svg style="width:14px;height:14px" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
        Modifier
    </a>
    <form method="POST" action="{{ route('syndic.residences.destroy', $residence) }}" onsubmit="return confirm('Supprimer cette résidence?')">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-danger">Supprimer</button>
    </form>
</div>
@endsection

@section('content')
<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px">
    <div>
        <div class="card" style="padding:20px;margin-bottom:20px">
            <h3 style="font-size:14px;font-weight:700;color:#0F172A;margin-bottom:16px">Informations</h3>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                <div>
                    <p style="font-size:11px;color:#64748B;text-transform:uppercase;margin-bottom:4px">Adresse</p>
                    <p style="font-size:13px;color:#1E293B">{{ $residence->fullAddress }}</p>
                </div>
                <div>
                    <p style="font-size:11px;color:#64748B;text-transform:uppercase;margin-bottom:4px">Statut</p>
                    <span class="badge badge-{{ $residence->is_active ? 'green' : 'gray' }}">{{ $residence->is_active ? 'Active' : 'Inactive' }}</span>
                </div>
                <div>
                    <p style="font-size:11px;color:#64748B;text-transform:uppercase;margin-bottom:4px">Appartements</p>
                    <p style="font-size:13px;color:#1E293B">{{ $residence->apartments->count() }} / {{ $residence->total_apartments }}</p>
                </div>
                <div>
                    <p style="font-size:11px;color:#64748B;text-transform:uppercase;margin-bottom:4px">Géré par</p>
                    <p style="font-size:13px;color:#1E293B">{{ $residence->syndic->name ?? 'N/A' }}</p>
                </div>
            </div>
            @if($residence->description)
            <div style="margin-top:16px">
                <p style="font-size:11px;color:#64748B;text-transform:uppercase;margin-bottom:4px">Description</p>
                <p style="font-size:13px;color:#1E293B">{{ $residence->description }}</p>
            </div>
            @endif
        </div>

        <div class="card" style="padding:20px">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
                <h3 style="font-size:14px;font-weight:700;color:#0F172A">Appartements</h3>
                <a href="{{ route('syndic.residences.apartments.create', $residence) }}" class="btn btn-primary" style="padding:6px 12px">Ajouter</a>
            </div>
            @if($residence->apartments->isEmpty())
                <p style="font-size:13px;color:#94A3B8;text-align:center;padding:20px">Aucun appartement</p>
            @else
            <table style="width:100%;border-collapse:collapse">
                <thead>
                    <tr class="table-head">
                        <th>N°</th>
                        <th>Étage</th>
                        <th>Type</th>
                        <th>Quote-part</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($residence->apartments as $apt)
                    <tr class="table-row">
                        <td>{{ $apt->number }}</td>
                        <td>{{ $apt->floor }}</td>
                        <td>{{ $apt->type ?? '-' }}</td>
                        <td>{{ $apt->quotaShareFormatted }}</td>
                        <td><span class="badge badge-green">Actif</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>

    <div>
        <div class="card" style="padding:20px;margin-bottom:20px">
            <h3 style="font-size:14px;font-weight:700;color:#0F172A;margin-bottom:16px">Statistiques</h3>
            <div style="margin-bottom:12px">
                <p style="font-size:12px;color:#64748B">Charges actives</p>
                <p style="font-size:20px;font-weight:700">{{ $residence->charges->where('status', 'active')->count() }}</p>
            </div>
            <div style="margin-bottom:12px">
                <p style="font-size:12px;color:#64748B">Réclamations ouvertes</p>
                <p style="font-size:20px;font-weight:700">{{ $residence->reclamations->whereIn('status', ['submitted', 'in_progress'])->count() }}</p>
            </div>
            <div>
                <p style="font-size:12px;color:#64748B">Annonces publiées</p>
                <p style="font-size:20px;font-weight:700">{{ $residence->annonces->where('is_published', true)->count() }}</p>
            </div>
        </div>

        <div class="card" style="padding:20px">
            <h3 style="font-size:14px;font-weight:700;color:#0F172A;margin-bottom:16px">Dernières charges</h3>
            @forelse($residence->charges->take(3) as $charge)
            <div style="padding:10px 0;border-bottom:1px solid #F1F5F9">
                <p style="font-size:13px;font-weight:600">{{ $charge->title }}</p>
                <div style="display:flex;justify-content:space-between;margin-top:4px">
                    <span class="badge badge-{{ $charge->statusColor }}">{{ $charge->statusLabel }}</span>
                    <span style="font-size:12px;color:#64748B">{{ $charge->totalAmountFormatted }}</span>
                </div>
            </div>
            @empty
            <p style="font-size:13px;color:#94A3B8">Aucune charge</p>
            @endforelse
        </div>
    </div>
</div>
@endsection