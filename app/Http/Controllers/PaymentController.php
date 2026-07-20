<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $payments = Payment::with('order')
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = $request->q;

                $query->whereHas('order', function ($orderQuery) use ($keyword) {
                    $orderQuery
                        ->where('customer_name', 'like', "%{$keyword}%")
                        ->orWhere('id', $keyword);
                });
            })
            ->when($request->filled('status') && $request->status !== 'Semua', fn ($query) => $query->where('status', $request->status))
            ->when($request->filled('method') && $request->method !== 'Semua', fn ($query) => $query->where('method', $request->method))
            ->latest()
            ->get();

        $todayPayments = Payment::whereDate('created_at', today())->sum('amount');
        $todayRevenue = Payment::whereDate('created_at', today())->where('status', 'Lunas')->sum('amount');
        $unpaidOrders = Payment::where('status', 'Belum Bayar')->count();

        return view('payments.index', compact(
            'payments',
            'todayPayments',
            'todayRevenue',
            'unpaidOrders'
        ));
    }

    public function update(Request $request, Payment $payment): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['Belum Bayar', 'Lunas'])],
        ]);

        $payment->update($validated);

        if ($validated['status'] === 'Lunas') {
            $payment->order?->update(['status' => 'Selesai']);
        }

        return back()->with('success', 'Status pembayaran berhasil diperbarui');
    }
}
