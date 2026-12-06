@php
    $recetteParRubrique = [];
    $assuranceParRubrique = [];
    $assuranceParMutuelle = [];

    $addToGroup = function (&$target, string $rubrique, string $acte, float $montant, int $count = 1) {
        $acte = trim(str_ireplace('Consultation Standard', 'Consultation Généraliste', $acte));
        if (!isset($target[$rubrique])) {
            $target[$rubrique] = [
                'libelle' => $rubrique,
                'count' => 0,
                'total' => 0.0,
                'actes' => [],
            ];
        }
        $target[$rubrique]['count'] += $count;
        $target[$rubrique]['total'] += $montant;

        if (!isset($target[$rubrique]['actes'][$acte])) {
            $target[$rubrique]['actes'][$acte] = [
                'libelle' => $acte,
                'count' => 0,
                'total' => 0.0,
            ];
        }
        $target[$rubrique]['actes'][$acte]['count'] += $count;
        $target[$rubrique]['actes'][$acte]['total'] += $montant;
    };

    foreach ($payments as $p) {
        $paid = (float) ($p->prix ?? 0);
        $normal = (float) ($p->prix_normal ?? $paid);
        $assurancePart = max(0.0, $normal - $paid);

        if ($assurancePart > 0) {
            $mutuelleLabel = $p->typeAssurance?->libelle ?? 'Assurance / Réduction';
            if (!isset($assuranceParMutuelle[$mutuelleLabel])) {
                $assuranceParMutuelle[$mutuelleLabel] = ['count' => 0, 'total' => 0.0];
            }
            $assuranceParMutuelle[$mutuelleLabel]['count'] += 1;
            $assuranceParMutuelle[$mutuelleLabel]['total'] += $assurancePart;
        }

        if ($p->type === 'hospitalisation') {
            $rubrique = 'Hospitalisation';
            $acte = trim((string) ($p->hospitalisation?->mot_sortie ?? '')) ?: 'Hospitalisation';
            $addToGroup($recetteParRubrique, $rubrique, $acte, $paid, 1);
            if ($assurancePart > 0) {
                $addToGroup($assuranceParRubrique, $rubrique, $acte, $assurancePart, 1);
            }
            continue;
        }

        if ($p->type === 'admission' && $p->admission) {
            $admission = $p->admission;
            $fallbackRubrique = $admission->doctor?->serviceHospital?->service?->libelle
                ?? (trim((string) ($admission->type_admission ?? '')) ?: 'Consultations');

            $prestations = $admission->prestations_collection;

            if ($prestations->count() > 1) {
                $sumUnitPrices = (float) $prestations->sum(fn ($pr) => (float) ($pr->prix ?? 0));
                $countPrests = $prestations->count();
                $allocatedPaid = 0.0;
                $allocatedAssurance = 0.0;

                foreach ($prestations->values() as $idx => $prest) {
                    $isLast = ($idx === $countPrests - 1);
                    $rubrique = $prest->prestationService?->service?->libelle ?? $fallbackRubrique;
                    $acte = $prest->prestationService?->libelle
                        ?? $prest->description
                        ?? $rubrique;

                    if ($isLast) {
                        $partPaid = $paid - $allocatedPaid;
                        $partAssurance = $assurancePart - $allocatedAssurance;
                    } else {
                        $ratio = $sumUnitPrices > 0
                            ? ((float) ($prest->prix ?? 0) / $sumUnitPrices)
                            : (1 / $countPrests);
                        $partPaid = round($paid * $ratio);
                        $partAssurance = round($assurancePart * $ratio);
                        $allocatedPaid += $partPaid;
                        $allocatedAssurance += $partAssurance;
                    }

                    $addToGroup($recetteParRubrique, $rubrique, $acte, $partPaid, 1);
                    if ($assurancePart > 0) {
                        $addToGroup($assuranceParRubrique, $rubrique, $acte, $partAssurance, 1);
                    }
                }
            } elseif ($prestations->count() === 1) {
                $prest = $prestations->first();
                $rubrique = $prest->prestationService?->service?->libelle ?? $fallbackRubrique;
                $acte = $prest->prestationService?->libelle
                    ?? $prest->description
                    ?? ($admission->typeExamen?->libelle ?? $rubrique);

                $addToGroup($recetteParRubrique, $rubrique, $acte, $paid, 1);
                if ($assurancePart > 0) {
                    $addToGroup($assuranceParRubrique, $rubrique, $acte, $assurancePart, 1);
                }
            } else {
                $rubrique = $fallbackRubrique;
                $acte = $admission->typeExamen?->libelle ?? $rubrique;

                $addToGroup($recetteParRubrique, $rubrique, $acte, $paid, 1);
                if ($assurancePart > 0) {
                    $addToGroup($assuranceParRubrique, $rubrique, $acte, $assurancePart, 1);
                }
            }
            continue;
        }

        $rubrique = ucfirst(trim((string) ($p->type ?? '')) ?: 'Autres');
        $addToGroup($recetteParRubrique, $rubrique, $rubrique, $paid, 1);
        if ($assurancePart > 0) {
            $addToGroup($assuranceParRubrique, $rubrique, $rubrique, $assurancePart, 1);
        }
    }

    // Trier les rubriques et leurs actes par montant décroissant
    uasort($recetteParRubrique, fn ($a, $b) => $b['total'] <=> $a['total']);
    foreach ($recetteParRubrique as &$r) {
        uasort($r['actes'], fn ($a, $b) => $b['total'] <=> $a['total']);
    }
    unset($r);

    uasort($assuranceParRubrique, fn ($a, $b) => $b['total'] <=> $a['total']);
    foreach ($assuranceParRubrique as &$r) {
        uasort($r['actes'], fn ($a, $b) => $b['total'] <=> $a['total']);
    }
    unset($r);

    uasort($assuranceParMutuelle, fn ($a, $b) => $b['total'] <=> $a['total']);

    $nbActesRecette = array_sum(array_column($recetteParRubrique, 'count'));
    $nbActesAssurance = array_sum(array_column($assuranceParRubrique, 'count'));
