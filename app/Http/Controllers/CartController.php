<?php

namespace App\Http\Controllers;

use App\Models\Formations;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Panier en session. Le prix vient toujours de la base, jamais du formulaire.
 * Une formation ne s'achète qu'une fois : quantité fixée à 1.
 */
class CartController extends Controller
{
    public function addToCart(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'formation_id' => ['required', 'integer', 'exists:formations,id'],
        ]);

        $formation = Formations::active()->findOrFail($data['formation_id']);

        if ($request->user()?->formations()->whereKey($formation->id)->exists()) {
            return redirect()->route('services.formation')->with('error', 'Vous avez déjà accès à cette formation.');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$formation->id])) {
            return redirect()->route('services.formation')->with('success', 'Cette formation est déjà dans votre panier.');
        }

        $cart[$formation->id] = [
            'id' => $formation->id,
            'name' => $formation->title,
            'price' => $formation->price,
            'quantity' => 1,
        ];

        session()->put('cart', $cart);

        return redirect()->route('services.formation')->with('success', 'Formation ajoutée au panier !');
    }

    public function viewCart(): View
    {
        $cart = session()->get('cart', []);

        return view('cart', compact('cart'));
    }

    public function updateQuantity(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'formation' => ['required'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = session()->get('cart', []);
        $key = $data['formation'];

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] -= (int) $data['quantity'];

            if ($cart[$key]['quantity'] <= 0) {
                unset($cart[$key]);
            }

            session()->put('cart', $cart);
        }

        return redirect()->route('cart.view')->with('success', 'Panier mis à jour.');
    }

    public static function total(array $cart): int
    {
        return (int) array_sum(array_map(fn ($item) => $item['price'] * $item['quantity'], $cart));
    }
}
