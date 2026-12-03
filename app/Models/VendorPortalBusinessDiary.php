<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorPortalBusinessDiary extends Model
{
    protected $table = 'b0966_diary';

    protected $fillable = ['entry_title', 'happened_at', 'owner_name', 'location_name', 'attachment_ref', 'next_step'];

    protected $casts = ['happened_at' => 'datetime'];
}
