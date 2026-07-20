<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['details.product', 'payment'])->latest()->get();
        $totalOrders = Order::count();
        $processingOrders = Order::where('status', 'Diproses')->count();
        $completedOrders = Order::where('status', 'Selesai')->count();
        $cancelledOrders = Order::where('status', 'Dibatalkan')->count();

        return view('orders.index', compact(
            'orders',
            'totalOrders',
            'processingOrders',
            'completedOrders',
            'cancelledOrders'
        ));
    }

    public function create()
    {
        $products = Product::orderBy('name')->get();

        return view('orders.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'method' => ['required', Rule::in(['Tunai', 'QRIS'])],
            'payment_status' => ['required', Rule::in(['Belum Bayar', 'Lunas'])],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($validated) {
            $productIds = collect($validated['items'])->pluck('product_id')->unique();
            $products = Product::whereIn('id', $productIds)->lockForUpdate()->get()->keyBy('id');
            $totalPrice = 0;
            $items = [];

            $requestedQuantities = collect($validated['items'])
                ->groupBy('product_id')
                ->map(fn ($items) => $items->sum('quantity'));

            foreach ($requestedQuantities as $productId => $quantity) {
                $product = $products[$productId];

                if ($product->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$product->name} tidak cukup. Sisa stok: {$product->stock}.",
                    ]);
                }
            }

            foreach ($validated['items'] as $item) {
                $product = $products[$item['product_id']];
                $quantity = (int) $item['quantity'];

                $subtotal = $product->price * $quantity;
                $totalPrice += $subtotal;
                $items[] = compact('product', 'quantity', 'subtotal');
            }

            $order = Order::create([
                'customer_name' => $validated['customer_name'] ?: 'Pelanggan Umum',
                'phone' => $validated['phone'],
                'total_price' => $totalPrice,
                'status' => 'Diproses',
            ]);

            foreach ($items as $item) {
                $order->details()->create([
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'price' => $item['product']->price,
                    'subtotal' => $item['subtotal'],
                ]);

                $item['product']->decrement('stock', $item['quantity']);
            }

            $order->payment()->create([
                'method' => $validated['method'],
                'amount' => $totalPrice,
                'status' => $validated['payment_status'],
            ]);
        });

        return redirect()
            ->route('orders.index')
            ->with('success', 'Pesanan berhasil disimpan');
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['Diproses', 'Selesai', 'Dibatalkan'])],
        ]);

        $order->update($validated);

        if ($validated['status'] === 'Selesai') {
            $order->payment()->update(['status' => 'Lunas']);
        }

        return back()->with('success', 'Status pesanan berhasil diperbarui');
    }

    public function destroy(Order $order): RedirectResponse
    {
        $order->delete();

        return back()->with('success', 'Pesanan berhasil dihapus');
    }
}
