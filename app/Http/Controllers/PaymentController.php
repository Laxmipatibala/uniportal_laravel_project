<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function complete(Request $request, Payment $payment)
    {
        $user = Auth::user();

        if ($payment->user_id !== $user->id) {
            abort(403);
        }

        if ($payment->status !== 'pending') {
            return back()->with('info', 'This payment has already been processed.');
        }

        $validated = $request->validate([
            'method' => 'required|in:card,upi',
            'card_number' => 'required_if:method,card|string|min:12|max:19',
            'card_holder' => 'required_if:method,card|string|max:255',
            'expiry_month' => 'required_if:method,card|digits_between:1,2',
            'expiry_year' => 'required_if:method,card|digits:4',
            'cvv' => 'required_if:method,card|digits_between:3,4',
            'upi_id' => 'required_if:method,upi|string|max:255',
        ]);

        $meta = [
            'gateway_reference' => 'LOCAL-' . Str::upper(Str::random(12)),
            'method' => $validated['method'],
        ];

        if ($validated['method'] === 'card') {
            $numbers = preg_replace('/\D+/', '', $validated['card_number']);
            $meta['card_last4'] = substr($numbers, -4);
            $meta['card_holder'] = $validated['card_holder'];
            $meta['expiry_month'] = $validated['expiry_month'];
            $meta['expiry_year'] = $validated['expiry_year'];
        } else {
            $meta['upi_id'] = $validated['upi_id'];
        }

        $payment->update([
            'method' => $validated['method'],
            'status' => 'completed',
            'meta' => $meta,
        ]);

        if ($payment->registration) {
            $payment->registration->update(['status' => 'confirmed']);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Payment completed successfully. Your booking has been confirmed.',
                'payment_id' => $payment->id,
            ]);
        }

        return back()->with('success', 'Payment completed successfully. Your booking has been confirmed.');
    }
}
