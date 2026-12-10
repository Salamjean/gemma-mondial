@extends('layouts.dashboard', ['title' => 'Liste des consultations'])

@section('content')
    <div class="box">
        <div class="box-header">
            <div class="row">
                <div class="col-xs-12  col-xl-9 col-lg-9 col-md-9 col-sm-9">
                    <h4 class="box-title">Vos consultations du jour en cours</h4>
                </div>
            </div>
        </div>
        <br /><br />
        <div class="box-body">
            <div class="table-responsive">
                <table id="example" class="table table-striped table-hover display nowrap margin-top-10 w-p100">
                    <thead>
                        <tr>
                            <th class="bb-2">Reference</th>
                            <th class="bb-2">Nom du Patient</th>
                            <th class="bb-2">Motif</th>
                            <th class="bb-2 text-center">Agent traitant</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($consultations as $item)
                            @php
                                $motifLabel = $item->prestationHospital?->prestationService?->service?->libelle
                                    ?? $item->prestationHospital?->prestationService?->libelle
                                    ?? $item->admission?->prestations_label
                                    ?? ($item->motif_consultation ?: 'Consultation');

                                $agentName = trim(($item->doctor?->user?->name ?? '') . ' ' . ($item->doctor?->user?->prenom ?? ''));
                                if ($agentName === '' && $item->infirmier?->user) {
                                    $agentName = 'Inf. ' . trim(($item->infirmier->user->name ?? '') . ' ' . ($item->infirmier->user->prenom ?? ''));
                                }
                                if ($agentName === '') {
                                    $agentName = 'Non assigné';
                                }
                            @endphp
                            <tr>
                                <td><b>{{ $item->patient?->code_patient ?? '-' }}</b></td>
                                <td>
                                    @if ($item->patient)
                                        <a href="{{ route('hospital.patient.detail', $item->patient->id) }}">
                                            {{ trim(($item->patient->user?->name ?? '') . ' ' . ($item->patient->user?->prenom ?? '')) ?: 'Patient' }}
                                        </a>
                                    @else
                                        <span class="text-muted">Patient inconnu</span>
                                    @endif
                                </td>
                                <td class="" style="width: 200px;">{{ $motifLabel }}</td>
                                <td class="text-center">
                                    {{ $agentName }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>
        (function($) {
            "use strict";

            $('#menu').on('click', function(e) {




            });




        })(jQuery);
    </script>
@endsection
