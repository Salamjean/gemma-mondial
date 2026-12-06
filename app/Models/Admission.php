<?php

namespace App\Models;

use App\Models\User;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Hospital;
use App\Models\Assurance;
use App\Models\Caissiere;
use App\Models\Infirmier;
use App\Models\Secretaire;
use App\Models\TypeExamen;
use App\Models\Departement;
use App\Models\Consultation;
use App\Models\CareRequested;
use App\Models\ModeAdmission;
use App\Models\TypeAdmission;
use App\Models\TypeAssurance;
use App\Models\TypeConsultaion;
use App\Models\TypeConsultation;
use App\Models\PrestationHospital;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Admission extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded =[];

    protected $casts = [
        'prestations_ids' => 'array',
    ];

    public function prestationHospital(): BelongsTo
    {
        return $this->belongsTo(PrestationHospital::class, 'prestation_hopital_id', 'id');
    }

    /**
     * Retourne la collection de toutes les PrestationHospital associées à cette admission.
     */
    public function getPrestationsCollectionAttribute()
    {
        $ids = $this->prestations_ids;
        if (is_array($ids) && count($ids) > 0) {
            return PrestationHospital::with('prestationService.service')->whereIn('id', $ids)->get();
        }
        if ($this->prestationHospital) {
            return collect([$this->prestationHospital]);
        }
        return collect();
    }

    /**
     * Retourne les libellés de toutes les prestations et analyses séparés par ", ".
     */
    public function getPrestationsLabelAttribute(): string
    {
        $normalize = fn (?string $text) => $text !== null
            ? trim(str_ireplace('Consultation Standard', 'Consultation Généraliste', $text))
            : '';

        $labels = [];
        $prestations = $this->prestations_collection;
        if ($prestations->isNotEmpty()) {
            foreach ($prestations as $p) {
                $lbl = $normalize(optional($p->prestationService)->libelle ?? $p->description ?? 'Prestation');
                if ($lbl !== '') {
                    $labels[] = $lbl;
                }
            }
        } else {
            $fallback = $normalize(
                optional(optional($this->prestationHospital)->prestationService)->libelle
                    ?? optional($this->typeExamen)->libelle
                    ?? ($this->type_admission ?? 'Consultation')
            );
            if ($fallback !== '') {
                $labels[] = $fallback;
            }
        }

        // Inclure également toutes les analyses du bulletin d'examen liées à la consultation
        $consultation = $this->relationLoaded('consultation') ? $this->consultation : null;
        if ($consultation) {
            $bulletin = $consultation->relationLoaded('bulletinExamen')
                ? $consultation->bulletinExamen
                : ($consultation->relationLoaded('examen') ? $consultation->examen : null);

            if ($bulletin) {
                $examens = $bulletin->relationLoaded('examens') ? $bulletin->examens : collect();
                foreach ($examens as $ex) {
                    $exClean = $normalize($ex->nature_examen ?? '');
                    if ($exClean !== '' && !in_array($exClean, $labels, true)) {
                        $labels[] = $exClean;
                    }
                }
            }
        }

        return count($labels) > 0 ? implode(', ', $labels) : 'Consultation';
    }

    public function assurance(): HasOne
    {
        return $this->hasOne(Assurance::class);
    }

    public function consultation(): HasOne
    {
        return $this->hasOne(Consultation::class);
    }

    public function careRequest() : HasOne
    {
        return $this->hasOne(CareRequested::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id', 'id');
    }

    public function hospital()
    {
        return $this->belongsTo(Hospital::class, 'hospital_id', 'id');
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'doctor_id', 'id');
    }
    public function infirmier()
    {
        return $this->belongsTo(Infirmier::class, 'infirmier_id', 'id');
    }
    public function cashier()
    {
        return $this->belongsTo(Caissiere::class, 'caissiere_id', 'id');
    }

    public function secretariat() : BelongsTo
    {
        return $this->belongsTo(Secretaire::class, 'secretaire_id', 'id');
    }

    public function typeExamen() : BelongsTo
    {
        return $this->belongsTo(TypeExamen::class, 'type_examen_id', 'id');
    }
    public function typeAssurance() : BelongsTo
    {
        return $this->belongsTo(TypeAssurance::class, 'type_assurance_id', 'id');
    }

}
