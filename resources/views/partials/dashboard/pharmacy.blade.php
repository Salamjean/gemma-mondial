<div class="row">
    <div class="col-xl-4 col-lg-4 col-12">
        <div class="box bg-success-light">
            <div class="box-body text-center">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="p-5 w-100 h-100">
                        <img src="{{ asset('assets/icons/admission_money.png') }}" class="" alt="icon">
                    </div>
                    <div class="text-end">
                        <h2 class="mb-0 fw-900 text-success fs-24">
                            {{ $sum }}
                            FCFA</h2>

                        <p class="text-fade mt-5 mb-0 text-success">Somme perçue (journée)</p>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="col-xl-4 col-lg-4 col-12">
        <div class="box bg-success-light">
            <div class="box-body text-center">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="p-5 w-100 h-100">
                        <img src="{{ asset('assets/icons/admission_valid.png') }}" class="" alt="aa">
                    </div>
                    <div class="text-end">
                        <h2 class="mb-0 fw-600 text-success">
                            {{ count($payments_pending) }}
                        </h2>
                        <p class="text-fade mt-5 mb-0 text-success">Paiement en Attente</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-lg-4 col-12">
        <div class="box bg-success-light">
            <div class="box-body text-center">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="p-5 w-100 h-100">
                        <img src="{{ asset('assets/icons/admission_valid.png') }}" class="" alt="aa">
                    </div>
                    <div class="text-end">
                        <h2 class="mb-0 fw-600 text-success">
                            {{ $validated_today_count ?? 0 }}
                        </h2>
                        <p class="text-fade mt-5 mb-0 text-success">Ventes validées (journée)</p>
                    </div>
                </div>
            </div>
        </div>
    </div>



</div>

<div class="row">
    <div class="col-12  ">
        <div class="box">
            <div class="box-header">
                <div class="row">
                    <div class="col-xs-12  d-flex justify-content-between">
                        <h4 class="box-title"><b>LES 4 DERNIÈRES VENTES</b></h4>
                        <div class="d-flex justify-content-between align-items-center gap-2">
                            <a href="{{ \Illuminate\Support\Facades\Route::has('pharmacy.payment.direct') ? route('pharmacy.payment.direct') : url('/pharmacy/payment/direct') }}"
                                class="btn btn-sm btn-success fw-bold">
                                <i class="fa-solid fa-cash-register me-1"></i> Encaisser une ordonnance
                            </a>
                            <a
                                href="{{ route('pharmacy.payment.indicate') }}"
                                target="_blank"
                                title="Imprimer le point du jour"
                            >
                                <span class="fa-solid fa-print fa-2x"></span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover display nowrap margin-top-10 w-p100">
                        <thead class="bg-primary">
                            <tr>
                                <th class="bb-2">Date / Heure</th>
                                <th class="bb-2">Réf. / Code</th>
                                <th class="bb-2">Type</th>
                                <th class="bb-2">Motif</th>
                                <th class="bb-2">Patient / Client</th>
                                <th class="bb-2">Montant</th>
                                <th class="bb-2 text-center">Statut</th>
                                <th class="bb-2 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recent_sales ?? [] as $item)
                                <tr>
                                    <td>{{ $item->created_at ? $item->created_at->format('d/m/Y H:i') : '-' }}</td>
                                    <td><b>
                                        @if ($item->type == 'direct')
                                            PH-{{ $item->id }}
                                        @elseif ($item->type == 'care_requested')
                                            {{ $item->careRequested?->admission?->patient?->code_patient ?? '-' }}
                                        @elseif ($item->type == 'ordonnance')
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
                                        @elseif ($item->type == 'ordonnance')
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
                                            <i>{{ $item->careRequested?->admission?->patient?->user?->name }}&nbsp;{{ $item->careRequested?->admission?->patient?->user?->prenom }}</i>
                                        @elseif ($item->type == 'ordonnance')
                                            <i>{{ $item->ordonnance?->consultation?->patient?->user?->name }}&nbsp;{{ $item->ordonnance?->consultation?->patient?->user?->prenom }}</i>
                                        @elseif ($item->type == 'hospitalisation')
                                            <i>{{ $item->hospitalisationDrugRequested?->hospitalisation?->consultation?->patient?->user?->name }}&nbsp;{{ $item->hospitalisationDrugRequested?->hospitalisation?->consultation?->patient?->user?->prenom }}</i>
                                        @endif
                                    </td>
                                    <td>
                                        <b>{{ number_format((float) ($item->price ?? 0), 0, ',', ' ') }} FCFA</b>
                                    </td>
                                    <td class="text-center">
                                        <span class="p-1 badge-success rounded-3">
                                            Payé
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1">
                                            @if ($item->type == 'direct')
                                                <a href="{{ route('pharmacy.payment.payImpression', ['id' => $item->id, 'format' => 'thermique']) }}"
                                                    target="_blank" class="btn btn-sm btn-primary" title="Ticket Thermique (80mm)">
                                                    <i class="fa-solid fa-receipt"></i>
                                                </a>
                                                <a href="{{ route('pharmacy.payment.payImpression', ['id' => $item->id, 'format' => 'a4']) }}"
                                                    target="_blank" class="btn btn-sm btn-info" title="Facture A4">
                                                    <i class="fa-solid fa-print"></i>
                                                </a>
                                            @else
                                                <a href="{{ route('pharmacy.payment.payImpression', $item->id) }}"
                                                    target="_blank" class="btn btn-sm btn-info" title="Imprimer facture">
                                                    <i class="fa-solid fa-print"></i>
                                                </a>
                                            @endif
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
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        Aucune vente enregistrée pour le moment.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
