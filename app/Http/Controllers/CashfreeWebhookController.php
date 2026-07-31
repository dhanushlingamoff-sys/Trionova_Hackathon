<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Models\Team;

class CashfreeWebhookController extends Controller
{
    public function handle(Request $request)
    {
        // 🔐 1. Verify Signature
        if (!$this->verifySignature($request)) {
            Log::warning('Cashfree Webhook: Invalid signature');
            return response()->json(['error' => 'Invalid signature'], 401);
        }

        $payload = $request->all();
        Log::info('Cashfree Webhook Payload', $payload);

        $orderId     = $payload['data']['order']['order_id'] ?? null;
        $orderStatus = $payload['data']['order']['order_status'] ?? null;

        if (!$orderId) {
            return response()->json(['error' => 'Order ID missing'], 400);
        }

        // 🔁 2. Idempotency check
        $team = Team::where('order_id', $orderId)->first();

        if ($team && $team->payment_status === 'PAID') {
            return response()->json(['message' => 'Already processed'], 200);
        }

        // ✅ 3. Only accept PAID
        if ($orderStatus !== 'PAID') {
            Log::info("Webhook ignored for order {$orderId} with status {$orderStatus}");
            return response()->json(['message' => 'Ignored'], 200);
        }

        // 🔎 4. Server-side verification (DOUBLE CHECK)
        if (!$this->verifyOrderWithCashfree($orderId)) {
            Log::error("Order verification failed for {$orderId}");
            return response()->json(['error' => 'Verification failed'], 400);
        }

        // 🧾 5. Update DB
        Team::where('order_id', $orderId)->update([
            'payment_status' => 'PAID',
            'paid_at'        => now(),
        ]);

        return response()->json(['status' => 'success'], 200);
    }

    /* ===============================
     * VERIFY SIGNATURE
     * =============================== */
    private function verifySignature(Request $request): bool
    {
        $signature = $request->header('x-webhook-signature');
        $timestamp = $request->header('x-webhook-timestamp');

        if (!$signature || !$timestamp) {
            return false;
        }

        $rawBody = $request->getContent();

        $secret = config('services.cashfree.webhook_secret');

        $generated = base64_encode(
            hash_hmac('sha256', $timestamp . $rawBody, $secret, true)
        );

        return hash_equals($generated, $signature);
    }

    /* ===============================
     * VERIFY ORDER WITH CASHFREE
     * =============================== */
    private function verifyOrderWithCashfree(string $orderId): bool
    {
        $response = Http::withHeaders([
            'x-client-id'     => config('services.cashfree.app_id'),
            'x-client-secret' => config('services.cashfree.secret'),
            'x-api-version'   => '2023-08-01',
        ])->get(config('services.cashfree.base_url') . "/pg/orders/{$orderId}");

        return $response->successful()
            && ($response['order_status'] ?? '') === 'PAID';
    }
}
