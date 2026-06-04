<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Cat;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class CheckoutController extends Controller
{
    public function addToCart(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|integer',
            'type' => 'required|in:product,cat',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $id = $validated['id'];
        $type = $validated['type'];
        $qty = $validated['quantity'] ?? 1;

        $cart = session()->get('cart', []);
        $cartKey = $type.'_'.$id;

        if ($type === 'product') {
            $product = Product::findOrFail($id);
            if ($product->stock < 1) {
                return redirect()->back()->with('error', 'Product is out of stock.');
            }

            if (isset($cart[$cartKey])) {
                $newQty = $cart[$cartKey]['quantity'] + $qty;
                if ($product->stock < $newQty) {
                    return redirect()->back()->with('error', 'Cannot add more. Not enough stock.');
                }
                $cart[$cartKey]['quantity'] = $newQty;
            } else {
                $cart[$cartKey] = [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'image' => $product->image,
                    'quantity' => $qty,
                    'type' => 'product',
                ];
            }
        } elseif ($type === 'cat') {
            $cat = Cat::findOrFail($id);
            if ($cat->status === 'Adopted') {
                return redirect()->back()->with('error', 'This cat has already been adopted.');
            }

            if (isset($cart[$cartKey])) {
                return redirect()->route('public.cart')->with('info', 'Cat is already in your cart.');
            }

            $cart[$cartKey] = [
                'id' => $cat->id,
                'name' => $cat->name,
                'price' => 0,
                'image' => $cat->image,
                'quantity' => 1,
                'type' => 'cat',
                'age' => $cat->age,
                'gender' => $cat->gender,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Item added to cart successfully.');
    }

    public function removeFromCart(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|integer',
            'type' => 'required|in:product,cat',
        ]);

        $cartKey = $validated['type'].'_'.$validated['id'];

        $cart = session()->get('cart', []);

        if (isset($cart[$cartKey])) {
            unset($cart[$cartKey]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Item removed from cart.');
    }

    public function updateCart(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
        ]);

        $id = $validated['id'];
        $qty = $validated['quantity'];
        $cartKey = 'product_'.$id;

        $cart = session()->get('cart', []);

        if (isset($cart[$cartKey])) {
            $product = Product::findOrFail($id);
            if ($product->stock < $qty) {
                return redirect()->back()->with('error', "Not enough stock for {$product->name}. Max available: {$product->stock}");
            }
            $cart[$cartKey]['quantity'] = $qty;
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Cart updated.');
    }

    public function cart()
    {
        $cart = session()->get('cart', []);

        return view('public.cart', compact('cart'));
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('public.shop')->with('error', 'Your cart is empty.');
        }

        return view('public.checkout', compact('cart'));
    }

    public function process(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('public.shop')->with('error', 'Your cart is empty.');
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'shipping_recipient' => 'required|string|max:255',
            'shipping_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'shipping_city' => 'required|string|max:255',
            'shipping_postal_code' => 'required|string|max:10',
            'payment_method' => 'required|string|in:QRIS,None',
            'customer_notes' => 'nullable|string|max:1000',
        ]);

        try {
            $order = DB::transaction(function () use ($validated, $cart) {
                $totalAmount = 0;
                $itemsToCreate = [];

                foreach ($cart as $item) {
                    if ($item['type'] === 'product') {
                        $product = Product::lockForUpdate()->findOrFail($item['id']);
                        if ($product->stock < $item['quantity']) {
                            throw new \Exception("Product {$product->name} does not have enough stock.");
                        }

                        // Deduct stock
                        $product->decrement('stock', $item['quantity']);

                        $price = $product->price;
                        $totalAmount += $price * $item['quantity'];

                        $itemsToCreate[] = [
                            'product_id' => $product->id,
                            'cat_id' => null,
                            'quantity' => $item['quantity'],
                            'price' => $price,
                        ];
                    } elseif ($item['type'] === 'cat') {
                        $cat = Cat::lockForUpdate()->findOrFail($item['id']);
                        if ($cat->status === 'Adopted') {
                            throw new \Exception("Cat {$cat->name} is already adopted.");
                        }

                        // Mark as adopted
                        $cat->update(['status' => 'Adopted']);

                        $price = 0; // Adoption is free
                        $itemsToCreate[] = [
                            'product_id' => null,
                            'cat_id' => $cat->id,
                            'quantity' => 1,
                            'price' => $price,
                        ];
                    }
                }

                // Generate order code (PWD + padded auto-increment)
                $nextId = DB::table('orders')->max('id') + 1;
                $orderCode = 'PWD'.str_pad($nextId, 3, '0', STR_PAD_LEFT);

                $order = Order::create([
                    'order_code' => $orderCode,
                    'user_id' => auth()->id(),
                    'customer_name' => $validated['customer_name'],
                    'customer_phone' => $validated['customer_phone'],
                    'shipping_recipient' => $validated['shipping_recipient'],
                    'shipping_phone' => $validated['shipping_phone'],
                    'shipping_address' => $validated['shipping_address'],
                    'shipping_city' => $validated['shipping_city'],
                    'shipping_postal_code' => $validated['shipping_postal_code'],
                    'total_amount' => $totalAmount,
                    'payment_method' => $validated['payment_method'],
                    'status' => 'Pending',
                    'customer_notes' => $validated['customer_notes'] ?? null,
                ]);

                foreach ($itemsToCreate as $item) {
                    $item['order_id'] = $order->id;
                    OrderItem::create($item);
                }

                return $order;
            });

            // Clear session cart
            session()->forget('cart');

            return redirect()->route('public.payment', $order->order_code)
                ->with('success', 'Order created successfully. Please complete the payment.');

        } catch (\Exception $e) {
            Log::error('Checkout error: '.$e->getMessage());

            return redirect()->back()->withInput()->with('error', 'Checkout failed: '.$e->getMessage());
        }
    }

    public function payment($order_code)
    {
        $order = Order::with(['items.product', 'items.cat'])->where('order_code', $order_code)->firstOrFail();

        return view('public.payment', compact('order'));
    }

    public function confirm(Request $request, $order_code)
    {
        $order = Order::where('order_code', $order_code)->firstOrFail();

        if ($order->total_amount > 0) {
            $request->validate([
                'payment_proof' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            if ($request->hasFile('payment_proof')) {
                // Delete old proof if it exists
                if ($order->payment_proof && Storage::disk('public')->exists($order->payment_proof)) {
                    Storage::disk('public')->delete($order->payment_proof);
                }
                $path = $request->file('payment_proof')->store('payment_proofs', 'public');
                $order->update([
                    'payment_proof' => $path,
                ]);
            }

            return redirect()->route('public.invoice', $order->order_code)
                ->with('success', 'Payment proof uploaded successfully! Awaiting verification from admin.');
        }

        // For free adoption requests
        return redirect()->route('public.invoice', $order->order_code)
            ->with('success', 'Adoption request submitted successfully! Admin will contact you soon.');
    }

    public function invoice($order_code)
    {
        $order = Order::with(['items.product', 'items.cat'])->where('order_code', $order_code)->firstOrFail();

        return view('public.invoice', compact('order'));
    }

    public function orders(): View
    {
        $orders = auth()->user()->orders()->orderBy('created_at', 'desc')->paginate(10);

        return view('public.orders', compact('orders'));
    }
}
