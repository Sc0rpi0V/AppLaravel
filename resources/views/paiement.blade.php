@vite('resources/css/app.css')
@include('_head')

<body class="antialiased">
    <div class="relative sm:flex sm:justify-center sm:items-center min-h-screen bg-dots-darker bg-center bg-gray-100 dark:bg-dots-lighter selection:bg-red-500 selection:text-white">
        
        @include('_nav')
        <div class="max-w-7xl mx-auto p-6 lg:p-8" style="margin-top: 90px;">
            <h1 class="text-4xl font-extrabold text-center text-gray-900 mb-12">Paiement de votre commande</h1>

            <div class="flex">
                <div class="w-1/2 pr-6">
                    <h2 class="text-2xl font-semibold mb-4">Récapitulatif de votre panier</h2>
                    @if(empty($cart))
                        <p>Votre panier est vide.</p>
                    @else
                        <table class="min-w-full bg-white rounded-lg shadow-lg">
                            <thead>
                                <tr>
                                    <th class="py-2 px-4 text-left">Formation</th>
                                    <th class="py-2 px-4 text-right">Prix</th>
                                    <th class="py-2 px-4 text-right">Quantité</th>
                                    <th class="py-2 px-4 text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $total = 0; @endphp
                                @foreach($cart as $item)
                                    @php $itemTotal = $item['price'] * $item['quantity']; @endphp
                                    <tr>
                                        <td class="py-2 px-4">{{ $item['name'] }}</td>
                                        <td class="py-2 px-4 text-right">{{ number_format($item['price'], 2) }}€</td>
                                        <td class="py-2 px-4 text-right">{{ $item['quantity'] }}</td>
                                        <td class="py-2 px-4 text-right">{{ number_format($itemTotal, 2) }}€</td>
                                    </tr>
                                    @php $total += $itemTotal; @endphp
                                @endforeach
                                <tr>
                                    <td colspan="3" class="py-2 px-4 text-right font-bold">Total</td>
                                    <td class="py-2 px-4 text-right font-bold">{{ number_format($total, 2) }}€</td>
                                </tr>
                            </tbody>
                        </table>
                    @endif
                </div>

                <div class="w-1/2 pl-6">
                    <h2 class="text-2xl font-semibold mb-4">Renseignement de votre moyen de paiement</h2>
                    <p class="mb-4 p-3 rounded bg-yellow-50 border border-yellow-300 text-sm text-yellow-800">
                        Paiement de démonstration : aucun débit n'est effectué et ni le numéro de carte complet ni le CVC ne sont enregistrés.
                    </p>
                    @if($errors->any())
                        <ul class="mb-4 p-3 rounded bg-red-50 border border-red-300 text-sm text-red-700 list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif
                    <form action="{{ route('paiement.submit') }}" method="POST">
                        @csrf
                        
                        <!-- Choix du mode de paiement -->
                        <div class="mb-4">
                            <label for="payment_method" class="block text-sm font-medium text-gray-700">Mode de paiement</label>
                            <select id="payment_method" name="payment_method" required class="mt-1 block w-full p-2 border rounded" onchange="togglePaymentMethod()">
                                <option value="rib">RIB (IBAN/BIC)</option>
                                <option value="card">Carte Bleue</option>
                            </select>
                        </div>

                        <!-- Formulaire RIB -->
                        <div id="rib_form" class="payment-form">
                            <div class="mb-4">
                                <label for="titulaire" class="block text-sm font-medium text-gray-700">Titulaire (Nom et prénom)</label>
                                @if(auth()->user())
                                    <input type="text" id="titulaire" name="titulaire" placeholder="{{ auth()->user()->firstname . ' ' . auth()->user()->name }}" class="mt-1 block w-full p-2 border rounded">
                                @else
                                    <input type="text" id="titulaire" name="titulaire" class="mt-1 block w-full p-2 border rounded">
                                @endif
                            </div>
                            <div class="mb-4">
                                <label for="nameBank" class="block text-sm font-medium text-gray-700">Nom de la Banque</label>
                                @if(auth()->user() && auth()->user()->paiementInfo)
                                    <input type="text" id="nameBank" name="nameBank" placeholder="{{ auth()->user()->paiementInfo->bankName }}" class="mt-1 block w-full p-2 border rounded">
                                @else
                                    <input type="text" id="nameBank" name="nameBank" class="mt-1 block w-full p-2 border rounded">
                                @endif
                            </div>
                            <div class="mb-4">
                                <label for="addressBank" class="block text-sm font-medium text-gray-700">Adresse (Banque)</label>
                                @if(auth()->user() && auth()->user()->paiementInfo)
                                    <input type="text" id="addressBank" name="addressBank" placeholder="{{ auth()->user()->paiementInfo->addressBank }}" class="mt-1 block w-full p-2 border rounded">
                                @else
                                    <input type="text" id="addressBank" name="addressBank" class="mt-1 block w-full p-2 border rounded">
                                @endif
                            </div>
                            <div class="mb-4">
                                <label for="iban" class="block text-sm font-medium text-gray-700">IBAN</label>
                                @if(auth()->user() && auth()->user()->paiementInfo)
                                    <input type="text" id="iban" name="iban" placeholder="{{ auth()->user()->paiementInfo->iban }}" class="mt-1 block w-full p-2 border rounded">
                                @else
                                    <input type="text" id="iban" name="iban" class="mt-1 block w-full p-2 border rounded">
                                @endif
                            </div>
                            <div class="mb-4">
                                <label for="bic" class="block text-sm font-medium text-gray-700">BIC</label>
                                @if(auth()->user() && auth()->user()->paiementInfo)
                                    <input type="text" id="bic" name="bic" placeholder="{{ auth()->user()->paiementInfo->bic }}" class="mt-1 block w-full p-2 border rounded">
                                @else
                                    <input type="text" id="bic" name="bic" class="mt-1 block w-full p-2 border rounded">
                                @endif
                            </div>
                        </div>

                        <!-- Formulaire Carte Bleue -->
                        <div id="card_form" class="payment-form hidden">
                            <div class="mb-4">
                                <label for="card_number" class="block text-sm font-medium text-gray-700">Numéro de carte</label>
                                <input type="text" id="card_number" name="card_number" inputmode="numeric" autocomplete="cc-number" maxlength="16" class="mt-1 block w-full p-2 border rounded">
                            </div>
                            <div class="mb-4">
                                <label for="card_holder" class="block text-sm font-medium text-gray-700">Titulaire de la carte</label>
                                <input type="text" id="card_holder" name="card_holder" class="mt-1 block w-full p-2 border rounded">
                            </div>
                            <div class="mb-4">
                                <label for="expiry_date" class="block text-sm font-medium text-gray-700">Date d'expiration</label>
                                <input type="text" id="expiry_date" name="expiry_date" placeholder="MM/AA" class="mt-1 block w-full p-2 border rounded">
                            </div>
                            <div class="mb-4">
                                <label for="cvc" class="block text-sm font-medium text-gray-700">CVC</label>
                                <input type="text" id="cvc" name="cvc" inputmode="numeric" autocomplete="cc-csc" maxlength="3" class="mt-1 block w-full p-2 border rounded">
                            </div>
                        </div>

                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Valider votre paiement
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    @include('_footer')

    <script>
        function togglePaymentMethod() {
            const method = document.getElementById('payment_method').value;
            document.getElementById('rib_form').classList.toggle('hidden', method !== 'rib');
            document.getElementById('card_form').classList.toggle('hidden', method !== 'card');
        }
    </script>
</body>
