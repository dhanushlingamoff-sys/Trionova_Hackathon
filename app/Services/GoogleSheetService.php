<?php

namespace App\Services;

use Google\Client;
use Google\Service\Sheets;
use Google\Service\Sheets\ValueRange;
use Exception;

class GoogleSheetService
{
    private Sheets $service;
    private string $spreadsheetId;

    public function __construct()
    {
        $client = new Client();
        $client->setApplicationName('Laravel Google Sheets');
        $client->setScopes([Sheets::SPREADSHEETS, Sheets::DRIVE]);
        $client->setAuthConfig(storage_path('app/google-sheets.json'));

        $this->service = new Sheets($client);
        $this->spreadsheetId = config('services.google.sheet_id');
    }

    /**
     * Get sheetId dynamically by tab name
     */
    private function getSheetIdByName(string $tab): int
    {
        $spreadsheet = $this->service->spreadsheets->get($this->spreadsheetId);

        foreach ($spreadsheet->getSheets() as $sheet) {
            if ($sheet->getProperties()->getTitle() === $tab) {
                return $sheet->getProperties()->getSheetId();
            }
        }

        throw new Exception("Sheet tab '{$tab}' not found.");
    }

    /**
     * Insert rows at TOP with space between teams
     */
    public function prependRows(array $rows, string $tab = 'Hackathon_Registrations')
    {
        $sheetId = $this->getSheetIdByName($tab);

        $this->service->spreadsheets->batchUpdate(
            $this->spreadsheetId,
            new \Google\Service\Sheets\BatchUpdateSpreadsheetRequest([
                'requests' => [[
                    'insertDimension' => [
                        'range' => [
                            'sheetId' => $sheetId,
                            'dimension' => 'ROWS',
                            'startIndex' => 1,
                            'endIndex' => count($rows) + 1,
                        ],
                        'inheritFromBefore' => false,
                    ],
                ]]
            ])
        );

        $body = new ValueRange(['values' => $rows]);

        $this->service->spreadsheets_values->update(
            $this->spreadsheetId,
            "{$tab}!B2",
            $body,
            ['valueInputOption' => 'RAW']
        );
    }

    /**
     * Append rows to bottom of sheet
     */
    public function appendRows(array $rows, string $tab = 'Popup_Registrations', string $startColumn = 'A')
{
    $body = new \Google\Service\Sheets\ValueRange([
        'values' => $rows
    ]);

    // Use this range format: start from column A (row number 1 is fine)
    // The API will automatically append below the last non-empty row
    $range = "{$tab}!{$startColumn}1";

    $this->service->spreadsheets_values->append(
        $this->spreadsheetId,
        $range,
        $body,
        [
            'valueInputOption' => 'RAW',        // store values as-is
            'insertDataOption' => 'INSERT_ROWS' // append below last row
        ]
    );
}
}