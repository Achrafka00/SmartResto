<?php

namespace App\Http\Controllers;

use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TableController extends Controller
{
    public function generateQrCode($tableNumber)
    {
        try {
            // Generate the menu URL
            $menuUrl = config('app.frontend_url') . "/menu/{$tableNumber}";
            
            // Generate QR code
            $qrCode = QrCode::format('png')
                ->size(300)
                ->margin(2)
                ->generate($menuUrl);

            // Create PDF with the QR code
            $pdf = PDF::loadView('qrcodes.table', [
                'tableNumber' => $tableNumber,
                'qrCode' => base64_encode($qrCode)
            ]);

            return $pdf->download("table-{$tableNumber}-qr.pdf");
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to generate QR code'], 500);
        }
    }

    public function index()
    {
        $tables = \App\Models\Table::all(); // Use Eloquent to fetch all tables
        return response()->json($tables);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'number' => 'required|integer|unique:tables',
            'seats' => 'required|integer|min:1',
            'status' => 'required|in:available,occupied,reserved',
        ]);

        // Use Eloquent to create the table
        $table = \App\Models\Table::create($validated);

        return response()->json(['message' => 'Table added successfully', 'table' => $table], 201);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'number' => 'required|integer|unique:tables,number,' . $id,
            'seats' => 'required|integer|min:1',
            'status' => 'required|in:available,occupied,reserved',
        ]);

        $table = \App\Models\Table::findOrFail($id);
        $table->update($validated);

        return response()->json(['message' => 'Table updated successfully', 'table' => $table]);
    }
}