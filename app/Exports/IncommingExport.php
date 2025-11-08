<?php

namespace App\Exports;

use App\Models\IncommingData;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class IncommingExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    public function collection()
    {
        return IncommingData::where('status', 'success')->get([
            'id',
            'customer_name',
            'src_account_id',
            'amount',
            'currency',
            'merchant_id',
            'storeName',
            'terminalLabel',
            'trx_hash',
            'trx_short_hash',
            'trn_type',
            'billNumber',
            'fccref',
            'status',
            'created_at',
        ]);
    }

    public function headings(): array
    {
        return [
            'ID',
            'Customer Name',
            'Source Account ID',
            'Amount',
            'Currency',
            'Merchant ID',
            'Store Name',
            'Terminal Label',
            'Transaction Hash',
            'Short Hash',
            'Transaction Type',
            'Bill Number',
            'FCC Reference',
            'Status',
            'Created At',
        ];
    }
}
