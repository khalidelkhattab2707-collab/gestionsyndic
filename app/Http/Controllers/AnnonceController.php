<?php

namespace App\Http\Controllers;

use App\Models\Annonce;
use App\Models\reclamation;
use App\Models\Residence;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AnnonceController extends Controller
{
    public function index(Request $request): View
    {
        $query = Annonce::with(['residence', 'syndic']);

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        if ($request->has('is_published')) {
            $query->where('is_published', $request->is_published === 'true');
        }

        if ($request->has('residence_id')) {
            $query->where('residence_id', $request->residence_id);
        }
        

        $annonces = $query->latest()->paginate(15);

        return view('syndic.annonces.index', compact('annonces'));
    }

    public function create(): View
    {
        $residences = Residence::active()->get();
        return view('syndic.annonces.create', compact('residences'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'residence_id' => 'nullable|exists:residences,id',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:annonce,reunion,urgent,information',
            'meeting_date' => 'nullable|date',
            'meeting_location' => 'nullable|string|max:255',
            'is_published' => 'boolean',
        ]);

        $validated['syndic_id'] = auth()->id();

        if ($validated['is_published'] ?? false) {
            $validated['published_at'] = now();
        }

        $annonce = Annonce::create($validated);

        return redirect()->route('syndic.annonces.show', $annonce)->with('success', 'Annonce créée.');
    }

    public function show(Annonce $annonce): View
    {
        $annonce->load(['residence', 'syndic']);

        return view('syndic.annonces.show', compact('annonce'));
    }

    public function edit(Annonce $annonce): View
    {
        $residences = Residence::active()->get();
        return view('syndic.annonces.edit', compact('annonce', 'residences'));
    }

    public function update(Request $request, Annonce $annonce): RedirectResponse
    {
        $validated = $request->validate([
            'residence_id' => 'nullable|exists:residences,id',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:annonce,reunion,urgent,information',
            'meeting_date' => 'nullable|date',
            'meeting_location' => 'nullable|string|max:255',
            'is_published' => 'boolean',
        ]);

        $wasPublished = $annonce->is_published;
        $willBePublished = $validated['is_published'] ?? false;

        if (!$wasPublished && $willBePublished) {
            $validated['published_at'] = now();
        } elseif ($wasPublished && !$willBePublished) {
            $validated['published_at'] = null;
        }

        $annonce->update($validated);

        return redirect()->route('syndic.annonces.show', $annonce)->with('success', 'Annonce mise à jour.');
    }

    public function destroy(Annonce $annonce): RedirectResponse
    {
        $annonce->delete();

        return redirect()->route('syndic.annonces.index')->with('success', 'Annonce supprimée.');
    }

    public function publish(Annonce $annonce): RedirectResponse
    {
        $annonce->publish();

        return back()->with('success', 'Annonce publiée.');
    }

    public function unpublish(Annonce $annonce): RedirectResponse
    {
        $annonce->unpublish();

        return back()->with('success', 'Annonce dépubliée.');
    }
}