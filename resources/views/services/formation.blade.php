@vite('resources/css/app.css')
@include('_head')

<body class="antialiased">
    <div class="relative sm:flex sm:justify-center sm:items-center min-h-screen bg-dots-darker bg-center bg-gray-100 dark:bg-dots-lighter selection:bg-red-500 selection:text-white">
        
        @include('_nav')

        <div class="max-w-7xl mx-auto p-6 lg:p-8">
            <div class="mt-16">
                <h1 class="text-4xl font-extrabold text-center text-gray-900 mb-8">Formations sur WordPress</h1>

                @if(session('success'))
                    <div class="bg-green-600 text-white p-4 rounded mb-6">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="bg-red-600 text-white p-4 rounded mb-6">{{ session('error') }}</div>
                @endif

                <nav class="flex flex-wrap justify-center gap-2 mb-10" aria-label="Filtrer par catégorie">
                    <a href="{{ route('services.formation') }}"
                       class="px-4 py-1 rounded-full border {{ empty($selected) ? 'bg-gray-900 text-white border-gray-900' : 'bg-white text-gray-700 border-gray-300 hover:border-gray-900' }}">
                        Toutes
                    </a>
                    @foreach($categories as $category)
                        <a href="{{ route('services.formation', ['category' => $category]) }}"
                           class="px-4 py-1 rounded-full border {{ in_array($category, $selected) ? 'bg-gray-900 text-white border-gray-900' : 'bg-white text-gray-700 border-gray-300 hover:border-gray-900' }}">
                            {{ $labels[$category] ?? ucfirst(str_replace('-', ' ', $category)) }}
                        </a>
                    @endforeach
                </nav>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                    @forelse($formations as $formation)
                        <section class="bg-white p-6 rounded-lg shadow-lg flex flex-col" id="{{ $formation->slug }}">
                            <h2 class="text-2xl font-semibold text-gray-800">{{ $formation->title }}</h2>
                            <p class="text-lg text-green-600 mt-2"><strong>Prix :</strong> {{ $formation->formatted_price }}</p>
                            <div class="mt-4 flex-1">
                                <p class="text-lg text-gray-700">{{ $formation->excerpt }}</p>
                                <ul class="mt-2 text-gray-600 list-disc list-inside">
                                    @foreach($formation->description as $description)
                                        <li>{{ $description }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @if(in_array($formation->id, $ownedIds))
                                <a href="{{ route('formations') }}" class="self-start bg-green-600 text-white font-bold py-2 px-4 rounded mt-4">
                                    Déjà acquise — voir mes formations
                                </a>
                            @elseif(auth()->check())
                                <form action="{{ route('cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="formation_id" value="{{ $formation->id }}">
                                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mt-4">
                                        Ajouter au panier
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="self-start bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mt-4">
                                    Se connecter pour acheter
                                </a>
                            @endif
                        </section>
                    @empty
                        <p class="text-center text-gray-600 md:col-span-2">Aucune formation dans cette catégorie.</p>
                    @endforelse

                </div>
            </div>
        </div>
        
    </div>

    @include('_footer')
    
</body>
