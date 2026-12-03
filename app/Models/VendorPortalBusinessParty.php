<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorPortalBusinessParty extends Model
{
    protected $table = 'b0966_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'channel_name', 'quantity_count', 'tax_amount'];

    protected $casts = ['tax_amount' => 'decimal:2'];
}
