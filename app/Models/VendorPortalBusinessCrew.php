<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorPortalBusinessCrew extends Model
{
    protected $table = 'b0966_crew';

    protected $fillable = ['crew_name', 'role_title', 'hired_on', 'overtime_ok', 'badge_code', 'emergency_name'];

    protected $casts = ['hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
