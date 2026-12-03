<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorPortalBusinessRecord extends Model
{
    protected $table = 'b0966_record';

    protected $fillable = ['job_title', 'booked_for', 'due_on', 'reference_code', 'quantity_count', 'condition_note'];

    protected $casts = ['booked_for' => 'datetime', 'due_on' => 'date'];
}
