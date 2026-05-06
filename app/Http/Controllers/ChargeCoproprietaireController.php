<?php

namespace App\Http\Controllers;

use App\Models\ChargeCoproprietaire;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ChargeCoproprietaireController extends Controller
{
    public function index(Request $request): View
    {
        $query = ChargeCoproprietaire::with(['charge.residence', 'coproprietaire', 'apartment']);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('charge_id')) {
            $query->where('charge_id', $request->charge_id);
        }

        if ($request->has('coproprietaire_id')) {
            $query->where('coproprietaire_id', $request->coproprietaire_id);
        }

        $repartitions = $query->latest()->paginate(15);

        return view('syndic.repartitions.index', compact('repartitions'));
    }

    public function show(ChargeCoproprietaire $repartition): View
    {
        $repartition->load(['charge', 'coproprietaire', 'apartment', 'paiements']);

        return view('syndic.repartitions.show', compact('repartition'));
    }

    public function edit(ChargeCoproprietaire $repartition): View
    {
        return view('syndic.repartitions.edit', compact('repartition'));
    }

    public function update(Request $request, ChargeCoproprietaire $repartition): RedirectResponse
    {
        $validated = $request->validate([
            'amount_due' => 'required|numeric|min:0',
            'amount_paid' => 'nullable|numeric|min:0',
            'balance' => 'nullable|numeric|min:0',
            'status' => 'in:pending,partial,paid,overdue',
        ]);

        $repartition->update($validated);

        return redirect()->route('syndic.repartitions.show', $repartition)->with('success', 'Répartition mise à jour.');
    }

    public function destroy(ChargeCoproprietaire $repartition): RedirectResponse
    {
        if ($repartition->paiements()->exists()) {
            return back()->with('error', 'Impossible de supprimer une répartition avec des paiements.');
        }

        $repartition->delete();

        return redirect()->route('syndic.repartitions.index')->with('success', 'Répartition supprimée.');
    }
}