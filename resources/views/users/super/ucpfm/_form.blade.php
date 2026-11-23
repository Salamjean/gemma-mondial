@php($isEdit = isset($admin))

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="alert alert-info py-2 small">
    <i class="fa-solid fa-building-flag me-1"></i>
    Ce compte aura le rôle <strong>admin</strong> rattaché à l'organisation <strong>DMHP</strong>.
</div>

<h5 class="text-primary border-bottom pb-2 mb-3"><i class="fa fa-id-card me-1"></i> Informations Personnelles & Professionnelles</h5>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label fw-bold">Nom <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $isEdit ? $admin->user->name : '') }}" placeholder="Ex: KOUAME" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label fw-bold">Prénom(s) <span class="text-danger">*</span></label>
        <input type="text" name="prenom" class="form-control @error('prenom') is-invalid @enderror" value="{{ old('prenom', $isEdit ? $admin->user->prenom : '') }}" placeholder="Ex: Jean-Marc" required>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label fw-bold">Fonction / Titre</label>
        <input type="text" name="fonction" class="form-control @error('fonction') is-invalid @enderror" value="{{ old('fonction', $isEdit ? $admin->fonction : '') }}" placeholder="Ex: Coordonnateur, Responsable suivi-évaluation">
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label fw-bold">Numéro de Téléphone</label>
        <input type="text" name="contact" class="form-control @error('contact') is-invalid @enderror" value="{{ old('contact', $isEdit ? $admin->contact : '') }}" placeholder="Ex: +225 07 00 00 00 00">
    </div>
    <div class="col-md-12 mb-3">
        <label class="form-label fw-bold">Adresse</label>
        <input type="text" name="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address', $isEdit ? $admin->address : '') }}" placeholder="Ex: Abidjan Plateau">
    </div>
</div>

<h5 class="text-primary border-bottom pb-2 mb-3 mt-4"><i class="fa fa-lock me-1"></i> Identifiants de Connexion</h5>
<div class="row">
    <div class="col-md-12 mb-3">
        <label class="form-label fw-bold">Adresse Email de connexion <span class="text-danger">*</span></label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $isEdit ? $admin->user->email : '') }}" placeholder="Ex: admin@ucp-fm.ci" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label fw-bold">Mot de passe @unless($isEdit)<span class="text-danger">*</span>@endunless</label>
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="{{ $isEdit ? 'Laisser vide pour ne pas modifier' : 'Min. 6 caractères' }}" {{ $isEdit ? '' : 'required' }}>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label fw-bold">Confirmer le mot de passe @unless($isEdit)<span class="text-danger">*</span>@endunless</label>
        <input type="password" name="password_confirmation" class="form-control" placeholder="Répéter le mot de passe" {{ $isEdit ? '' : 'required' }}>
    </div>
</div>

@php($selectedHospitals = collect(old('hospitals', $isEdit ? $admin->hospitals->pluck('id')->all() : []))->map(fn ($id) => (int) $id)->all())
@php($isDmhp = (string) old('is_dmhp', $isEdit ? (int) $admin->is_dmhp : ''))

<h5 class="text-primary border-bottom pb-2 mb-3 mt-4"><i class="fa fa-building-flag me-1"></i> Appartenance <span class="text-danger">*</span></h5>
<div class="mb-3">
    <p class="fw-bold mb-2">Cet administrateur appartient-il à la DMHP ?</p>
    <div class="d-flex flex-wrap gap-4">
        <div>
            <input type="radio" id="is_dmhp_oui" name="is_dmhp" value="1" class="with-gap radio-col-primary" {{ $isDmhp === '1' ? 'checked' : '' }}>
            <label for="is_dmhp_oui">Oui, il est de la DMHP</label>
        </div>
        <div>
            <input type="radio" id="is_dmhp_non" name="is_dmhp" value="0" class="with-gap radio-col-primary" {{ $isDmhp === '0' ? 'checked' : '' }}>
            <label for="is_dmhp_non">Non, il n'est pas de la DMHP</label>
        </div>
    </div>
    @error('is_dmhp')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
</div>

<div id="adminHospitalsSection" style="{{ $isDmhp === '0' ? '' : 'display: none;' }}">
<h5 class="text-primary border-bottom pb-2 mb-3 mt-4"><i class="fa fa-hospital me-1"></i> Hôpitaux supervisés <span class="text-danger">*</span></h5>
<p class="text-muted small mb-2">
    Choisissez les hôpitaux sur lesquels cet administrateur pourra intervenir. Seuls les hôpitaux hors DMHP sont proposés.
</p>
<div class="mb-3">
    <select name="hospitals[]" id="adminHospitals" class="form-select @error('hospitals') is-invalid @enderror @error('hospitals.*') is-invalid @enderror"
        multiple data-placeholder="Rechercher et choisir des hôpitaux…" style="width: 100%">
        @foreach ($hospitals as $hospital)
            <option value="{{ $hospital->id }}" {{ in_array($hospital->id, $selectedHospitals, true) ? 'selected' : '' }}>
                {{ $hospital->label }}{{ $hospital->reference ? ' — ' . $hospital->reference : '' }}{{ $hospital->district_sanitaire ? ' (' . $hospital->district_sanitaire . ')' : '' }}
            </option>
        @endforeach
    </select>
    @error('hospitals')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    @error('hospitals.*')<div class="text-danger small mt-1">{{ $message }}</div>@enderror

    <div class="d-flex flex-wrap align-items-center gap-2 mt-2">
        <button type="button" class="btn btn-sm btn-outline-primary" id="adminHospitalsAll">
            <i class="fa fa-check-double me-1"></i> Tout sélectionner
        </button>
        <button type="button" class="btn btn-sm btn-outline-secondary" id="adminHospitalsNone">
            <i class="fa fa-times me-1"></i> Tout désélectionner
        </button>
        <span class="text-muted small ms-auto"><span id="adminHospitalsCount">0</span> / {{ $hospitals->count() }} hôpital(aux) sélectionné(s)</span>
    </div>
    @if ($hospitals->isEmpty())
        <div class="alert alert-warning py-2 small mt-2 mb-0">Aucun hôpital hors DMHP n'est disponible pour le moment.</div>
    @endif
</div>
</div>

@push('js')
<script>
    $(function () {
        var $select = $('#adminHospitals');
        if ($.fn.select2) {
            $select.select2({ width: '100%', placeholder: $select.data('placeholder'), closeOnSelect: false });
        }
        function refreshCount() {
            $('#adminHospitalsCount').text(($select.val() || []).length);
        }
        $('#adminHospitalsAll').on('click', function () {
            $select.find('option').prop('selected', true);
            $select.trigger('change');
        });
        $('#adminHospitalsNone').on('click', function () {
            $select.find('option').prop('selected', false);
            $select.trigger('change');
        });
        $select.on('change', refreshCount);
        refreshCount();

        // Hôpitaux supervisés : affichés (et obligatoires) seulement pour un administrateur hors DMHP
        $('input[name="is_dmhp"]').on('change', function () {
            $('#adminHospitalsSection').toggle($('input[name="is_dmhp"]:checked').val() === '0');
        });
    });
</script>
@endpush
