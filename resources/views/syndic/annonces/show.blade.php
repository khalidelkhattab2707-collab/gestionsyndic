@extends('components.syndic-layout')

@section('title', $annonce->title)
@section('page-title', 'Annonce')
@section('breadcrumb', 'Annonces')

@section('header-actions')
<div style="display:flex;gap:8px">
    <a href="{{ route('syndic.annonces.edit', $annonce) }}" class="btn btn-secondary">Modifier</a>
    @if(!$annonce->is_published)
        <form method="POST" action="{{ route('syndic.annonces.publish', $annonce) }}">
            @csrf
            <button type="submit" class="btn btn-success">Publier</button>
        </form>
    @else
        <form method="POST" action="{{ route('syndic.annonces.unpublish', $annonce) }}">
            @csrf
            <button type="submit" class="btn btn-warning">Dépublier</button>
        </form>
    @endif
</div>
@endsection

@section('content')
<div style="max-width:800px">
    <div class="card" style="padding:24px">
        <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:20px">
            <div>
                <h2 style="font-size:20px;font-weight:700;color:#0F172A;margin-bottom:8px">{{ $annonce->title }}</h2>
                <div style="display:flex;gap:8px">
                    <span class="badge badge-{{ $annonce->typeColor }}">{{ $annonce->typeLabel }}</span>
                    @if($annonce->is_published)
                        <span class="badge badge-green">Publiée</span>
                    @else
                        <span class="badge badge-gray">Brouillon</span>
                    @endif
                </div>
            </div>
            <p style="font-size:12px;color:#64748B">
                {{ $annonce->isGlobal ? 'Toutes les résidences' : $annonce->residence->name ?? '' }}
            </p>
        </div>

        <div style="font-size:14px;color:#334155;line-height:1.8;margin-bottom:20px">
            {!! nl2br(e($annonce->content)) !!}
        </div>

        @if($annonce->isReunion && $annonce->meeting_date)
        <div style="padding:16px;background:#EDE9FE;border-radius:12px;margin-bottom:20px">
            <p style="font-size:12px;color:#5B21B6;text-transform:uppercase;margin-bottom:8px">Réunion</p>
            <p style="font-size:14px;font-weight:600;color:#5B21B6">
                📅 {{ $annonce->meeting_date->format('d/m/Y à H:i') }}
                @if($annonce->meeting_location)
                    | 📍 {{ $annonce->meeting_location }}
                @endif
            </p>
        </div>
        @endif

        <div style="display:flex;gap:8px">
            <a href="{{ route('syndic.annonces.index') }}" class="btn btn-secondary">Retour</a>
        </div>
    </div>
</div>
@endsection