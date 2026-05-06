<?php

namespace App\Http\Controllers;

use App\Models\Apartment;
use App\Models\Residence;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ApartmentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Apartment::with(['residence', 'coproprietaires']);

        if ($request->has('residence_id')) {
            $query->forResidence($request->residence_id);
        }

        $apartments = $query->latest()->paginate(15);

        return view('syndic.apartments.index', compact('apartments'));
    }

    public function create(): View
    {
        $residences = Residence::active()->get();
        return view('syndic.apartments.create', compact('residences'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'residence_id' => 'required|exists:residences,id',
            'number' => 'required|string|max:20',
            'floor' => 'nullable|integer',
            'surface_area' => 'nullable|numeric|min:0',
            'quota_share' => 'nullable|numeric|min:0|max:100',
            'type' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ]);

        Apartment::create($validated);

        return redirect()->route('syndic.apartments.index')->with('success', 'Appartement créé.');
    }

    public function show(Apartment $apartment): View
    {
        $apartment->load(['residence', 'coproprietaires', 'chargeRepartitions.charge']);

        return view('syndic.apartments.show', compact('apartment'));
    }

    public function edit(Apartment $apartment): View
    {
        $residences = Residence::active()->get();
        return view('syndic.apartments.edit', compact('apartment', 'residences'));
    }

    public function update(Request $request, Apartment $apartment): RedirectResponse
    {
        $validated = $request->validate([
            'residence_id' => 'required|exists:residences,id',
            'number' => 'required|string|max:20',
            'floor' => 'nullable|integer',
            'surface_area' => 'nullable|numeric|min:0',
            'quota_share' => 'nullable|numeric|min:0|max:100',
            'type' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ]);

        $apartment->update($validated);

        return redirect()->route('syndic.apartments.show', $apartment)->with('success', 'Appartement mis à jour.');
    }

    public function destroy(Apartment $apartment): RedirectResponse
    {
        if ($apartment->chargeRepartitions()->exists()) {
            return back()->with('error', 'Impossible de supprimer un appartement avec des charges.');
        }

        $apartment->delete();

        return redirect()->route('syndic.apartments.index')->with('success', 'Appartement supprimé.');
    }
}