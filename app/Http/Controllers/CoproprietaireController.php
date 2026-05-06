<?php

namespace App\Http\Controllers;

use App\Models\Coproprietaire;
use App\Models\Reclamation;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CoproprietaireController extends Controller
{
    public function index(Request $request): View
    {
        $query = Coproprietaire::with(['user', 'apartments']);

        if (auth()->user()->isSyndic()) {
            $query->forSyndic(auth()->id());
        }

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $coproprietaires = $query->latest()->paginate(15);

        

        return view('syndic.coproprietaires.index', compact('coproprietaires'));
    }

    public function create(): View
    {
        return view('syndic.coproprietaires.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'national_id' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'notes' => 'nullable|string',
        ]);

        $validated['syndic_id'] = auth()->id();

        Coproprietaire::create($validated);

        return redirect()->route('syndic.coproprietaires.index')->with('success', 'Copropriétaire ajouté.');
    }

    public function show(Coproprietaire $coproprietaire): View
    {
        $coproprietaire->load(['user', 'apartments', 'repartitions', 'paiements', 'reclamations']);

        return view('syndic.coproprietaires.show', compact('coproprietaire'));
    }

    public function dashboard(): View
    {
        $user = auth()->user();
        $coproprietaire = $user->coproprietaire()->with(['apartments.residence', 'repartitions.charge', 'paiements'])->first();

        return view('coproprietaire.dashboard', compact('coproprietaire'));
    }

    public function edit(Coproprietaire $coproprietaire): View
    {
        return view('syndic.coproprietaires.edit', compact('coproprietaire'));
    }

    public function update(Request $request, Coproprietaire $coproprietaire): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'national_id' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'notes' => 'nullable|string',
        ]);

        $coproprietaire->update($validated);

        return redirect()->route('syndic.coproprietaires.show', $coproprietaire)->with('success', 'Copropriétaire mis à jour.');
    }

    public function destroy(Coproprietaire $coproprietaire): RedirectResponse
    {
        if ($coproprietaire->repartitions()->exists()) {
            return back()->with('error', 'Impossible de supprimer un copropriétaire avec des charges.');
        }

        $coproprietaire->delete();

        return redirect()->route('syndic.coproprietaires.index')->with('success', 'Copropriétaire supprimé.');
    }
}