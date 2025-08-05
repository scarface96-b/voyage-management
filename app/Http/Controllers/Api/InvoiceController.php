<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    /**
     * Get the next sequence number for invoice generation
     */
    public function getNextSequence(Request $request)
    {
        $request->validate([
            'date' => 'required|string|size:8|regex:/^\d{8}$/'
        ]);

        $date = $request->date;

        try {
            return DB::transaction(function () use ($date) {
                // Lock the row for the given date or create it if not exists
                $counter = DB::table('invoice_counters')
                    ->where('date', $date)
                    ->lockForUpdate()
                    ->first();

                if ($counter) {
                    $nextSequence = $counter->sequence + 1;
                } else {
                    $nextSequence = 1;
                }

                return response()->json([
                    'success' => true,
                    'sequence' => $nextSequence,
                    'preview' => "FAC-{$date}-" . str_pad($nextSequence, 4, '0', STR_PAD_LEFT)
                ]);
            });
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Unable to generate sequence number',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
