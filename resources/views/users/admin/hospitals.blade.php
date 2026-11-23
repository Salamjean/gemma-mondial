@extends('layouts.dashboard', ['title' => $title])

@section('content')
<div class="row">
    <div class="col-12">
        <div class="box">
            <div class="box-header with-border">
                <h3 class="box-title fw-bold text-dark"><i class="fa fa-hospital text-primary me-2"></i>Mes hôpitaux</h3>
                <p class="text-muted mb-0 small">Hôpitaux placés sous votre supervision</p>
            </div>
            <div class="box-body">
                @if ($hospitals->isEmpty())
                    <div class="text-center py-40 text-muted">
                        <i class="fa fa-hospital fa-3x mb-3"></i>
                        <p class="mb-0">Aucun hôpital ne vous est attribué. Contactez le super administrateur.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Hôpital</th>
                                    <th>Code</th>
                                    <th>Contact</th>
                                    <th>Localité</th>
                                    <th>District sanitaire</th>
                                    <th class="text-center">Statut</th>
                                    <th class="text-center">Téléconsultation</th>
                                    <th class="text-center">Accès</th>
                                    <th class="text-center" style="min-width: 210px">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($hospitals as $hospital)
                                    <tr>
                                        <td class="fw-bold">{{ $loop->iteration }}</td>
                                        <td class="fw-bold text-dark">{{ $hospital->label }}</td>
                                        <td><code>{{ $hospital->reference ?: '-' }}</code></td>
                                        <td>{{ $hospital->contact ?: '-' }}</td>
                                        <td>{{ $hospital->localiteH?->name ?? '-' }}</td>
                                        <td>{{ $hospital->district_sanitaire ?: '-' }}</td>
                                        <td class="text-center">
                                            @if ((int) $hospital->status === 0)
                                                <span class="badge bg-success">Actif</span>
                                            @else
                                                <span class="badge bg-danger">Désactivé</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if ($hospital->is_teleconsultation_active)
                                                <span class="badge bg-info-light text-info">Activée</span>
                                            @else
                                                <span class="badge bg-secondary-light text-muted">Désactivée</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @php($nbRestrictions = (int) ($restrictionCounts[$hospital->id] ?? 0))
                                            @if ($nbRestrictions)
                                                <span class="badge bg-warning-light text-warning">{{ $nbRestrictions }} droit(s) retiré(s)</span>
                                            @else
                                                <span class="badge bg-success-light text-success">Tous les droits</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex gap-1">
                                                <form method="POST" action="{{ route('admin.hospitals.open', $hospital->id) }}" class="d-inline"
                                                    onsubmit="return confirm('Ouvrir l\'hôpital {{ addslashes($hospital->label) }} ? Vous agirez en son nom avec tous les droits.');">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-primary" title="Ouvrir l'hôpital et agir en son nom">
                                                        <i class="fa fa-door-open me-1"></i> Ouvrir
                                                    </button>
                                                </form>
                                                <a href="{{ route('admin.hospitals.access', $hospital->id) }}" class="btn btn-sm btn-outline-warning" title="Gérer les droits du compte hôpital">
                                                    <i class="fa fa-user-shield"></i>
                                                </a>
                                                <a href="{{ route('admin.dashboard', ['hospital_id' => $hospital->id]) }}" class="btn btn-sm btn-outline-primary" title="Voir l'activité de cet hôpital">
                                                    <i class="fa fa-chart-line"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
