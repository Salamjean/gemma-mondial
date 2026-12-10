<?php

namespace App\Http\Controllers\Cashier;

use App\Repositories\Cashier\AdmissionRepository;
use Carbon\Carbon;
use App\Models\Admission;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use App\Models\CareRequested;
use App\Models\Payment;
use App\Models\TypeAssurance;
use App\Repositories\Cashier\AssuranceRepository;
use App\Repositories\Cashier\ConsultationRepository;
use App\Repositories\Cashier\ExamenRepository;
use App\Repositories\Cashier\HospitalisationRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;


class AdmissionController extends Controller
{


    public function repository()
    {
        return new AdmissionRepository();
    }

    public function consultation()
    {
        return new ConsultationRepository();
    }

    public function examen()
    {
        return new ExamenRepository();
    }

    public function assurance()
    {
        return new AssuranceRepository();
    }


    public function list()
    {
        $type = 'all';
        return view('users.cashier.admission.list', ['payments' => $this->repository()->payment(), 'title', 'Liste des paiements', 'type' => $type]);
    }

    public function admission()
    {
        $type = 'admission';

        return view('users.cashier.admission.list', ['payments' => $this->repository()->payment('admission'), 'title','Liste des paiements (Admission)', 'type' => $type]);
    }

    public function hospitalisation()
    {
        $type = 'hospitalisation';

        return view('users.cashier.admission.list', ['payments' => $this->repository()->payment('hospitalisation'), 'title','Liste des paiements (Hospitalisation)', 'type' => $type]);
    }

    public function show($id)
    {
        return view('users.cashier.admission.show', ['payment' => $this->repository()->show($id), 'assurances' => $this->assurance()->all()]);
    }

    public function details($id)
    {
        return view('users.cashier.admission.details', ['payment' => $this->repository()->show($id)]);
    }
    public function Impression(Request $request, $id)
    {
        $payment = Payment::with([
            'admission.patient.user',
            'admission.prestationHospital.prestationService.service',
            'admission.doctor.user',
            'admission.doctor.serviceHospital.service',
            'admission.infirmier.user',
            'admission.infirmier.serviceHospital.service',
            'admission.cashier.user',
            'admission.hospital',
            'hospitalisation.consultation.patient.user',
            'hospitalisation.consultation.doctor.user',
            'hospitalisation.consultation.hospital',
            'cashier.user',
            'hospital',
            'typeAssurance',
            'assurance',
        ])->findOrFail($id);

        $format = strtolower((string) $request->query('format', 'a4'));

        if ($format === 'thermique') {
            $pdf = Pdf::loadView('users.cashier.admission.pdf.thermique', ['payment' => $payment]);
            // Largeur 80mm (226.77pt) pour imprimante thermique
            $pdf->setPaper([0, 0, 226.77, 650], 'portrait')->render();
            $filename = "ticket-thermique-{$id}-" . date('dmY') . ".pdf";
        } else {
            $pdf = Pdf::loadView('users.cashier.admission.pdf.admission', ['payment' => $payment]);
            $pdf->setPaper('A4', 'portrait')->render();
            $filename = "recu-a4-{$id}-" . date('dmY') . ".pdf";
        }

        $response = new Response();
        $response->setContent($pdf->output())
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', "inline; filename={$filename}")
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');

        return $response;
    }

    public function validated(Request $request, $id)
    {

        //verification admission

        $verify = $this->repository()->verify($id);
        if ($verify['status'] == 'failure')
            return back()->withErrors('Paiement déja effectué.');


        // validation admission
        $res = $this->repository()->validated($id, $request);

        // dd($res);
        //type admission
        if ($res['type'] == 'admission') {
            $prestationLibelle = strtolower($res['prestation']['libelle'] ?? '');
            $isSoins = ($res['prestation']['service_id'] == 5) || preg_match('/soin|infirm|pansement/i', $prestationLibelle);

            //verification si soins infirmier ou prise de constante
            if ($isSoins) {
                $careRequest = new CareRequested();
                $careRequest->type = $res['prestation']['libelle'] ?? 'Soins infirmiers';
                $careRequest->admission_id = $res['data']['id'];
                $careRequest->status = 'pending';
                $careRequest->save();
            } else {
                $this->consultation()->store($res['data']);
            }
        }

        //type hospitalisation
        if ($res['type'] == 'hospitalisation') {
        }

        //verification si patient assure
        if ($request->type) {

            //mise à jour d'admission
            $res = $this->repository()->assure($id, $request);

            //cree une assurance
            $this->assurance()->store($res['data']);
        }

        return redirect()->route('dashboard')
            ->with('success', 'Paiement validé avec succès')
            ->with('validated_payment_id', $id);
    }


    public function indicate($day)
    {
        $targetDay = ($day == 'day' || empty($day)) ? date('Y-m-d') : $day;

        $payments = Payment::where('caissiere_id', Auth::user()->cashier->id)
            ->where('status', 'success')
            ->whereDate('created_at', $targetDay)
            ->with([
                'admission.patient.user',
                'admission.prestationHospital.prestationService',
                'hospitalisation.consultation.patient.user',
                'typeAssurance'
            ])
            ->orderBy('created_at', 'asc')
            ->get();

        $cashier = Auth::user()->cashier;

        $pdf = Pdf::loadView('users.cashier.indicate', [
            'payments' => $payments,
            'cashier' => $cashier,
            'day' => $targetDay
        ]);

        $pdf->setPaper('A4', 'portrait');
        $pdf->setOptions([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'defaultFont' => 'sans-serif'
        ]);

        return $pdf->stream('point-recette-' . $targetDay . '.pdf');
    }

    public function all()
    {
        $hospitalId = Auth::user()->cashier->hospital_id;
        $payments = Payment::where('status', 'pending')
            ->where('hospital_id', $hospitalId)
            ->with(['admission.patient.user', 'hospitalisation.consultation.patient.user'])
            ->orderBy('created_at', 'DESC')
            ->get();

        return view('users.cashier.admission.all', compact('payments'));
    }
}
