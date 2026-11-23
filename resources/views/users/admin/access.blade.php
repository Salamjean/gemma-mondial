@extends('layouts.dashboard', ['title' => $title])

@section('content')
<div class="row">
    <div class="col-12">
        <div class="box">
            <div class="box-header with-border d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h3 class="box-title fw-bold text-dark mb-0"><i class="fa fa-user-shield text-primary me-2"></i>Accès du compte hôpital</h3>
                    <p class="text-muted mb-0 small">{{ $hospital->label }} — cochez les actions autorisées. Une case décochée retire le droit au compte hôpital.</p>
                </div>
                <a href="{{ route('admin.hospitals') }}" class="btn btn-sm btn-secondary"><i class="fa fa-arrow-left me-1"></i> Mes hôpitaux</a>
            </div>

            <form method="POST" action="{{ route('admin.hospitals.access.update', $hospital->id) }}">
                @csrf
                <div class="box-body">
                    <div class="alert alert-info py-2 small">
                        <i class="fa fa-info-circle me-1"></i>
                        Ces restrictions s'appliquent uniquement au <b>compte hôpital</b> (pas à son personnel).
                        Les boutons correspondants sont masqués et l'action est bloquée.
                        Lorsque vous ouvrez l'hôpital, vous gardez tous les droits.
                    </div>

                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <button type="button" class="btn btn-sm btn-outline-success" data-access-all="1"><i class="fa fa-check-double me-1"></i> Tout autoriser</button>
                        <button type="button" class="btn btn-sm btn-outline-danger" data-access-all="0"><i class="fa fa-ban me-1"></i> Tout retirer</button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Module</th>
                                    @foreach ($actions as $actionKey => $actionLabel)
                                        <th class="text-center" style="min-width: 130px">
                                            {{ $actionLabel }}
                                            <div><a href="#" class="small" data-access-col="{{ $actionKey }}">tout cocher</a></div>
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($modules as $moduleKey => $module)
                                    @continue(empty($available[$moduleKey]))
                                    <tr>
                                        <td class="fw-bold text-dark">
                                            {{ $module['label'] }}
                                            <div><a href="#" class="small fw-normal" data-access-row="{{ $moduleKey }}">tout cocher</a></div>
                                        </td>
                                        @foreach ($actions as $actionKey => $actionLabel)
                                            <td class="text-center">
                                                @if (!empty($available[$moduleKey][$actionKey]))
                                                    {{-- Le thème masque la vraie case et dessine la case visible sur le <label> qui suit --}}
                                                    <input type="checkbox" class="chk-col-success"
                                                        id="perm_{{ $moduleKey }}_{{ $actionKey }}"
                                                        name="allowed[{{ $moduleKey }}][]" value="{{ $actionKey }}"
                                                        data-row="{{ $moduleKey }}" data-col="{{ $actionKey }}"
                                                        {{ $restricted->has($moduleKey . '.' . $actionKey) ? '' : 'checked' }}>
                                                    <label for="perm_{{ $moduleKey }}_{{ $actionKey }}" class="mb-0" style="cursor: pointer;"
                                                        title="{{ $actionLabel }} — {{ $module['label'] }}">
                                                        <span class="visually-hidden">{{ $actionLabel }} — {{ $module['label'] }}</span>
                                                    </label>
                                                @else
                                                    <span class="text-muted" title="Action inexistante pour ce module">—</span>
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="box-footer d-flex justify-content-between align-items-center">
                    <span class="text-muted small"><span id="accessRestrictedCount">{{ $restricted->count() }}</span> droit(s) retiré(s)</span>
                    <button type="submit" class="btn btn-primary px-4"><i class="fa fa-save me-1"></i> Enregistrer les accès</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
    $(function () {
        var $boxes = $('input[name^="allowed["]');
        function refresh() { $('#accessRestrictedCount').text($boxes.not(':checked').length); }
        function toggle($set) {
            var allChecked = $set.length === $set.filter(':checked').length;
            $set.prop('checked', !allChecked);
            refresh();
        }
        $('[data-access-all]').on('click', function () {
            $boxes.prop('checked', $(this).data('access-all') === 1);
            refresh();
        });
        $('[data-access-col]').on('click', function (e) {
            e.preventDefault();
            toggle($boxes.filter('[data-col="' + $(this).data('access-col') + '"]'));
        });
        $('[data-access-row]').on('click', function (e) {
            e.preventDefault();
            toggle($boxes.filter('[data-row="' + $(this).data('access-row') + '"]'));
        });
        $boxes.on('change', refresh);
    });
</script>
@endpush
