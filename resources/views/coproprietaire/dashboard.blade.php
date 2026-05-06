<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tableau de bord copropriétaire
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if($coproprietaire)
                        <div class="space-y-6">
                            <div>
                                <h3 class="text-lg font-semibold">Bienvenue, {{ $coproprietaire->fullName }}</h3>
                                <p class="text-sm text-gray-600">Email : {{ $coproprietaire->email }}</p>
                                <p class="text-sm text-gray-600">Téléphone : {{ $coproprietaire->phone ?? 'Non défini' }}</p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="p-4 bg-gray-50 rounded-lg">
                                    <p class="text-xs uppercase tracking-wide text-gray-500">Solde total</p>
                                    <p class="mt-2 text-2xl font-bold">{{ number_format($coproprietaire->totalBalance, 2, ',', ' ') }} MAD</p>
                                </div>
                                <div class="p-4 bg-gray-50 rounded-lg">
                                    <p class="text-xs uppercase tracking-wide text-gray-500">Total payé</p>
                                    <p class="mt-2 text-2xl font-bold">{{ number_format($coproprietaire->totalPaid, 2, ',', ' ') }} MAD</p>
                                </div>
                                <div class="p-4 bg-gray-50 rounded-lg">
                                    <p class="text-xs uppercase tracking-wide text-gray-500">Etat de dette</p>
                                    <p class="mt-2 text-2xl font-bold {{ $coproprietaire->hasDebt ? 'text-red-600' : 'text-green-600' }}">
                                        {{ $coproprietaire->hasDebt ? 'En dette' : 'Aucun solde' }}
                                    </p>
                                </div>
                            </div>

                            <div class="mt-8">
                                <h3 class="text-lg font-semibold">Appartements actifs</h3>
                                @if($coproprietaire->apartments->isEmpty())
                                    <p class="text-sm text-gray-600">Aucun appartement actif n'est associé à ce compte.</p>
                                @else
                                    <ul class="mt-4 space-y-3">
                                        @foreach($coproprietaire->apartments as $apartment)
                                            <li class="p-4 bg-gray-50 rounded-lg">
                                                <div class="flex items-center justify-between">
                                                    <div>
                                                        <p class="font-semibold">{{ $apartment->name ?? 'Appartement #' . $apartment->id }}</p>
                                                        <p class="text-sm text-gray-600">Résidence : {{ $apartment->residence->name ?? 'N/A' }}</p>
                                                    </div>
                                                    <span class="text-sm text-gray-500">{{ $apartment->pivot->ownership_type ?? 'Propriétaire' }}</span>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="text-center">
                            <p class="text-gray-700">Votre profil copropriétaire n'a pas encore été lié à ce compte.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
