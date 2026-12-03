<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorPortalBusinessCash extends Model
{
    protected $table = 'b0966_cash';

    protected $fillable = ['money_title', 'payer_name', 'net_amount', 'chase_on', 'receipt_sent', 'currency_code'];

    protected $casts = ['net_amount' => 'decimal:2', 'chase_on' => 'date', 'receipt_sent' => 'boolean'];
}
