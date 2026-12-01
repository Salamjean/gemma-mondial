@extends('layouts.dashboard')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="box">
                <div class="box-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="">
                            <h4 class="box-title"><b>LISTE DES SERVICES</b></h4>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <button type="button" class="btn btn-primary btn-md shadow" data-bs-toggle="modal"
                                data-bs-target="#importServicesModal">
                                <i class="fa-solid fa-file-excel me-1"></i> Charger en Excel
                            </button>
                            <a href="{{ route('hospital.service.add') }}" class="btn btn-success btn-md shadow">Ajouter un service</a>
                        </div>
                    </div>
                </div>
                <div class="box-body">
                    @if (isset($errors) && $errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                        </div>
                    @endif

                    @if (session('import_report'))
                        @php($report = session('import_report'))
                        <div class="alert alert-{{ ($report['services_created'] + $report['actes_created'] + $report['actes_updated']) > 0 ? 'success' : 'warning' }} alert-dismissible fade show" role="alert">
                            <strong><i class="fa-solid fa-file-excel me-1"></i> Import terminé :</strong>
                            {{ $report['services_created'] }} service(s) ajouté(s),
                            {{ $report['actes_created'] }} acte(s) ajouté(s),
                            {{ $report['actes_updated'] }} acte(s) mis à jour.
                            @if (!empty($report['messages']))
                                <hr class="my-2">
                                <div class="small fw-semibold mb-1">Détails / lignes ignorées ({{ count($report['messages']) }}) :</div>
                                <ul class="mb-0 small">
                                    @foreach ($report['messages'] as $msg)
                                        <li>{{ $msg }}</li>
                                    @endforeach
                                </ul>
                            @endif
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                        </div>
                    @endif
                    <div class="table-responsive">
                        <table id="example" class="table table-striped table-hover display nowrap margin-top-10 w-p100">
                            <thead>
                                <tr>
                                    <th class="bb-2">N°</th>
                                    <th class="bb-2">Libelle</th>
                                    <th class="bb-2">Acte médical</th>
                                    <th class="bb-2 text-center">Status</th>
                                    <th class="bb-2 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($services as $item)
                                    <tr>
                                        <td class="text-dark fw-bold fs-6">{{ $loop->index + 1 }}</td>
                                        <td>
                                            {{ $item->service?->libelle ?? 'Service non spécifié' }}
                                        </td>
                                        <td>{{ count($item->prestationHospitals) }}</td>
                                        <td class="text-center">
                                            @if ($item->status == 0)
                                                <span class="text-success">Activé</span>
                                            @else
                                                <span class="text-danger">Désactivé</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('hospital.service.status', $item->id) }}"
                                                class="btn btn-sm {{ $item->status == 0 ? 'btn-success' : 'btn-info' }}"
                                                data-bs-toggle="tooltip" data-bs-placement="bottom" title="Activer/Désactiver"><i
                                                    class="fa-solid {{ $item->status == 0 ? 'fa-eye-slash' : 'fa-eye' }}"></i></a>
                                            <a href="{{ route('hospital.service.show', $item->id) }}"
                                                class="btn btn-sm btn-success" data-bs-toggle="tooltip"
                                                data-bs-placement="bottom" title="Modifier"><i
                                                    class="fa-solid fa-pen-to-square"></i></a>
                                            <a href="{{ route('hospital.service.delete', $item->id) }}"
                                                class="btn btn-sm btn-danger" data-bs-toggle="tooltip"
                                                data-bs-placement="bottom" title="Supprimer"><i
                                                    class="fa-solid fa-trash"></i></a>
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

    <!-- Modal d'import Excel des services et actes -->
    <div class="modal fade" id="importServicesModal" tabindex="-1" aria-labelledby="importServicesModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" action="{{ \Illuminate\Support\Facades\Route::has('hospital.service.import') ? route('hospital.service.import') : url('/hospital/service/import') }}" method="POST"
                enctype="multipart/form-data" id="importServicesForm">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="importServicesModalLabel">
                        <i class="fa-solid fa-file-excel text-success me-2"></i>Charger les services et actes (Excel)
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="import_services_file" class="form-label fw-bold">
                            Fichier Excel (.xlsx, .xls, .csv) <span class="text-danger">*</span>
                        </label>
                        <input class="form-control" type="file" id="import_services_file" name="file"
                            accept=".xlsx,.xls,.csv" required>
                    </div>

                    <div class="alert alert-info mb-0 small">
                        <div class="fw-bold mb-1">Colonnes attendues dans le fichier :</div>
                        <ol class="mb-2 ps-3">
                            <li><strong>Service</strong> (obligatoire)</li>
                            <li><strong>Acte médical / Prestation</strong> (obligatoire)</li>
                            <li><strong>Prix (FCFA)</strong> (0 si vide)</li>
                            <li><strong>Description</strong> (optionnelle)</li>
                        </ol>
                        <div>Si un service possède plusieurs actes, répétez le nom du service sur chaque ligne (ou laissez la cellule Service vide pour reprendre le service précédent). Les actes déjà existants auront leur tarif mis à jour.</div>
                        <a href="{{ \Illuminate\Support\Facades\Route::has('hospital.service.import.template') ? route('hospital.service.import.template') : url('/hospital/service/import/template') }}" class="d-inline-block mt-2 fw-bold">
                            <i class="fa-solid fa-download me-1"></i>Télécharger le modèle Excel
                        </a>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary" id="importServicesSubmit">
                        <i class="fa-solid fa-upload me-1"></i> Importer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var form = document.getElementById('importServicesForm');
            var submitBtn = document.getElementById('importServicesSubmit');
            if (form && submitBtn) {
                form.addEventListener('submit', function () {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Import en cours...';
                });
            }
        });
    </script>
@endsection
