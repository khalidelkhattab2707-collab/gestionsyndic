<?php

namespace App\Http\Controllers;


use App\Models\Reclamation;
use App\Models\Charge;
use App\Models\Residence;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ChargeController extends Controller
{
    public function index(Request $request): View
    {
        $query = Charge::with(['residence', 'syndic']);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('residence_id')) {
            $query->forResidence($request->residence_id);
        }

        $charges = $query->latest()->paginate(15);


        return view('syndic.charges.index', compact('charges'));
    }

    public function create(): View
    {
        $residences = Residence::active()->get();
        return view('syndic.charges.create', compact('residences'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'residence_id' => 'required|exists:residences,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'total_amount' => 'required|numeric|min:0',
            'distribution_type' => 'required|in:quota,equal,manual',
            'period_start' => 'required|date',
            'period_end' => 'required|date|after:period_start',
            'due_date' => 'required|date',
            'status' => 'in:draft,active,closed',
        ]);

        $validated['syndic_id'] = auth()->id();
        $validated['status'] = $validated['status'] ?? 'draft';

        $charge = Charge::create($validated);

        return redirect()->route('syndic.charges.show', $charge)->with('success', 'Charge créée.');
    }

    public function show(Charge $charge): View
    {
        $charge->load(['residence', 'syndic', 'sousCharges', 'repartitions.coproprietaire']);

        return view('syndic.charges.show', compact('charge'));
    }

    public function edit(Charge $charge): View
    {
        $residences = Residence::active()->get();
        return view('syndic.charges.edit', compact('charge', 'residences'));
    }

    public function update(Request $request, Charge $charge): RedirectResponse
    {
        $validated = $request->validate([
            'residence_id' => 'required|exists:residences,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'total_amount' => 'required|numeric|min:0',
            'distribution_type' => 'required|in:quota,equal,manual',
            'period_start' => 'required|date',
            'period_end' => 'required|date|after:period_start',
            'due_date' => 'required|date',
            'status' => 'in:draft,active,closed',
        ]);

        $charge->update($validated);

        return redirect()->route('syndic.charges.show', $charge)->with('success', 'Charge mise à jour.');
    }

    public function destroy(Charge $charge): RedirectResponse
    {
        if ($charge->repartitions()->exists()) {
            return back()->with('error', 'Impossible de supprimer une charge avec des répartitions.');
        }

        $charge->delete();

        return redirect()->route('syndic.charges.index')->with('success', 'Charge supprimée.');
    }

    public function distribute(Charge $charge): RedirectResponse
    {
        if ($charge->status !== 'draft') {
            return back()->with('error', 'La distribution ne peut être faite que sur une charge brouillon.');
        }

        $apartments = $charge->residence->apartments()->with('coproprietaires')->get();
        $totalQuota = $apartments->sum('quota_share');

        foreach ($apartments as $apartment) {
            foreach ($apartment->activeCoproprietaires as $copro) {
                $amount = $charge->distribution_type === 'equal'
                    ? $charge->total_amount / $apartments->count()
                    : ($charge->total_amount * $apartment->quota_share) / $totalQuota;

                \App\Models\ChargeCoproprietaire::create([
                    'charge_id' => $charge->id,
                    'coproprietaire_id' => $copro->id,
                    'apartment_id' => $apartment->id,
                    'amount_due' => $amount,
                    'amount_paid' => 0,
                    'balance' => $amount,
                    'status' => 'pending',
                ]);
            }
        }

        $charge->update(['status' => 'active']);

        return redirect()->route('syndic.charges.show', $charge)->with('success', 'Répartition effectuée.');
    }
}