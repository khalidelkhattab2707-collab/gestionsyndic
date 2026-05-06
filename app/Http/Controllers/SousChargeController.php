<?php

namespace App\Http\Controllers;

use App\Models\SousCharge;
use App\Models\Charge;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class SousChargeController extends Controller
{
    public function index(Request $request): View
    {
        $query = SousCharge::with('charge');

        if ($request->has('charge_id')) {
            $query->where('charge_id', $request->charge_id);
        }

        $sousCharges = $query->latest()->paginate(15);

        return view('syndic.souscharges.index', compact('sousCharges'));
    }

    public function create(Charge $charge): View
    {
        return view('syndic.souscharges.create', compact('charge'));
    }

    public function store(Request $request, Charge $charge): RedirectResponse
    {
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $validated['charge_id'] = $charge->id;

        SousCharge::create($validated);

        return redirect()->route('syndic.charges.show', $charge)->with('success', 'Sous-charge ajoutée.');
    }

    public function show(SousCharge $sousCharge): View
    {
        return view('syndic.souscharges.show', compact('sousCharge'));
    }

    public function edit(SousCharge $sousCharge): View
    {
        return view('syndic.souscharges.edit', compact('sousCharge'));
    }

    public function update(Request $request, SousCharge $sousCharge): RedirectResponse
    {
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $sousCharge->update($validated);

        return redirect()->route('syndic.charges.show', $sousCharge->charge)->with('success', 'Sous-charge mise à jour.');
    }

    public function destroy(SousCharge $sousCharge): RedirectResponse
    {
        $charge = $sousCharge->charge;
        $sousCharge->delete();

        return redirect()->route('syndic.charges.show', $charge)->with('success', 'Sous-charge supprimée.');
    }
}