<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Formations') }}
        </h2>
        Bonjour {{ auth()->user()->gender }}. {{ auth()->user()->name }}
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    Vous êtes sur votre Dashboard.
                    Retrouvez ici les formations que vous avez achetées.
                </div>
            </div>
        </div>
    </div>

    <div class="p-6">
        <h2 class="text-2xl font-semibold mb-4">Mes formations</h2>
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6">
                <h3 class="text-lg font-medium leading-6 text-gray-900">Formations</h3>
            </div>

            <div class="border-t border-gray-200">
                <dl>
                    @if($formations && $formations->count() > 0)
                        @foreach($formations as $formation)
                        <div class="{{ $loop->even ? 'bg-white' : 'bg-gray-50' }} px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-900">
                                {{ $formation->title }}
                                <span class="block text-xs text-gray-500 mt-1">Acquise le {{ $formation->pivot->created_at?->format('d/m/Y') }}</span>
                            </dt>
                            <dd class="mt-1 text-sm text-gray-700 sm:mt-0 sm:col-span-2">
                                {{ $formation->excerpt }}
                                <ul class="mt-2 list-disc list-inside text-gray-600">
                                    @foreach($formation->description as $point)
                                        <li>{{ $point }}</li>
                                    @endforeach
                                </ul>
                            </dd>
                        </div>
                        @endforeach
                    @else
                        <div class="bg-gray-50 px-4 py-5 sm:px-6">
                            <span>Aucune formation pour le moment.</span>
                            <a href="{{ route('services.formation') }}" class="ml-2 text-blue-600 underline">Découvrir le catalogue</a>
                        </div>
                    @endif
                </dl>
            </div>
        </div>
    </div>
    
</x-app-layout>
