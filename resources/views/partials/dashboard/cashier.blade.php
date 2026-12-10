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
                            {{ \App\Models\Payment::where('caissiere_id', \Illuminate\Support\Facades\Auth::user()->cashier->id)->whereDate('created_at', date('Y-m-d'))->where('status', 'success')->sum('prix') }}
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
                        <img src="{{ asset('assets/icons/protect.png') }}" class="" alt="icon">
                    </div>
                    <div class="text-end">
                        <h2 class="mb-0 fw-900 text-success fs-24">
                            {{ \App\Models\Assurance::where('caissiere_id', \Illuminate\Support\Facades\Auth::user()->cashier->id)->whereDate('created_at', date('Y-m-d'))->sum('prix') }}
                            FCFA</h2>

                        <p class="text-fade mt-5 mb-0 text-success">Assurance (journée)</p>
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
                        <img src="{{ asset('assets/icons/admission_valid.png') }}" class="" alt="secretariat">
                    </div>
                    <div class="text-end">
                        <h2 class="mb-0 fw-600 text-success">
                            {{ \App\Models\Payment::where('hospital_id', \Illuminate\Support\Facades\Auth::user()->cashier->hospital_id)->whereDate('created_at', date('Y-m-d'))->where('status', 'pending')->count() }}
                        </h2>
                        <p class="text-fade mt-5 mb-0 text-success">Admissions en Attente</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="row" id="cashierTodayPaymentsBox">
    <div class="col-12  ">
        <div class="box">
            <div class="box-header">
                <div class="row">
                    <div class="col-xs-12 d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <h4 class="box-title mb-0"><b>PAIEMENTS EN ATTENTE DU JOUR</b></h4>
                            <span class="badge bg-success-light text-success fs-12 fw-bold d-none d-sm-inline-flex align-items-center gap-1" title="Actualisation automatique toutes les 10s">
                                <i class="fa-solid fa-rotate fa-spin-pulse"></i> 10s
                            </span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            @php
                                $hospitalIdCashier = \Illuminate\Support\Facades\Auth::user()->cashier->hospital_id;
                                $countAllCashierPending = \App\Models\Payment::where('status', 'pending')
                                    ->where('hospital_id', $hospitalIdCashier)
                                    ->count();
                            @endphp
                            <a href="{{ route('cashier.admission.all') }}" class="btn btn-sm btn-primary rounded-10 fw-bold shadow-sm me-2">
                                <i class="fa-solid fa-list me-1"></i> Tous les paiements en attente
                                <span class="badge bg-white text-primary ms-1 fs-12">{{ $countAllCashierPending }}</span>
                            </a>
                            <a href="{{ route('cashier.admission.indicate', 'day') }}" target="_blank" title="Imprimer">
                                <span class="fa-solid fa-print fa-2x"></span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box-body">
                <div class="table-responsive">
                    <table id="example5" class="table table-striped table-hover display nowrap margin-top-10 w-p100">
                        <thead class="bg-primary">
                            <tr>
                                <th class="bb-2">Code Patient</th>
                                <th class="bb-2">Type</th>
                                <th class="bb-2">Motif</th>
                                <th class="bb-2">Nom du Patient</th>
                                <th class="bb-2">Montant</th>
                                <th class="bb-2 text-center">Status</th>
                                <th class="bb-2 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach (App\Models\Payment::where('status', 'pending')->where('hospital_id', \Illuminate\Support\Facades\Auth::user()->cashier->hospital_id)->whereDate('created_at', date('Y-m-d'))->get() as $item)
                                <tr>
                                    <td>
                                        @if ($item->type == 'hospitalisation')
                                            <b>{{ $item->hospitalisation->consultation->patient->code_patient }}</b>
                                        @elseif ($item->type == 'admission')
                                            <b>{{ $item->admission->patient->code_patient }}</b>
                                        @endif
                                    </td>
                                    <td>{{ $item->type }}</td>
                                    <td>
                                        @if ($item->type == 'hospitalisation')
                                            Hospitalisation
                                        @elseif ($item->type == 'admission')
                                            {{ $item->admission->prestationHospital->prestationService->libelle }}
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
                                        <i>{{ $item->prix }} FCFA</i>

                                    </td>
                                    <td class="text-center">
                                        <span class="p-1 badge-warning ">
                                            En attente
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        @if ($item->status == 'pending')
                                            <a class="btn btn-sm btn-info"
                                                href="{{ route('cashier.admission.show', $item->id) }}"
                                                style="cursor: pointer" data-bs-toggle="tooltip"
                                                data-bs-placement="bottom" title="Valider">
                                                Procéder au paiement
                                            </a>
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

