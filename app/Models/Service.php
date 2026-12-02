<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function prestationServices(): HasMany
    {
        return $this->hasMany(PrestationService::class);
    }

    public function serviceHospitals(): HasMany
    {
        return $this->hasMany(ServiceHospital::class, 'service_id', 'id');
    }

    /**
     * Exclut les services enregistrés uniquement par des hôpitaux de la DMHP (is_ucp_fm = 1).
     */
    public function scopeExcludingDmhpOnly($query)
    {
        return $query->where(function ($q) {
            $q->whereDoesntHave('serviceHospitals', function ($sh) {
                $sh->whereHas('hospital', function ($h) {
                    $h->where('is_ucp_fm', true);
                });
            })->orWhereHas('serviceHospitals', function ($sh) {
                $sh->whereHas('hospital', function ($h) {
                    $h->where('is_ucp_fm', false)->orWhereNull('is_ucp_fm');
                });
            });
        });
    }
    

}
