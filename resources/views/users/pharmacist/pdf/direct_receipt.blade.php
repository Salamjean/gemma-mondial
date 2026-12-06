<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Reçu Pharmacie #{{ $payment->id }}</title>
    <style>
        @page { margin: {{ $isThermal ? '8px 10px' : '25px 30px' }}; }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: {{ $isThermal ? '9px' : '12px' }};
            color: #111;
            margin: 0;
            padding: 0;
            line-height: 1.4;
        }
        .center { text-align: center; }
        .right { text-align: right; }
        .bold { font-weight: bold; }
        .upper { text-transform: uppercase; }
        .sep { border-top: 1px dashed #444; margin: {{ $isThermal ? '6px 0' : '12px 0' }}; }
        .sep-solid { border-top: 1.5px solid #111; margin: {{ $isThermal ? '6px 0' : '12px 0' }}; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: {{ $isThermal ? '2px 0' : '6px 8px' }}; vertical-align: top; }
        @if (!$isThermal)
        table.items th, table.items td { border: 1px solid #ddd; }
        table.items th { background: #f4f6f9; text-align: left; }
        @endif
        .total-row td { font-size: {{ $isThermal ? '11px' : '15px' }}; font-weight: bold; }
    </style>
</head>
<body>
    @php
        $hospital = $payment->pharmacy?->hospital ?? $pharmacy?->hospital;
        $items = is_array($payment->items) ? $payment->items : [];
        $modeLabel = ($payment->mode_paiement === 'mobile_money') ? 'Mobile Money' : 'Espèces';
    @endphp

    <div class="center">
        <div class="bold upper" style="font-size: {{ $isThermal ? '11px' : '18px' }};">
            {{ $hospital->label ?? 'PHARMACIE INTERNE' }}
        </div>
        @if (!empty($hospital->contact))
            <div>Tél : {{ $hospital->contact }}</div>
        @endif
        <div class="sep-solid"></div>
        <div class="bold upper" style="font-size: {{ $isThermal ? '10px' : '14px' }};">
            REÇU PHARMACIE N° PH-{{ $payment->id }}
        </div>
        <div>{{ \Carbon\Carbon::parse($payment->created_at ?? now())->format('d/m/Y H:i') }}</div>
    </div>

    <div class="sep"></div>

    <table>
        <tr>
            <td>Client / Patient :</td>
            <td class="right bold">{{ $payment->patient_name ?: 'Client comptoir' }}</td>
        </tr>
        <tr>
            <td>Mode de règlement :</td>
            <td class="right">{{ $modeLabel }}</td>
        </tr>
        <tr>
            <td>Statut :</td>
            <td class="right bold">PAYÉ</td>
        </tr>
    </table>

    <div class="sep"></div>

    <table class="items">
        <thead>
            <tr>
                <th>Médicament</th>
                <th class="center">Qté</th>
                <th class="right">P.U.</th>
                <th class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $it)
                <tr>
                    <td>{{ $it['name'] ?? 'Médicament' }}</td>
                    <td class="center">{{ $it['quantity'] ?? 1 }}</td>
                    <td class="right">{{ number_format((float) ($it['unit_price'] ?? 0), 0, ',', ' ') }}</td>
                    <td class="right">{{ number_format((float) ($it['subtotal'] ?? 0), 0, ',', ' ') }} F</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="sep"></div>

    <table>
        @if (!empty($payment->is_assure))
            <tr>
                <td>Montant total :</td>
                <td class="right">{{ number_format((float) ($payment->price_normal ?? $payment->price ?? 0), 0, ',', ' ') }} FCFA</td>
            </tr>
            <tr>
                <td>Prise en charge Assurance (80%) :</td>
                <td class="right">- {{ number_format((float) ($payment->assurance_amount ?? 0), 0, ',', ' ') }} FCFA</td>
            </tr>
        @endif
        <tr class="total-row">
            <td>{{ !empty($payment->is_assure) ? 'TOTAL PAYÉ (20%) :' : 'TOTAL PAYÉ :' }}</td>
            <td class="right">{{ number_format((float) ($payment->price ?? 0), 0, ',', ' ') }} FCFA</td>
        </tr>
    </table>

    <div class="sep"></div>
    <div class="center" style="font-size: {{ $isThermal ? '8px' : '11px' }}; color: #555;">
        Merci pour votre visite. Conservez ce reçu.
    </div>
</body>
</html>