<div class="row">
    <div class="col-12  ">
        <div class="box">
            <div class="box-header">
                <div class="row">
                    <div class="col-xs-12  d-flex justify-content-between">
                        <h4 class="box-title"><b>PAIEMENTS VALIDES POUR CE JOUR &bull; <span style="color:darkgreen;">{{ \Carbon\Carbon::now()->format('d/m/Y') }}</span></b></h4>
                    </div>
                </div>
            </div>
            <div class="box-body">
                <div class="table-responsive">
                    <table id="example7" class="table table-striped table-hover display nowrap margin-top-10 w-p100">
                        <thead class="bg-secondary">
                            <tr>
                                <th class="bb-2">Code Patient</th>
                                <th class="bb-2">Type</th>
                                <th class="bb-2">Motif</th>
                                <th class="bb-2">Nom du Patient</th>
                                <th class="bb-2">Montant</th>
                                <th class="bb-2 text-center">Status</th>
                                <th class="bb-2 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $hospitalIdCashier = \Illuminate\Support\Facades\Auth::user()->cashier->hospital_id;
                                $todaySuccessPayments = App\Models\Payment::where('status', 'success')
                                    ->where('hospital_id', $hospitalIdCashier)
                                    ->where(function ($q) {
                                        $q->whereDate('updated_at', date('Y-m-d'))
                                          ->orWhereDate('created_at', date('Y-m-d'));
                                    })
                                    ->with([
                                        'admission.patient.user',
                                        'admission.prestationHospital.prestationService.service',
                                        'admission.consultation.bulletinExamen.examens',
                                        'hospitalisation.consultation.patient.user',
                                    ])
                                    ->orderByDesc('updated_at')
                                    ->orderByDesc('id')
                                    ->get();
                            @endphp
                            @foreach ($todaySuccessPayments as $item)
                                <tr>
                                    <td>
                                        @if ($item->type == 'hospitalisation')
                                            <b>{{ optional(optional(optional($item->hospitalisation)->consultation)->patient)->code_patient }}</b>
                                        @elseif ($item->type == 'admission')
                                            <b>{{ optional(optional($item->admission)->patient)->code_patient }}</b>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item->mode_paiement == 'gtc')
                                            <span class="badge bg-success-light text-success fw-bold">GTC (Gratuité)</span>
                                        @else
                                            {{ ucfirst($item->type) }}
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item->type == 'hospitalisation')
                                            Hospitalisation
                                        @elseif ($item->type == 'admission' && $item->admission)
                                            {{ $item->admission->prestations_label ?? 'Prestation Médicale' }}
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item->type == 'hospitalisation')
                                            <i>{{ optional(optional(optional(optional($item->hospitalisation)->consultation)->patient)->user)->name }}&nbsp;
                                                {{ optional(optional(optional(optional($item->hospitalisation)->consultation)->patient)->user)->prenom }}</i>
                                        @elseif ($item->type == 'admission')
                                            <i>{{ optional(optional(optional($item->admission)->patient)->user)->name }}&nbsp;
                                                {{ optional(optional(optional($item->admission)->patient)->user)->prenom }}</i>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item->mode_paiement == 'gtc' || ($item->admission && $item->admission->mode_paiement == 'gtc'))
                                            <span class="text-success fw-bold">0 FCFA</span>
                                            <small class="text-muted d-block fs-11">(Prise en charge GTC: {{ number_format($item->prix_normal ?? 0, 0, ',', ' ') }} F)</small>
                                        @else
                                            <b>{{ number_format($item->prix ?? 0, 0, ',', ' ') }} FCFA</b>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="p-1 badge-success ">
                                            Succès
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        @if ($item->status == 'success')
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
                                                <form action="{{ \Illuminate\Support\Facades\Route::has('cashier.payment.cancel') ? route('cashier.payment.cancel', $item->id) : url('/cashier/payment/cancel/' . $item->id) }}"
                                                    method="POST" class="d-inline"
                                                    onsubmit="return confirm('Voulez-vous vraiment annuler cet encaissement ? Il sera retiré de la recette du jour.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Annuler l'encaissement">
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
{{-- <div class="row pt-35">
    <div class="" style="width: 50%;">
        <canvas id="admission"></canvas>
    </div>
</div>
 --}}

