<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Http\Requests\CheckoutRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $cartItems = Cart::with('perfume.brand')
            ->where('user_id', Auth::id())
            ->get();

        $total = $cartItems->sum(fn($item) => $item->quantity * $item->perfume->price);

        return view('cart', compact('cartItems', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'perfume_id' => 'required|exists:perfumes,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Cart::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'perfume_id' => $request->perfume_id,
            ],
            [
                'quantity' => \DB::raw("quantity + {$request->quantity}"),
            ]
        );

        return redirect()->back()->with('success', 'Item added to cart successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);

        $cart = Cart::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $cart->update(['quantity' => $request->quantity]);

        return redirect()->back()->with('success', 'Cart updated successfully.');
    }

    public function remove($id)
    {
        $cart = Cart::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $cart->delete();

        return redirect()->back()->with('success', 'Item removed from cart.');
    }

    public function checkout()
    {
        $cartItems = Cart::with('perfume.brand')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Your cart is empty.');
        }

        $total = $cartItems->sum(fn($item) => $item->quantity * $item->perfume->price);

        return view('checkout', compact('cartItems', 'total'));
    }

    public function placeOrder(CheckoutRequest $request)
    {
        $cartItems = Cart::with('perfume')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Your cart is empty.');
        }

        $total = $cartItems->sum(fn($item) => $item->quantity * $item->perfume->price);

        $order = Order::create([
            'user_id' => Auth::id(),
            'order_number' => uniqid('ORD-'),
            'total_amount' => $total,
            'status' => 'pending',
            'payment_method' => $request->payment_method,
            'shipping_address' => $request->shipping_address,
            'notes' => $request->notes,
        ]);

        foreach ($cartItems as $cartItem) {
            OrderItem::create([
                'order_id' => $order->id,
                'perfume_id' => $cartItem->perfume_id,
                'quantity' => $cartItem->quantity,
                'price' => $cartItem->perfume->price,
            ]);
        }

        Cart::where('user_id', Auth::id())->delete();

        return redirect()->route('cart')->with('success', "Order {$order->order_number} placed successfully!");
    }
}
