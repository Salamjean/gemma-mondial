<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Action interdite au compte hôpital dans un module (retirée par son administrateur).
 */
class HospitalRestriction extends Model
{
    protected $guarded = [];

    public function hospital(): BelongsTo
    {
        return $this->belongsTo(Hospital::class);
    }
}
