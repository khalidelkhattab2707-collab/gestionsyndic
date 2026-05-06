<?php

namespace App\Http\Controllers;

use App\Models\Residence;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ResidenceController extends Controller
{
    public function index(): View
    {
        $residences = Residence::with(['syndic', 'apartments'])
            ->when(auth()->user()->isSyndic(), fn($q) => $q->forSyndic(auth()->id()))
            ->latest()
            ->paginate(10);

        

        return view('syndic.residences.index', compact('residences'));
    }

    public function create(): View
    {
        return view('syndic.residences.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
            'total_apartments' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['syndic_id'] = auth()->id();
        $validated['is_active'] = $validated['is_active'] ?? true;

        Residence::create($validated);

        return redirect()->route('syndic.residences.index')->with('success', 'Résidence créée avec succès.');
    }

    public function show(Residence $residence): View
    {
        $residence->load(['syndic', 'apartments', 'charges', 'annonces', 'reclamations']);

        return view('syndic.residences.show', compact('residence'));
    }

    public function edit(Residence $residence): View
    {
        return view('syndic.residences.edit', compact('residence'));
    }

    public function update(Request $request, Residence $residence): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
            'total_apartments' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $residence->update($validated);

        return redirect()->route('syndic.residences.show', $residence)->with('success', 'Résidence mise à jour.');
    }

    public function destroy(Residence $residence): RedirectResponse
    {
        if ($residence->apartments()->exists()) {
            return back()->with('error', 'Impossible de supprimer une résidence avec des appartements.');
        }

        $residence->delete();

        return redirect()->route('syndic.residences.index')->with('success', 'Résidence supprimée.');
    }
}