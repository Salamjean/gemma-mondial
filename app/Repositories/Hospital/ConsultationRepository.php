<?php

namespace App\Repositories\Hospital;

use App\Http\Requests\ConsultationRequest;
use App\Models\Consultation;
use App\Models\TypeConsultation;
use Illuminate\Support\Facades\Auth;

class ConsultationRepository
{
    public function model()
    {
        return Consultation::class;
    }

    /**
     * @return array
     * doctor
     * consultation status 0 of today
     */
    public function today()
    {
        $hospitalId = optional(auth()->user()->hospital)->id;
        if (!$hospitalId) {
            return collect();
        }

        return Consultation::where('hospital_id', $hospitalId)
            ->where('date_consultation', date('Y-m-d'))
            ->where('status', 0)
            ->with([
                'patient.user',
                'doctor.user',
                'infirmier.user',
                'prestationHospital.prestationService.service',
                'admission.prestationHospital.prestationService.service',
            ])
            ->orderByDesc('id')
            ->get();
    }

    public function history()
    {
        $hospitalId = optional(auth()->user()->hospital)->id;
        if (!$hospitalId) {
            return collect();
        }

        return Consultation::orderByDesc('date_consultation')
            ->where('hospital_id', $hospitalId)
            ->where('status', 1)
            ->withCount(['ordonnance', 'arret', 'examen'])
            ->with([
                'ordonnance',
                'arret',
                'examen',
                'patient.user',
                'doctor.user',
                'infirmier.user',
                'prestationHospital.prestationService.service',
                'admission.prestationHospital.prestationService.service',
            ])
            ->get();
    }

    public function show($id)
    {
        $consultation = Consultation::findOrFail($id);

        return $consultation;
    }

    public function detail($id)
    {

        $type = TypeConsultation::findOrFail($id);

        $title = 'Détail ';
        $section = '';
        switch ($type->libelle) {
            case 'Consultation':
                $title .= 'de consultation';
                $section = 'curative';
                break;
            case 'Consultation pré natale':
                $title .= 'de consultation pre natale';
                $section = 'pre-natale';

                break;
            case 'Consultation post natale':
                $title .= 'de consultation post natale';
                $section = 'post-natale';

                break;
            case 'Accouchement':
                $title .= 'd\'accouchement';
                $section = 'accouchement';

                break;
            default:
                $title .= 'de consultation';
                $section = 'curative';
                return [$section, $title];
        }

        return [$section, $title];
    }

}
