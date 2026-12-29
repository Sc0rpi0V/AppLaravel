<?php

namespace App\Http\Controllers;

use App\Models\Formations;
use App\Models\Order;
use App\Models\Paiement;
use App\Rules\ValidBic;
use App\Rules\ValidIban;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Paiement de démonstration : aucun prestataire n'est appelé.
 * Seuls le titulaire, l'expiration et les 4 derniers chiffres de la carte sont conservés.
 */
class PaiementController extends Controller
{
    public function showForm(): View|RedirectResponse
    {
        $cart = session()->get('cart', []);

        if (empty($cart) || ! session()->has('checkout_order_id')) {
            return redirect()->route('cart.view');
        }

        $total = CartController::total($cart);

        return view('paiement', compact('cart', 'total'));
    }

    public function handleFormPaiement(Request $request): RedirectResponse
    {
        $cart = session()->get('cart', []);
        $order = Order::where('user_id', $request->user()->id)->find(session()->get('checkout_order_id'));

        if (empty($cart) || ! $order) {
            return redirect()->route('cart.view');
        }

        $method = $request->validate([
            'payment_method' => 'required|string|in:rib,card',
        ])['payment_method'];

        if ($method === 'rib') {
            $paiementData = $request->validate([
                'titulaire' => 'required|string|max:255',
                'nameBank' => 'required|string|max:255',
                'addressBank' => 'required|string|max:255',
                'bic' => ['required', 'string', 'max:11', new ValidBic],
                'iban' => ['required', 'string', 'max:34', new ValidIban],
            ]);
        } else {
            $card = $request->validate([
                'card_number' => ['required', 'digits:16'],
                'card_holder' => 'required|string|max:255',
                'expiry_date' => ['required', 'regex:/^(0[1-9]|1[0-2])\/\d{2}$/'],
                'cvc' => ['required', 'digits:3'],
            ]);

            $paiementData = [
                'card_holder' => $card['card_holder'],
                'expiry_date' => $card['expiry_date'],
                'card_last4' => substr($card['card_number'], -4),
            ];
        }

        DB::transaction(function () use ($request, $cart, $order, $method, $paiementData) {
            Paiement::create($paiementData + [
                'payment_method' => $method,
                'user_id' => $request->user()->id,
                'order_id' => $order->id,
                'amount' => CartController::total($cart),
            ]);

            $formationIds = Formations::whereIn('id', array_column($cart, 'id'))->pluck('id');
            $request->user()->formations()->syncWithoutDetaching($formationIds);
        });

        session()->forget(['cart', 'checkout_order_id']);

        return redirect()->route('checkout.complete')->with('success', 'Votre commande a été passée avec succès !');
    }
}
