<?php

namespace App\Http\Controllers;

use App\Models\Residence;
use App\Models\Coproprietaire;
use App\Models\Charge;
use App\Models\Paiement;
use App\Models\Reclamation;
use App\Models\Annonce;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SyndicController extends Controller
{
    public function dashboard(): View
    {
        $syndicId = auth()->id();

        $stats = [
            'residences' => Residence::forSyndic($syndicId)->count(),
            'coproprietaires' => Coproprietaire::forSyndic($syndicId)->count(),
            'charges_active' => Charge::where('syndic_id', $syndicId)->active()->count(),
            'reclamations_open' => Reclamation::whereHas('residence', fn($q) => $q->forSyndic($syndicId))->open()->count(),
        ];

        $recentReclamations = Reclamation::whereHas('residence', fn($q) => $q->forSyndic($syndicId))
            ->with(['residence', 'coproprietaire'])
            ->latest()
            ->take(5)
            ->get();

        $recentPaiements = Paiement::where('syndic_id', $syndicId)
            ->with(['coproprietaire', 'chargeCoproprietaire.charge'])
            ->latest()
            ->take(5)
            ->get();

        $upcomingCharges = Charge::where('syndic_id', $syndicId)
            ->active()
            ->where('due_date', '>=', now())
            ->where('due_date', '<=', now()->addDays(30))
            ->with('residence')
            ->orderBy('due_date')
            ->take(5)
            ->get();


        $monthlyRevenue = Paiement::where('syndic_id', $syndicId)
            ->whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)
            ->sum('amount_paid');

        $recentAnnonces = Annonce::where('syndic_id', $syndicId)
            ->latest()
            ->take(3)
            ->get();

        return view('syndic.dashboard', compact(
            'stats', 'recentReclamations', 'recentPaiements', 'upcomingCharges', 'monthlyRevenue', 'recentAnnonces'
        ));
    }
}