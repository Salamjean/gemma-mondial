@extends('layouts.dashboard', ['title' => 'Paiements du jour (Caisse)'])

@section('content')
    <div class="row">
        <div class="col-12">
            <!-- En-tête + filtre de date -->
            <div class="box bb-3 border-primary">
                <div class="box-header with-border">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <h4 class="box-title fw-bold mb-1">
                                <i class="fa-solid fa-cash-register text-primary me-2"></i>
                                Historique des paiements encaissés par la caisse
                            </h4>
                            <p class="text-muted mb-0 fs-13">
                                Journée du <strong>{{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('l d F Y') }}</strong>
                            </p>
                        </div>
                        <form method="GET" action="{{ \Illuminate\Support\Facades\Route::has('secretariat.payments.today') ? route('secretariat.payments.today') : url('/secretariat/paiements-du-jour') }}"
                            class="d-flex flex-wrap align-items-center gap-2">
                            <input type="date" name="date" value="{{ $selectedDate }}" class="form-control form-control-sm" style="width: auto;">
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="fa-solid fa-filter me-1"></i> Filtrer
                            </button>
                            @if ($selectedDate !== \Carbon\Carbon::today()->format('Y-m-d'))
                                <a href="{{ \Illuminate\Support\Facades\Route::has('secretariat.payments.today') ? route('secretariat.payments.today') : url('/secretariat/paiements-du-jour') }}"
                                    class="btn btn-outline-secondary btn-sm">
                                    Aujourd'hui
                                </a>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Cartes de synthèse -->
    <div class="row">
        <div class="col-md-3 col-sm-6">
            <div class="box bg-primary recette-clickable-card" role="button" data-bs-toggle="modal" data-bs-target="#modalRecetteParRubrique" title="Cliquez pour voir le détail par rubrique">
                <div class="box-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-white-50 mb-1 fs-12 text-uppercase fw-bold">Recette Totale</p>
                            <h4 class="fw-bold text-white mb-0">{{ number_format($totalEncaisse, 0, ',', ' ') }} <small class="fs-13 text-white-50">FCFA</small></h4>
                            <small class="text-white-50 d-block">{{ $payments->count() }} acte(s) validé(s)</small>
                            <small class="text-white d-inline-block mt-1" style="font-size: 11px; opacity: 0.9;">
                                <i class="fa-solid fa-layer-group me-1"></i>Voir par rubrique
                            </small>
                        </div>
                        <div>
                            <i class="fa-solid fa-wallet text-white-50 fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="box">
                <div class="box-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1 fs-12 text-uppercase fw-bold">Espèces</p>
                            <h4 class="fw-bold text-success mb-0">{{ number_format($totalEspece, 0, ',', ' ') }} <small class="fs-13 text-muted">FCFA</small></h4>
                            <small class="text-muted">Paiements en espèces</small>
                        </div>
                        <div class="w-50 h-50 bg-success-light rounded-circle d-flex align-items-center justify-content-center">
                            <i class="fa-solid fa-money-bill-wave text-success fs-20"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="box">
                <div class="box-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1 fs-12 text-uppercase fw-bold">Mobile Money</p>
                            <h4 class="fw-bold text-primary mb-0">{{ number_format($totalMobileMoney, 0, ',', ' ') }} <small class="fs-13 text-muted">FCFA</small></h4>
                            <small class="text-muted">Paiements mobile</small>
                        </div>
                        <div class="w-50 h-50 bg-primary-light rounded-circle d-flex align-items-center justify-content-center">
                            <i class="fa-solid fa-mobile-screen-button text-primary fs-20"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="box recette-clickable-card" role="button" data-bs-toggle="modal" data-bs-target="#modalAssuranceParRubrique" title="Cliquez pour voir le détail par rubrique">
                <div class="box-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1 fs-12 text-uppercase fw-bold">Prise en charge Assurance</p>
                            <h4 class="fw-bold text-dark mb-0">{{ number_format($totalPriseEnCharge ?? 0, 0, ',', ' ') }} <small class="fs-13 text-muted">FCFA</small></h4>
                            <small class="text-muted d-block">Part couverte par assurance</small>
                            <small class="text-warning d-inline-block mt-1 fw-semibold" style="font-size: 11px;">
                                <i class="fa-solid fa-layer-group me-1"></i>Voir par rubrique
                            </small>
                        </div>
                        <div>
                            <i class="fa-solid fa-shield-halved text-warning fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tableau des paiements encaissés -->
    <div class="row">
        <div class="col-12">
            <div class="box">
                <div class="box-body">
                    <div class="table-responsive">
                        <table id="example" class="table table-striped table-hover display nowrap margin-top-10 w-p100">
                            <thead>
                                <tr>
                                    <th class="bb-2">N°</th>
                                    <th class="bb-2">Heure</th>
                                    <th class="bb-2">Patient</th>
                                    <th class="bb-2">Téléphone</th>
                                    <th class="bb-2">Service / Prestations & Analyses</th>
                                    <th class="bb-2">Couverture</th>
                                    <th class="bb-2">Mode de paiement</th>
                                    <th class="bb-2">Caissier(ère)</th>
                                    <th class="bb-2 text-end">Montant encaissé</th>
                                    <th class="bb-2 text-center">Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($payments as $item)
                                    @php
                                        $isAdmission = ($item->type === 'admission' && $item->admission);
                                        $patient = $isAdmission
                                            ? $item->admission?->patient
                                            : $item->hospitalisation?->consultation?->patient;
                                        $patientName = trim(($patient?->user?->name ?? '') . ' ' . ($patient?->user?->prenom ?? '')) ?: 'N/A';
                                        $codePatient = $patient?->code_patient ?? '-';
                                        $patientPhone = $patient?->telephone ?: ($patient?->contact ?? '-');
                                        $prestationLabel = $isAdmission
                                            ? ($item->admission->prestations_label ?? 'Consultation')
                                            : 'Hospitalisation';
                                        $serviceName = $isAdmission
                                            ? ($item->admission?->prestationHospital?->prestationService?->service?->libelle ?? '')
                                            : 'Hospitalisation';
                                        $isReduced = empty($item->type_assurance_id) && ($item->prix_normal > 0) && ((float)$item->prix < (float)$item->prix_normal);
                                    @endphp
                                    <tr>
                                        <td class="fw-bold">{{ $loop->iteration }}</td>
                                        <td>{{ $item->updated_at ? $item->updated_at->format('H:i') : '-' }}</td>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $patientName }}</div>
                                            <small class="text-muted">{{ $codePatient }}</small>
                                        </td>
                                        <td>{{ $patientPhone }}</td>
                                        <td>
                                            <div class="fw-semibold">{{ $prestationLabel }}</div>
                                            @if ($serviceName)
                                                <small class="text-muted">{{ $serviceName }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item->type_assurance_id)
                                                <span class="badge bg-primary">
                                                    <i class="fa-solid fa-shield-halved me-1"></i>
                                                    {{ $item->typeAssurance?->libelle ?? 'Assuré' }}
                                                </span>
                                            @elseif ($isReduced)
                                                <span class="badge bg-info">Réduction appliquée</span>
                                            @else
                                                <span class="badge bg-secondary">Non assuré</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item->mode_paiement === 'mobile_money')
                                                <span class="badge bg-warning text-dark">
                                                    <i class="fa-solid fa-mobile-screen-button me-1"></i>
                                                    Mobile Money {{ $item->operateur_mobile ? '(' . $item->operateur_mobile . ')' : '' }}
                                                </span>
                                                @if ($item->reference_paiement)
                                                    <small class="d-block text-muted">Réf: {{ $item->reference_paiement }}</small>
                                                @endif
                                            @elseif ($item->mode_paiement === 'gtc')
                                                <span class="badge bg-success">Gratuité (GTC)</span>
                                            @else
                                                <span class="badge bg-success">
                                                    <i class="fa-solid fa-money-bill-wave me-1"></i> Espèces
                                                </span>
                                            @endif
                                        </td>
                                        <td>{{ $item->cashier?->user?->name ?? '-' }}</td>
                                        <td class="text-end fw-bold text-dark">
                                            {{ number_format((float) ($item->prix ?? 0), 0, ',', ' ') }} FCFA
                                            @if ($item->prix_normal > 0 && (float)$item->prix < (float)$item->prix_normal)
                                                <small class="d-block text-muted text-decoration-line-through">
                                                    {{ number_format((float) $item->prix_normal, 0, ',', ' ') }} FCFA
                                                </small>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-success">
                                                <i class="fa-solid fa-check-circle me-1"></i> Payé
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center text-muted py-4">
                                            Aucun paiement encaissé pour cette journée.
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

    @include('partials.recette_rubriques_modals', [
        'totalRecette' => $totalEncaisse,
        'totalPriseEnCharge' => $totalPriseEnCharge ?? 0,
        'day' => $selectedDate,
    ])
@endsection