@endphp

<style>
    .recette-clickable-card {
        cursor: pointer;
        transition: transform 0.16s ease, box-shadow 0.16s ease;
    }
    .recette-clickable-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
    }
    .rubrique-toggle-row {
        cursor: pointer;
    }
    .rubrique-toggle-row:hover {
        background-color: #f8f9fa;
    }
    .rubrique-chevron {
        transition: transform 0.2s ease;
    }
    .rubrique-toggle-row[aria-expanded="true"] .rubrique-chevron {
        transform: rotate(90deg);
    }
</style>

{{-- MODAL 1 : RECETTE TOTALE PAR RUBRIQUE / SERVICE --}}
<div class="modal fade" id="modalRecetteParRubrique" tabindex="-1" aria-labelledby="modalRecetteParRubriqueLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <div>
                    <h5 class="modal-title mb-0 text-white" id="modalRecetteParRubriqueLabel">
                        <i class="fa-solid fa-layer-group me-2"></i>Recette Totale par Rubrique / Service
                    </h5>
                    <small class="text-white-50">{{ strtoupper(dateCompletFr($day)) }}</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                @if (count($recetteParRubrique) === 0)
                    <div class="text-center py-4 text-muted">
                        <i class="fa-solid fa-circle-info fa-2x mb-2 d-block"></i>
                        Aucun encaissement enregistré pour cette journée.
                    </div>
                @else
                    <p class="text-muted fs-13 mb-3">
                        <i class="fa-solid fa-circle-info me-1 text-primary"></i>
                        Cliquez sur une rubrique pour afficher le détail des actes effectués.
                    </p>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Rubrique / Service</th>
                                    <th class="text-center" style="width: 110px;">Nb Actes</th>
                                    <th class="text-end" style="width: 170px;">Montant Encaissé</th>
                                    <th style="width: 130px;">Part (%)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recetteParRubrique as $rubrique)
                                    @php
                                        $pct = $totalRecette > 0 ? round(($rubrique['total'] / $totalRecette) * 100, 1) : 0;
                                        $collapseId = 'recette-rubrique-' . $loop->index;
                                    @endphp
                                    <tr class="rubrique-toggle-row" data-bs-toggle="collapse" data-bs-target="#{{ $collapseId }}" aria-expanded="false" aria-controls="{{ $collapseId }}">
                                        <td>
                                            <i class="fa-solid fa-chevron-right text-primary me-2 rubrique-chevron fs-12"></i>
                                            <strong class="text-dark">{{ $rubrique['libelle'] }}</strong>
                                            <small class="text-muted ms-1">({{ count($rubrique['actes']) }} type{{ count($rubrique['actes']) > 1 ? 's' : '' }})</small>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-primary-light text-primary">{{ $rubrique['count'] }}</span>
                                        </td>
                                        <td class="text-end fw-bold text-dark">
                                            {{ number_format($rubrique['total'], 0, ',', ' ') }} FCFA
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="progress flex-grow-1" style="height: 6px;">
                                                    <div class="progress-bar bg-primary" role="progressbar" style="width: {{ min(100, $pct) }}%"></div>
                                                </div>
                                                <small class="text-muted fw-semibold" style="min-width: 38px;">{{ $pct }}%</small>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="collapse bg-light" id="{{ $collapseId }}">
                                        <td colspan="4" class="p-0">
                                            <table class="table table-sm mb-0">
                                                <tbody>
                                                    @foreach ($rubrique['actes'] as $acte)
                                                        <tr>
                                                            <td class="ps-4 text-muted">
                                                                <i class="fa-solid fa-turn-up fa-rotate-90 me-2 fs-10 text-secondary"></i>
                                                                {{ $acte['libelle'] }}
                                                            </td>
                                                            <td class="text-center text-muted" style="width: 110px;">
                                                                {{ $acte['count'] }}
                                                            </td>
                                                            <td class="text-end fw-semibold text-dark" style="width: 170px;">
                                                                {{ number_format($acte['total'], 0, ',', ' ') }} FCFA
                                                            </td>
                                                            <td style="width: 130px;"></td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-primary">
                                <tr>
                                    <th>TOTAL GÉNÉRAL</th>
                                    <th class="text-center">{{ $nbActesRecette }}</th>
                                    <th class="text-end">{{ number_format($totalRecette, 0, ',', ' ') }} FCFA</th>
                                    <th>100%</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL 2 : PRISE EN CHARGE ASSURANCE PAR RUBRIQUE / SERVICE --}}
