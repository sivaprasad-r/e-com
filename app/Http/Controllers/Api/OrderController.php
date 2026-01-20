<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('items.product')->where('user_id', Auth::id())->latest()->get();
        return response()->json($orders);
    }

    public function store()
    {
        $cart = Cart::with('items.product')->where('user_id', Auth::id())->first();

        if (!$cart || $cart->items->count() == 0) {
            return response()->json(['message' => 'Cart is empty.'], 400);
        }

        try {
            DB::transaction(function () use ($cart) {
                $totalPrice = 0;
                foreach ($cart->items as $item) {
                    $totalPrice += $item->product->price * $item->quantity;
                    
                    // Check stock again
                    if ($item->product->stock < $item->quantity) {
                        throw new \Exception("Not enough stock for {$item->product->name}");
                    }
                }

                $order = Order::create([
                    'user_id' => Auth::id(),
                    'total_price' => $totalPrice,
                    'status' => 'pending',
                    'placed_at' => now(),
                ]);

                foreach ($cart->items as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item->product_id,
                        'quantity' => $item->quantity,
                        'price' => $item->product->price,
                    ]);

                    // Reduce stock
                    $item->product->decrement('stock', $item->quantity);
                }

                // Clear cart
                $cart->items()->delete();
                $cart->delete();

                // Send Email
                \Illuminate\Support\Facades\Mail::to(Auth::user())->send(new \App\Mail\OrderPlaced($order));
            });
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }

        return response()->json(['message' => 'Order placed successfully.']);
    }
}
