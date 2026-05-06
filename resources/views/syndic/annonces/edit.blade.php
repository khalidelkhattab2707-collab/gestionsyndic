@extends('components.syndic-layout')

@section('title', 'Modifier - ' . $annonce->title)
@section('page-title', 'Modifier annonce')
@section('breadcrumb', 'Annonces / Modifier')

@section('content')
<div style="max-width:600px">
    <div class="card" style="padding:24px">
        <form method="POST" action="{{ route('syndic.annonces.update', $annonce) }}">
            @csrf @method('PUT')
            <div style="margin-bottom:16px">
                <label class="form-label">Titre</label>
                <input type="text" name="title" class="form-input" value="{{ old('title', $annonce->title) }}" required>
            </div>
            <div style="margin-bottom:16px">
                <label class="form-label">Contenu</label>
                <textarea name="content" class="form-input" rows="5" required>{{ old('content', $annonce->content) }}</textarea>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
                <div>
                    <label class="form-label">Type</label>
                    <select name="type" class="form-input" required>
                        <option value="annonce" {{ $annonce->type == 'annonce' ? 'selected' : '' }}>Annonce</option>
                        <option value="information" {{ $annonce->type == 'information' ? 'selected' : '' }}>Information</option>
                        <option value="reunion" {{ $annonce->type == 'reunion' ? 'selected' : '' }}>Réunion</option>
                        <option value="urgent" {{ $annonce->type == 'urgent' ? 'selected' : '' }}>Urgent</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Résidence</label>
                    <select name="residence_id" class="form-input">
                        <option value="">Toutes les résidences</option>
                        @foreach($residences as $res)
                            <option value="{{ $res->id }}" {{ old('residence_id', $annonce->residence_id) == $res->id ? 'selected' : '' }}>{{ $res->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            @if($annonce->type == 'reunion')
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
                <div>
                    <label class="form-label">Date de réunion</label>
                    <input type="datetime-local" name="meeting_date" class="form-input" value="{{ old('meeting_date', $annonce->meeting_date?->format('Y-m-d\TH:i')) }}">
                </div>
                <div>
                    <label class="form-label">Lieu</label>
                    <input type="text" name="meeting_location" class="form-input" value="{{ old('meeting_location', $annonce->meeting_location) }}">
                </div>
            </div>
            @endif
            <div style="margin-bottom:20px">
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
                    <input type="checkbox" name="is_published" value="1" {{ $annonce->is_published ? 'checked' : '' }} style="width:16px;height:16px">
                    <span style="font-size:13px;color:#334155">Publiée</span>
                </label>
            </div>
            <div style="display:flex;gap:12px">
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="{{ route('syndic.annonces.show', $annonce) }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection