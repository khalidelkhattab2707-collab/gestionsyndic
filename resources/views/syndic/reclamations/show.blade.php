@extends('components.syndic-layout')

@section('title', $reclamation->title)
@section('page-title', 'Réclamation')
@section('breadcrumb', 'Réclamations')

@section('header-actions')
<div style="display:flex;gap:8px">
    @if($reclamation->status === 'submitted')
        <form method="POST" action="{{ route('syndic.reclamations.in-progress', $reclamation) }}">
            @csrf
            <button type="submit" class="btn btn-warning">En traitement</button>
        </form>
    @endif
    @if($reclamation->status === 'in_progress')
        <form method="POST" action="{{ route('syndic.reclamations.resolve', $reclamation) }}">
            @csrf
            <button type="submit" class="btn btn-success">Résoudre</button>
        </form>
    @endif
    @if(in_array($reclamation->status, ['submitted', 'in_progress']))
        <form method="POST" action="{{ route('syndic.reclamations.close', $reclamation) }}">
            @csrf
            <button type="submit" class="btn btn-secondary">Fermer</button>
        </form>
    @endif
</div>
@endsection

@section('content')
<div style="max-width:800px">
    <div class="card" style="padding:24px;margin-bottom:20px">
        <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:20px">
            <div>
                <h2 style="font-size:18px;font-weight:700;color:#0F172A;margin-bottom:8px">{{ $reclamation->title }}</h2>
                <div style="display:flex;gap:8px">
                    <span class="badge badge-{{ $reclamation->priorityColor }}">{{ $reclamation->priorityLabel }}</span>
                    <span class="badge badge-{{ $reclamation->statusColor }}">{{ $reclamation->statusLabel }}</span>
                </div>
            </div>
            <p style="font-size:12px;color:#64748B">{{ $reclamation->created_at->format('d/m/Y H:i') }}</p>
        </div>

        <div style="margin-bottom:20px">
            <p style="font-size:12px;color:#64748B;text-transform:uppercase;margin-bottom:8px">Description</p>
            <p style="font-size:14px;color:#334155;line-height:1.6">{{ $reclamation->description }}</p>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;padding:16px;background:#F8FAFC;border-radius:12px">
            <div>
                <p style="font-size:11px;color:#64748B;text-transform:uppercase;margin-bottom:4px">Copropriétaire</p>
                <p style="font-size:13px;font-weight:600">{{ $reclamation->coproprietaire->fullName ?? 'N/A' }}</p>
            </div>
            <div>
                <p style="font-size:11px;color:#64748B;text-transform:uppercase;margin-bottom:4px">Résidence</p>
                <p style="font-size:13px;font-weight:600">{{ $reclamation->residence->name ?? 'N/A' }}</p>
            </div>
            <div>
                <p style="font-size:11px;color:#64748B;text-transform:uppercase;margin-bottom:4px">Catégorie</p>
                <p style="font-size:13px;font-weight:600">{{ $reclamation->category }}</p>
            </div>
        </div>

        @if($reclamation->attachment)
        <div style="margin-top:16px">
            <p style="font-size:12px;color:#64748B;text-transform:uppercase;margin-bottom:8px">Pièce jointe</p>
            <a href="{{ $reclamation->attachmentUrl }}" target="_blank" class="btn btn-secondary">Voir la pièce jointe</a>
        </div>
        @endif
    </div>

    @if($reclamation->syndic_response)
    <div class="card" style="padding:20px">
        <h3 style="font-size:14px;font-weight:700;color:#0F172A;margin-bottom:12px">Réponse du syndic</h3>
        <p style="font-size:14px;color:#334155">{{ $reclamation->syndic_response }}</p>
        @if($reclamation->resolved_at)
            <p style="font-size:11px;color:#64748B;margin-top:8px">Résolue le {{ $reclamation->resolved_at->format('d/m/Y H:i') }}</p>
        @endif
    </div>
    @endif

    @if($reclamation->status === 'in_progress')
    <div class="card" style="padding:20px;margin-top:20px">
        <h3 style="font-size:14px;font-weight:700;color:#0F172A;margin-bottom:12px">Marquer comme résolue</h3>
        <form method="POST" action="{{ route('syndic.reclamations.resolve', $reclamation) }}">
            @csrf
            <textarea name="response" class="form-input" rows="3" placeholder="Votre réponse..." required></textarea>
            <button type="submit" class="btn btn-success" style="margin-top:12px">Envoyer et résoudre</button>
        </form>
    </div>
    @endif
</div>
@endsection