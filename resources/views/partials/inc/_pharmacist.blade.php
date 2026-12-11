<li>
    <a href="{{ \Illuminate\Support\Facades\Route::has('pharmacy.payment.direct') ? route('pharmacy.payment.direct') : url('/pharmacy/payment/direct') }}"
        class="{{ routeActive('pharmacy.payment.direct') }}">
        <i class="fa-solid fa-cash-register">
            <span class="path1"></span><span class="path2"></span>
        </i>
        <span>Ventes</span>
    </a>
</li>
<li>
    <a href="{{ route("pharmacy.drug.index") }}" class="{{ routeActive('pharmacy.drug.index') }}">
        <i class="fa-solid fa-id-card">
            <span class="path1"></span><span class="path2"></span>
        </i>
        <span>Liste des medicaments</span>
    </a>
</li>
@php
    $pharmacyHospitalId = optional(auth()->user()->pharmacy)->hospital_id;
    $pendingPharmacyCount = $pharmacyHospitalId
        ? \App\Models\DrugSale::where('hospital_id', $pharmacyHospitalId)
            ->where('status', 'pending')
            ->whereDate('created_at', date('Y-m-d'))
            ->count()
        : 0;
@endphp
<li class="treeview">
    <a href="#"
        class="{{ routeActive(['pharmacy.payment.pending', 'pharmacy.payment.history']) }}">
        <i
            class="fa-solid {{ routeActive(['pharmacy.payment.pending', 'pharmacy.payment.history']) }} fa-thermometer-half">
            <span class="path1"></span><span class="path2"></span><span class="path3"></span>
        </i>
        <span>Paiements</span>
        @if ($pendingPharmacyCount > 0)
            <span class="badge bg-danger rounded-pill ms-2">{{ $pendingPharmacyCount }}</span>
        @endif
        <span class="pull-right-container">
            <i class="fa-solid fa-angle-right"></i>
        </span>
    </a>
    <ul class="treeview-menu">
        <li>
            <a href="{{ route('pharmacy.payment.pending') }}"
                class="{{ routeActive('pharmacy.payment.pending') }}">
                <i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Nouvelles
                @if ($pendingPharmacyCount > 0)
                    <span class="badge bg-danger rounded-pill float-end">{{ $pendingPharmacyCount }}</span>
                @endif
            </a>
        </li>

        <li>
            <a href="{{ route('pharmacy.payment.history') }}"
                class="{{ routeActive('pharmacy.payment.history') }}">
                <i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Historique
            </a>
        </li>
    </ul>
</li>
<li>
    <a href="{{ \Illuminate\Support\Facades\Route::has('pharmacy.payment.cancelled') ? route('pharmacy.payment.cancelled') : url('/pharmacy/payment/cancelled') }}"
        class="{{ routeActive('pharmacy.payment.cancelled') }}">
        <i class="fa-solid fa-ban text-danger">
            <span class="path1"></span><span class="path2"></span>
        </i>
        <span>Ventes annulées</span>
    </a>
</li>
