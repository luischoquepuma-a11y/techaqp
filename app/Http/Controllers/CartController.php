<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Stripe\Checkout\Session;
use Stripe\Stripe;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = CartItem::with('product.category')
            ->where('user_id', auth()->id())
            ->get();

        $total = $cartItems->sum(function ($item) {
            return $item->product->cost * $item->quantity;
        });

        $stripeTestMode = str_starts_with((string) config('services.stripe.secret'), 'sk_test_');

        return view('cart.index', compact('cartItems', 'total', 'stripeTestMode'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|in:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        if (DB::connection()->getDriverName() === 'pgsql') {
            $result = DB::selectOne(
                'SELECT add_product_to_cart(?, ?, ?) AS added',
                [auth()->id(), $product->id, 1]
            );
            $added = (bool) $result->added;
        } else {
            $added = DB::transaction(function () use ($product) {
                $cartItem = CartItem::query()
                    ->where('user_id', auth()->id())
                    ->where('product_id', $product->id)
                    ->lockForUpdate()
                    ->first();

                $currentQuantity = $cartItem?->quantity ?? 0;

                if ($currentQuantity + 1 > $product->stock) {
                    return false;
                }

                if ($cartItem) {
                    $cartItem->increment('quantity');
                } else {
                    CartItem::create([
                        'user_id' => auth()->id(),
                        'product_id' => $product->id,
                        'quantity' => 1,
                    ]);
                }

                return true;
            });
        }

        if (!$added) {
            return back()->with('error', 'Stock insuficiente.');
        }

        return back()->with('success', 'Producto agregado al carrito.');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $cartItem->product->stock,
        ]);

        $cartItem->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Carrito actualizado.');
    }

    public function remove(CartItem $cartItem)
    {
        $cartItem->delete();
        return back()->with('success', 'Producto eliminado del carrito.');
    }

    public function checkout()
    {
        $cartItems = CartItem::with('product')
            ->where('user_id', auth()->id())
            ->get();

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'El carrito está vacío.');
        }

        $lineItems = [];
        $total = 0;

        foreach ($cartItems as $item) {
            $lineItems[] = [
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => $item->product->name,
                    ],
                    'unit_amount' => intval($item->product->cost * 100),
                ],
                'quantity' => $item->quantity,
            ];
            $total += $item->product->cost * $item->quantity;
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        $session = Session::create([
            'payment_method_types' => ['card'],
            'wallet_options' => [
                'link' => [
                    'display' => 'never',
                ],
            ],
            'phone_number_collection' => [
                'enabled' => false,
            ],
            'line_items' => $lineItems,
            'mode' => 'payment',
            'success_url' => route('cart.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('cart.index'),
        ]);

        $order = Order::create([
            'user_id' => auth()->id(),
            'total' => $total,
            'status' => 'pending',
            'stripe_session_id' => $session->id,
        ]);

        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->product->cost,
            ]);
        }

        return redirect($session->url);
    }

    public function success(Request $request)
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $sessionId = $request->session_id;

        try {
            $session = Session::retrieve($sessionId);

            $order = Order::where('stripe_session_id', $sessionId)->first();

            if ($order && $order->status === 'pending') {
                if (DB::connection()->getDriverName() === 'pgsql') {
                    $result = DB::selectOne(
                        'SELECT complete_paid_order(?, ?) AS completed',
                        [$order->id, auth()->id()]
                    );
                    $completed = (bool) $result->completed;
                } else {
                    $completed = DB::transaction(function () use ($order) {
                        $order->update(['status' => 'completed']);

                        foreach ($order->items as $item) {
                            $item->product->decrement('stock', $item->quantity);
                        }

                        CartItem::where('user_id', auth()->id())->delete();

                        return true;
                    });
                }

                if (!$completed) {
                    return redirect()
                        ->route('cart.index')
                        ->with('error', 'No se pudo completar la compra por falta de stock.');
                }

                $order->refresh();

                $this->sendTelegramNotification($order);

                return view('cart.success', compact('order'));
            }

            return redirect()->route('cart.index')->with('error', 'Error al procesar la compra.');
        } catch (\Exception $e) {
            return redirect()->route('cart.index')->with('error', 'Error: ' . $e->getMessage());
        }
    }

    private function sendTelegramNotification(Order $order)
    {
        $token = env('TELEGRAM_BOT_TOKEN');
        $chatId = env('TELEGRAM_CHAT_ID');

        if (!$token || !$chatId) {
            return;
        }

        $message = "🛒 *Nueva Compra - Tech AQP*\n\n";
        $message .= "*Cliente:* {$order->user->name}\n";
        $message .= "*Email:* {$order->user->email}\n";
        $message .= "*Total:* \${$order->total}\n";
        $message .= "*Estado:* {$order->status}\n\n";
        $message .= "*Productos:*\n";

        foreach ($order->items as $item) {
            $message .= "- {$item->product->name} x{$item->quantity} = \${$item->price}\n";
        }

        try {
            Http::post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $message,
                'parse_mode' => 'Markdown',
            ]);
        } catch (\Exception $e) {
            \Log::error('Telegram notification error: ' . $e->getMessage());
        }
    }
}
