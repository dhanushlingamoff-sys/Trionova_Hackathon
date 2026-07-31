<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use App\Models\Team;
use App\Models\Member;
use App\Services\GoogleSheetService;

class PaymentController extends Controller
{
    /* =========================
     * CREATE PAYMENT
     * ========================= */
    public function create(Request $request)
    {
        $data = $request->all();

        session(['registration_data' => $data]);

        $orderId = 'order_' . Str::random(10);

        $response = Http::withHeaders([
            'x-client-id'     => config('services.cashfree.app_id'),
            'x-client-secret' => config('services.cashfree.secret'),
            'x-api-version'   => '2023-08-01',
        ])->post(config('services.cashfree.base_url') . '/pg/orders', [ 
            "order_id"       => $orderId,
            "order_amount"   => 10,
            "order_currency" => "INR",
            "customer_details" => [
                "customer_id"    => $orderId,
                "customer_name"  => $data['memberName'][0] ?? "Team Lead",
                "customer_email" => $data['memberEmail'][0] ?? "test@example.com",
                "customer_phone" => $data['memberPhone'][0] ?? "9999999999",
            ],
            "order_meta" => [
                "return_url" => route('payment-success') . "?order_id={order_id}",
            ]
        ]);

        // if (!$response->successful()) {
        //     return response()->json(['error' => 'Payment failed'], 500);
        // }

        if (!$response->successful()) {
    Log::error('Cashfree API failed', [
        'status' => $response->status(),
        'body'   => $response->body(),
    ]);

    return response()->json([
        'error'   => 'Payment failed',
        'details' => $response->body()
    ], 500);
}

        return response()->json([
            'payment_session_id' => $response['payment_session_id']
        ]);
    }

    /* =========================
     * PAYMENT SUCCESS
    * ========================= */

    public function success(Request $request)
{
    $orderId = $request->query('order_id');

    if (!$orderId) {
        return redirect('/form')->with('error', 'Invalid payment');
    }

    $verify = Http::withHeaders([
        'x-client-id'     => config('services.cashfree.app_id'),
        'x-client-secret' => config('services.cashfree.secret'),
        'x-api-version'   => '2023-08-01',
    ])->get(config('services.cashfree.base_url') . "/pg/orders/{$orderId}");

    if (
        !$verify->successful() ||
        ($verify['order_status'] ?? '') !== 'PAID'
    ) {
        return redirect('/form')->with('error', 'Payment not confirmed');
    }

    // ✅ Prevent duplicate processing
    if (Team::where('order_id', $orderId)->exists()) {
        return redirect('/thankyou');
    }

    $data = session('registration_data');

    if (!$data) {
        // Payment succeeded but session lost
        Log::warning('Session lost for paid order', ['order_id' => $orderId]);
        return redirect('/thankyou');
    }

    /* 1️⃣ Save Team */
        $team = Team::create([
            'team_name'      => $data['teamName'],
            'college_name'   => $data['collegeName'],
            'team_size'      => $data['teamSize'],
            'order_id'       => $orderId,
            'payment_status' => 'PAID',
            'paid_at'        => now(),
        ]);

        /* 2️⃣ Save Members */
        if (!empty($data['memberName']) && is_array($data['memberName'])) {
    foreach ($data['memberName'] as $i => $name) {
        Member::create([
            'team_id'    => $team->id,
            'name'       => $name,
            'email'      => $data['memberEmail'][$i] ?? null,
            'phone'      => $data['memberPhone'][$i] ?? null,
            'department' => $data['memberDept'][$i] ?? null,
        ]);
    }
}


        /* 3️⃣ GOOGLE SHEETS (TOP + GROUPED + SPACE) */
        try {
            $sheet = new GoogleSheetService();

            $rows = [];

            // 🔹 Empty row before each team
            $rows[] = [];

            foreach ($team->members()->orderBy('id')->get() as $member) {
                $rows[] = [
                    $team->team_name,
                    $team->college_name,
                    $team->team_size,
                    $member->name,
                    $member->email,
                    $member->phone,
                    $member->department,
                    now()->setTimezone('Asia/Kolkata')->toDateTimeString(),
                ];
            }

            $membersCount = Member::where('team_id', $team->id)->count();
                Log::info('MEMBERS AFTER INSERT', [
                    'team_id' => $team->id,
                    'count' => $membersCount,
                ]);


            $sheet->prependRows($rows);

        } catch (\Exception $e) {
            Log::error('Google Sheet error: ' . $e->getMessage());
        }

    session()->forget('registration_data');

    return redirect('/thankyou');
}

}
