<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use App\Models\reclamation;
use App\Models\ChargeCoproprietaire;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PaiementController extends Controller
{
    public function index(Request $request): View
    {
        $query = Paiement::with(['chargeCoproprietaire.charge', 'coproprietaire']);

        if ($request->has('coproprietaire_id')) {
            $query->forCoproprietaire($request->coproprietaire_id);
        }

        if ($request->has('payment_method')) {
            $query->byMethod($request->payment_method);
        }

        if ($request->has('year')) {
            $query->whereYear('payment_date', $request->year);
        }

        $paiements = $query->latest()->paginate(15);

        



        return view('syndic.paiements.index', compact('paiements'));
    }

    public function create(): View
    {
        return view('syndic.paiements.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'charge_coproprietaire_id' => 'required|exists:charge_coproprietaire,id',
            'amount_paid' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:cash,virement,cheque,en_ligne',
            'reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $repartition = ChargeCoproprietaire::findOrFail($validated['charge_coproprietaire_id']);

        $validated['coproprietaire_id'] = $repartition->coproprietaire_id;
        $validated['syndic_id'] = auth()->id();
        $validated['receipt_number'] = Paiement::generateReceiptNumber();

        $paiement = Paiement::create($validated);

        $repartition->recalculate();

        return redirect()->route('syndic.paiements.show', $paiement)->with('success', 'Paiement enregistré.');
    }

    public function show(Paiement $paiement): View
    {
        $paiement->load(['chargeCoproprietaire.charge', 'coproprietaire', 'syndic']);

        return view('syndic.paiements.show', compact('paiement'));
    }

    public function edit(Paiement $paiement): View
    {
        return view('syndic.paiements.edit', compact('paiement'));
    }

    public function update(Request $request, Paiement $paiement): RedirectResponse
    {
        $validated = $request->validate([
            'charge_coproprietaire_id' => 'required|exists:charge_coproprietaire,id',
            'amount_paid' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:cash,virement,cheque,en_ligne',
            'reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $oldRepartitionId = $paiement->charge_coproprietaire_id;
        $newRepartitionId = $validated['charge_coproprietaire_id'];

        $paiement->update($validated);

        if ($oldRepartitionId !== $newRepartitionId) {
            ChargeCoproprietaire::findOrFail($oldRepartitionId)->recalculate();
            ChargeCoproprietaire::findOrFail($newRepartitionId)->recalculate();
        } else {
            $paiement->chargeCoproprietaire->recalculate();
        }

        return redirect()->route('syndic.paiements.show', $paiement)->with('success', 'Paiement mis à jour.');
    }

    public function destroy(Paiement $paiement): RedirectResponse
    {
        $repartition = $paiement->chargeCoproprietaire;
        
        $paiement->delete();
        
        $repartition->recalculate();

        return redirect()->route('syndic.paiements.index')->with('success', 'Paiement supprimé.');
    }
}