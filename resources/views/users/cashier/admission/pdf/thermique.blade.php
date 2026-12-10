<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ticket de Caisse #{{ $payment->id }}</title>
    <style>
        @page {
            margin: 8px 10px;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 9px;
            color: #111;
            margin: 0;
            padding: 0;
            line-height: 1.35;
        }
        .center {
            text-align: center;
        }
        .right {
            text-align: right;
        }
        .bold {
            font-weight: bold;
        }
        .upper {
            text-transform: uppercase;
        }
        .hospital-name {
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 2px;
        }
        .ticket-title {
            font-size: 10px;
            font-weight: bold;
            margin: 4px 0;
            letter-spacing: 0.5px;
        }
        .sep {
            border-top: 1px dashed #333;
            margin: 6px 0;
        }
        .sep-solid {
            border-top: 1.5px solid #111;
            margin: 6px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td {
            padding: 1.5px 0;
            vertical-align: top;
        }
        .label {
            color: #444;
        }
        .total-row td {
            font-size: 11px;
            font-weight: bold;
            padding-top: 4px;
            padding-bottom: 4px;
        }
        .badge-paid {
            display: inline-block;
            border: 1px solid #111;
            padding: 2px 6px;
            font-weight: bold;
            font-size: 9px;
            margin-top: 4px;
        }
        .footer {
            margin-top: 8px;
            font-size: 8px;
            color: #444;
        }
    </style>
</head>
<body>
    @php
        $isAdmission = ($payment->type === 'admission' && $payment->admission);
        $admission = $isAdmission ? $payment->admission : null;
        $hospitalisation = (!$isAdmission && $payment->hospitalisation) ? $payment->hospitalisation : null;

        $hospital = $admission?->hospital
            ?? $hospitalisation?->hospital
            ?? $payment->hospital
            ?? optional(auth()->user()->cashier)->hospital;

        $patient = $isAdmission
            ? $admission?->patient
            : $hospitalisation?->consultation?->patient;

        $patientName = trim(($patient?->user?->name ?? '') . ' ' . ($patient?->user?->prenom ?? '')) ?: 'N/A';
        $codePatient = $patient?->code_patient ?? '-';
        $codeRef = $isAdmission
            ? ($admission->code_admission ?? ('ADM-' . $payment->id))
            : ($hospitalisation?->code ?? ('HOSP-' . $payment->id));

        $serviceName = $isAdmission
            ? ($admission->prestationHospital?->prestationService?->service?->libelle
                ?? $admission->doctor?->serviceHospital?->service?->libelle
                ?? 'Médecine Générale')
            : 'Hospitalisation';

        $prestationsList = $isAdmission ? $admission->prestations_collection : collect();

        $doctorName = $admission?->doctor?->user
            ? trim(($admission->doctor->user->name ?? '') . ' ' . ($admission->doctor->user->prenom ?? ''))
            : null;

        $cashierName = $admission?->cashier?->user?->name
            ?? $payment->cashier?->user?->name
            ?? auth()->user()->name
            ?? '-';

        $montantNormal = (float) ($payment->prix_normal ?? $payment->prix ?? 0);
        $montantPaye = (float) ($payment->prix ?? $montantNormal);
        $partAssuranceTotal = max(0.0, $montantNormal - $montantPaye);
        $hasAssurance = ($payment->type_assurance_id != null && $partAssuranceTotal > 0);
        $rawRate = (float) ($payment->assurance?->percent ?? $payment->typeAssurance?->reduction ?? 0);
        $assuranceRate = $rawRate > 1 ? ($rawRate / 100) : $rawRate;
        $assurancePct = round($assuranceRate * 100);
        $assuredIds = $isAdmission ? $admission->assured_prestations_ids_list : null;

        $modePaiementLabel = match ($payment->mode_paiement) {
            'mobile_money' => 'Mobile Money' . ($payment->operateur_mobile ? ' (' . $payment->operateur_mobile . ')' : ''),
            'gtc' => 'Gratuité (GTC)',
            default => 'Espèces',
        };
    @endphp

    @php
        $hospitalLogoPath = (!empty($hospital?->img_url))
            ? public_path('assets/uploads/hospital/' . $hospital->img_url)
            : null;
        $hasHospitalLogo = ($hospitalLogoPath && file_exists($hospitalLogoPath));
    @endphp
    <div class="center">
        @if ($hasHospitalLogo)
            <div style="margin-bottom: 3px;">
                <img src="{{ $hospitalLogoPath }}" alt="Logo" style="max-width: 42px; max-height: 42px; object-fit: contain;">
            </div>
        @endif
        <div class="hospital-name upper">{{ $hospital->label ?? 'ÉTABLISSEMENT DE SANTÉ' }}</div>
        @if (!empty($hospital->contact))
            <div>Tél : {{ $hospital->contact }}</div>
        @endif
        <div class="sep-solid"></div>
        <div class="ticket-title upper">TICKET DE CAISSE</div>
        <div>N° {{ $codeRef }}</div>
        <div>{{ \Carbon\Carbon::parse($payment->updated_at ?? now())->format('d/m/Y H:i') }}</div>
    </div>

    <div class="sep"></div>

    <table>
        <tr>
            <td class="label">Patient :</td>
            <td class="right bold">{{ $patientName }}</td>
        </tr>
        <tr>
            <td class="label">N° Dossier :</td>
            <td class="right">{{ $codePatient }}</td>
        </tr>
        <tr>
            <td class="label">Service :</td>
            <td class="right">{{ $serviceName }}</td>
        </tr>
        @if ($doctorName)
            <tr>
                <td class="label">Médecin :</td>
                <td class="right">Dr. {{ $doctorName }}</td>
            </tr>
        @endif
    </table>

    <div class="sep"></div>

    <div class="bold upper" style="margin-bottom: 3px;">Détail des actes &amp; prestations</div>
    <table>
        @if ($isAdmission && $prestationsList->isNotEmpty())
            @foreach ($prestationsList as $prest)
                @php
                    $prestLabel = str_ireplace(
                        'Consultation Standard',
                        'Consultation Généraliste',
                        $prest->prestationService?->libelle ?? $prest->description ?? 'Prestation'
                    );
                    $prestPrix = (float) ($prest->prix ?? 0);
                    $isActeAssure = $hasAssurance && ($assuredIds === null || in_array((int) $prest->id, $assuredIds, true));
                    $actePartAss = $isActeAssure ? round($prestPrix * $assuranceRate) : 0;
                    $acteNet = max(0, $prestPrix - $actePartAss);
                @endphp
                <tr>
                    <td>
                        {{ $prestLabel }}
                        @if ($hasAssurance)
                            @if ($isActeAssure)
                                <br><span style="font-size: 7.5px; font-weight: bold;">[Assuré -{{ $assurancePct }}% | Patient: {{ number_format($acteNet, 0, ',', ' ') }} F]</span>
                            @else
                                <br><span style="font-size: 7.5px; color: #555;">[Non assuré]</span>
                            @endif
                        @endif
                    </td>
                    <td class="right bold" style="white-space: nowrap;">{{ number_format($prestPrix, 0, ',', ' ') }} F</td>
                </tr>
            @endforeach
        @elseif ($isAdmission)
            <tr>
                <td>
                    {{ $admission->prestations_label ?? ($admission->type_admission ?? 'Consultation') }}
                    @if ($hasAssurance)
                        <br><span style="font-size: 7.5px; font-weight: bold;">[Assuré -{{ $assurancePct }}%]</span>
                    @endif
                </td>
                <td class="right bold" style="white-space: nowrap;">{{ number_format($montantNormal, 0, ',', ' ') }} F</td>
            </tr>
        @else
            <tr>
                <td>Séjour d'hospitalisation ({{ $hospitalisation?->number_days ?? 1 }} j)</td>
                <td class="right bold" style="white-space: nowrap;">{{ number_format($montantNormal, 0, ',', ' ') }} F</td>
            </tr>
        @endif
    </table>

    <div class="sep"></div>

    <table>
        @if ($hasAssurance)
            <tr>
                <td class="label">Montant normal :</td>
                <td class="right">{{ number_format($montantNormal, 0, ',', ' ') }} FCFA</td>
            </tr>
            <tr>
                <td class="label">Assurance :</td>
                <td class="right bold">{{ $payment->typeAssurance?->libelle ?? 'Assuré' }} ({{ $assurancePct }}%)</td>
            </tr>
            @if (!empty($payment->no_assurance))
                <tr>
                    <td class="label">N° Police :</td>
                    <td class="right">{{ $payment->no_assurance }}</td>
                </tr>
            @endif
            <tr>
                <td class="label">Part assurance :</td>
                <td class="right bold">- {{ number_format($partAssuranceTotal, 0, ',', ' ') }} FCFA</td>
            </tr>
        @elseif ($montantNormal > $montantPaye)
            <tr>
                <td class="label">Montant normal :</td>
                <td class="right">{{ number_format($montantNormal, 0, ',', ' ') }} FCFA</td>
            </tr>
            <tr>
                <td class="label">Réduction :</td>
                <td class="right">- {{ number_format($montantNormal - $montantPaye, 0, ',', ' ') }} FCFA</td>
            </tr>
        @endif
        <tr class="total-row">
            <td>TOTAL PAYÉ :</td>
            <td class="right">{{ number_format($montantPaye, 0, ',', ' ') }} FCFA</td>
        </tr>
        <tr>
            <td class="label">Règlement :</td>
            <td class="right">{{ $modePaiementLabel }}</td>
        </tr>
        @if (!empty($payment->reference_paiement))
            <tr>
                <td class="label">Réf. paiement :</td>
                <td class="right">{{ $payment->reference_paiement }}</td>
            </tr>
        @endif
        <tr>
            <td class="label">Caissier(ère) :</td>
            <td class="right">{{ $cashierName }}</td>
        </tr>
    </table>

    <div class="center">
        <div class="badge-paid">
            {{ ($payment->status === 'success' || ($admission && $admission->statut_paiement == 1)) ? 'PAYÉ' : 'EN ATTENTE' }}
        </div>
    </div>

    <div class="sep"></div>

    <div class="center footer">
        <div>Merci pour votre confiance.</div>
        <div>Conservez ce ticket comme justificatif.</div>
    </div>
</body>
</html>
