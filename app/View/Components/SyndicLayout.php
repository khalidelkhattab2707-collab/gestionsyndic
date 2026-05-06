<?php

namespace App\View\Components;

use App\Models\Reclamation;
use Illuminate\View\Component;
use Illuminate\View\View;

class SyndicLayout extends Component
{
    public function render(): View
    {
        $openReclamations = 0;
        if (auth()->check() && auth()->user()->isSyndic()) {
            $openReclamations = Reclamation::whereHas('residence', fn($q) => $q->forSyndic(auth()->id()))->open()->count();
        }

        return view('components.syndic-layout', compact('openReclamations'));
    }
}