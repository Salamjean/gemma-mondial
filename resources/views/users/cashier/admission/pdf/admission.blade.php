<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Reçu de Paiement #{{ $payment->id }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 6mm 9mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 8.5px;
            color: #1e293b;
            margin: 0;
            padding: 0;
            line-height: 1.3;
        }
        .receipt-copy {
            border: 1.2px solid #cbd5e1;
            border-radius: 6px;
            padding: 8px 11px 6px 11px;
            background: #ffffff;
            page-break-inside: avoid;
        }
        .header-wrap {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
            padding-bottom: 5px;
            border-bottom: 1.5px solid #e2e8f0;
        }
        .header-wrap td {
            vertical-align: middle;
            padding: 0;
        }
        .logo-cell {
            width: 58px;
            text-align: center;
        }
        .logo-cell img {
            max-width: 50px;
            max-height: 50px;
            object-fit: contain;
            border-radius: 4px;
        }
        .hospital-title {
            font-size: 11.5px;
            font-weight: bold;
            text-transform: uppercase;
            color: #0f172a;
            letter-spacing: 0.3px;
            margin: 0 0 2px 0;
        }
        .hospital-sub {
            font-size: 8px;
            color: #475569;
            margin: 0 0 4px 0;
        }
        .doc-bar {
            display: inline-block;
            font-size: 8.5px;
            font-weight: bold;
            letter-spacing: 0.4px;
            padding: 2px 9px;
            border-radius: 3px;
            color: #ffffff;
            text-transform: uppercase;
        }
        .copy-tag {
            display: inline-block;
            font-size: 7.5px;
            font-weight: bold;
            padding: 2px 7px;
            border-radius: 3px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #334155;
            margin-left: 5px;
            text-transform: uppercase;
        }
        .info-grid {
            width: 100%;
            border-collapse: collapse;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            margin-bottom: 6px;
        }
        .info-grid td {
            padding: 3px 6px;
            vertical-align: top;
            font-size: 8.2px;
            border-bottom: 1px solid #eef2f6;
        }
        .info-grid tr:last-child td {
            border-bottom: none;
        }
        .info-lbl {
            color: #64748b;
            font-weight: bold;
            width: 78px;
            white-space: nowrap;
        }
        .info-val {
            color: #0f172a;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }
        .items-table th {
            color: #ffffff;
            font-size: 7.8px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            padding: 4.5px 6px;
            text-align: left;
            border: 1px solid #1e293b;
        }
        .items-table td {
            font-size: 8.3px;
            padding: 3.5px 6px;
            border: 1px solid #cbd5e1;
            vertical-align: middle;
        }
        .items-table tbody tr:nth-child(even) {
            background: #f8fafc;
        }
        .text-right {
            text-align: right !important;
        }
        .text-center {
            text-align: center !important;
        }
        .badge-assure {
            display: inline-block;
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
            font-weight: bold;
            font-size: 7.2px;
            padding: 1px 5px;
            border-radius: 3px;
        }
        .badge-non-assure {
            display: inline-block;
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #cbd5e1;
            font-size: 7.2px;
            padding: 1px 5px;
            border-radius: 3px;
        }
        .bottom-grid {
            width: 100%;
            border-collapse: collapse;
            margin-top: 2px;
        }
        .bottom-grid > tbody > tr > td {
            vertical-align: top;
            padding: 0;
        }
        .totals-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #cbd5e1;
        }
        .totals-table td {
            padding: 3.5px 7px;
            font-size: 8.5px;
            border-bottom: 1px solid #e2e8f0;
        }
        .totals-table tr.grand-total td {
            font-size: 10px;
            font-weight: bold;
            color: #ffffff;
            border-bottom: none;
            padding: 5.5px 7px;
        }
        .status-paid {
            display: inline-block;
            background: #16a34a;
            color: #ffffff;
            font-weight: bold;
            font-size: 7.8px;
            padding: 2px 7px;
            border-radius: 3px;
            text-transform: uppercase;
        }
        .status-pending {
            display: inline-block;
            background: #f59e0b;
            color: #ffffff;
            font-weight: bold;
            font-size: 7.8px;
            padding: 2px 7px;
            border-radius: 3px;
            text-transform: uppercase;
        }
        .meta-line {
            font-size: 8px;
            color: #334155;
            margin: 2px 0;
        }
        .sign-box {
            margin-top: 5px;
            border: 1px dashed #cbd5e1;
            border-radius: 4px;
            padding: 4px 8px;
            height: 30px;
            font-size: 7.2px;
            color: #64748b;
            background: #fcfcfd;
        }
        .legal-footer {
            margin-top: 5px;
            padding-top: 3px;
            border-top: 1px solid #e2e8f0;
            font-size: 6.3px;
            color: #64748b;
            text-align: justify;
            line-height: 1.25;
        }
        .cut-divider {
            width: 100%;
            text-align: center;
            margin: 9px 0;
        }
        .cut-line {
            border-top: 1.5px dashed #475569;
            height: 1px;
            width: 100%;
        }
        .cut-label {
            display: inline-block;
            background: #ffffff;
            color: #334155;
            font-size: 7.5px;
            font-weight: bold;
            letter-spacing: 0.7px;
            padding: 0 10px;
            margin-top: -7px;
            text-transform: uppercase;
        }
    </style>
