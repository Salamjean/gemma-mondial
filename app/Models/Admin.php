<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Admin extends Model
{
    use HasFactory,SoftDeletes;
    protected $guarded = [];

    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function setting()
    {
        return $this->hasOne(Setting::class);
    }

    /**
     * Hôpitaux attribués à l'administrateur (table admin_hospital).
     */
    public function hospitals(): BelongsToMany
    {
        return $this->belongsToMany(Hospital::class, 'admin_hospital')->withTimestamps();
    }

    /**
     * Hôpitaux que l'administrateur peut réellement superviser :
     * ceux qui lui sont attribués, hors DMHP et non supprimés.
     * (Un hôpital passé en DMHP après coup sort automatiquement de son périmètre.)
     */
    public function supervisedHospitals(): BelongsToMany
    {
        return $this->hospitals()
            ->where('hospitals.is_ucp_fm', 0)
            ->where('hospitals.delete', 0);
    }

    public function isActive(): bool
    {
        return (string) $this->status === '0' && !$this->trashed();
    }
}
