<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Models\OutgoingData;
use App\Models\IncommingData;
use Exception;

class OutgoingController extends Controller
{
    /**
     * Show the outgoing page with incoming data table.
     */
    public function showForm()
    {
        // Fetch incoming data with pagination (10 per page)
        $incomingData = IncommingData::where('status', 'success')
            ->latest()
            ->paginate(10);

        // Convert each row to JSON body for display
        foreach ($incomingData as $item) {
            $item->body = json_encode($item->only([
                'src_account_id',
                'amount',
                'merchant_id',
                'trx_hash',
                'terminalLabel',
                'currency',
                'storeName',
                'ext_id',
                'appr_code',
                'customer_name',
                'trx_short_hash',
                'trn_type',
                'billNumber',
                'fccref',
                'status'
            ]));
        }

        return view('dashboard.outgoing', compact('incomingData'));
    }

    /**
     * Send an outgoing request.
     */
    public function send(Request $request)
    {
        $validated = $request->validate([
            'src_account_id' => 'required|string',
            'amount'         => 'required|numeric',
            'merchant_id'    => 'nullable|string',
            'trx_hash'       => 'nullable|string',
            'terminalLabel'  => 'nullable|string',
            'currency'       => 'nullable|string|in:KHR,USD',
            'storeName'      => 'nullable|string',
            'ext_id'         => 'nullable|string',
            'appr_code'      => 'nullable|string',
            'customer_name'  => 'nullable|string',
            'trx_short_hash' => 'nullable|string',
            'trn_type'       => 'nullable|string',
            'billNumber'     => 'nullable|string',
            'fccref'         => 'nullable|string',
            'incoming_id'    => 'nullable|integer|exists:incomming_data,id',
        ]);

        $payload = $validated;
        $incomingId = $payload['incoming_id'] ?? null;
        $payloadHash = md5(json_encode($payload));
        $lockKey = "outgoing-lock-{$payloadHash}";

        try {
            $result = Cache::lock($lockKey, 10)->block(5, function () use ($payload, $payloadHash, $incomingId) {
                if (Cache::has("outgoing-processed-{$payloadHash}")) {
                    return response()->json([
                        'success' => false,
                        'responseCode' => 'ERR-DUPLICATE',
                        'responseMessage' => 'This payload was already submitted recently.'
                    ], 409);
                }

                $outgoing = OutgoingData::create(array_merge($payload, [
                    'status' => 'pending',
                    'incoming_id' => $incomingId,
                    'create_time' => now(),
                ]));

                $response = Http::timeout(10)->post('http://127.0.0.1:8000/api/generate-qr', $payload);

                $status = $response->successful() ? 'success' : 'failed';
                $outgoing->update(['status' => $status]);

                Cache::put("outgoing-processed-{$payloadHash}", true, 600);

                return response()->json([
                    'success' => $response->successful(),
                    'responseCode' => $response->successful() ? 'SUC-000' : 'ERR-API',
                    'responseMessage' => $response->successful() ? 'Outgoing request successful' : 'External API returned an error',
                    'data' => $response->successful() ? $response->json() : null,
                ], $response->successful() ? 200 : 500);
            });
        } catch (Exception $e) {
            Log::error("Outgoing request failed: {$e->getMessage()}", ['trace' => $e->getTraceAsString()]);
            return response()->json([
                'success' => false,
                'responseCode' => 'ERR-500',
                'responseMessage' => 'Outgoing request failed',
                'error' => $e->getMessage(),
            ], 500);
        }

        return $result ?? response()->json([
            'success' => false,
            'responseCode' => 'ERR-UNKNOWN',
            'responseMessage' => 'Unknown error processing outgoing request.'
        ], 500);
    }
}