</head>
<body>
    @php
        $isAdmission = ($payment->type === 'admission' && $payment->admission);
        $admission = $isAdmission ? $payment->admission : null;
        $hospitalisation = (!$isAdmission && $payment->hospitalisation) ? $payment->hospitalisation : null;

        $hospital = $admission?->hospital
            ?? $hospitalisation?->consultation?->hospital
            ?? $hospitalisation?->hospital
            ?? $payment->hospital
            ?? optional(auth()->user()->cashier)->hospital;

        $patient = $isAdmission
            ? $admission?->patient
            : $hospitalisation?->consultation?->patient;

        $patientName = trim(($patient?->user?->name ?? '') . ' ' . ($patient?->user?->prenom ?? '')) ?: 'N/A';
        $codePatient = $patient?->code_patient ?? '-';
        $patientPhone = $patient?->telephone ?: ($patient?->contact ?? '-');
        $patientGender = $patient?->gender ? ucfirst($patient->gender) : '-';

        $ageText = '-';
        if (!empty($patient?->birth_date)) {
            try {
                $dob = \Carbon\Carbon::createFromFormat('d/m/Y', trim($patient->birth_date));
                $ageText = $dob->diffInYears(\Carbon\Carbon::now()) . ' ans';
            } catch (\Throwable $e) {
                try {
                    $dob = \Carbon\Carbon::parse($patient->birth_date);
                    $ageText = $dob->diffInYears(\Carbon\Carbon::now()) . ' ans';
                } catch (\Throwable $e2) {
                    $ageText = '-';
                }
            }
        }

        $codeRef = $isAdmission
            ? ($admission->code_admission ?? ('ADM-' . $payment->id))
            : ($hospitalisation?->code ?? ('HOSP-' . $payment->id));

        $prestationsList = $isAdmission ? $admission->prestations_collection : collect();

        $serviceName = $isAdmission
            ? ($prestationsList->map(fn ($p) => $p->prestationService?->service?->libelle)->filter()->unique()->implode(', ')
                ?: ($admission->prestationHospital?->prestationService?->service?->libelle
                    ?? $admission->doctor?->serviceHospital?->service?->libelle
                    ?? $admission->infirmier?->serviceHospital?->service?->libelle
                    ?? 'Consultations'))
            : 'Hospitalisation';

        $agentName = '-';
        if ($isAdmission) {
            if ($admission->doctor?->user) {
                $agentName = 'Dr. ' . trim(($admission->doctor->user->name ?? '') . ' ' . ($admission->doctor->user->prenom ?? ''));
            } elseif ($admission->infirmier?->user) {
                $agentName = 'Inf. ' . trim(($admission->infirmier->user->name ?? '') . ' ' . ($admission->infirmier->user->prenom ?? ''));
            }
        } elseif ($hospitalisation?->consultation?->doctor?->user) {
            $agentName = 'Dr. ' . trim(($hospitalisation->consultation->doctor->user->name ?? '') . ' ' . ($hospitalisation->consultation->doctor->user->prenom ?? ''));
        }

        $cashierName = $admission?->cashier?->user?->name
            ?? $payment->cashier?->user?->name
            ?? auth()->user()->name
            ?? '-';

        $montantNormal = (float) ($payment->prix_normal ?? $payment->prix ?? 0);
        $montantPaye = (float) ($payment->prix ?? $montantNormal);
        $partAssuranceTotal = max(0.0, $montantNormal - $montantPaye);
        $hasAssuranceContext = ($payment->type_assurance_id != null);
        $hasAssurance = ($hasAssuranceContext && $partAssuranceTotal > 0);
        $rawRate = (float) ($payment->assurance?->percent ?? $payment->typeAssurance?->reduction ?? 0);
        $assuranceRate = $rawRate > 1 ? ($rawRate / 100) : $rawRate;
        $assurancePct = round($assuranceRate * 100);
        $assuredIds = $isAdmission ? $admission->assured_prestations_ids_list : null;

        $isPaid = ($payment->status === 'success' || ($admission && $admission->statut_paiement == 1));

        $modePaiementLabel = match ($payment->mode_paiement) {
            'mobile_money' => 'Mobile Money' . ($payment->operateur_mobile ? ' (' . $payment->operateur_mobile . ')' : ''),
            'gtc' => 'Gratuité (GTC)',
            default => 'Espèces',
        };

        $datePaiement = \Carbon\Carbon::parse($payment->updated_at ?? now())->format('d/m/Y à H:i');
        $localite = $hospital?->localite ?? 'Abidjan';

        // Logo gauche : logo de l'hôpital s'il existe, sinon logo du Ministère de la Santé
        $hospitalLogoPath = (!empty($hospital?->img_url))
            ? public_path('assets/uploads/hospital/' . $hospital->img_url)
            : null;
        $logoMinPath = public_path('assets/uploads/ministere.jpg');
        $leftLogoPath = ($hospitalLogoPath && file_exists($hospitalLogoPath))
            ? $hospitalLogoPath
            : (file_exists($logoMinPath) ? $logoMinPath : null);

        $logoRepPath = public_path('assets/uploads/republique.png');
        $hasLogoRep = file_exists($logoRepPath);

        $copies = [
            ['title' => 'EXEMPLAIRE PATIENT', 'color' => '#1d4ed8', 'note' => 'À remettre au patient'],
            ['title' => 'SOUCHE CAISSE', 'color' => '#1e293b', 'note' => 'À conserver à la caisse'],
        ];
    @endphp

    @foreach ($copies as $copyIdx => $copy)
        <div class="receipt-copy" style="border-top: 3.5px solid {{ $copy['color'] }};">
            {{-- EN-TÊTE --}}
            <table class="header-wrap" style="border-bottom-color: {{ $copy['color'] }};">
                <tr>
                    <td class="logo-cell">
                        @if ($leftLogoPath)
                            <img src="{{ $leftLogoPath }}" alt="Logo">
                        @endif
                    </td>
                    <td class="text-center" style="padding: 0 8px;">
                        <div class="hospital-title">{{ $hospital->label ?? 'ÉTABLISSEMENT DE SANTÉ' }}</div>
                        <div class="hospital-sub">
                            @if (!empty($hospital?->localite)) {{ $hospital->localite }} @endif
                            @if (!empty($hospital?->contact)) &nbsp;&bull;&nbsp; Tél : {{ $hospital->contact }} @endif
                        </div>
                        <div>
                            <span class="doc-bar" style="background: {{ $copy['color'] }};">
                                REÇU N° {{ $codeRef }}
                            </span>
                            <span class="copy-tag" style="border-color: {{ $copy['color'] }}; color: {{ $copy['color'] }};">
                                {{ $copy['title'] }}
                            </span>
                        </div>
                    </td>
                    <td class="logo-cell">
                        @if ($hasLogoRep)
                            <img src="{{ $logoRepPath }}" alt="République">
                        @endif
                    </td>
                </tr>
            </table>

            {{-- INFORMATIONS PATIENT & PRISE EN CHARGE --}}
            <table class="info-grid">
                <tr>
                    <td class="info-lbl">Patient :</td>
                    <td class="info-val" style="width: 38%;"><strong>{{ $patientName }}</strong></td>
                    <td class="info-lbl">Date / Heure :</td>
                    <td class="info-val">{{ $datePaiement }}</td>
                </tr>
                <tr>
                    <td class="info-lbl">N° Dossier :</td>
                    <td class="info-val"><strong>{{ $codePatient }}</strong> &nbsp;<span style="color:#64748b;">({{ $patientGender }}, {{ $ageText }})</span></td>
                    <td class="info-lbl">Service :</td>
                    <td class="info-val"><strong>{{ $serviceName }}</strong></td>
                </tr>
                <tr>
                    <td class="info-lbl">Téléphone :</td>
                    <td class="info-val">{{ $patientPhone }}</td>
                    <td class="info-lbl">Praticien :</td>
                    <td class="info-val">{{ $agentName }}</td>
                </tr>
                <tr>
                    <td class="info-lbl">Règlement :</td>
                    <td class="info-val">
                        <strong>{{ $modePaiementLabel }}</strong>
                        @if (!empty($payment->reference_paiement))
                            <span style="color:#64748b;">(Réf: {{ $payment->reference_paiement }})</span>
                        @endif
                    </td>
                    <td class="info-lbl">Assurance :</td>
                    <td class="info-val">
                        @if ($hasAssurance)
                            <strong style="color:#166534;">{{ $payment->typeAssurance?->libelle ?? 'Assuré' }} ({{ $assurancePct }}%)</strong>
                            @if (!empty($payment->no_assurance))
                                &nbsp;&bull;&nbsp;N° {{ $payment->no_assurance }}
                            @endif
                        @else
                            Non assuré
                        @endif
                    </td>
                </tr>
            </table>

            {{-- TABLEAU DÉTAILLÉ DES ACTES & PRESTATIONS --}}
            <table class="items-table">
                <thead>
                    <tr>
                        <th style="width: 44%; background: {{ $copy['color'] }}; border-color: {{ $copy['color'] }};">Acte / Prestation</th>
                        <th class="text-right" style="width: 15%; background: {{ $copy['color'] }}; border-color: {{ $copy['color'] }};">Prix unitaire</th>
                        <th class="text-center" style="width: 16%; background: {{ $copy['color'] }}; border-color: {{ $copy['color'] }};">Assurance</th>
                        <th class="text-right" style="width: 12%; background: {{ $copy['color'] }}; border-color: {{ $copy['color'] }};">Part Assur.</th>
                        <th class="text-right" style="width: 13%; background: {{ $copy['color'] }}; border-color: {{ $copy['color'] }};">Part Patient</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($isAdmission && $prestationsList->isNotEmpty())
                        @foreach ($prestationsList as $prest)
                            @php
                                $pLbl = str_ireplace('Consultation Standard', 'Consultation Généraliste', $prest->prestationService?->libelle ?? $prest->description ?? 'Prestation');
                                $pPrix = (float) ($prest->prix ?? 0);
                                $pAss = $hasAssurance && ($assuredIds === null || in_array((int) $prest->id, $assuredIds, true));
                                $pPartAss = $pAss ? round($pPrix * $assuranceRate) : 0;
                                $pNet = max(0, $pPrix - $pPartAss);
                            @endphp
                            <tr>
                                <td><strong>{{ $pLbl }}</strong></td>
                                <td class="text-right">{{ number_format($pPrix, 0, ',', ' ') }} F</td>
                                <td class="text-center">
                                    @if ($pAss)
                                        <span class="badge-assure">Assuré ({{ $assurancePct }}%)</span>
                                    @elseif ($hasAssuranceContext)
                                        <span class="badge-non-assure">Non assuré</span>
                                    @else
                                        <span style="color:#94a3b8;">-</span>
                                    @endif
                                </td>
                                <td class="text-right" style="color:#166534;">
                                    {{ $pPartAss > 0 ? ('- ' . number_format($pPartAss, 0, ',', ' ') . ' F') : '-' }}
                                </td>
                                <td class="text-right"><strong>{{ number_format($pNet, 0, ',', ' ') }} F</strong></td>
                            </tr>
                        @endforeach
                    @elseif ($isAdmission)
                        <tr>
                            <td><strong>{{ $admission->prestations_label ?? ($admission->type_admission ?? 'Consultation') }}</strong></td>
                            <td class="text-right">{{ number_format($montantNormal, 0, ',', ' ') }} F</td>
                            <td class="text-center">
                                @if ($hasAssurance)
                                    <span class="badge-assure">Assuré ({{ $assurancePct }}%)</span>
                                @else
                                    <span style="color:#94a3b8;">-</span>
                                @endif
                            </td>
                            <td class="text-right" style="color:#166534;">
                                {{ $partAssuranceTotal > 0 ? ('- ' . number_format($partAssuranceTotal, 0, ',', ' ') . ' F') : '-' }}
                            </td>
                            <td class="text-right"><strong>{{ number_format($montantPaye, 0, ',', ' ') }} F</strong></td>
                        </tr>
                    @else
                        <tr>
                            <td><strong>Séjour d'hospitalisation ({{ $hospitalisation?->number_days ?? 1 }} jour(s)){{ $hospitalisation?->mot_sortie ? ' — ' . $hospitalisation->mot_sortie : '' }}</strong></td>
                            <td class="text-right">{{ number_format($montantNormal, 0, ',', ' ') }} F</td>
                            <td class="text-center">
                                @if ($hasAssurance)
                                    <span class="badge-assure">Assuré ({{ $assurancePct }}%)</span>
                                @else
                                    <span style="color:#94a3b8;">-</span>
                                @endif
                            </td>
                            <td class="text-right" style="color:#166534;">
                                {{ $partAssuranceTotal > 0 ? ('- ' . number_format($partAssuranceTotal, 0, ',', ' ') . ' F') : '-' }}
                            </td>
                            <td class="text-right"><strong>{{ number_format($montantPaye, 0, ',', ' ') }} F</strong></td>
                        </tr>
                    @endif
                </tbody>
            </table>

            {{-- SYNTHÈSE FINANCIÈRE & VALIDATION --}}
            <table class="bottom-grid">
                <tr>
                    <td style="width: 54%; padding-right: 10px;">
                        <div class="meta-line">
                            <strong>Statut :</strong>
                            @if ($isPaid)
                                <span class="status-paid">PAYÉ</span>
                            @else
                                <span class="status-pending">EN ATTENTE</span>
                            @endif
                            &nbsp;&bull;&nbsp; <strong>Caissier(ère) :</strong> {{ $cashierName }}
                        </div>
                        <div class="meta-line">
                            Fait à <strong>{{ $localite }}</strong>, le {{ date('d/m/Y') }}. &nbsp;<span style="color:#64748b;">({{ $copy['note'] }})</span>
                        </div>
                        <div class="sign-box">
                            Cachet &amp; Signature de la Caisse :
                        </div>
                    </td>
                    <td style="width: 46%;">
                        <table class="totals-table">
                            @if ($hasAssurance)
                                <tr>
                                    <td>Montant normal :</td>
                                    <td class="text-right">{{ number_format($montantNormal, 0, ',', ' ') }} FCFA</td>
                                </tr>
                                <tr>
                                    <td style="color:#166534;">Part assurance ({{ $assurancePct }}%) :</td>
                                    <td class="text-right" style="color:#166534; font-weight:bold;">- {{ number_format($partAssuranceTotal, 0, ',', ' ') }} FCFA</td>
                                </tr>
                            @elseif ($montantNormal > $montantPaye)
                                <tr>
                                    <td>Montant normal :</td>
                                    <td class="text-right">{{ number_format($montantNormal, 0, ',', ' ') }} FCFA</td>
                                </tr>
                                <tr>
                                    <td style="color:#166534;">Réduction accordée :</td>
                                    <td class="text-right" style="color:#166534; font-weight:bold;">- {{ number_format($montantNormal - $montantPaye, 0, ',', ' ') }} FCFA</td>
                                </tr>
                            @endif
                            <tr class="grand-total" style="background: {{ $copy['color'] }};">
                                <td>TOTAL PAYÉ :</td>
                                <td class="text-right">{{ number_format($montantPaye, 0, ',', ' ') }} FCFA</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>

            <div class="legal-footer">
                Art. 285 : Quiconque se rend coupable de fraude ou de fausse déclaration ou se fait délivrer indûment un document officiel est puni de deux (02) à dix (10) ans d'emprisonnement et d'une amende de 200 000 à 2 000 000 FCFA (Art. 281 et 223). Conservez ce reçu comme justificatif de paiement.
            </div>
        </div>

        @if ($copyIdx === 0)
            <div class="cut-divider">
                <div class="cut-line"></div>
                <span class="cut-label">&#9986;&nbsp;&nbsp;DÉCOUPER ICI — HAUT : EXEMPLAIRE PATIENT &nbsp;|&nbsp; BAS : SOUCHE CAISSE&nbsp;&nbsp;&#9986;</span>
            </div>
        @endif
    @endforeach
</body>
</html>
