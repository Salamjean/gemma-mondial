@extends('layouts.dashboard', ['title' => "Liste des médicaments"])

@section('content')
<div class="row justify-content-center">
    <div class="col-12">
        <div class="box">
            <div class="box-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="">
                        <h4 class="box-title">Pharmacie</h4>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" class="btn btn-primary btn-md shadow" data-bs-toggle="modal"
                            data-bs-target="#importDrugsModal">
                            <i class="fa-solid fa-file-excel me-1"></i> Charger en Excel
                        </button>
                        <a href="{{ route('pharmacy.drug.create') }}" class="btn btn-success btn-md shadow">Ajouter un
                            nouveau médicament</a>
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
                    <div class="alert alert-{{ ($report['stock_created'] + $report['stock_updated']) > 0 ? 'success' : 'warning' }} alert-dismissible fade show" role="alert">
                        <strong><i class="fa-solid fa-file-excel me-1"></i> Import terminé :</strong>
                        {{ $report['stock_created'] }} médicament(s) ajouté(s) en pharmacie,
                        {{ $report['stock_updated'] }} mis à jour
                        @if ($report['catalog_created'] > 0)
                            (dont {{ $report['catalog_created'] }} nouveau(x) créé(s) dans le catalogue)
                        @endif
                        .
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
                                <th class="bb-2">Code</th>
                                <th class="bb-2">Désignation Médicament</th>
                                <th class="bb-2">Quantité</th>
                                <th class="bb-2 text-center">Prix (Fcfa)</th>
                                <th class="bb-2 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($drugs as $item)
                            <tr>
                                <td class="text-dark fw-bold fs-6">{{ $loop->index + 1 }}</td>
                                <td>{{ $item->drug->code }}</td>
                                <td>{{ $item->drug->name }}</td>
                                <td>
                                    {{ $item->quantity }}
                                </td>
                                <td>
                                    {{ number_format($item->price, null, 0, ' ') }}
                                </td>
                                <td class="text-center">
                                    {{-- <a href="{{ route('super.hospital.status',$item->id) }}"
                                        class="btn btn-sm {{ $item->status == 0 ? 'btn-info' : 'btn-success' }}"
                                        data-bs-toggle="tooltip" data-bs-placement="bottom" title="Détail"><i
                                            class="fa-solid {{ $item->status == 0 ? 'fa-eye-slash' : 'fa-eye' }}"></i></a> --}}
                                    <a href="{{ route('pharmacy.drug.edit',$item->id) }}"
                                        class="btn btn-sm btn-success" data-bs-toggle="tooltip"
                                        data-bs-placement="bottom" title="Modifier"><i
                                            class="fa-solid fa-pen-to-square"></i></a>
                                    <form class="d-inline" method="POST" action="{{ route('pharmacy.drug.destroy',$item->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"  class="btn btn-sm btn-danger" data-bs-toggle="tooltip"
                                            data-bs-placement="bottom" title="Supprimer"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td class="text-muted text-center" colspan="100%">Aucune données Enregistrées</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal d'import Excel des médicaments de la pharmacie -->
<div class="modal fade" id="importDrugsModal" tabindex="-1" aria-labelledby="importDrugsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" action="{{ \Illuminate\Support\Facades\Route::has('pharmacy.drug.import') ? route('pharmacy.drug.import') : url('/pharmacy/drug/import') }}" method="POST"
            enctype="multipart/form-data" id="importDrugsForm">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="importDrugsModalLabel">
                    <i class="fa-solid fa-file-excel text-success me-2"></i>Charger les médicaments internes (Excel)
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="import_drugs_file" class="form-label fw-bold">
                        Fichier Excel (.xlsx, .xls, .csv) <span class="text-danger">*</span>
                    </label>
                    <input class="form-control" type="file" id="import_drugs_file" name="file"
                        accept=".xlsx,.xls,.csv" required>
                </div>

                <div class="alert alert-info mb-0 small">
                    <div class="fw-bold mb-1">Colonnes attendues dans le fichier :</div>
                    <ol class="mb-2 ps-3">
                        <li><strong>Code</strong> (optionnel — généré automatiquement si vide)</li>
                        <li><strong>Désignation Médicament</strong> (obligatoire)</li>
                        <li><strong>Unité</strong> (optionnelle — « Unité » par défaut)</li>
                        <li><strong>Quantité</strong> (0 si vide)</li>
                        <li><strong>Prix (FCFA)</strong> (0 si vide)</li>
                    </ol>
                    <div>Les médicaments qui ne figurent pas encore dans la liste globale sont automatiquement créés et ajoutés à la pharmacie interne de l'hôpital. Les médicaments déjà en stock verront leur quantité et leur prix mis à jour.</div>
                    <a href="{{ \Illuminate\Support\Facades\Route::has('pharmacy.drug.import.template') ? route('pharmacy.drug.import.template') : url('/pharmacy/drug/import/template') }}" class="d-inline-block mt-2 fw-bold">
                        <i class="fa-solid fa-download me-1"></i>Télécharger le modèle Excel
                    </a>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary" id="importDrugsSubmit">
                    <i class="fa-solid fa-upload me-1"></i> Importer
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var form = document.getElementById('importDrugsForm');
        var submitBtn = document.getElementById('importDrugsSubmit');
        if (form && submitBtn) {
            form.addEventListener('submit', function () {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Import en cours...';
            });
        }
    });
</script>
@endsection
