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

    public function cancelled()
    {
        $type = 'cancelled';

        return view('users.cashier.admission.list', [
            'payments' => $this->repository()->cancelledPayments(),
            'title' => 'Paiements annulés',
            'type' => $type,
        ]);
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

            //verification si soins infirmier ou prise de constante (sans créer de doublon après réintégration)
            if ($isSoins) {
                if (!CareRequested::where('admission_id', $res['data']['id'])->exists()) {
                    $careRequest = new CareRequested();
                    $careRequest->type = $res['prestation']['libelle'] ?? 'Soins infirmiers';
                    $careRequest->admission_id = $res['data']['id'];
                    $careRequest->status = 'pending';
                    $careRequest->save();
                }
            } else {
                if (!\App\Models\Consultation::where('admission_id', $res['data']['id'])->exists()) {
                    $this->consultation()->store($res['data']);
                }
            }

            // Si l'admission avait une assurance configurée à l'Accueil et que l'entrée assurance a été supprimée lors d'une annulation, la restaurer
            $paymentReloaded = Payment::find($id);
            if ($paymentReloaded && $paymentReloaded->type_assurance_id && floatval($paymentReloaded->prix_normal ?? 0) > floatval($paymentReloaded->prix ?? 0)) {
                if (!\App\Models\Assurance::where('payment_id', $paymentReloaded->id)->exists()) {
                    $partAss = max(0, floatval($paymentReloaded->prix_normal) - floatval($paymentReloaded->prix));
                    $typeAss = TypeAssurance::find($paymentReloaded->type_assurance_id);
                    $rateAss = floatval(optional($typeAss)->reduction ?? 0);
                    if ($rateAss > 1) {
                        $rateAss = $rateAss / 100;
                    }
                    $assRestored = new \App\Models\Assurance();
                    $assRestored->reference = 'AS' . rand(10000000, 99999999);
                    $assRestored->date = Carbon::now()->format('Y-m-d');
                    $assRestored->type_assurance_id = $paymentReloaded->type_assurance_id;
                    $assRestored->type = 'admission';
                    $assRestored->patient_id = $res['data']['patient_id'];
                    $assRestored->caissiere_id = $paymentReloaded->caissiere_id ?? optional(Auth::user()->cashier)->id ?? 0;
                    $assRestored->hospital_id = $paymentReloaded->hospital_id;
                    $assRestored->payment_id = $paymentReloaded->id;
                    $assRestored->percent = $rateAss;
                    $assRestored->prix = $partAss;
                    $assRestored->save();
                }
            }
        }

        //type hospitalisation
        if ($res['type'] == 'hospitalisation') {
        }

        //verification si patient assure (hospitalisation / mise en observation)
        if ($request->filled('type')) {

            //mise à jour du paiement
            $res = $this->repository()->assure($id, $request);

            //cree une assurance
            $this->assurance()->store($res['data']);
        }

        return redirect()->route('dashboard')
            ->with('success', 'Paiement validé avec succès')
            ->with('validated_payment_id', $id);
    }

    /**
     * Annule un encaissement ou une demande de paiement à la caisse
     */
    public function cancel(Request $request, $id)
    {
        $cashier = Auth::user()->cashier;
        $hospitalId = optional($cashier)->hospital_id;

        $payment = Payment::findOrFail($id);

        if ($hospitalId && $payment->hospital_id && (int) $payment->hospital_id !== (int) $hospitalId) {
            return back()->with('error', 'Action non autorisée pour cet établissement.');
        }

        if ($payment->status === 'cancelled') {
            return back()->with('info', 'Ce paiement est déjà annulé.');
        }

        if ($payment->status !== 'success') {
            return back()->with('error', 'Impossible d\'annuler un paiement en attente. Seuls les encaissements validés peuvent être annulés.');
        }

        $payment->status = 'cancelled';
        $payment->save();

        // Supprimer l'entrée assurance associée pour ne pas fausser les totaux
        \App\Models\Assurance::where('payment_id', $payment->id)->delete();

        if ($payment->type === 'admission' && $payment->admission_id) {
            $admission = Admission::find($payment->admission_id);
            if ($admission) {
                $admission->statut_paiement = 0;
                $admission->statut_validation = 0;
                $admission->date_paiement = null;
                $admission->mode_paiement = null;
                $admission->save();
            }
        }

        try {
            if (class_exists(\App\Services\AuditLogService::class)) {
                \App\Services\AuditLogService::log(
                    'ANNULATION_PAIEMENT',
                    'CAISSE',
                    "Annulation du paiement #{$payment->id} ({$payment->type}) de {$payment->prix} FCFA",
                    ['payment_id' => $payment->id, 'type' => $payment->type, 'prix' => $payment->prix]
                );
            }
        } catch (\Throwable $e) {
            // Ignorer si le journal d'audit échoue
        }

        return back()->with('success', 'Encaissement annulé avec succès.');
    }

    /**
     * Réintègre un encaissement annulé en attente et redirige vers la page d'encaissement
     */
    public function reinstate(Request $request, $id)
    {
        $cashier = Auth::user()->cashier;
        $hospitalId = optional($cashier)->hospital_id;

        $payment = Payment::findOrFail($id);

        if ($hospitalId && $payment->hospital_id && (int) $payment->hospital_id !== (int) $hospitalId) {
            return back()->with('error', 'Action non autorisée pour cet établissement.');
        }

        if ($payment->status !== 'cancelled') {
            return back()->with('info', 'Seule une facture annulée peut être réintégrée.');
        }

        $payment->status = 'pending';
        $payment->mode_paiement = null;
        $payment->operateur_mobile = null;
        $payment->reference_paiement = null;

        if ($payment->type === 'hospitalisation' && floatval($payment->prix_normal ?? 0) > 0) {
            $payment->prix = $payment->prix_normal;
            $payment->type_assurance_id = null;
            $payment->no_assurance = null;
        }

        $payment->save();

        try {
            if (class_exists(\App\Services\AuditLogService::class)) {
                \App\Services\AuditLogService::log(
                    'REINTEGRATION_PAIEMENT',
                    'CAISSE',
                    "Réintégration du paiement annulé #{$payment->id} ({$payment->type}) vers la page d'encaissement",
                    ['payment_id' => $payment->id, 'type' => $payment->type]
                );
            }
        } catch (\Throwable $e) {
            // Ignorer si le journal d'audit échoue
        }

        return redirect()->route('cashier.admission.show', $payment->id)
            ->with('success', 'Facture réintégrée. Veuillez valider à nouveau le paiement ci-dessous.');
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
