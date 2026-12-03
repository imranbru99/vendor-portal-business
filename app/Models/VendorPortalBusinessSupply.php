<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorPortalBusinessSupply extends Model
{
    protected $table = 'b0966_supply';

    protected $fillable = ['supplier_name', 'item_name', 'preferred', 'contract_until', 'quality_ok', 'tax_number'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date', 'quality_ok' => 'boolean'];
}
