<?php

namespace App\Http\Controllers;

use App\Models\Reclamation;
use App\Models\Residence;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ReclamationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Reclamation::with(['residence', 'coproprietaire']);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->has('residence_id')) {
            $query->forResidence($request->residence_id);
        }



        $reclamations = $query->latest()->paginate(15);

        return view('syndic.reclamations.index', compact('reclamations'));
    }

    public function create(): View
    {
        $residences = Residence::active()->get();
        return view('syndic.reclamations.create', compact('residences'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'residence_id' => 'required|exists:residences,id',
            'apartment_id' => 'nullable|exists:apartments,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:100',
            'priority' => 'required|in:low,normal,high,urgent',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $validated['status'] = 'submitted';

        if ($request->hasFile('attachment')) {
            $validated['attachment'] = $request->file('attachment')->store('reclamations', 'public');
        }

        Reclamation::create($validated);

        return redirect()->route('syndic.reclamations.index')->with('success', 'Réclamation soumise.');
    }

    public function show(Reclamation $reclamation): View
    {
        $reclamation->load(['residence', 'apartment', 'coproprietaire']);

        return view('syndic.reclamations.show', compact('reclamation'));
    }

    public function edit(Reclamation $reclamation): View
    {
        $residences = Residence::active()->get();
        return view('syndic.reclamations.edit', compact('reclamation', 'residences'));
    }

    public function update(Request $request, Reclamation $reclamation): RedirectResponse
    {
        $validated = $request->validate([
            'residence_id' => 'required|exists:residences,id',
            'apartment_id' => 'nullable|exists:apartments,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:100',
            'priority' => 'required|in:low,normal,high,urgent',
            'status' => 'in:submitted,in_progress,resolved,closed',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        if ($request->hasFile('attachment')) {
            $validated['attachment'] = $request->file('attachment')->store('reclamations', 'public');
        }

        $reclamation->update($validated);

        return redirect()->route('syndic.reclamations.show', $reclamation)->with('success', 'Réclamation mise à jour.');
    }

    public function destroy(Reclamation $reclamation): RedirectResponse
    {
        $reclamation->delete();

        return redirect()->route('syndic.reclamations.index')->with('success', 'Réclamation supprimée.');
    }

    public function markInProgress(Reclamation $reclamation): RedirectResponse
    {
        $reclamation->markAsInProgress();

        return back()->with('success', 'Statut mis à jour.');
    }

    public function resolve(Request $request, Reclamation $reclamation): RedirectResponse
    {
        $request->validate([
            'response' => 'required|string',
        ]);

        $reclamation->markAsResolved($request->response);

        return back()->with('success', 'Réclamation résolue.');
    }

    public function close(Reclamation $reclamation): RedirectResponse
    {
        $reclamation->close();

        return back()->with('success', 'Réclamation fermée.');
    }
}