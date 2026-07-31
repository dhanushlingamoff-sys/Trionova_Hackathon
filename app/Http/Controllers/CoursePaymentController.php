<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\CourseRegistration;
use App\Models\FlagshipRegistration;
use App\Services\GoogleSheetService;

class CoursePaymentController extends Controller
{
    public function create(Request $request)
    {
        try {

            $data = $request->validate([
                'type' => 'required|string',
                'name'  => 'required|string|min:3',
                'email' => 'required|email',
                'phone' => 'required|digits:10',
                'event' => 'required|string',
                'amount' => 'required|numeric|min:1'
            ]);

            session(['course_data' => $data]);

            $orderId = 'course_' . Str::random(10);

            $response = Http::withHeaders([
                'x-client-id'     => config('services.cashfree.app_id'),
                'x-client-secret' => config('services.cashfree.secret'),
                'x-api-version'   => '2023-08-01',
            ])->post(config('services.cashfree.base_url') . '/pg/orders', [
                "order_id"       => $orderId,
                "order_amount" => $data['amount'],
                "order_currency" => "INR",

                "customer_details" => [
                    "customer_id"    => $orderId,
                    "customer_name"  => $data['name'],
                    "customer_email" => $data['email'],
                    "customer_phone" => $data['phone'],
                ],

                "order_meta" => [
                    "return_url" => route('course.success') . "?order_id={order_id}",
                ]
            ]);

            Log::info('Course Cashfree Response', [
                'status' => $response->status(),
                'body'   => $response->body()
            ]);

            if (!$response->successful()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment failed',
                    'details' => $response->json()
                ], 500);
            }

            if (!isset($response['payment_session_id'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment session missing',
                    'details' => $response->json()
                ], 500);
            }

            return response()->json([
                'success' => true,
                'payment_session_id' => $response['payment_session_id']
            ]);

        } catch (\Exception $e) {

            Log::error('Course Payment Error', [
                'message' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function success(Request $request)
{
    $orderId = $request->query('order_id');

    if (!$orderId) {
        return redirect('/')->with('error', 'Invalid payment');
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
        return redirect('/')->with('error', 'Payment not confirmed');
    }

    $data = session('course_data');

    if (!$data) {
        return redirect('/thankyou');
    }

    /*
    |--------------------------------------------------------------------------
    | SAVE BASED ON TYPE
    |--------------------------------------------------------------------------
    */

    if ($data['type'] === 'flagship') {

        // prevent duplicate
        if (FlagshipRegistration::where('order_id', $orderId)->exists()) {
            return redirect('/thankyou');
        }

        $registration = FlagshipRegistration::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'event' => $data['event'],
            'order_id' => $orderId,
            'payment_status' => 'PAID'
        ]);

        $sheetName = 'Flagship_Registrations';

    } else {

        // normal event
        if (CourseRegistration::where('order_id', $orderId)->exists()) {
            return redirect('/thankyou');
        }

        $registration = CourseRegistration::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'event' => $data['event'],
            'order_id' => $orderId,
            'payment_status' => 'PAID'
        ]);

        $sheetName = 'Course_Registrations';
    }

    /*
    |--------------------------------------------------------------------------
    | GOOGLE SHEET
    |--------------------------------------------------------------------------
    */

    try {
        $sheet = new GoogleSheetService();

        $rows = [[
            $registration->name,
            $registration->email,
            $registration->phone,
            $registration->event,
            now()->setTimezone('Asia/Kolkata')->toDateTimeString()
        ]];

        $sheet->appendRows($rows, $sheetName);

    } catch (\Exception $e) {
        Log::error('Course Sheet Error: ' . $e->getMessage());
    }

    session()->forget('course_data');

    return redirect('/thankyou');
}
}