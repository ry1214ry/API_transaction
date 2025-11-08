<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class IncommingData extends Model
{
    use HasFactory;

    protected $table = 'incomming_data';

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
        'payload', 
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'payload' => 'json',
    ];
}
