<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OutgoingData extends Model
{
    protected $fillable = [
        'src_account_id',
        'amount',
        'create_time',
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
        'status',
        'incoming_id',
    ];

    public function incoming()
    {
        return $this->belongsTo(\App\Models\IncommingData::class, 'incoming_id');
    }
}
