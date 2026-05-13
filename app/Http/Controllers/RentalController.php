<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RentalController extends Controller
{
    public function initiate(Request $request)
    {
        $rental = Rental::create([
            'user_id' => auth()->id(),
            'product_id' => $request->product,
            'duration' => $request->duration,
            'total_price' => $request->price,
            'status' => 'pending'
        ]);

        return redirect()->route('order.show', ['id' => $rental->id]);
    }

    public function show($id)
    {
        $rental = Rental::findOrFail($id);
        return view('order', compact('rental'));
    }

    public function cancel($id)
    {
        $rental = Rental::findOrFail($id);
        if ($rental->verification_path) {
            Storage::disk('public')->delete($rental->verification_path);
        }
        $rental->delete();
        return redirect()->route('dashboard');
    }

    public function checkout(Request $request, $id)
    {
        $rental = Rental::findOrFail($id);
        $rental->update([
            'delivery_type' => $request->delivery_type,
            'total_price' => $request->final_total, 
        ]);
        $subtotal = $rental->total_price - $request->delivery_fee;
        $deliveryFee = $request->delivery_fee;
        $tax = $subtotal * 0.10;
        $finalAmount = $subtotal + $deliveryFee + $tax;
        return view('checkout', compact('rental', 'subtotal', 'deliveryFee', 'tax', 'finalAmount'));
    }

    public function payment(Request $request, $id)
    {
        $rental = Rental::findOrFail($id);
        $data = $request->all();
        return view('payment', compact('rental', 'data'));
    }

    public function confirm(Request $request, $id)
    {
        $rental = Rental::findOrFail($id);
        $rental->update([
            'subtotal' => $request->subtotal,
            'delivery_fee' => $request->delivery_fee,
            'tax' => $request->tax,
            'total_price' => $request->final_amount,
            'payment_method' => $request->payment_method,
            'status' => 'pending'
        ]);
        return redirect()->route('order.thankyou', ['id' => $rental->id]);
    }

    public function receipt($id)
    {
        $rental = Rental::with(['user', 'product'])->findOrFail($id);
        if (!in_array($rental->status, ['confirmed', 'returning', 'completed'])) {
            return redirect()->route('dashboard')->with('error', 'Receipt is not available yet.');
        }
        return view('receipt', compact('rental'));
    }

    public function thankyou($id)
    {
        $rental = Rental::with('product')->findOrFail($id);
        return view('thankyou', compact('rental'));
    }

    public function returnItem($id)
    {
        $rental = Rental::where('user_id', auth()->id())->findOrFail($id);
        if ($rental->status !== 'confirmed') {
            return redirect()->back()->with('error', 'Only active rentals can be returned.');
        }
        $rental->update(['status' => 'returning']);
        return redirect()->back()->with('success', 'Return request sent. Please hand over the console to the admin/courier.');
    }
}
