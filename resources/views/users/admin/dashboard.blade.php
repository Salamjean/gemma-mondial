@extends('layouts.dashboard', ['title' => $title])

@section('content')
@php
    $cards = [
        ['label' => 'Nouveaux patients', 'value' => $stats['patients'], 'icon' => 'fa-user-plus', 'color' => 'primary'],
        ['label' => 'Admissions', 'value' => $stats['admissions'], 'icon' => 'fa-door-open', 'color' => 'info'],
        ['label' => 'Consultations', 'value' => $stats['consultations'], 'icon' => 'fa-stethoscope', 'color' => 'success'],
        ['label' => 'Naissances', 'value' => $stats['births'], 'icon' => 'fa-baby', 'color' => 'warning'],
        ['label' => 'Décès', 'value' => $stats['deaths'], 'icon' => 'fa-cross', 'color' => 'danger'],
    ];
@endphp

<div class="row">
    <div class="col-12">
        <div class="box">
            <div class="box-body d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <h3 class="fw-bold text-dark mb-1"><i class="fa fa-chart-line text-primary me-2"></i>Tableau de bord</h3>
                    <p class="text-muted mb-0">
                        Bienvenue {{ auth()->user()->name }} {{ auth()->user()->prenom }} — {{ $hospitals->count() }} hôpital(aux) sous votre supervision.
                    </p>
                </div>
                <form method="GET" action="{{ route('admin.dashboard') }}" class="d-flex flex-wrap gap-2">
                    <select name="hospital_id" class="form-select" style="min-width: 240px" onchange="this.form.submit()" aria-label="Filtrer par hôpital">
                        <option value="">Tous mes hôpitaux</option>
                        @foreach ($hospitals as $hospital)
                            <option value="{{ $hospital->id }}" {{ $selectedId === $hospital->id ? 'selected' : '' }}>{{ $hospital->label }}</option>
                        @endforeach
                    </select>
                    <select name="year" class="form-select" style="width: 120px" onchange="this.form.submit()" aria-label="Année">
                        @foreach ($years as $y)
                            <option value="{{ $y }}" {{ $year === $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>
    </div>
</div>

@if ($hospitals->isEmpty())
    <div class="box">
        <div class="box-body text-center py-50">
            <i class="fa fa-hospital fa-3x text-muted mb-3"></i>
            <h4 class="fw-bold">Aucun hôpital ne vous est attribué</h4>
            <p class="text-muted mb-0">Contactez le super administrateur pour qu'il vous attribue des hôpitaux à superviser.</p>
        </div>
    </div>
@else
    <div class="row">
        @foreach ($cards as $card)
            <div class="col-xl col-md-4 col-6">
                <div class="box pull-up">
                    <div class="box-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="text-muted mb-1 fw-500">{{ $card['label'] }}</p>
                                <h2 class="fw-bold mb-0">{{ number_format($card['value'], 0, ',', ' ') }}</h2>
                            </div>
                            <div class="w-50 h-50 rounded-circle bg-{{ $card['color'] }}-light d-flex align-items-center justify-content-center">
                                <i class="fa {{ $card['icon'] }} text-{{ $card['color'] }} fs-20"></i>
                            </div>
                        </div>
                        <small class="text-muted">Année {{ $year }}</small>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row">
        <div class="col-12">
            <div class="box">
                <div class="box-header with-border">
                    <h4 class="box-title fw-bold">Activité mensuelle {{ $year }}</h4>
                </div>
                <div class="box-body">
                    <div id="adminMonthlyChart" style="min-height: 320px"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="box">
                <div class="box-header with-border d-flex justify-content-between align-items-center">
                    <h4 class="box-title fw-bold mb-0">Activité par hôpital ({{ $year }})</h4>
                    <a href="{{ route('admin.hospitals') }}" class="btn btn-sm btn-outline-primary">Voir mes hôpitaux</a>
                </div>
                <div class="box-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Hôpital</th>
                                    <th class="text-center">Nouveaux patients</th>
                                    <th class="text-center">Admissions</th>
                                    <th class="text-center">Consultations</th>
                                    <th class="text-center">Naissances</th>
                                    <th class="text-center">Décès</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($perHospital as $row)
                                    <tr>
                                        <td>
                                            <a href="{{ route('admin.dashboard', ['hospital_id' => $row['hospital']->id, 'year' => $year]) }}" class="fw-bold text-dark">
                                                {{ $row['hospital']->label }}
                                            </a>
                                            <div class="text-muted small">{{ $row['hospital']->reference }}</div>
                                        </td>
                                        <td class="text-center">{{ $row['patients'] }}</td>
                                        <td class="text-center">{{ $row['admissions'] }}</td>
                                        <td class="text-center">{{ $row['consultations'] }}</td>
                                        <td class="text-center">{{ $row['births'] }}</td>
                                        <td class="text-center">{{ $row['deaths'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection

@push('js')
@if ($hospitals->isNotEmpty())
<script>
    $(function () {
        if (typeof ApexCharts === 'undefined' || !document.getElementById('adminMonthlyChart')) return;
        new ApexCharts(document.getElementById('adminMonthlyChart'), {
            chart: { type: 'area', height: 320, toolbar: { show: false }, fontFamily: 'inherit' },
            series: [
                { name: 'Admissions', data: @json($monthly['admissions']) },
                { name: 'Consultations', data: @json($monthly['consultations']) },
            ],
            xaxis: { categories: ['Janv', 'Févr', 'Mars', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sept', 'Oct', 'Nov', 'Déc'] },
            yaxis: { labels: { formatter: (v) => Math.round(v) } },
            colors: ['#0ea5e9', '#22c55e'],
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 2 },
            fill: { type: 'gradient', gradient: { opacityFrom: 0.35, opacityTo: 0.05 } },
            legend: { position: 'top' },
        }).render();
    });
</script>
@endif
@endpush
