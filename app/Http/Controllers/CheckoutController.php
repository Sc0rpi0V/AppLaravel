<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function showForm(): View|RedirectResponse
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.view');
        }

        $total = CartController::total($cart);

        return view('checkout', compact('cart', 'total'));
    }

    public function handleForm(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'firstname' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'address' => 'required|string|max:255',
            'address2' => 'nullable|string|max:255',
            'city' => 'required|string|max:255',
            'postal_code' => 'required|string|max:10',
            'phone' => 'required|string|max:20',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.view');
        }

        $order = Order::create($validatedData + [
            'user_id' => $request->user()->id,
            'total' => CartController::total($cart),
        ]);

        session()->put('checkout_order_id', $order->id);

        return redirect()->route('paiement.view');
    }

    public function orderComplete(): View
    {
        return view('order_complete');
    }
}
