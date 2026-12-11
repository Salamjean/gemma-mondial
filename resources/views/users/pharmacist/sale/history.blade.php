@extends('layouts.dashboard', ['title' => !empty($isCancelledPage) ? 'Ventes annulées' : 'Historique de paiement'])
@section('content')
    <div class="row">
        <div class="col-12  ">
            <div class="box">
                <div class="box-header">
                    <div class="row">
                        <div class="col-xs-12  col-xl-9 col-lg-9 col-md-9 col-sm-9">
                            <h4 class="box-title"><b>{{ !empty($isCancelledPage) ? 'VENTES ANNULÉES' : 'HISTORIQUE DE PAIEMENT' }}</b></h4>
                        </div>
                    </div>
                </div>
                <div class="box-body">
                    <div class="table-responsive">
                        <table id="example" class="table table-striped table-hover display nowrap margin-top-10 w-p100">
                            <thead class="bg-primary">
                                <tr>
                                    <th class="bb-2">Date</th>
                                    <th class="bb-2">Code Patient</th>
                                    <th class="bb-2">Type</th>
                                    <th class="bb-2">Motif</th>
                                    <th class="bb-2">Nom du Patient</th>
                                    <th class="bb-2">Montant</th>
                                    <th class="bb-2">Document</th>
                                    <th class="bb-2 text-center">Status</th>
                                    <th class="bb-2 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($payments as $item)
                                    <tr>
                                        <td>
                                            <i>{{ dateNumberFr($item->created_at) }}</i>

                                        </td>
                                        <td><b>
                                                @if ($item->type == 'direct')
                                                    PH-{{ $item->id }}
                                                @elseif ($item->type == 'care_requested')
                                                    {{ $item->careRequested?->admission?->patient?->code_patient ?? '-' }}
                                                @elseif($item->type == 'ordonnance')
                                                    {{ $item->ordonnance?->consultation?->patient?->code_patient ?? '-' }}
                                                @elseif ($item->type == 'hospitalisation')
                                                    {{ $item->hospitalisationDrugRequested?->hospitalisation?->consultation?->patient?->code_patient ?? '-' }}
                                                @else
                                                    -
                                                @endif
                                            </b></td>
                                        <td>{{ $item->type == 'direct' ? 'Vente directe' : grudSaleType($item->type) }}</td>
                                        <td>
                                            @if ($item->type == 'direct')
                                                Ordonnance ({{ is_array($item->items) ? count($item->items) : 0 }} médicament(s))
                                            @elseif ($item->type == 'care_requested')
                                                {{ $item->careRequested?->admission?->prestationHospital?->prestationService?->libelle ?? 'Soins' }}
                                            @elseif($item->type == 'ordonnance')
                                                Ordonnance
                                            @elseif ($item->type == 'hospitalisation')
                                                Hospitalisation
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item->type == 'direct')
                                                <i>{{ $item->patient_name ?: 'Client comptoir' }}</i>
                                            @elseif ($item->type == 'care_requested')
                                                <i>{{ $item->careRequested?->admission?->patient?->user?->name }}&nbsp;
                                                {{ $item->careRequested?->admission?->patient?->user?->prenom }}</i>
                                            @elseif($item->type == 'ordonnance')
                                                <i>{{ $item->ordonnance?->consultation?->patient?->user?->name }}&nbsp;
                                                {{ $item->ordonnance?->consultation?->patient?->user?->prenom }}</i>
                                            @elseif ($item->type == 'hospitalisation')
                                                <i>{{ $item->hospitalisationDrugRequested?->hospitalisation?->consultation?->patient?->user?->name }}&nbsp;
                                                {{ $item->hospitalisationDrugRequested?->hospitalisation?->consultation?->patient?->user?->prenom }}</i>
                                            @endif
                                        </td>
                                        <td>
                                            <i>{{ number_format((float) ($item->price ?? 0), 0, ',', ' ') }} Fcfa</i>

                                        </td>
                                        <td class="text-center">
                                            @if ($item->status === 'success')
                                                @if ($item->type == 'direct')
                                                    <a href="{{ route('pharmacy.payment.payImpression', ['id' => $item->id, 'format' => 'thermique']) }}" target="_blank" class="btn btn-xs btn-primary" title="Ticket Thermique 80mm">
                                                        <i class="fa-solid fa-receipt"></i>
                                                    </a>
                                                    <a href="{{ route('pharmacy.payment.payImpression', ['id' => $item->id, 'format' => 'a4']) }}" target="_blank" class="btn btn-xs btn-dark" title="Facture A4">
                                                        <i class="fa-solid fa-print"></i>
                                                    </a>
                                                @else
                                                    <a href="{{ route('pharmacy.payment.payImpression', $item->id) }}" target="_blank">
                                                        <span class="p-1 badge-dark rounded-3">
                                                            Facture
                                                        </span>
                                                    </a>
                                                @endif
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if ($item->status === 'cancelled')
                                                <span class="p-1 badge-danger rounded-3">
                                                    Annulé
                                                </span>
                                            @elseif ($item->status === 'pending')
                                                <span class="p-1 badge-warning rounded-3">
                                                    En attente
                                                </span>
                                            @elseif ($item->status === 'success')
                                                <span class="p-1 badge-success rounded-3">
                                                    Succès
                                                </span>
                                            @endif

                                        </td>

                                        <td class="text-center">
                                            @if ($item->status === 'cancelled')
                                                <form action="{{ \Illuminate\Support\Facades\Route::has('pharmacy.payment.reinstate') ? route('pharmacy.payment.reinstate', $item->id) : url('/pharmacy/payment/reinstate/' . $item->id) }}"
                                                    method="POST" class="d-inline"
                                                    onsubmit="return confirm('Réintégrer cette vente annulée ?');">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-warning fw-semibold" title="Réintégrer cette vente">
                                                        <i class="fa-solid fa-rotate-left me-1"></i> Réintégrer
                                                    </button>
                                                </form>
                                            @elseif ($item->status == 'pending')
                                                <a class="btn btn-sm btn-info" href="{{ route('pharmacy.payment.show', $item->id) }}" style="cursor: pointer"
                                                    data-bs-toggle="tooltip" data-bs-placement="bottom" title="Valider">
                                                    Valider
                                                </a>
                                            @elseif ($item->status === 'success')
                                                <div class="d-inline-flex gap-1 align-items-center">
                                                    <a class="btn btn-sm btn-warning"
                                                        href="{{ route('pharmacy.payment.detail', $item->id) }}"
                                                        style="cursor: pointer" data-bs-toggle="tooltip"
                                                        data-bs-placement="bottom" title="Voir détail">
                                                        Détail
                                                    </a>
                                                    <form action="{{ \Illuminate\Support\Facades\Route::has('pharmacy.payment.cancel') ? route('pharmacy.payment.cancel', $item->id) : url('/pharmacy/payment/cancel/' . $item->id) }}"
                                                        method="POST" class="d-inline"
                                                        onsubmit="return confirm('Voulez-vous vraiment annuler cette vente ? Le stock sera restauré.');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger" title="Annuler la vente">
                                                            <i class="fa-solid fa-ban"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            @endif

                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