@if (session('validated_payment_id'))
    @php($validatedPaymentId = session('validated_payment_id'))
    <!-- Modal automatique d'impression du ticket de caisse après encaissement -->
    <div class="modal fade" id="printReceiptModal" tabindex="-1" aria-labelledby="printReceiptModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-16 border-0 shadow-lg">
                <div class="modal-header bg-success-light border-0">
                    <h5 class="modal-title fw-bold text-success" id="printReceiptModalLabel">
                        <i class="fa-solid fa-circle-check me-2"></i> Encaissement validé !
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <div class="mb-3">
                        <i class="fa-solid fa-print text-primary" style="font-size: 42px;"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Imprimer le ticket de caisse</h5>
                    <p class="text-muted mb-4">
                        Choisissez le format d'impression souhaité pour ce reçu :
                    </p>
                    <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
                        <a href="{{ route('cashier.payment.imprimer', ['id' => $validatedPaymentId, 'format' => 'thermique']) }}"
                            target="_blank"
                            class="btn btn-primary btn-lg px-4 rounded-12 fw-bold shadow-sm print-choice-btn">
                            <i class="fa-solid fa-receipt me-2"></i> Format Thermique (80mm)
                        </a>
                        <a href="{{ route('cashier.payment.imprimer', ['id' => $validatedPaymentId, 'format' => 'a4']) }}"
                            target="_blank"
                            class="btn btn-outline-dark btn-lg px-4 rounded-12 fw-bold shadow-sm print-choice-btn">
                            <i class="fa-solid fa-file-pdf me-2"></i> Format A4
                        </a>
                    </div>
                </div>
                <div class="modal-footer border-0 justify-content-center pt-0 pb-3">
                    <button type="button" class="btn btn-light px-4 rounded-10" data-bs-dismiss="modal">
                        Fermer
                    </button>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var modalEl = document.getElementById('printReceiptModal');
            if (modalEl && typeof bootstrap !== 'undefined') {
                var modal = new bootstrap.Modal(modalEl);
                modal.show();
            } else if (modalEl && typeof $ !== 'undefined' && typeof $(modalEl).modal === 'function') {
                $(modalEl).modal('show');
            }
        });
    </script>
@endif

<script>
    // Auto-actualisation du tableau de bord caissier toutes les 10 secondes
    (function() {
        setInterval(function() {
            if (!document.hidden && !document.querySelector('.modal.show') && !document.querySelector('.swal2-container')) {
                fetch(window.location.href, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(response => {
                    if (!response.ok) return null;
                    return response.text();
                })
                .then(html => {
                    if (!html) return;
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newEl = doc.getElementById('cashierTodayPaymentsBox');
                    const targetEl = document.getElementById('cashierTodayPaymentsBox');
                    if (newEl && targetEl) {
                        targetEl.innerHTML = newEl.innerHTML;
                    }
                })
                .catch(err => console.warn('Auto-refresh dashboard caissier :', err));
            }
        }, 10000);
    })();
</script>
