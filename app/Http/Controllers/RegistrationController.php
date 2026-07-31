<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;
use App\Services\GoogleSheetService;
use Illuminate\Support\Facades\Log;


class RegistrationController extends Controller
{
    public function store(Request $request)
{
    // Save to DB
    $data = Registration::create([
        'full_name' => $request->full_name,
        'email' => $request->email,
        'phone' => $request->phone,
        'category' => $request->category,
    ]);

    // Google Sheets
    try {
    $sheet = new GoogleSheetService();

    $rows = [
        [
            $data->full_name,
            $data->email,
            $data->phone,
            $data->category,
            now()->setTimezone('Asia/Kolkata')->toDateTimeString(),
        ]
    ];

    $sheet->appendRows($rows, 'Popup_Registrations', 'A');
    Log::info('Google Sheets append success', $rows);

} catch (\Exception $e) {
    Log::error('Google Sheet error: ' . $e->getMessage());
}

    // Determine redirect URL
    if ($request->category == 'agentic_ai') {
        $redirectUrl = '/agentic-ai';
    } else {
        $redirectUrl = '/';
    }

    // Return JSON for AJAX
    return response()->json([
        'success' => true,
        'redirect' => $redirectUrl
    ]);
}
}
