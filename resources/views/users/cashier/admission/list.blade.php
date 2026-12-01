@extends('layouts.dashboard', ['title' => 'Liste des Patients pour une consultation'])

@section('content')
    <div class="row">
        <div class="col-12  ">
            <div class="box">
                <div class="box-header">
                    <div class="row">
                        <div class="col-xs-12  col-xl-9 col-lg-9 col-md-9 col-sm-9">
                            <h4 class="box-title"><b>
                                    @if ($type == 'all')
                                        ADMISSIONS ET HOSPITALISATIONS
                                    @elseif ($type == 'admission')
                                        ADMISSIONS
                                    @else
                                        HOSPITALISATIONS
                                    @endif
                                </b></h4>
                        </div>
                    </div>
                </div>
                <br /><br />
                <div class="box-body">
                    <div class="table-responsive">
                        <table id="example" class="table table-striped table-hover display nowrap margin-top-10 w-p100">
                            <thead class="bg-primary">
                                <tr>
                                    <th class="bb-2">Date</th>
                                    <th class="bb-2">Type</th>
                                    <th class="bb-2">N° Patient</th>
                                    <th class="bb-2">Nom du Patient</th>
                                    <th class="bb-2">Agent en charge</th>
                                    <th class="bb-2">Services</th>
                                    <th class="bb-2">Acte médical</th>
                                    <th class="bb-2">Montant</th>
                                    <th class="bb-2 text-center">Mode Paiement</th>
                                    <th class="bb-2 text-center">Status</th>
                                    <th class="bb-2 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($payments as $item)
                                    <tr>
                                        <td><b>{{ dateNumberFr($item->created_at) }}</b></td>
                                        <td>{{ $item->type }}</td>
                                        <td>
                                            @if ($item->type == 'hospitalisation')
                                                <b>{{ $item->hospitalisation->consultation->patient->code_patient }}</b>
                                            @elseif ($item->type == 'admission')
                                                <b>{{ $item->admission->patient->code_patient }}</b>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item->type == 'hospitalisation')
                                                <i>{{ $item->hospitalisation->consultation->patient->user->name }}&nbsp;
                                                    {{ $item->hospitalisation->consultation->patient->user->prenom }}</i>
                                            @elseif ($item->type == 'admission')
                                                <i>{{ $item->admission->patient->user->name }}&nbsp;
                                                    {{ $item->admission->patient->user->prenom }}</i>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item->type == 'hospitalisation')
                                                <span class="fw-semibold text-primary"><i class="fa fa-user-md me-1"></i>Dr. {{ $item->hospitalisation->consultation->doctor->user->name ?? '' }} {{ $item->hospitalisation->consultation->doctor->user->prenom ?? '' }}</span>
                                            @elseif ($item->type == 'admission')
                                                @if ($item->admission->doctor && $item->admission->infirmier)
                                                    <div><span class="fw-semibold text-primary"><i class="fa fa-user-md me-1"></i>Dr. {{ $item->admission->doctor->user->name ?? '' }} {{ $item->admission->doctor->user->prenom ?? '' }}</span></div>
                                                    <div class="mt-1"><span class="fw-semibold text-info"><i class="fa fa-user-nurse me-1"></i>Inf. {{ $item->admission->infirmier->user->name ?? '' }} {{ $item->admission->infirmier->user->prenom ?? '' }}</span></div>
                                                @elseif ($item->admission->doctor)
                                                    <span class="fw-semibold text-primary"><i class="fa fa-user-md me-1"></i>Dr. {{ $item->admission->doctor->user->name ?? '' }} {{ $item->admission->doctor->user->prenom ?? '' }}</span>
                                                @elseif ($item->admission->infirmier)
                                                    <span class="fw-semibold text-info"><i class="fa fa-user-nurse me-1"></i>Inf. {{ $item->admission->infirmier->user->name ?? '' }} {{ $item->admission->infirmier->user->prenom ?? '' }}</span>
                                                @else
                                                    <i class="text-muted">Non assigné</i>
                                                @endif
                                            @endif
                                        </td>

                                        <td>
                                            <span class="badge badge-primary">
                                                @if ($item->type == 'hospitalisation')
                                                    Hospitalisation
                                                @elseif ($item->type == 'admission')
                                                    {{ $item->admission->prestations_label ?? 'N/A' }}
                                                @endif
                                            </span>
                                        </td>
                                        <td>
                                            @if ($item->type == 'hospitalisation')
                                                {{ $item->hospitalisation->consultation->admission->prestationHospital->prestationService->service->libelle }}
                                            @elseif ($item->type == 'admission')
                                                {{ $item->admission->prestationHospital->prestationService->service->libelle }}
                                            @endif
                                        </td>

                                        <td class="text-white fw-bold fs-6"> <span
                                                class="badge badge-dark">{{ $item->prix }} F CFA</span> </td>
                                        <td class="text-center">
                                            @if ($item->status == 'success')
                                                @if ($item->mode_paiement == 'gtc')
                                                    <span class="badge bg-success-light text-success fw-bold">
                                                        <i class="fa-solid fa-gift me-1"></i> GTC
                                                    </span>
                                                @elseif ($item->mode_paiement == 'mobile_money')
                                                    <span class="badge badge-info" title="{{ $item->reference_paiement ? 'Réf: ' . $item->reference_paiement : '' }}">
                                                        <i class="fa-solid fa-mobile-screen-button me-1"></i> {{ $item->operateur_mobile ?? 'Mobile Money' }}
                                                    </span>
                                                @else
                                                    <span class="badge badge-secondary">
                                                        <i class="fa-solid fa-money-bill-1 me-1"></i> Espèce
                                                    </span>
                                                @endif
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-dark fw-bold fs-6">
                                            @if ($item->status == 'success')
                                                @if ($item->mode_paiement == 'gtc')
                                                    <span class="badge badge-success">GTC (Pris en charge)</span>
                                                @else
                                                    <span class="badge badge-success">Payé</span>
                                                @endif
                                                <a class="btn btn-sm btn-none" data-bs-toggle="tooltip"
                                                    data-bs-placement="bottom" title="approuvé">
                                                    <i class="d-flex no-block fa fa-check-circle text-success"></i>
                                                </a>
                                            @else
                                                <span class="badge badge-warning">Paiement en attente</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if ($item->status == 'pending')
                                                <a class="btn btn-sm btn-info"
                                                    href="{{ route('cashier.admission.show', $item->id) }}"
                                                    style="cursor: pointer" data-bs-toggle="tooltip"
                                                    data-bs-placement="bottom" title="Valider">
                                                    Procéder au paiement
                                                </a>
                                            @else
                                                <div class="d-inline-flex gap-1">
                                                    <a href="{{ route('cashier.payment.imprimer', ['id' => $item->id, 'format' => 'thermique']) }}"
                                                        class="btn btn-sm btn-primary" target="_blank" data-bs-toggle="tooltip"
                                                        data-bs-placement="bottom" title="Imprimer ticket thermique (80mm)">
                                                        <i class="fa-solid fa-receipt"></i>
                                                    </a>
                                                    <a href="{{ route('cashier.payment.imprimer', ['id' => $item->id, 'format' => 'a4']) }}"
                                                        class="btn btn-sm btn-info" target="_blank" data-bs-toggle="tooltip"
                                                        data-bs-placement="bottom" title="Imprimer reçu A4">
                                                        <i class="fa-solid fa-print"></i>
                                                    </a>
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
