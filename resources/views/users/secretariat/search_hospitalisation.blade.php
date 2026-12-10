@extends('layouts.dashboard')

@section('content')
    <div class="container-fluid px-2 px-md-30 py-15 py-md-20">

        <!-- En-tête de la page -->
        <div class="card border-0 shadow-sm rounded-20 mb-20 mb-md-25 p-15 p-md-25 bg-white">
            <div class="row align-items-center g-3">
                <div class="col-12 col-lg-8">
                    <h3 class="fw-bold text-dark mb-1 fs-18 fs-md-22">
                        <i class="fa-solid fa-magnifying-glass text-primary me-2"></i> Recherche & Affectation Directe des Patients
                    </h3>
                    <p class="text-muted mb-0 fs-13 fs-md-14">
                        Recherchez un dossier existant par nom, prénom ou téléphone pour mettre à jour la fiche ou effectuer une affectation.
                    </p>
                </div>
                @if(auth()->user()->role_as !== 'infirmier')
                    <div class="col-12 col-lg-4 text-start text-lg-end">
                        <a href="{{ route('secretariat.patient.create') }}"
                            class="btn btn-primary rounded-12 px-20 py-10 fw-semibold shadow-sm d-inline-flex align-items-center justify-content-center">
                            <i class="fa-solid fa-user-plus me-2 fs-14"></i>
                            <span>Créer un Nouveau Patient</span>
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Formulaire de recherche -->
        <div class="card border-0 shadow-sm rounded-20 p-15 p-md-25 bg-white mb-25 mb-md-30">
            <h5 class="fw-bold text-dark mb-15 mb-md-20 fs-16"><i class="fa-solid fa-filter text-info me-2"></i> Critères de Recherche</h5>
            <div class="row g-2 g-md-3">
                <div class="col-12 col-sm-6 col-lg-2">
                    <label class="form-label fw-bold text-dark fs-13"><i class="fa-solid fa-folder-open text-primary me-1"></i> N° Dossier (DM)</label>
                    <input type="search" class="form-control h-45 rounded-10 fw-bold text-primary" id="code_patient"
                        name="code_patient" placeholder="Ex: DM202409..." autofocus>
                </div>
                <div class="col-12 col-sm-6 col-lg-2">
                    <label class="form-label fw-bold text-dark fs-13"><i class="fa-solid fa-phone text-success me-1"></i> N° Téléphone</label>
                    <input type="search" class="form-control h-45 rounded-10" min="10" max="10"
                        data-inputmask="'mask': ['9999999999', '99 99 99 99 99']" data-mask="" id="no_telephone"
                        name="no_telephone" placeholder="Ex: 0707000000">
                </div>
                <div class="col-12 col-sm-6 col-lg-2">
                    <label class="form-label fw-bold text-dark fs-13"><i class="fa-solid fa-id-card text-warning me-1"></i> N° Matricule / CMU</label>
                    <input type="search" class="form-control h-45 rounded-10" id="num_cmu" name="num_cmu"
                        placeholder="Ex: 12345678901">
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <label class="form-label fw-bold text-dark fs-13"><i class="fa-solid fa-user text-info me-1"></i> Nom & Prénom(s)</label>
                    <input type="search" name="fullname" id="fullname" placeholder="Saisir nom/prénom(s)"
                        class="form-control h-45 rounded-10" oninput="convertToUppercase()">
                </div>
                <div class="col-12 col-sm-12 col-lg-3">
                    <label class="form-label fw-bold text-dark fs-13"><i class="fa-regular fa-calendar text-secondary me-1"></i> Date de Naissance</label>
                    <div class="input-group">
                        <input type="text" name="birth_date" id="birth_date" class="form-control h-45 rounded-start-10"
                            data-inputmask="'alias': 'dd/mm/yyyy'" data-mask="" placeholder="dd/mm/yyyy">
                        <button type="button" id="search-button"
                            class="btn btn-primary h-45 px-15 px-md-20 rounded-end-10 fw-bold shadow-sm">
                            <i class="fa-solid fa-search me-1"></i> <span class="d-none d-sm-inline">Rechercher</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Conteneur des Résultats de Recherche -->
        <div id="resultat-recherche-patient" class="mb-30" style="display: none;"></div>

        <!-- Formulaire d'Affectation et de Mise à Jour du Patient -->
        <div id="update-form" style="display: none;" class="card border-0 shadow-sm rounded-20 p-15 p-md-25 bg-white mb-30">
            <form id="editPatient">
                @csrf
                <input type="hidden" name="id" id="patient_id" />
                <input type="hidden" name="admission_patient_up" value="Oui" />

                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 border-bottom pb-15 mb-20 mb-md-25">
                    <h4 class="fw-bold text-primary mb-0 fs-18 fs-md-20">
                        <i class="fa-solid fa-user-check me-2"></i> Affectation du Patient
                    </h4>
                    <div class="badge bg-light-primary text-primary px-15 px-md-20 py-10 rounded-pill fs-14 fs-md-15 fw-bold border">
                        Tarif Prestation : <span id="prix_up" class="text-danger fw-bold ms-1">0 FCFA</span>
                        <input type="hidden" name="montant" id="montant_up" value="0">
                    </div>
                </div>

                <!-- Étape 1 : Identité & Coordonnées -->
                <div class="p-15 p-md-20 bg-light rounded-16 mb-20 border">
                    <div class="d-flex align-items-center justify-content-between mb-15 flex-wrap gap-2">
                        <h5 class="fw-bold text-dark mb-0 fs-14 fs-md-15"><i class="fa-solid fa-id-card text-primary me-2"></i>
                            Identité du Patient</h5>
                        <span id="badge_identity_lock" class="badge bg-secondary text-white px-2 py-1 fs-11 fs-md-12">
                            <i class="fa-solid fa-lock me-1"></i> Non modifiable (Lecture seule)
                        </span>
                    </div>

                    <div id="newborn_alert_box" class="alert alert-warning border-0 rounded-12 p-15 mb-20 shadow-sm" style="display: none;">
                        <div class="d-flex align-items-center">
                            <i class="fa-solid fa-baby-carriage fs-24 text-warning me-3"></i>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">Dossier Nouveau-né détecté</h6>
                                <p class="mb-0 fs-13 text-dark">
                                    Vous pouvez saisir le <strong>Nom</strong>, <strong>Prénom(s)</strong> et les coordonnées de l'enfant. Conformément à la déclaration de naissance, le <strong>Sexe</strong> et la <strong>Date de naissance</strong> restent strictement verrouillés.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row g-2 g-md-3">
                        <div class="col-12 col-sm-6 col-md-3">
                            <label class="form-label fw-bold fs-12 text-muted">Nom <span id="star_name" class="text-danger" style="display:none;">*</span></label>
                            <input type="text" name="name_up" id="name_up" class="form-control h-45 rounded-10" readonly
                                style="background-color: #f1f3f5; cursor: not-allowed;" oninput="this.value = this.value.toUpperCase()">
                        </div>
                        <div class="col-12 col-sm-6 col-md-5">
                            <label class="form-label fw-bold fs-12 text-muted">Prénom(s) <span id="star_prenom" class="text-danger" style="display:none;">*</span></label>
                            <input type="text" name="prenom_up" id="prenom_up" class="form-control h-45 rounded-10" readonly
                                style="background-color: #f1f3f5; cursor: not-allowed;" oninput="this.value = this.value.toUpperCase()">
                        </div>
                        <div class="col-12 col-sm-6 col-md-4">
                            <label class="form-label fw-bold fs-12 text-muted">Email</label>
                            <input type="email" name="email_up" id="email_up" class="form-control h-45 rounded-10" readonly
                                style="background-color: #f1f3f5; cursor: not-allowed;">
                        </div>
                        <div class="col-6 col-sm-3 col-md-2">
                            <label class="form-label fw-bold fs-12 text-muted">Sexe</label>
                            <input type="text" name="gender_up" id="gender_up" class="form-control h-45 rounded-10" readonly
                                style="background-color: #f1f3f5; cursor: not-allowed;">
                        </div>
                        <div class="col-6 col-sm-4 col-md-3">
                            <label class="form-label fw-bold fs-12 text-muted">Date de naissance</label>
                            <input type="text" name="birth_date_up" id="birth_date_up" class="form-control h-45 rounded-10"
                                readonly style="background-color: #f1f3f5; cursor: not-allowed;" data-inputmask="'alias': 'dd/mm/yyyy'" data-mask="">
                        </div>
                        <div class="col-12 col-sm-5 col-md-3">
                            <label class="form-label fw-bold fs-12 text-muted">N° Téléphone <span class="text-danger">*</span></label>
                            <input type="text" name="telephone" id="telephone" class="form-control h-45 rounded-10 fw-bold text-dark border-primary"
                                placeholder="+225 0101010101" required>
                        </div>
                        <div class="col-6 col-sm-6 col-md-2">
                            <label class="form-label fw-bold fs-12 text-muted">N° Matricule / CMU</label>
                            <input type="text" name="num_cmu_up" id="num_cmu_up" class="form-control h-45 rounded-10"
                                readonly style="background-color: #f1f3f5; cursor: not-allowed;">
                        </div>
                        <div class="col-6 col-sm-6 col-md-2">
                            <label class="form-label fw-bold fs-12 text-muted">Lieu d'habitation</label>
                            <input type="text" name="residence_habituelle_up" id="residence_habituelle_up"
                                class="form-control h-45 rounded-10" readonly
                                style="background-color: #f1f3f5; cursor: not-allowed;">
                        </div>
                    </div>
                </div>

                <!-- Étape 2 : Service Médical, Prestation & Intervenant -->
                <div class="p-15 p-md-20 bg-light-primary rounded-16 mb-20 mb-md-25 border border-primary">
                    <h5 class="fw-bold text-primary mb-15 fs-14 fs-md-15">
                        <i class="fa-solid fa-stethoscope me-2"></i> Affectation & Prestation Médicale
                    </h5>
                    <div class="row g-2 g-md-3">
                        <div class="col-12 col-sm-6 col-lg-3 service-field-col" id="col_service_up">
                            <label class="form-label fw-bold text-dark fs-13">Service Médical <span
                                    class="text-danger">*</span></label>
                            <select name="service_id_up" id="service_id_up" class="form-select h-45 rounded-10 fw-semibold">
                                <option value="">-- Sélectionner un service --</option>
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3 service-field-col" id="col_prestation_up">
                            <label class="form-label fw-bold text-dark fs-13">Prestation(s) / Acte(s) Médical(aux) <span
                                    class="text-danger">*</span></label>
                            <select name="prestation_service_id[]" id="prestation_service_id"
                                class="form-select select2 rounded-10 fw-semibold" multiple="multiple"
                                data-placeholder="-- Sélectionner une ou plusieurs prestations --" style="width: 100%;">
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3 service-field-col" id="col_infirmier_up">
                            <label class="form-label fw-bold text-dark fs-13">Infirmier(ère) De Service <span
                                    class="text-danger">*</span></label>
                            <select name="infirmier_id" id="infirmier_id_up" class="form-select h-45 rounded-10 fw-semibold"
                                required>
                                <option value="">-- Choisir Infirmier --</option>
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3 service-field-col" id="formDoctorUp">
                            <label class="form-label fw-bold text-dark fs-13">Médecin Traitant <span class="text-danger"
                                    id="doctor_required_star_up">*</span></label>
                            <select name="doctor_id" id="doctor_id_up" class="form-select h-45 rounded-10 fw-semibold"
                                required>
                                <option value="">-- Choisir Médecin --</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold text-dark fs-13">Motif de Consultation / Observation</label>
                            <input type="text" name="motif_consultation" id="motif_consultation"
                                placeholder="Ex: Prise de tension, Consultation générale, Soins pansement..."
                                class="form-control h-45 rounded-10">
                        </div>

                        <!-- Couverture / Assuré ou Non assuré -->
                        <div class="col-12 mt-2">
                            <div class="p-20 bg-white rounded-12 border shadow-xs">
                                <input type="hidden" name="montant_normal" id="montant_normal_up" value="0">
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pb-15 border-bottom">
                                    <label class="form-label fw-bold text-dark mb-0 fs-14">
                                        <i class="fa-solid fa-shield-halved text-primary me-2"></i>
                                        Statut d'assurance du patient <span class="text-danger">*</span>
                                    </label>
                                    <div class="d-flex flex-wrap gap-2">
                                        <label for="statut_assure_up" id="lbl_statut_assure_up"
                                            class="btn btn-primary text-white rounded-10 px-3 py-2 fw-bold d-inline-flex align-items-center gap-2 mb-0 shadow-xs"
                                            style="cursor: pointer;">
                                            <input class="d-none" type="radio" name="statut_assurance"
                                                id="statut_assure_up" value="assure" checked>
                                            <i class="fa-solid fa-circle-check" id="ico_statut_assure_up"></i>
                                            <span>Assuré</span>
                                        </label>
                                        <label for="statut_non_assure_up" id="lbl_statut_non_assure_up"
                                            class="btn btn-outline-secondary rounded-10 px-3 py-2 fw-bold d-inline-flex align-items-center gap-2 mb-0"
                                            style="cursor: pointer;">
                                            <input class="d-none" type="radio" name="statut_assurance"
                                                id="statut_non_assure_up" value="non_assure">
                                            <i class="fa-regular fa-circle" id="ico_statut_non_assure_up"></i>
                                            <span>Non assuré</span>
                                        </label>
                                    </div>
                                </div>

                                <!-- Bloc Assuré -->
                                <div id="bloc_assure_up" class="pt-15">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label for="type_assurance_id_up" class="form-label fw-bold fs-13">
                                                Type d'assurance <span class="text-danger">*</span>
                                            </label>
                                            <select class="form-select h-45 rounded-10" id="type_assurance_id_up" name="type_assurance_id">
                                                <option value="">-- Sélectionner une assurance --</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="no_assurance_up_adm" class="form-label fw-bold fs-13">
                                                N° Carte / Police d'assurance
                                            </label>
                                            <input type="text" class="form-control h-45 rounded-10" id="no_assurance_up_adm"
                                                name="no_assurance_admission" placeholder="Ex: POL-123456">
                                        </div>
                                    </div>
                                    <!-- Sélection des actes couverts par l'assurance -->
                                    <input type="hidden" name="has_assured_selection" id="has_assured_selection_up" value="0">
                                    <div id="bloc_actes_assurance_up" class="mt-15 p-15 bg-white rounded-10 border" style="display: none;">
                                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2 pb-2 border-bottom">
                                            <div>
                                                <span class="fw-bold fs-13 text-dark">
                                                    <i class="fa-solid fa-list-check text-primary me-1"></i>
                                                    Actes pris en charge par l'assurance
                                                </span>
                                                <small class="text-muted d-block">Décochez les actes sur lesquels l'assurance ne s'applique pas</small>
                                            </div>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-xs btn-outline-primary" id="btn_check_all_actes_up">Tout couvrir</button>
                                                <button type="button" class="btn btn-xs btn-outline-secondary" id="btn_uncheck_all_actes_up">Aucun</button>
                                            </div>
                                        </div>
                                        <div id="actes_assurance_list_up" class="row g-2"></div>
                                    </div>
                                    <div class="row g-3 mt-10 p-15 bg-light rounded-10 border">
                                        <div class="col-md-4">
                                            <small class="text-muted d-block">Montant total</small>
                                            <strong class="fs-15 text-dark" id="assure_total_up">0 FCFA</strong>
                                        </div>
                                        <div class="col-md-4">
                                            <small class="text-success d-block">Part assurance (<span id="assure_taux_up">0</span>%<span id="assure_base_info_up"></span>)</small>
                                            <strong class="fs-15 text-success" id="assure_part_up">- 0 FCFA</strong>
                                        </div>
                                        <div class="col-md-4">
                                            <small class="text-primary d-block">À payer par le patient (caisse)</small>
                                            <strong class="fs-16 text-danger" id="assure_net_up">0 FCFA</strong>
                                        </div>
                                    </div>
                                </div>

                                <!-- Bloc Non Assuré -->
                                <div id="bloc_non_assure_up" class="pt-15" style="display: none;">
                                    <div class="row g-3 align-items-end">
                                        <div class="col-md-4">
                                            <small class="text-muted d-block mb-1">Montant total (avant réduction)</small>
                                            <div class="p-2 px-3 bg-light rounded-10 border fw-bold fs-15 text-dark" id="non_assure_total_up">0 FCFA</div>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="montant_reduit_up" class="form-label fw-bold fs-13 mb-1">
                                                Montant après réduction <span class="text-muted fw-normal">(optionnel)</span>
                                            </label>
                                            <input type="number" min="0" step="1" class="form-control h-45 rounded-10"
                                                id="montant_reduit_up" name="montant_reduit"
                                                placeholder="Laisser vide si aucune réduction">
                                        </div>
                                        <div class="col-md-4">
                                            <small class="text-primary d-block mb-1">Montant à payer à la caisse</small>
                                            <div class="p-2 px-3 bg-light rounded-10 border fw-bold fs-16 text-danger" id="non_assure_net_up">0 FCFA</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Boutons de Validation -->
                <div class="d-flex flex-wrap justify-content-end gap-2">
                    <button type="button" onclick="$('#update-form').slideUp();"
                        class="btn btn-light px-20 px-md-25 rounded-10 fw-semibold flex-fill flex-md-grow-0">Annuler</button>
                    <button type="submit" id="btnSubmitAffectation" class="btn btn-primary px-25 px-md-30 rounded-10 fw-bold shadow-sm flex-fill flex-md-grow-0">
                        <i class="fa-solid fa-check me-2"></i> Valider l'Affectation
                    </button>
                </div>
            </form>
        </div>

    </div>

    @push('js')
        <script>
            var allServicesList = [];

            function formatUserName(user, defaultLabel) {
                if (!user) return defaultLabel || '';
                var parts = [];
                if (user.name) parts.push(user.name);
                if (user.prenom) parts.push(user.prenom);
                return parts.length > 0 ? parts.join(' ') : (defaultLabel || '');
            }

            function isMaleGender(gender) {
                if (!gender) return false;
                var g = gender.toString().trim().toLowerCase();
                return g === 'm' || g === 'masculin' || g === 'homme' || g === 'garcon' || g === 'male';
            }

            function isGynecoService(serviceName) {
                if (!serviceName) return false;
                var s = serviceName.toString().toLowerCase();
                return /gyn/i.test(s) || /obst/i.test(s);
            }

            function isSoinsInfirmiersService(serviceName) {
                if (!serviceName) return false;
                var s = serviceName.toString().toLowerCase();
                return s.includes('infirmier') || s.includes('soin') || s === '4';
            }

            function populateServices(gender) {
                var servicelist = $('#service_id_up');
                var selectedVal = servicelist.val();
                servicelist.empty();
                servicelist.append('<option value="">-- Sélectionner un service --</option>');

                var isMale = isMaleGender(gender);

                $.each(allServicesList, function (key, service) {
                    if (service && service.service) {
                        var libelle = service.service.libelle;
                        if (isMale && isGynecoService(libelle)) {
                            return true; // Exclure Gynécologie-Obstétrique pour les hommes
                        }
                        servicelist.append('<option value="' + libelle + '">' + libelle + '</option>');
                    }
                });

                if (selectedVal && servicelist.find('option[value="' + selectedVal + '"]').length > 0) {
                    servicelist.val(selectedVal);
                } else {
                    servicelist.val('');
                    $('#service_id_up').trigger('change');
                }
            }

            $(document).ready(function () {

                function attachSelect2Search($select, placeholderText) {
                    $select.on('select2:open', function () {
                        setTimeout(function () {
                            var $dropdown = $('.select2-container--open .select2-dropdown');
                            if (!$dropdown.length || $dropdown.find('.s2-custom-search-box').length) return;
                            var $box = $(
                                '<div class="s2-custom-search-box p-2 border-bottom bg-light">' +
                                    '<input type="search" class="form-control form-control-sm s2-custom-search-input" placeholder="' + placeholderText + '" autocomplete="off">' +
                                '</div>'
                            );
                            $dropdown.prepend($box);
                            var $input = $box.find('.s2-custom-search-input');
                            $input.on('input keyup', function () {
                                var q = ($(this).val() || '').toLowerCase().trim();
                                $dropdown.find('.select2-results__option').each(function () {
                                    var txt = ($(this).text() || '').toLowerCase();
                                    $(this).toggle(q === '' || txt.indexOf(q) !== -1);
                                });
                            });
                            $input.on('mousedown click keydown', function (e) { e.stopPropagation(); });
                            $input.trigger('focus');
                        }, 10);
                    });
                }

                if ($.fn.select2) {
                    $('#service_id_up').select2({
                        placeholder: '-- Sélectionner un service --',
                        allowClear: true,
                        width: '100%',
                        minimumResultsForSearch: Infinity,
                        language: {
                            noResults: function () { return 'Aucun service trouvé'; }
                        }
                    });
                    attachSelect2Search($('#service_id_up'), 'Rechercher un service...');

                    $('#prestation_service_id').select2({
                        placeholder: 'Rechercher et sélectionner un ou plusieurs actes...',
                        allowClear: true,
                        closeOnSelect: false,
                        width: '100%',
                        minimumResultsForSearch: Infinity,
                        language: {
                            noResults: function () { return 'Aucun acte trouvé'; }
                        }
                    });
                    attachSelect2Search($('#prestation_service_id'), 'Rechercher un acte / prestation...');
                }

                // Charger la liste des services disponibles
                $.ajax({
                    url: "{{ route('secretariat.hopitalservices') }}",
                    method: 'GET',
                    success: function (response) {
                        allServicesList = response;
                        var currentGender = $('#gender_up').val();
                        populateServices(currentGender);
                    }
                });

                // Charger infirmiers au chargement initial
                loadInfirmiers('all');

                // Gérer le changement de service
                $('#service_id_up').change(function () {
                    var serviceName = $(this).val();
                    var doctorSelect = $('#doctor_id_up');
                    var prestationSelect = $('#prestation_service_id');

                    doctorSelect.empty();
                    prestationSelect.empty();
                    $('#prix_up').text('0 FCFA');
                    $('#montant_up').val('0');

                    if (isSoinsInfirmiersService(serviceName)) {
                        $('#formDoctorUp').hide();
                        $('#doctor_id_up').prop('required', false);
                        doctorSelect.val('');
                        doctorSelect.empty().append('<option value="">-- Aucun médecin (Soins infirmier) --</option>');
                        $('.service-field-col:not(#formDoctorUp)').removeClass('col-md-3').addClass('col-md-4');
                    } else {
                        $('#formDoctorUp').show();
                        $('#doctor_id_up').prop('required', true);
                        $('.service-field-col').removeClass('col-md-4').addClass('col-md-3');
                    }

                    if (serviceName) {
                        // Charger les prestations du service
                        var prestUrl = "{{ route('secretariat.prestations', ':service') }}".replace(':service', encodeURIComponent(serviceName));
                        $.ajax({
                            url: prestUrl,
                            method: 'GET',
                            success: function (response) {
                                prestationSelect.empty();
                                if (Array.isArray(response) && response.length > 0) {
                                    $.each(response, function (key, item) {
                                        var label = (item.prestation_service && item.prestation_service.libelle) ? item.prestation_service.libelle : (item.description || 'Prestation');
                                        var prix = parseFloat(item.prix) || 0;
                                        prestationSelect.append(
                                            '<option value="' + item.id + '" data-prix="' + prix + '">' +
                                            label + ' (' + prix.toLocaleString('fr-FR') + ' FCFA)' +
                                            '</option>'
                                        );
                                    });
                                }
                                prestationSelect.trigger('change');
                            }
                        });

                        // Charger les médecins de garde / en créneau de service si ce n'est pas Soins infirmier
                        if (!isSoinsInfirmiersService(serviceName)) {
                            $.ajax({
                                url: "{{ route('secretariat.medecins') }}",
                                method: 'GET',
                                data: { service_name: serviceName },
                                success: function (response) {
                                    doctorSelect.empty();
                                    doctorSelect.append('<option value="">-- Choisir Médecin --</option>');
                                    if (response.medecins && response.medecins.length > 0) {
                                        $.each(response.medecins, function (key, doctor) {
                                            var docName = formatUserName(doctor.user, 'Médecin');
                                            doctorSelect.append('<option value="' + doctor.id + '">' + docName + '</option>');
                                        });
                                    } else {
                                        doctorSelect.append('<option value="">-- Aucun médecin de service actuellement --</option>');
                                    }
                                }
                            });
                        }

                        // Charger les infirmiers du service
                        loadInfirmiers(serviceName);
                    } else {
                        doctorSelect.append('<option value="">-- Choisir un service d\'abord --</option>');
                        prestationSelect.append('<option value="">-- Choisir un service d\'abord --</option>');
                        loadInfirmiers('all');
                    }
                });

                // Charger les types d'assurance de l'hôpital
                $.ajax({
                    url: "{{ route('secretariat.type_assurances') }}",
                    method: 'GET',
                    success: function (response) {
                        var sel = $('#type_assurance_id_up');
                        sel.empty().append('<option value="">-- Sélectionner une assurance --</option>');
                        if (Array.isArray(response)) {
                            $.each(response, function (i, item) {
                                var rawRed = parseFloat(item.reduction) || 0;
                                var pct = rawRed > 1 ? rawRed : Math.round(rawRed * 100);
                                var rate = rawRed > 1 ? (rawRed / 100) : rawRed;
                                sel.append('<option value="' + item.id + '" data-rate="' + rate + '" data-pct="' + pct + '">' + item.libelle + ' (' + pct + '% pris en charge)</option>');
                            });
                        }
                    }
                });

                var currentBaseTotalUp = 0;
                var checkedActesStateUp = {};

                function renderAssuredActesUp(items) {
                    var $container = $('#actes_assurance_list_up');
                    var $bloc = $('#bloc_actes_assurance_up');
                    $container.empty();

                    if (!items || items.length === 0) {
                        $('#has_assured_selection_up').val('0');
                        $bloc.hide();
                        return;
                    }

                    $('#has_assured_selection_up').val('1');
                    $.each(items, function (i, item) {
                        var idStr = String(item.id);
                        var isChecked = checkedActesStateUp.hasOwnProperty(idStr) ? checkedActesStateUp[idStr] : true;
                        checkedActesStateUp[idStr] = isChecked;
                        var safeLabel = $('<div>').text(item.label).html();
                        var btnClass = isChecked ? 'bg-success text-white border-success' : 'bg-light text-secondary border';
                        var btnHtml = isChecked
                            ? '<i class="fa-solid fa-shield-halved me-1"></i>Assuré'
                            : '<i class="fa-solid fa-xmark me-1"></i>Non assuré';
                        var wrapBorder = isChecked ? 'border-success' : 'border-secondary-subtle';

                        $container.append(
                            '<div class="col-12 col-sm-6 col-lg-3">' +
                                '<label class="d-flex align-items-center justify-content-between gap-2 px-2 py-1 rounded-10 border ' + wrapBorder + ' mb-0 bg-white shadow-xs acte-pill-up" style="cursor:pointer; min-height:34px; transition:all 0.15s ease;">' +
                                    '<input type="checkbox" class="d-none chk-acte-assure-up" name="assured_prestation_ids[]" value="' + item.id + '" data-prix="' + item.prix + '"' + (isChecked ? ' checked' : '') + '>' +
                                    '<span class="text-truncate fs-12 fw-semibold text-dark" title="' + safeLabel + '">' + safeLabel + '</span>' +
                                    '<span class="d-inline-flex align-items-center gap-1 flex-shrink-0">' +
                                        '<span class="fs-11 fw-bold text-muted">' + (parseFloat(item.prix) || 0).toLocaleString('fr-FR') + ' F</span>' +
                                        '<span class="badge rounded-pill px-2 py-1 border acte-badge-up ' + btnClass + '" style="font-size:10px; line-height:1;">' + btnHtml + '</span>' +
                                    '</span>' +
                                '</label>' +
                            '</div>'
                        );
                    });
                    $bloc.show();
                }

                function getAssuredBaseTotalUp() {
                    var $checks = $('#actes_assurance_list_up .chk-acte-assure-up');
                    if ($checks.length === 0) {
                        return currentBaseTotalUp;
                    }
                    var sum = 0;
                    $checks.filter(':checked').each(function () {
                        sum += parseFloat($(this).data('prix')) || 0;
                    });
                    return sum;
                }

                $(document).on('change', '.chk-acte-assure-up', function () {
                    var idStr = String($(this).val());
                    var checked = $(this).is(':checked');
                    checkedActesStateUp[idStr] = checked;
                    var $label = $(this).closest('label');
                    var $badge = $label.find('.acte-badge-up');
                    if (checked) {
                        $label.removeClass('border-secondary-subtle').addClass('border-success');
                        $badge.removeClass('bg-light text-secondary').addClass('bg-success text-white border-success')
                            .html('<i class="fa-solid fa-shield-halved me-1"></i>Assuré');
                    } else {
                        $label.removeClass('border-success').addClass('border-secondary-subtle');
                        $badge.removeClass('bg-success text-white border-success').addClass('bg-light text-secondary')
                            .html('<i class="fa-solid fa-xmark me-1"></i>Non assuré');
                    }
                    applyPricingUp(currentBaseTotalUp);
                });

                $('#btn_check_all_actes_up').on('click', function () {
                    $('#actes_assurance_list_up .chk-acte-assure-up').prop('checked', true).trigger('change');
                });

                $('#btn_uncheck_all_actes_up').on('click', function () {
                    $('#actes_assurance_list_up .chk-acte-assure-up').prop('checked', false).trigger('change');
                });

                function applyPricingUp(baseTotal) {
                    currentBaseTotalUp = parseFloat(baseTotal) || 0;
                    $('#montant_normal_up').val(currentBaseTotalUp);
                    $('#assure_total_up').text(currentBaseTotalUp.toLocaleString('fr-FR') + ' FCFA');
                    $('#non_assure_total_up').text(currentBaseTotalUp.toLocaleString('fr-FR') + ' FCFA');

                    if ($('#GRU05').is(':checked')) {
                        $('#prix_up').text('0 FCFA (Gratuit GTC)');
                        $('#montant_up').val('0');
                        $('#assure_net_up').text('0 FCFA (Gratuit GTC)');
                        $('#non_assure_net_up').text('0 FCFA (Gratuit GTC)');
                        return;
                    }

                    var statut = $('input[name="statut_assurance"]:checked').val() || 'non_assure';
                    if (statut === 'assure') {
                        var opt = $('#type_assurance_id_up').find('option:selected');
                        var rate = parseFloat(opt.data('rate')) || 0;
                        var pct = parseFloat(opt.data('pct')) || 0;
                        var baseAssuree = getAssuredBaseTotalUp();
                        var partAssurance = Math.round(baseAssuree * rate);
                        var netPatient = Math.max(0, currentBaseTotalUp - partAssurance);

                        $('#assure_taux_up').text(pct);
                        if (baseAssuree < currentBaseTotalUp && currentBaseTotalUp > 0) {
                            $('#assure_base_info_up').text(' sur ' + baseAssuree.toLocaleString('fr-FR') + ' FCFA');
                        } else {
                            $('#assure_base_info_up').text('');
                        }
                        $('#assure_part_up').text('- ' + partAssurance.toLocaleString('fr-FR') + ' FCFA');
                        $('#assure_net_up').text(netPatient.toLocaleString('fr-FR') + ' FCFA');
                        $('#prix_up').text(netPatient.toLocaleString('fr-FR') + ' FCFA');
                        $('#montant_up').val(netPatient);
                    } else {
                        var rawReduit = $('#montant_reduit_up').val();
                        var hasReduit = rawReduit !== '' && rawReduit !== null && !isNaN(parseFloat(rawReduit)) && parseFloat(rawReduit) >= 0;
                        var netPay = hasReduit ? parseFloat(rawReduit) : currentBaseTotalUp;

                        $('#non_assure_net_up').text(netPay.toLocaleString('fr-FR') + ' FCFA');
                        $('#prix_up').text(netPay.toLocaleString('fr-FR') + ' FCFA');
                        $('#montant_up').val(netPay);
                    }
                }

                // Gérer le tarif global au choix d'une ou plusieurs prestations
                $('#prestation_service_id').change(function () {
                    var selectedOptions = $(this).find('option:selected');
                    var selectedIds = $(this).val() || [];
                    if (!Array.isArray(selectedIds)) {
                        selectedIds = selectedIds ? [selectedIds] : [];
                    }

                    if (selectedIds.length === 0) {
                        renderAssuredActesUp([]);
                        applyPricingUp(0);
                        return;
                    }

                    var total = 0;
                    var allHavePrice = true;
                    var items = [];
                    selectedOptions.each(function () {
                        var p = $(this).data('prix');
                        var cleanLabel = ($(this).text() || '').replace(/\s*\([^)]*FCFA\)\s*$/i, '').trim();
                        if (p === undefined || p === null || p === '') {
                            allHavePrice = false;
                        } else {
                            var pv = parseFloat(p) || 0;
                            total += pv;
                            items.push({ id: $(this).val(), label: cleanLabel, prix: pv });
                        }
                    });

                    if (allHavePrice) {
                        renderAssuredActesUp(items);
                        applyPricingUp(total);
                    } else {
                        $.ajax({
                            url: "{{ route('secretariat.prix_prestation') }}",
                            method: 'GET',
                            data: { prestationServiceIds: selectedIds },
                            success: function (response) {
                                var pVal = parseFloat(response.prix) || 0;
                                var apiItems = Array.isArray(response.details)
                                    ? response.details.map(function (d) { return { id: d.id, label: d.libelle, prix: parseFloat(d.prix) || 0 }; })
                                    : [];
                                renderAssuredActesUp(apiItems);
                                applyPricingUp(pVal);
                            }
                        });
                    }
                });

                $('input[name="statut_assurance"]').on('change', function () {
                    if ($(this).val() === 'assure') {
                        $('#lbl_statut_assure_up').removeClass('btn-outline-primary').addClass('btn-primary text-white shadow-xs');
                        $('#ico_statut_assure_up').removeClass('fa-regular fa-circle').addClass('fa-solid fa-circle-check');
                        $('#lbl_statut_non_assure_up').removeClass('btn-primary text-white shadow-xs').addClass('btn-outline-secondary');
                        $('#ico_statut_non_assure_up').removeClass('fa-solid fa-circle-check').addClass('fa-regular fa-circle');
                        $('#bloc_assure_up').slideDown(150);
                        $('#bloc_non_assure_up').slideUp(150);
                        $('#montant_reduit_up').val('');
                    } else {
                        $('#lbl_statut_non_assure_up').removeClass('btn-outline-secondary').addClass('btn-primary text-white shadow-xs');
                        $('#ico_statut_non_assure_up').removeClass('fa-regular fa-circle').addClass('fa-solid fa-circle-check');
                        $('#lbl_statut_assure_up').removeClass('btn-primary text-white shadow-xs').addClass('btn-outline-primary');
                        $('#ico_statut_assure_up').removeClass('fa-solid fa-circle-check').addClass('fa-regular fa-circle');
                        $('#bloc_assure_up').slideUp(150);
                        $('#bloc_non_assure_up').slideDown(150);
                        $('#type_assurance_id_up').val('');
                        $('#no_assurance_up_adm').val('');
                    }
                    applyPricingUp(currentBaseTotalUp);
                });

                $('#type_assurance_id_up').on('change', function () {
                    applyPricingUp(currentBaseTotalUp);
                });

                $('#montant_reduit_up').on('input change', function () {
                    applyPricingUp(currentBaseTotalUp);
                });

                // Gérer la case Gratuité (GTC)
                $('#GRU05').change(function () {
                    applyPricingUp(currentBaseTotalUp);
                });

                // Déclencher la recherche sur la touche Entrée
                $('#no_telephone, #fullname, #birth_date, #num_cmu').on('keypress', function (e) {
                    if (e.which === 13) {
                        e.preventDefault();
                        $('#search-button').click();
                    }
                });

                function loadInfirmiers(serviceName) {
                    var infirmierSelect = $('#infirmier_id_up');
                    infirmierSelect.empty();
                    var url = "{{ route('secretariat.infirmiers', ':service') }}".replace(':service', encodeURIComponent(serviceName));

                    $.ajax({
                        url: url,
                        method: 'GET',
                        success: function (response) {
                            infirmierSelect.append('<option value="">-- Choisir Infirmier --</option>');
                            if (Array.isArray(response) && response.length > 0) {
                                $.each(response, function (key, inf) {
                                    var infName = formatUserName(inf.user, 'Infirmier(ère)');
                                    infirmierSelect.append('<option value="' + inf.id + '">' + infName + '</option>');
                                });
                            } else if (response.infirmiers && response.infirmiers.length > 0) {
                                $.each(response.infirmiers, function (key, inf) {
                                    var infName = formatUserName(inf.user, 'Infirmier(ère)');
                                    infirmierSelect.append('<option value="' + inf.id + '">' + infName + '</option>');
                                });
                            }
                        }
                    });
                }

                // Déclencher la recherche avec la touche Entrée
                $('#code_patient, #no_telephone, #fullname, #birth_date, #num_cmu').keypress(function (e) {
                    if (e.which === 13) {
                        e.preventDefault();
                        $('#search-button').click();
                    }
                });

                // Lancer la recherche
                $('#search-button').click(function () {
                    var code_patient = $('#code_patient').val();
                    var telephone = $('#no_telephone').val();
                    var fullname = $('#fullname').val();
                    var birth_date = $('#birth_date').val();
                    var num_cmu = $('#num_cmu').val();

                    if (!code_patient && !telephone && !fullname && !birth_date && !num_cmu) {
                        Swal.fire({
                            text: "Veuillez renseigner au moins un critère de recherche.",
                            icon: "warning",
                            confirmButtonColor: '#005AEC'
                        });
                        return;
                    }

                    $.ajax({
                        url: "{{ route('secretariat.searchPatients') }}",
                        method: 'GET',
                        data: {
                            code_patient: code_patient,
                            telephone: telephone,
                            fullname: fullname,
                            birth_date: birth_date,
                            num_cmu: num_cmu
                        },
                        success: function (response) {
                            var container = $('#resultat-recherche-patient');
                            container.empty();

                            if (response.patients && response.patients.length > 0) {
                                var html = '<div class="card border-0 shadow-sm rounded-20 p-20 bg-white mb-25">';
                                html += '<h5 class="fw-bold text-dark mb-15"><i class="fa-solid fa-list-check text-primary me-2"></i> Patients Trouvés (' + response.patients.length + ')</h5>';
                                html += '<div class="table-responsive"><table class="table table-hover align-middle mb-0">';
                                html += '<thead class="table-light"><tr><th class="text-center">N° Dossier (DM)</th><th class="text-center">Nom & Prénom(s)</th><th class="text-center">Sexe</th><th class="text-center">Téléphone</th><th class="text-center">N° Matricule / CMU</th><th class="text-center">Date Naissance</th><th class="text-center">Actions</th></tr></thead><tbody>';

                                $.each(response.patients, function (key, patient) {
                                    var userName = (patient.user && patient.user.name) ? patient.user.name : '';
                                    var userPrenom = (patient.user && patient.user.prenom) ? patient.user.prenom : '';
                                    var fullName = (userName + ' ' + userPrenom).trim();
                                    if (!fullName) {
                                        var motherName = (patient.mere && patient.mere.user) ? (patient.mere.user.name + ' ' + (patient.mere.user.prenom || '')) : (patient.nom_personne_cas_urgence || '');
                                        fullName = 'Nouveau-né' + (motherName ? ' (Enfant de ' + motherName.trim() + ')' : '');
                                    }
                                    var codePatient = patient.code_patient || '-';
                                    var tel = patient.telephone || patient.telephone_personne_cas_urgence || '-';
                                    var cmu = patient.num_cmu || '-';
                                    var birth = patient.birth_date || '-';
                                    var gender = patient.gender || '-';
                                    var isDeceased = !!patient.is_deceased;

                                    html += '<tr class="' + (isDeceased ? 'table-danger border-danger-subtle' : '') + '">';
                                    html += '<td class="text-center"><span class="badge bg-light text-primary border fw-bold fs-13 px-2 py-1"><i class="fa-solid fa-folder-open me-1"></i> ' + codePatient + '</span></td>';
                                    html += '<td class="fw-bold text-dark text-center">';
                                    html += fullName;
                                    if (isDeceased) {
                                        html += ' <span class="badge bg-danger text-white fw-bold px-2 py-1 ms-1 shadow-sm"><i class="fa-solid fa-skull-crossbones me-1"></i> DÉCÉDÉ</span>';
                                    }
                                    html += '</td>';
                                    html += '<td class="text-center"><span class="badge bg-light text-dark border">' + gender + '</span></td>';
                                    html += '<td class="text-center">' + tel + '</td>';
                                    html += '<td class="text-center">' + cmu + '</td>';
                                    html += '<td class="text-center">' + birth + '</td>';
                                    var detailUrl = "{{ route('secretariat.patient.detail', ':id') }}".replace(':id', patient.id);
                                    html += '<td class="text-center text-nowrap">';
                                    if (isDeceased) {
                                        var dDate = patient.deces_date || '';
                                        var dLieu = patient.deces_lieu || '';
                                        var safeName = fullName.replace(/'/g, "\\'");
                                        html += '<button type="button" class="btn btn-sm btn-danger rounded-8 px-15 fw-bold me-2 shadow-sm" onclick="alertPatientDecede(\'' + safeName + '\', \'' + dDate + '\', \'' + dLieu + '\')"><i class="fa-solid fa-ban me-1"></i> Décédé (Bloqué)</button>';
                                    } else {
                                        html += '<button type="button" class="btn btn-sm btn-primary rounded-8 px-15 fw-bold me-2" onclick="showUpdateForm(' + patient.id + ')"><i class="fa-solid fa-user-pen me-1"></i> Sélectionner</button>';
                                    }
                                    html += '<a href="' + detailUrl + '" class="btn btn-sm btn-info rounded-8 px-15 fw-bold text-white shadow-sm"><i class="fa-solid fa-id-card-clip me-1"></i> Fiche Patient</a>';
                                    html += '</td>';
                                    html += '</tr>';
                                });

                                html += '</tbody></table></div></div>';
                                container.html(html).slideDown();
                            } else {
                                Swal.fire({
                                    text: "Aucun patient ne correspond aux critères saisis.",
                                    icon: "error",
                                    confirmButtonColor: '#005AEC'
                                });
                                $('#resultat-recherche-patient').slideUp();
                                $('#update-form').slideUp();
                            }
                        },
                        error: function (xhr) {
                            var errorMsg = "Une erreur est survenue lors de la recherche.";
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMsg = xhr.responseJSON.message;
                            }
                            Swal.fire({
                                text: errorMsg,
                                icon: "error",
                                confirmButtonColor: '#005AEC'
                            });
                        }
                    });
                });

                // Soumission de la mise à jour & affectation du patient
                $('#editPatient').submit(function (e) {
                    e.preventDefault();

                    var serv = $('#service_id_up').val();
                    var prest = $('#prestation_service_id').val();
                    var inf = $('#infirmier_id_up').val();
                    var doc = $('#doctor_id_up').val();

                    if (!serv) {
                        Swal.fire({ text: "Veuillez sélectionner un service médical.", icon: "warning", confirmButtonColor: '#005AEC' });
                        return;
                    }
                    if (!prest || (Array.isArray(prest) && prest.length === 0)) {
                        Swal.fire({ text: "Veuillez sélectionner au moins une prestation.", icon: "warning", confirmButtonColor: '#005AEC' });
                        return;
                    }
                    if (!inf) {
                        Swal.fire({ text: "La sélection d'un(e) infirmier(ère) est obligatoire.", icon: "warning", confirmButtonColor: '#005AEC' });
                        return;
                    }
                    if (!isSoinsInfirmiersService(serv) && !doc) {
                        Swal.fire({ text: "La sélection d'un médecin traitant est obligatoire pour ce service.", icon: "warning", confirmButtonColor: '#005AEC' });
                        return;
                    }
                    var statutAss = $('input[name="statut_assurance"]:checked').val();
                    if (statutAss === 'assure' && !$('#type_assurance_id_up').val()) {
                        Swal.fire({ text: "Veuillez sélectionner le type d'assurance du patient avant de valider.", icon: "warning", confirmButtonColor: '#005AEC' });
                        $('#type_assurance_id_up').focus();
                        return;
                    }

                    var $btn = $('#btnSubmitAffectation');
                    var originalHtml = $btn.html();
                    $btn.prop('disabled', true).addClass('opacity-75').html('<i class="fa-solid fa-spinner fa-spin me-2"></i> Affectation en cours...');

                    var formData = $(this).serialize();
                    var patientId = $('#patient_id').val();

                    $.ajax({
                        url: "{{ route('secretariat.patient.updatepatient', ['id' => ':id']) }}".replace(':id', patientId),
                        method: 'PUT',
                        data: formData,
                        success: function (response) {
                            $btn.html('<i class="fa-solid fa-check-circle me-2"></i> Validé !');
                            @if(auth()->check() && auth()->user()->role_as === 'cashier')
                                Swal.fire({
                                    text: response.success || "Patient affecté avec succès !",
                                    icon: "success",
                                    confirmButtonText: "OK",
                                    confirmButtonColor: '#005AEC'
                                }).then(function () {
                                    window.location.href = "{{ route('dashboard') }}";
                                });
                            @else
                                Swal.fire({
                                    text: response.success || "Patient mis à jour et affecté avec succès !",
                                    icon: "success",
                                    confirmButtonColor: '#005AEC'
                                }).then(function () {
                                    location.reload();
                                });
                            @endif
                        },
                        error: function (xhr) {
                            $btn.prop('disabled', false).removeClass('opacity-75').html(originalHtml);
                            var errorText = "Une erreur s'est produite lors de l'affectation.";
                            if (xhr.responseJSON && xhr.responseJSON.errors) {
                                var errs = Object.values(xhr.responseJSON.errors).flat();
                                errorText = errs.join('<br>');
                            }
                            Swal.fire({
                                html: errorText,
                                icon: "error",
                                confirmButtonColor: '#005AEC'
                            });
                        }
                    });
                });
            });

            function alertPatientDecede(fullName, dateDeces, lieuDeces) {
                var detailHtml = "<div class='text-danger fw-bold fs-16 mb-2'><i class='fa-solid fa-skull-crossbones fa-2x mb-2 text-danger'></i><br>ATTENTION : CE PATIENT EST DÉCÉDÉ !</div>";
                detailHtml += "<div class='p-3 bg-light rounded text-start fs-14 border mb-2'>";
                detailHtml += "<p class='mb-1'><strong>Patient :</strong> " + fullName + "</p>";
                if (dateDeces) {
                    detailHtml += "<p class='mb-1'><strong>Date du décès :</strong> " + dateDeces + "</p>";
                }
                if (lieuDeces) {
                    detailHtml += "<p class='mb-1'><strong>Lieu :</strong> " + lieuDeces + "</p>";
                }
                detailHtml += "<p class='mb-0 text-danger fw-semibold'><i class='fa-solid fa-triangle-exclamation me-1'></i> Aucune affectation, consultation ou admission ne peut être enregistrée pour un patient défunt.</p>";
                detailHtml += "</div>";

                Swal.fire({
                    title: "Dossier Clôturé (Décès)",
                    html: detailHtml,
                    icon: "error",
                    confirmButtonColor: '#dc3545',
                    confirmButtonText: "J'ai compris"
                });
            }

            // Fonction pour remplir le formulaire avec le patient sélectionné
            function showUpdateForm(patientId) {
                $.ajax({
                    url: "{{ route('secretariat.patient.showpatient', ['id' => ':id']) }}".replace(':id', patientId),
                    method: 'GET',
                    data: { patient_id: patientId },
                    success: function (response) {
                        var patient = response.patient;
                        if (patient) {
                            if (patient.is_deceased) {
                                var fullName = ((patient.user && patient.user.name ? patient.user.name : '') + ' ' + (patient.user && patient.user.prenom ? patient.user.prenom : '')).trim();
                                alertPatientDecede(fullName, patient.deces_date, patient.deces_lieu);
                                return;
                            }

                            var userName = (patient.user && patient.user.name) ? patient.user.name : '';
                            var userPrenom = (patient.user && patient.user.prenom) ? patient.user.prenom : '';
                            var userEmail = (patient.user && patient.user.email) ? patient.user.email : '';
                            var resHabituelleName = (patient.residence_habituelle && patient.residence_habituelle.name) ? patient.residence_habituelle.name : '';

                            $('#patient_id').val(patient.id);
                            $('#name_up').val(userName);
                            $('#prenom_up').val(userPrenom);
                            $('#email_up').val(userEmail);
                            $('#birth_date_up').val(patient.birth_date || '');
                            $('#gender_up').val(patient.gender || '');
                            var tel = (patient.telephone || '').trim();
                            if (tel && !tel.startsWith('+') && !tel.startsWith('00')) {
                                tel = '+225 ' + tel;
                            }
                            $('#telephone').val(tel);
                            $('#num_cmu_up').val(patient.num_cmu || '');
                            $('#residence_habituelle_up').val(resHabituelleName);

                            var isNewborn = userName.toUpperCase().includes('NOUVEAU');
                            if (isNewborn) {
                                $('#newborn_alert_box').slideDown();
                                $('#badge_identity_lock').removeClass('bg-secondary text-white').addClass('bg-warning text-dark').html('<i class="fa-solid fa-baby me-1"></i> Nouveau-né : Identité modifiable (Sauf Sexe & Date Naiss.)');
                                $('#star_name, #star_prenom').show();
                                // Champs modifiables pour nouveau-né
                                $('#name_up, #prenom_up, #email_up, #num_cmu_up, #residence_habituelle_up').prop('readonly', false).css({'background-color': '#ffffff', 'cursor': 'text'});
                                // Sexe et Date de naissance restent verrouillés
                                $('#gender_up, #birth_date_up').prop('readonly', true).css({'background-color': '#f1f3f5', 'cursor': 'not-allowed'});
                                if (userName.toUpperCase().includes('NOUVEAU-NÉ DE ')) {
                                    var rawMother = userName.toUpperCase().replace('NOUVEAU-NÉ DE ', '').trim();
                                    $('#name_up').val(rawMother).attr('placeholder', 'Nom de famille (Ex: ' + rawMother + ')');
                                }
                            } else {
                                $('#newborn_alert_box').slideUp();
                                $('#badge_identity_lock').removeClass('bg-warning text-dark').addClass('bg-secondary text-white').html('<i class="fa-solid fa-lock me-1"></i> Identité verrouillée (Seul le numéro est modifiable)');
                                $('#star_name, #star_prenom').hide();
                                $('#name_up, #prenom_up, #email_up, #birth_date_up, #gender_up, #num_cmu_up, #residence_habituelle_up').prop('readonly', true).css({'background-color': '#f1f3f5', 'cursor': 'not-allowed'});
                            }

                            // Filtrer le service médical selon le sexe du patient
                            populateServices(patient.gender);

                            $('#update-form').slideDown();
                            $('html, body').animate({
                                scrollTop: $("#update-form").offset().top - 100
                            }, 500);
                        }
                    }
                });
            }

            function convertToUppercase() {
                var inputFull = document.getElementById('fullname');
                if (inputFull) inputFull.value = inputFull.value.toUpperCase();
                var inputName = document.getElementById('name_up');
                if (inputName) inputName.value = inputName.value.toUpperCase();
                var inputPrenom = document.getElementById('prenom_up');
                if (inputPrenom) inputPrenom.value = inputPrenom.value.toUpperCase();
            }
        </script>
    @endpush
@endsection