<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\IncommingData;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\IncommingExport;
use Illuminate\Support\Facades\Cache;



class IncommingController extends Controller
{
    public function showForm()
    {
        return view('dashboard.incomming');
    }


    public function generate(Request $request)
    {
        $record = null;
        $response = null;
        $payload = [];
        $missingFields = [];

        try {
            $payload = json_decode($request->getContent(), true) ?: [];
            // ======== Define expected fields =======
            $expectedFields = [
                'src_account_id',
                'amount',
                'create_time',
                'merchant_id',
                'trx_hash',
                'terminalLabel',
                'currency',
                'storeName',
                'id',
                'customer_name',
                'trx_short_hash',
                'trn_type',
                'billNumber',
                'fccref',
                'status',
            ];
            // ========= Check for missing fields =========
            foreach ($expectedFields as $field) {
                if (!array_key_exists($field, $payload) || $payload[$field] === null || $payload[$field] === '') {
                    $missingFields[] = $field;
                }
            }
            // ========= Save to database =========
            $record = IncommingData::create([
                'src_account_id' => $payload['src_account_id'] ?? 'N/A',
                'amount'         => $payload['amount'] ?? 0,
                'create_time'    => $payload['create_time'] ?? now(),
                'merchant_id'    => $payload['merchant_id'] ?? 'N/A',
                'trx_hash'       => $payload['trx_hash'] ?? 'N/A',
                'terminalLabel' => $payload['terminalLabel'] ?? 'N/A',
                'currency'       => $payload['currency'] ?? 'KHR',
                'storeName'     => $payload['storeName'] ?? 'N/A',
                'ext_id'         => $payload['id'] ?? 'N/A',
                'appr_code'      => $payload['appr_code'] ?? 'N/A',
                'customer_name'  => $payload['customer_name'] ?? 'N/A',
                'trx_short_hash' => $payload['trx_short_hash'] ?? 'N/A',
                'trn_type'       => $payload['trn_type'] ?? 'N/A',
                'billNumber'    => $payload['billNumber'] ?? 'N/A',
                'fccref'         => $payload['fccref'] ?? 'N/A',
                // If any required field missing → force status = Error
                'status'         => !empty($missingFields) ? 'Error' : ($payload['status'] ?? 'N/A'),
            ]);

            // =========== Send to external API ===========
            $response = Http::withOptions(['verify' => false])
                ->post('https://admin-khqr-uat.cab.com.kh/khqr-api/incoming-transaction.php', $payload);
        } catch (\Throwable $e) {
            Log::error("❌ API request failed\nError: {$e->getMessage()}\nPayload: " . json_encode($payload, JSON_PRETTY_PRINT));

            return response()->json([
                'success'         => false,
                'responseCode'    => 'ERR-002',
                'responseMessage' => 'API request failed: ' . $e->getMessage()
            ], 500);
        } finally {
            if (!empty($missingFields)) {
                Log::info("⚠️ Error: missing incoming data\nRecord ID: {$record->id}\nMissing Fields: " . implode(', ', $missingFields) . "\nPayload: " . json_encode($payload, JSON_PRETTY_PRINT));
            } else {
                Log::info("✅ Successfully saved incoming data\nRecord ID: {$record->id}\nPayload: " . json_encode($payload, JSON_PRETTY_PRINT));
            }
        }

        return $response
            ? response()->json($response->json(), $response->status())
            : response()->json([
                'success'         => false,
                'responseCode'    => 'ERR-004',
                'responseMessage' => 'Unknown error'
            ], 500);
    }

    // form report
    public function FormReport(Request $request)
    {
        $search = $request->input('search');

        $incommingData = IncommingData::query()
            ->where('status', 'success')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('customer_name', 'like', "%$search%")
                        ->orWhere('src_account_id', 'like', "%$search%")
                        ->orWhere('merchant_id', 'like', "%$search%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('dashboard.incommingReport', compact('incommingData', 'search'));
    }


    public function exportExcel()
    {
        return Excel::download(new IncommingExport, 'incomming_data.xlsx');
    }

    // ===================== EXPORT PDF =====================
    public function exportPDF()
    {
        $incommingData = IncommingData::where('status', 'success')->get();
        $pdf = Pdf::loadView('dashboard.incommingPDF', compact('incommingData'));
        return $pdf->download('incomming_data.pdf');
    }

    public function checkLock()
    {
        $lockKey = 'incomming-generate-lock';

        return response()->json([
            'locked' => Cache::has($lockKey),
        ]);
    }
}