<div class="modal fade" id="modalAssuranceParRubrique" tabindex="-1" aria-labelledby="modalAssuranceParRubriqueLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning text-dark">
                <div>
                    <h5 class="modal-title mb-0 text-dark" id="modalAssuranceParRubriqueLabel">
                        <i class="fa-solid fa-shield-halved me-2"></i>Prise en charge Assurance par Rubrique / Service
                    </h5>
                    <small class="text-dark opacity-75">{{ strtoupper(dateCompletFr($day)) }}</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                @if (count($assuranceParRubrique) === 0 || $totalPriseEnCharge <= 0)
                    <div class="text-center py-4 text-muted">
                        <i class="fa-solid fa-shield-halved fa-2x mb-2 d-block opacity-50"></i>
                        Aucune prise en charge assurance enregistrée pour cette journée.
                    </div>
                @else
                    @if (count($assuranceParMutuelle) > 0)
                        <div class="mb-3 d-flex flex-wrap gap-2 align-items-center">
                            <span class="text-muted fs-12 text-uppercase fw-bold me-1">Par assurance :</span>
                            @foreach ($assuranceParMutuelle as $nomAssurance => $infoAssurance)
                                <span class="badge bg-warning-light text-dark border border-warning px-2 py-1">
                                    {{ $nomAssurance }} ({{ $infoAssurance['count'] }}) :
                                    <strong>{{ number_format($infoAssurance['total'], 0, ',', ' ') }} FCFA</strong>
                                </span>
                            @endforeach
                        </div>
                    @endif

                    <p class="text-muted fs-13 mb-3">
                        <i class="fa-solid fa-circle-info me-1 text-warning"></i>
                        Cliquez sur une rubrique pour afficher le détail des actes pris en charge.
                    </p>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Rubrique / Service</th>
                                    <th class="text-center" style="width: 110px;">Nb Actes</th>
                                    <th class="text-end" style="width: 180px;">Part Assurance</th>
                                    <th style="width: 130px;">Part (%)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($assuranceParRubrique as $rubrique)
                                    @php
                                        $pct = $totalPriseEnCharge > 0 ? round(($rubrique['total'] / $totalPriseEnCharge) * 100, 1) : 0;
                                        $collapseId = 'assurance-rubrique-' . $loop->index;
                                    @endphp
                                    <tr class="rubrique-toggle-row" data-bs-toggle="collapse" data-bs-target="#{{ $collapseId }}" aria-expanded="false" aria-controls="{{ $collapseId }}">
                                        <td>
                                            <i class="fa-solid fa-chevron-right text-warning me-2 rubrique-chevron fs-12"></i>
                                            <strong class="text-dark">{{ $rubrique['libelle'] }}</strong>
                                            <small class="text-muted ms-1">({{ count($rubrique['actes']) }} type{{ count($rubrique['actes']) > 1 ? 's' : '' }})</small>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-warning-light text-warning">{{ $rubrique['count'] }}</span>
                                        </td>
                                        <td class="text-end fw-bold text-dark">
                                            {{ number_format($rubrique['total'], 0, ',', ' ') }} FCFA
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="progress flex-grow-1" style="height: 6px;">
                                                    <div class="progress-bar bg-warning" role="progressbar" style="width: {{ min(100, $pct) }}%"></div>
                                                </div>
                                                <small class="text-muted fw-semibold" style="min-width: 38px;">{{ $pct }}%</small>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="collapse bg-light" id="{{ $collapseId }}">
                                        <td colspan="4" class="p-0">
                                            <table class="table table-sm mb-0">
                                                <tbody>
                                                    @foreach ($rubrique['actes'] as $acte)
                                                        <tr>
                                                            <td class="ps-4 text-muted">
                                                                <i class="fa-solid fa-turn-up fa-rotate-90 me-2 fs-10 text-secondary"></i>
                                                                {{ $acte['libelle'] }}
                                                            </td>
                                                            <td class="text-center text-muted" style="width: 110px;">
                                                                {{ $acte['count'] }}
                                                            </td>
                                                            <td class="text-end fw-semibold text-dark" style="width: 180px;">
                                                                {{ number_format($acte['total'], 0, ',', ' ') }} FCFA
                                                            </td>
                                                            <td style="width: 130px;"></td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-warning">
                                <tr>
                                    <th>TOTAL PRISE EN CHARGE</th>
                                    <th class="text-center">{{ $nbActesAssurance }}</th>
                                    <th class="text-end">{{ number_format($totalPriseEnCharge, 0, ',', ' ') }} FCFA</th>
                                    <th>100%</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>
