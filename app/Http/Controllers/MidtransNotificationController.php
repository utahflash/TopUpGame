<?php

namespace App\Http\Controllers;

use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransNotificationController extends Controller
{
    public function store(Request $request, MidtransService $midtrans): JsonResponse
    {
        if (!$midtrans->isServerKeyConfigured()) {
            Log::error('Midtrans notification received without a configured server key.');

            return response()->json(['message' => 'Payment notifications are not configured.'], 503);
        }

        $notification = $request->validate([
            'order_id' => ['required', 'string', 'max:100'],
            'status_code' => ['required', 'string', 'max:3'],
            'gross_amount' => ['required', 'string', 'regex:/\A\d+(?:\.\d{1,2})?\z/'],
            'signature_key' => ['required', 'string', 'size:128'],
            'transaction_status' => ['required', 'string', 'max:30'],
            'fraud_status' => ['nullable', 'string', 'max:30'],
            'transaction_id' => ['nullable', 'string', 'max:100'],
            'payment_type' => ['nullable', 'string', 'max:50'],
        ]);

        if (!$midtrans->hasValidNotificationSignature($notification)) {
            Log::warning('Midtrans notification signature verification failed.', [
                'order_id' => $notification['order_id'],
            ]);

            return response()->json(['message' => 'Invalid notification signature.'], 403);
        }

        $midtrans->applyNotification($notification);

        return response()->json(['status' => 'ok']);
    }
}
