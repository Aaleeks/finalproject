<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::where('is_active', true);

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%'.$request->search.'%');
        }

        $products = $query->latest()->paginate(9)->withQueryString();
        $categories = Product::select('category')->distinct()->pluck('category');

        return view('shop.index', [
            'products' => $products,
            'categories' => $categories,
            'currentCategory' => $request->category,
        ]);
    }

    public function show(string $slug): View
    {
        $product = Product::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $related = Product::where('is_active', true)->where('id', '!=', $product->id)->inRandomOrder()->take(3)->get();

        return view('shop.show', [
            'product' => $product,
            'related' => $related,
        ]);
    }

    public function cart(Request $request): View
    {
        $cart = $request->session()->get('cart', []);
        $subtotal = 0;

        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $shipping = $subtotal > 60 || $subtotal === 0 ? 0.00 : 4.99;
        $total = $subtotal + $shipping;

        return view('shop.cart', [
            'cart' => $cart,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $total,
        ]);
    }

    public function addToCart(Request $request, Product $product): RedirectResponse
    {
        $quantity = (int) $request->input('quantity', 1);

        if ($quantity < 1) {
            $quantity = 1;
        }

        if ($product->stock < $quantity) {
            return back()->with('error', 'Lo sentimos, no hay suficiente stock disponible de este producto.');
        }

        $cart = $request->session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $quantity;
        } else {
            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => (float) $product->price,
                'image' => $product->image,
                'category' => $product->category,
                'quantity' => $quantity,
            ];
        }

        $request->session()->put('cart', $cart);

        return redirect()->route('shop.cart')->with('success', '¡"'.$product->name.'" añadido a tu cesta!');
    }

    public function updateCart(Request $request, int $productId): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        $quantity = (int) $request->input('quantity', 1);

        if (isset($cart[$productId])) {
            if ($quantity <= 0) {
                unset($cart[$productId]);
            } else {
                $product = Product::find($productId);
                if ($product && $product->stock < $quantity) {
                    return back()->with('error', 'Stock máximo superado.');
                }
                $cart[$productId]['quantity'] = $quantity;
            }
            $request->session()->put('cart', $cart);
        }

        return redirect()->route('shop.cart')->with('info', 'Cesta de la compra actualizada.');
    }

    public function removeFromCart(Request $request, int $productId): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            $request->session()->put('cart', $cart);
        }

        return redirect()->route('shop.cart')->with('info', 'Artículo eliminado de la cesta.');
    }

    public function clearCart(Request $request): RedirectResponse
    {
        $request->session()->forget('cart');

        return redirect()->route('shop.cart')->with('info', 'Tu cesta ha sido vaciada.');
    }

    public function checkout(Request $request): View|RedirectResponse
    {
        $cart = $request->session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('shop.index')->with('warning', 'Tu cesta está vacía. Añade productos antes de finalizar compra.');
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $shipping = $subtotal > 60 ? 0.00 : 4.99;
        $total = $subtotal + $shipping;

        return view('shop.checkout', [
            'cart' => $cart,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $total,
            'user' => Auth::user(),
        ]);
    }

    public function processCheckout(Request $request): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('shop.index')->with('error', 'La cesta está vacía.');
        }

        $validated = $request->validate([
            'shipping_name' => ['required', 'string', 'max:100'],
            'shipping_email' => ['required', 'email', 'max:100'],
            'shipping_address' => ['required', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', 'max:100'],
            'shipping_postal_code' => ['required', 'string', 'max:20'],
            'shipping_country' => ['required', 'string', 'max:50'],
            'payment_method' => ['required', 'in:stripe,paypal,test_card'],
            'customer_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $shipping = $subtotal > 60 ? 0.00 : 4.99;
        $total = $subtotal + $shipping;

        $orderNumber = 'ORD-'.strtoupper(Str::random(8));
        $transactionId = 'tx_'.strtolower(Str::random(16));

        DB::beginTransaction();

        try {
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => $orderNumber,
                'subtotal' => $subtotal,
                'shipping' => $shipping,
                'total' => $total,
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'paid',
                'order_status' => 'processing',
                'transaction_id' => $transactionId,
                'shipping_name' => $validated['shipping_name'],
                'shipping_email' => $validated['shipping_email'],
                'shipping_address' => $validated['shipping_address'],
                'shipping_city' => $validated['shipping_city'],
                'shipping_postal_code' => $validated['shipping_postal_code'],
                'shipping_country' => $validated['shipping_country'],
                'customer_notes' => $validated['customer_notes'] ?? null,
            ]);

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'product_name' => $item['name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                ]);

                // Reduce stock
                $product = Product::find($item['id']);
                if ($product && $product->stock >= $item['quantity']) {
                    $product->decrement('stock', $item['quantity']);
                }
            }

            DB::commit();

            // Clear cart
            $request->session()->forget('cart');

            return redirect()->route('orders.show', $order->order_number)->with('success', '¡Pago procesado con éxito! Pedido #'.$order->order_number.' confirmado.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->with('error', 'Ocurrió un error al procesar el pedido. Por favor inténtalo de nuevo.');
        }
    }

    public function userOrders(): View
    {
        $orders = Auth::user()->orders()->with('items')->latest()->paginate(10);

        return view('shop.orders', [
            'orders' => $orders,
        ]);
    }

    public function showOrder(string $orderNumber): View
    {
        $order = Order::where('order_number', $orderNumber)->with(['items', 'user'])->firstOrFail();

        // If not admin, can only view own order
        if (! Auth::check() || (Auth::id() !== $order->user_id && ! Auth::user()->canModerate())) {
            abort(403, 'No tienes autorización para consultar este pedido.');
        }

        return view('shop.order-detail', [
            'order' => $order,
        ]);
    }
}
