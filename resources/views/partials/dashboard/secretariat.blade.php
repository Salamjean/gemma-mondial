<style>
    .dashboard-kpi-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 20px;
        border: 1px solid #f1f5f9;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .dashboard-kpi-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    }
    .kpi-icon-box {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-right: 15px;
    }
    .big-action-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        padding: 28px;
        text-decoration: none !important;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.03);
        height: 100%;
        cursor: pointer;
    }
    .big-action-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 35px rgba(37, 99, 235, 0.12);
        border-color: #3b82f6;
    }
    .big-action-card .card-icon {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        margin-bottom: 20px;
        transition: transform 0.3s ease;
    }
    .big-action-card:hover .card-icon {
        transform: scale(1.1);
    }
    .big-action-card-primary .card-icon {
        background: #eff6ff;
        color: #2563eb;
    }
    .big-action-card-success .card-icon {
        background: #ecfdf5;
        color: #059669;
    }
    .big-action-card-info .card-icon {
        background: #f0f9ff;
        color: #0284c7;
    }
    .big-action-card-warning .card-icon {
        background: #fffbeb;
        color: #d97706;
    }
</style>

<!-- Section Statistiques KPI du Secrétariat -->
<div class="row mb-20 mb-md-25">
    <div class="col-12 col-sm-6 col-xl-3 mb-3">
        <div class="dashboard-kpi-card d-flex align-items-center">
            <div class="kpi-icon-box bg-primary-light text-primary">
                <i class="fa-solid fa-users"></i>
            </div>
            <div>
                <h3 class="fw-bold mb-0 text-dark">{{ $totalPatients ?? \App\Models\Patient::count() }}</h3>
                <span class="text-muted fs-13 fw-semibold">Total Patients Enregistrés</span>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3 mb-3">
        <div class="dashboard-kpi-card d-flex align-items-center">
            <div class="kpi-icon-box bg-success-light text-success">
                <i class="fa-solid fa-hospital-user"></i>
            </div>
            <div>
                <h3 class="fw-bold mb-0 text-dark">{{ $todayAdmissionsCount ?? 0 }}</h3>
                <span class="text-muted fs-13 fw-semibold">Admissions Aujourd'hui</span>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3 mb-3">
        <div class="dashboard-kpi-card d-flex align-items-center">
            <div class="kpi-icon-box bg-info-light text-info">
                <i class="fa-solid fa-user-plus"></i>
            </div>
            <div>
                <h3 class="fw-bold mb-0 text-dark">{{ $monthPatientsCount ?? 0 }}</h3>
                <span class="text-muted fs-13 fw-semibold">Inscrits Ce Mois</span>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3 mb-3">
        <div class="dashboard-kpi-card d-flex align-items-center">
            <div class="kpi-icon-box bg-warning-light text-warning">
                <i class="fa-solid fa-file-medical"></i>
            </div>
            <div>
                <h3 class="fw-bold mb-0 text-dark">{{ $totalAdmissionsCount ?? 0 }}</h3>
                <span class="text-muted fs-13 fw-semibold">Historique Admissions</span>
            </div>
        </div>
    </div>
</div>

<!-- Section Grandes Cartes d'Actions (Redirection au Clic) -->
<div class="row mb-25 mb-md-30">
    <!-- Carte 1 : Enregistrer un Nouveau Patient -->
    <div class="col-12 col-lg-6 mb-3 mb-lg-4">
        <a href="{{ route('secretariat.patient.create') }}" class="big-action-card big-action-card-primary">
            <div>
                <div class="d-flex align-items-center justify-content-between">
                    <div class="card-icon">
                        <i class="fa-solid fa-user-plus"></i>
                    </div>
                    <span class="badge bg-primary-light text-primary fw-bold px-3 py-2 rounded-pill fs-12">Action Rapide</span>
                </div>
                <h3 class="fw-bold text-dark mb-10 fs-20 fs-md-22">Enregistrer un Nouveau Patient</h3>
                <p class="text-muted mb-0 fs-14 fs-md-15">
                    Ouvrez un nouveau dossier médical pour un patient en renseignant son état civil, ses pièces justificatives et contacts d'urgence.
                </p>
            </div>
            <div class="mt-20 mt-md-25 d-flex align-items-center text-primary fw-bold fs-14 fs-md-15">
                <span>Créer un Dossier Patient</span>
                <i class="fa-solid fa-arrow-right ms-2"></i>
            </div>
        </a>
    </div>

    <!-- Carte 2 : Rechercher / Vérifier un Patient -->
    <div class="col-12 col-lg-6 mb-3 mb-lg-4">
        <a href="{{ route('secretariat.search_hospitalisation') }}" class="big-action-card big-action-card-success">
            <div>
                <div class="d-flex align-items-center justify-content-between">
                    <div class="card-icon">
                        <i class="fa-solid fa-magnifying-glass-location"></i>
                    </div>
                    <span class="badge bg-success-light text-success fw-bold px-3 py-2 rounded-pill fs-12">Page de Recherche</span>
                </div>
                <h3 class="fw-bold text-dark mb-10 fs-20 fs-md-22">Rechercher / Vérifier un Patient</h3>
                <p class="text-muted mb-0 fs-14 fs-md-15">
                    Accédez à la page dédiée de recherche pour consulter un dossier, vérifier le statut d'hospitalisation ou accéder à la fiche du patient.
                </p>
            </div>
            <div class="mt-20 mt-md-25 d-flex align-items-center text-success fw-bold fs-14 fs-md-15">
                <span>Accéder à la Recherche</span>
                <i class="fa-solid fa-arrow-right ms-2"></i>
            </div>
        </a>
    </div>
</div>

<!-- Longue Carte Centrèe : Registre des Patients & Disponibilités du Personnel du Jour -->
<div class="row mb-30">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-20 p-15 p-md-25 bg-white">
            <div class="row align-items-center g-4">

                <!-- Espace Gauche : Compteur & Actions Rapides -->
                <div class="col-lg-4 col-md-5 border-end pe-md-4">
                    <div class="p-20 rounded-16 bg-light text-center mb-20 border">
                        <span class="text-muted fs-12 uppercase fw-bold d-block mb-1">Personnel Disponible Aujourd'hui</span>
                        <h1 class="fw-bold text-primary display-4 mb-0">{{ count($todayAvailablePersonnel ?? []) }}</h1>
                        <span class="badge bg-success-light text-success fw-bold px-3 py-1 rounded-pill mt-2 fs-13">
                            <i class="fa-solid fa-circle me-1" style="font-size: 8px;"></i> De Garde / En Service
                        </span>
                    </div>

                    <div class="d-grid gap-2">
                        <a href="{{ route('secretariat.availabilities') }}" class="btn btn-warning fw-semibold rounded-12 p-12 text-start d-flex align-items-center justify-content-between shadow-sm">
                            <span><i class="fa-solid fa-calendar-days me-2"></i> Agenda & Planning Général</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        <a href="{{ route('secretariat.patient.list') }}" class="btn btn-info fw-semibold rounded-12 p-12 text-start d-flex align-items-center justify-content-between text-white shadow-sm">
                            <span><i class="fa-solid fa-folder-tree me-2"></i> Registre Complet des Patients</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <!-- Zone Droite : Liste du Personnel Disponible en Scroll Vertical -->
                <div class="col-lg-8 col-md-7 ps-md-4">
                    <div class="d-flex align-items-center justify-content-between mb-15">
                        <h4 class="fw-bold text-dark mb-0 fs-18">
                            <i class="fa-solid fa-user-doctor text-primary me-2"></i> Personnels Médicaux Disponibles Ce Jour
                        </h4>
                        <span class="text-muted fs-13"><i class="fa-solid fa-scroll me-1 text-info"></i> Défilement vertical</span>
                    </div>

                    <!-- Scroll Vertical Container -->
                    <div class="personnel-scroll-container" style="max-height: 250px; overflow-y: auto; padding-right: 5px;">
                        @if(isset($todayAvailablePersonnel) && count($todayAvailablePersonnel) > 0)
                            <div class="row g-2">
                                @foreach($todayAvailablePersonnel as $person)
                                    @php
                                        $roleName = strtolower($person['role'] ?? '');
                                        $isDoctor = str_contains($roleName, 'doctor') || str_contains($roleName, 'medecin');
                                        $isInfirmier = str_contains($roleName, 'infirmier');
                                        $badgeBg = $isDoctor ? 'bg-primary-light text-primary' : ($isInfirmier ? 'bg-success-light text-success' : 'bg-warning-light text-warning');
                                        $iconClass = $isDoctor ? 'fa-user-doctor text-primary' : ($isInfirmier ? 'fa-user-nurse text-success' : 'fa-user-gear text-warning');
                                    @endphp
                                    <div class="col-12">
                                        <div class="p-12 border rounded-12 bg-light d-flex align-items-center justify-content-between hover-shadow transition-all">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-circle-sm me-3 d-flex align-items-center justify-content-center rounded-circle bg-white shadow-sm" style="width: 42px; height: 42px; font-size: 18px;">
                                                    <i class="fa-solid {{ $iconClass }}"></i>
                                                </div>
                                                <div>
                                                    <h5 class="fw-bold text-dark mb-1 fs-15">{{ $person['name'] }}</h5>
                                                    <span class="badge {{ $badgeBg }} fw-semibold fs-12">{{ ucfirst($person['role']) }}</span>
                                                </div>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-white text-dark border fw-bold px-3 py-1 rounded-pill d-block mb-1 fs-13">
                                                    <i class="fa-regular fa-clock me-1 text-primary"></i> {{ $person['hour_start'] }} - {{ $person['hour_end'] }}
                                                </span>
                                                <span class="text-muted fs-12 fw-semibold"><i class="fa-solid fa-phone me-1 text-success"></i> {{ $person['telephone'] }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="p-30 text-center text-muted bg-light rounded-16">
                                <i class="fa-solid fa-user-clock fs-32 mb-10 text-muted d-block"></i>
                                <span class="fw-semibold fs-15">Aucun membre du personnel enregistré comme disponible aujourd'hui.</span>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Modal Recherche & Affectation Directe Patient -->
<div class="modal fade" id="searchPatientDashboardModal" tabindex="-1" aria-labelledby="searchPatientDashboardModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-20">
            <div class="modal-header border-0 bg-light p-20 rounded-top-20">
                <h4 class="modal-title fw-bold text-dark" id="searchPatientDashboardModalLabel">
                    <i class="fa-solid fa-magnifying-glass text-primary me-2"></i> Rechercher un Patient & Effectuer une Affectation
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-25" style="max-height: 80vh; overflow-y: auto;">
                
                <!-- Formulaire de recherche -->
                <div class="p-15 p-md-20 bg-light rounded-16 mb-20 border">
                    <div class="row g-2 g-md-3">
                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="form-label fw-bold text-dark fs-13">N° de Téléphone</label>
                            <input type="search" class="form-control h-45" min="10" max="10" autofocus
                                data-inputmask="'mask': ['9999999999', '99 99 99 99 99']" data-mask=""
                                id="no_telephone" name="no_telephone" placeholder="Ex: 0707000000">
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="form-label fw-bold text-dark fs-13">N° Matricule / CMU (Sécurité Sociale)</label>
                            <input type="search" class="form-control h-45"
                                id="num_cmu" name="num_cmu" placeholder="Ex: 12345678901">
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="form-label fw-bold text-dark fs-13">Nom & Prénom(s)</label>
                            <input type="search" name="fullname" id="fullname" placeholder="Nom et Prénom(s)"
                                class="form-control h-45" oninput="convertToUppercase()">
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="form-label fw-bold text-dark fs-13">Date de Naissance</label>
                            <div class="input-group">
                                <input type="text" name="birth_date" id="birth_date" class="form-control h-45"
                                    data-inputmask="'alias': 'dd/mm/yyyy'" data-mask="" placeholder="dd/mm/yyyy">
                                <button type="button" id="search-button" class="btn btn-primary h-45 px-15 px-md-20 font-bold">
                                    <i class="fa-solid fa-search me-1"></i> <span class="d-none d-sm-inline">Rechercher</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="resultat-recherche-patient"></div>

        <div id="update-form" style="display: none;">
            
            <div class="container-fluid px-0">
                <form id="editPatient">
                    @csrf
                    <input type="hidden" name="id" id="patient_id" />
                    <div class="mont-aff border-dark p-15 rounded-10 text-center">
                        <label class="title mb-2 fs-15 fw-bold">Montant à payer à la Caisse</label>
                        <h3 class="box-title mb-0">
                            <input type="hidden" class="form-control" name="montant" id="montant_up">
                            <b id="prix_up" class="text-danger"> 0 Frs CFA</b>
                        </h3>
                    </div>
                    <br />
                    <!-- Step 1 -->
                    <div class="box bb-3 border-warning p-15 p-md-25 bg-color">
                        <div class="box-body ribbon-box">
                            <div class="ribbon ribbon-dark rounded5">Données sur le Patient</div>
                            <br /><br />
                            <div class="box bb-3 border-danger p-10">
                                <div class="row g-2 g-md-3">
                                    <div class="col-12 col-sm-6 col-md-3">
                                        <div class="form-group">
                                            <label for="name" class="form-label"> <b>Nom : </b> <span
                                                    class="danger">*</span> </label>
                                            <div class="input-group mb-3">
                                                <span class="input-group-text"><i class="ti-user"></i></span>
                                                <input type="text" name="name_up" class="form-control"
                                                    placeholder="Nom" id="name_up" oninput="convertToUppercase()">
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-5">
                                        <div class="form-group">
                                            <label for="prenom" class="form-label"> <b>Prénom(s) : </b> <span
                                                    class="danger">*</span> </label>
                                            <div class="input-group mb-3">
                                                <span class="input-group-text"><i class="ti-user"></i></span>
                                                <input type="text" name="prenom_up" class="form-control"
                                                    placeholder="Prénom(s)" id="prenom_up"
                                                    oninput="convertToUppercase()">
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-4">
                                        <div class="form-group">
                                            <label for="email" class="form-label"> <b>E-mail : </b> </label>
                                            <div class="input-group mb-3">
                                                <span class="input-group-text"><i class="ti-email"></i></span>
                                                <input type="email" name="email_up" class="form-control"
                                                    id="email_up" placeholder="Email">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row g-2 g-md-3">
                                    <div class="col-6 col-sm-3 col-md-2">
                                        <div class="form-group">
                                            <label for="gender" class="form-label"> <b>Sexe : </b> <span
                                                    class="danger">*</span>
                                            </label>
                                            <input class="form-control" id="gender_up" name="gender_up" readonly />
                                        </div>
                                    </div>
                                    <div class="col-6 col-sm-4 col-md-4">
                                        <div class="form-group">
                                            <label for="birth_date" class="form-label"> <b>Date de naissance : <span
                                                        class="danger">*</span></b>
                                            </label>
                                            <div class="input-group">
                                                <div class="input-group-addon">
                                                    <i class="fa fa-calendar"></i>
                                                </div>
                                                <input type="text" name="birth_date_up" id="birth_date_up"
                                                    class="form-control" data-inputmask="'alias': 'dd/mm/yyyy'"
                                                    data-mask="">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-5 col-md-3">
                                        <div class="form-group">
                                            <label for="telephone" class="form-label"> <b>Téléphone : </b> <span
                                                    class="danger">*</span> </label>
                                            <div class="input-group mb-3">
                                                <span class="input-group-text"><i class="fa fa-phone"></i></span>
                                                <input type="text" name="telephone" id="telephone"
                                                    class="form-control" placeholder="+225 0101010101" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-3">
                                        <div class="form-group">
                                            <label for="contact2_up" class="form-label"> <b>N° Téléphone 2 : </b> </label>
                                            <div class="input-group mb-3">
                                                <span class="input-group-text"><i class="fa fa-phone"></i></span>
                                                <input type="text" name="contact2" id="contact2_up"
                                                    class="form-control" placeholder="+225 0707000000">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row g-2 g-md-3">
                                    <div class="col-12 col-sm-6 col-md-4">
                                        <div class="form-group">
                                            <label for="lieu_de_naissance" class="form-label"> <b>Lieu de naissance :
                                                    <span class="danger">*</span></b> </label>
                                            <div class="input-group mb-3">
                                                <span class="input-group-text"><i
                                                        class="fa-solid fa-location-dot"></i></span>
                                                <input type="text" class="form-control" name="lieu_naissance_up"
                                                    id="lieu_naissance_up" placeholder="Lieu de naissance">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-4">
                                        <div class="form-group">
                                            <label for="residence_habituelle" class="form-label"> <b>Lieu de résidence
                                                    habituelle : <span class="danger">*</span></b> </label>
                                            <div class="input-group mb-3">
                                                <select class="form-control select2" name="residence_habituelle_up"
                                                    id="residence_habituelle_up" style="width: 100%"></select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-4">
                                        <div class="form-group">
                                            <label for="residence_actuelle" class="form-label"> <b>Lieu de résidence
                                                    actuelle : </b> <span class="danger">*</span> </label>
                                            <div class="input-group mb-3">
                                                <select class="form-control select2" id="residence_actuelle_up"
                                                    name="residence_actuelle_up" style="width: 100%"></select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="box-body ribbon-box">
                            <div class="ribbon ribbon-danger rounded5">Renseignements Administratifs du Patient</div>
                            <br /><br /><br />
                            <div class="box bb-3 border-info p-10">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="situation_matrimoniale" class="form-label"> <b> Situation
                                                    Matrimoniale: </b> <span class="danger">*</span></label>
                                            <select class="form-select" id="situation_matrimoniale_up"
                                                name="situation_matrimoniale_up">
                                                <option value="" selected disabled>Selectionner</option>
                                                <option value="celibataire">Celibataire</option>
                                                <option value="marie(e)">Marié(e)</option>
                                                <option value="divorce(e)">Divorcé(e)</option>
                                                <option value="Concubinage">Concubinage</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="pays" class="form-label"> <b> Pays de naissance: </b>
                                                <span class="danger">*</span></label>
                                            <input type="text" class="form-control" id="pays_up"
                                                name="pays_up" />
                                        </div>
                                    </div>
                                    <div class="col-md-4" id="precision_up">
                                        <div class="form-group">
                                            <label for="autre_pays" class="form-label"> <b>Precisez le pays : </b>
                                                <span class="danger">*</span> </label>
                                            <select name="autre_pays_up" id="autre_pays_up"
                                                class="form-control select2" style="width: 100%"> </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="profession_up" class="form-label"> <b>Profession: </b>
                                            </label>
                                            <select class="form-control select2" name="profession_up"
                                                id="profession_up" style="width: 100%">
                                                <option value="" selected disabled>Selectionner</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="nbre_enfant_up" class="form-label"> <b>Nombre d'enfant: </b>
                                            </label>
                                            <select class="form-select" name="nbre_enfant_up" id="nbre_enfant_up">
                                                <option value="" selected disabled>Selectionner</option>
                                                <option value="0">0</option>
                                                <option value="1">1</option>
                                                <option value="2">2</option>
                                                <option value="3">3</option>
                                                <option value="4">4</option>
                                                <option value="5">5</option>
                                                <option value="6">6</option>
                                                <option value="7">7</option>
                                                <option value="8">8</option>
                                                <option value="9">9</option>
                                                <option value="10">10</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <br />
                                <div class="row mb-10">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="type_piece_up" class="form-label"> <b>Type de pièce
                                                    d'identité: </b>
                                                <span class="danger">*</span></label>
                                            <select class="form-select" id="type_piece_up" name="type_piece_up">
                                                <option value="" disabled selected>Selectionner</option>
                                                <option value="CNI">CNI (Carte d'Identité Nationale)</option>
                                                <option value="Attestation identite">Attestation d'Identité</option>
                                                <option value="Passeport">Passeport</option>
                                                <option value="Carte consulaire">Carte Consulaire</option>
                                                <option value="Permis de conduire">Permis de conduire</option>
                                                <option value="Pas de pièce">Pas de pièce</option>
                                                <option value="Autre">Autre</option>
                                            </select>

                                        </div>
                                    </div>
                                    <div class="col-md-6" id="no_piece">
                                        <div class="form-group">
                                            <label for="numero_identite" class="form-label"> <b>N° Pièce d'identité:
                                                </b>
                                            </label>
                                            <input type="text" class="form-control" name="numero_identite_up"
                                                id="numero_identite_up" placeholder="CI12899312AP002">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="nom_personne_cas_urgence" class="form-label"> <b>Nom & Prénom
                                                    en cas
                                                    d'urgence : </b></label>
                                            <input type="text" class="form-control"
                                                name="nom_personne_cas_urgence_up" id="nom_personne_cas_urgence_up">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="telephone_personne_cas_urgence" class="form-label">
                                                <b>Téléphone en
                                                    cas d'urgence : </b></label>
                                            <input type="text" class="form-control"
                                                name="telephone_personne_cas_urgence_up"
                                                id="telephone_personne_cas_urgence_up">

                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="lien_personne_cas_urgence" class="form-label"> <b>Lien
                                                    personne en cas
                                                    d'urgence: </b></label>
                                            <input type="text" class="form-control"
                                                name="lien_personne_cas_urgence_up" id="lien_personne_cas_urgence_up">

                                        </div>
                                    </div>
                                </div>
                                <br />
                            </div>
                        </div>
                        <!-- Step 3 -->
                        <div class="row mt-20" id="questAddUp">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <div class="form-group">
                                        <label for="fonction" class="form-label"> <b>Voulez-vous affecter le Patient:
                                            </b> </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="form-group">
                                        <div class="c-inputs-stacked" id="admission_patient_up">
                                            <input type="radio" id="AdU01" value="Oui"
                                                name="admission_patient_up">
                                            <label for="AdU01" class="me-30">Oui</label>
                                            <input type="radio" id="AdU02" value="Non"
                                                name="admission_patient_up">
                                            <label for="AdU02" class="me-30">Non</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="admissionFormUp">
                            <div class="box-body ribbon-box">
                                <div class="ribbon ribbon-info rounded5">Affectation du patient</div>
                                <br /><br /><br />
                                <div class="box bb-3 border-dark p-10">
                                    <div class="row">
                                        <div class="col-12">
                                            <!-- /.box-header -->
                                            <div class="box-body">
                                                <input type="hidden" name="type_admission_id"
                                                    value="Consultation" />
                                                <div class="box-body">
                                                    <div class="row">
                                                        <div class="col-md-3 service-field-dash" id="col_service_dash">
                                                            <div class="form-group">
                                                                <label for="service_id" class="form-label fw-bold">
                                                                    Service : <span class="danger">*</span> </label>
                                                                <select class="form-select" id="service_id_up"
                                                                    name="service_id"> </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3 service-field-dash" id="col_prestation_dash">
                                                            <div class="form-group">
                                                                <label for="prestation_service_id_up"
                                                                    class="form-label fw-bold">Prestation(s) de service :
                                                                    <span class="danger">*</span> </label>
                                                                <select class="form-select select2"
                                                                    id="prestation_service_id_up"
                                                                    name="prestation_service_id[]" multiple="multiple"
                                                                    data-placeholder="Sélectionner une ou plusieurs prestations"
                                                                    style="width: 100%;"></select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3 service-field-dash" id="col_infirmier_dash">
                                                            <div class="form-group">
                                                                <label for="infirmier_id" class="form-label fw-bold">
                                                                    Infirmier : <span class="danger">*</span> </label>
                                                                <select class="form-select" id="infirmier_id_up"
                                                                    name="infirmier_id" style="width: 100%;" required>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3 service-field-dash" id="formDoctorUp">
                                                            <div class="form-group">
                                                                <label for="doctor_id" class="form-label fw-bold">
                                                                    Médecin en charge : <span class="danger text-danger" id="doctor_required_star_up">*</span></label>
                                                                <select class="form-select" id="doctor_id_up"
                                                                    name="doctor_id" style="width: 100%;" required> </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <div class="form-group">
                                                                    <label for="fonction" class="form-label"> <b>Mode
                                                                            d'entrée: </b> </label>
                                                                    <div class="c-inputs-stacked">
                                                                        <input type="radio" id="EU07"
                                                                            value="Venue lui même" name="mode_entree">
                                                                        <label for="EU07" class="me-30">Venue lui
                                                                            même</label>
                                                                        <input type="radio" id="EU06"
                                                                            value="Transféré d'un autre établissement"
                                                                            name="mode_entree">
                                                                        <label for="EU06" class="me-30">Transféré d'un autre
                                                                            établissement</label>
                                                                        <input type="radio" id="EU08"
                                                                            value="Évacué" name="mode_entree">
                                                                        <label for="EU08"
                                                                            class="me-30">Évacué</label>
                                                                        <input type="radio" id="EU09"
                                                                            value="Référé" name="mode_entree">
                                                                        <label for="EU09"
                                                                            class="me-30">Référé</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label for="motif_consultation"
                                                                    class="form-label fw-bold">Description de la visite
                                                                    ou du mal : <span class="danger">*</span></label>
                                                                <textarea class="form-control" id="motif_consultation" name="motif_consultation" placeholder="motif de consultation"
                                                                    rows="4" maxlength="150"></textarea>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Couverture / Assuré ou Non assuré -->
                                                    <div class="p-20 bg-light rounded-10 border mt-3 mb-2">
                                                        <input type="hidden" name="montant_normal" id="montant_normal_dash" value="0">
                                                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pb-15 border-bottom">
                                                            <label class="form-label fw-bold text-dark mb-0">
                                                                <i class="fa-solid fa-shield-halved text-primary me-2"></i>
                                                                Statut d'assurance du patient : <span class="danger">*</span>
                                                            </label>
                                                            <div class="d-flex flex-wrap gap-2">
                                                                <label for="statut_assure_dash" id="lbl_statut_assure_dash"
                                                                    class="btn btn-primary text-white rounded-10 px-3 py-2 fw-bold d-inline-flex align-items-center gap-2 mb-0 shadow-xs"
                                                                    style="cursor: pointer;">
                                                                    <input class="d-none" type="radio" name="statut_assurance"
                                                                        id="statut_assure_dash" value="assure" checked>
                                                                    <i class="fa-solid fa-circle-check" id="ico_statut_assure_dash"></i>
                                                                    <span>Assuré</span>
                                                                </label>
                                                                <label for="statut_non_assure_dash" id="lbl_statut_non_assure_dash"
                                                                    class="btn btn-outline-secondary rounded-10 px-3 py-2 fw-bold d-inline-flex align-items-center gap-2 mb-0"
                                                                    style="cursor: pointer;">
                                                                    <input class="d-none" type="radio" name="statut_assurance"
                                                                        id="statut_non_assure_dash" value="non_assure">
                                                                    <i class="fa-regular fa-circle" id="ico_statut_non_assure_dash"></i>
                                                                    <span>Non assuré</span>
                                                                </label>
                                                            </div>
                                                        </div>

                                                        <!-- Bloc Assuré -->
                                                        <div id="bloc_assure_dash" class="mt-3 pt-2 border-top">
                                                            <div class="row g-3">
                                                                <div class="col-md-6">
                                                                    <label for="type_assurance_id_dash" class="form-label fw-bold">
                                                                        Type d'assurance <span class="danger">*</span>
                                                                    </label>
                                                                    <select class="form-select" id="type_assurance_id_dash" name="type_assurance_id">
                                                                        <option value="">-- Sélectionner une assurance --</option>
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <label for="no_assurance_dash" class="form-label fw-bold">
                                                                        N° Carte / Police d'assurance
                                                                    </label>
                                                                    <input type="text" class="form-control" id="no_assurance_dash"
                                                                        name="no_assurance_admission" placeholder="Ex: POL-123456">
                                                                </div>
                                                            </div>
                                                            <!-- Sélection des actes couverts par l'assurance -->
                                                            <input type="hidden" name="has_assured_selection" id="has_assured_selection_dash" value="0">
                                                            <div id="bloc_actes_assurance_dash" class="mt-2 p-2 bg-white rounded border" style="display: none;">
                                                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2 pb-2 border-bottom">
                                                                    <div>
                                                                        <span class="fw-bold fs-13 text-dark">
                                                                            <i class="fa-solid fa-list-check text-primary me-1"></i>
                                                                            Actes pris en charge par l'assurance
                                                                        </span>
                                                                        <small class="text-muted d-block">Décochez les actes sur lesquels l'assurance ne s'applique pas</small>
                                                                    </div>
                                                                    <div class="d-flex gap-1">
                                                                        <button type="button" class="btn btn-xs btn-outline-primary" id="btn_check_all_actes_dash">Tout couvrir</button>
                                                                        <button type="button" class="btn btn-xs btn-outline-secondary" id="btn_uncheck_all_actes_dash">Aucun</button>
                                                                    </div>
                                                                </div>
                                                                <div id="actes_assurance_list_dash" class="row g-2"></div>
                                                            </div>
                                                            <div class="row g-2 mt-2 p-2 bg-white rounded border">
                                                                <div class="col-md-4">
                                                                    <small class="text-muted d-block">Montant total :</small>
                                                                    <strong id="assure_total_dash">0 Frs CFA</strong>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <small class="text-success d-block">Part assurance (<span id="assure_taux_dash">0</span>%<span id="assure_base_info_dash"></span>) :</small>
                                                                    <strong class="text-success" id="assure_part_dash">- 0 Frs CFA</strong>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <small class="text-primary d-block">À payer par le patient (caisse) :</small>
                                                                    <strong class="text-danger fs-16" id="assure_net_dash">0 Frs CFA</strong>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- Bloc Non Assuré -->
                                                        <div id="bloc_non_assure_dash" class="mt-3 pt-2 border-top" style="display: none;">
                                                            <div class="row g-3 align-items-end">
                                                                <div class="col-md-4">
                                                                    <small class="text-muted d-block">Montant total (avant réduction) :</small>
                                                                    <div class="fw-bold fs-16 text-dark" id="non_assure_total_dash">0 Frs CFA</div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <label for="montant_reduit_dash" class="form-label fw-bold mb-1">
                                                                        Montant après réduction <span class="text-muted fw-normal">(optionnel)</span>
                                                                    </label>
                                                                    <input type="number" min="0" step="1" class="form-control"
                                                                        id="montant_reduit_dash" name="montant_reduit"
                                                                        placeholder="Laisser vide si aucune réduction">
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <small class="text-primary d-block">Montant à payer à la caisse :</small>
                                                                    <div class="fw-bold fs-16 text-danger" id="non_assure_net_dash">0 Frs CFA</div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="box-footer">
                            <div class="float-end">
                                <button type="button" class="btn btn-warning me-1">
                                    <i class="ti-trash"></i> Annuler
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="ti-save-alt"></i> Mettre à jour
                                </button>
                            </div>
                        </div>
                    </div>
            </div>
            <div class="modal-footer border-0 bg-light rounded-bottom-20">
                <button type="button" class="btn btn-secondary px-20 rounded-10 fw-semibold" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('assets/src/js/secretariat.js') }}"></script>
<style>
    .f-right {
        float: right;
    }

    .p-search {
        background-image: url("{{ asset('assets/images/bg/bg-search.png') }}");
        border-radius: 10px;
        margin: 10px auto;
    }

    .btn-submit {
        float: right;
    }

    .select2-selection {
        height: 34px !important;
        width: 100%;
    }
</style>
<script>
    const serviceIdUp = document.getElementById("service_id_up");
    const formDoctorUp = document.getElementById("formDoctorUp");
    if (formDoctorUp) formDoctorUp.style.display = "block";

    function checkDoctorVisibilityUp(val) {
        if (!formDoctorUp) return;
        var s = (val || '').toString().toLowerCase();
        if (s.includes('infirmier') || s.includes('soin') || s === '4') {
            formDoctorUp.style.display = "none";
            $('#doctor_id_up').prop('required', false).val('');
            $('.service-field-dash:not(#formDoctorUp)').removeClass('col-md-3').addClass('col-md-4');
        } else {
            formDoctorUp.style.display = "block";
            $('#doctor_id_up').prop('required', true);
            $('.service-field-dash').removeClass('col-md-4').addClass('col-md-3');
        }
    }

    if (serviceIdUp) {
        serviceIdUp.addEventListener("change", function(e) {
            checkDoctorVisibilityUp(serviceIdUp.value);
        });
    }
    // pays
    const countryUp = document.getElementById("pays_up")
    const precisionUp = document.getElementById("precision_up")
    precisionUp.style.display = "none";
    document.getElementById('autre_pays_up').value = "Côte d'Ivoire";

    countryUp.addEventListener("change", function(e) {
        if (countryUp.value == 'autre') {
            precisionUp.style.display = "block";
            document.getElementById('autre_pays_up').value = "";

        } else {
            precisionUp.style.display = "none";
            document.getElementById('autre_pays_up').value = "Côte d'Ivoire";

        }

    });
    /** validation patient **/
    const admAddUp = document.querySelectorAll('input[type=radio][name="admission_patient_up"]');
    const admissionFormUp = document.getElementById('admissionFormUp')

    admissionFormUp.style.display = 'none';

    Array.prototype.forEach.call(admAddUp, function(radio) {
        radio.addEventListener('change', changeHandlerAMUp);
    });

    function changeHandlerAMUp(event) {
        if (this.value == 'Oui') {
            admissionFormUp.style.display = 'block';
        } else {
            admissionFormUp.style.display = 'none';
        }
    }

    const addPatient = document.getElementById('addPatient');
    const updateForm = document.getElementById('update-form');
    const resultatSearch = document.getElementById('resultat-recherche-patient');

    updateForm.style.display = 'none';

    $(document).ready(function() {
        $('#search-button').click(function() {
            var telephone = $('#no_telephone').val();
            var fullname = $('#fullname').val();
            var birth_date = $('#birth_date').val();
            //console.log(birth_date);
            if (telephone.length == '' && fullname.length == '' && birth_date.length == '') {
                Swal.fire({
                    text: " Saisissez une valeur de recherche svp !",
                    icon: "error",
                    button: "ok",
                });
                return false;
            }
            $.ajax({
                url: "{{ route('secretariat.searchPatients') }}",
                method: 'GET',
                data: {
                    telephone: telephone,
                    fullname: fullname,
                    birth_date: birth_date
                },
                success: function(response) {
                    var patients = response.patients;

                    if (patients.length) {
                        Swal.fire({
                            text: "" + patients.length + " Patient(s) trouvé(s) . ",
                            icon: "success",
                            button: "ok",
                        });
                        if (patients.length > 1 || (patients.length === 1 && patients[0].is_deceased)) {
                            // Afficher la liste des patients trouvés
                            var html = '<h2>Resultat de recherche</h2>';
                            html +=
                                '<div class="box"><div class="table-responsive p-10"> <table id="example" class="table table-striped align-middle"> <thead class="bg-dark text-white"> <tr> <th class="text-center" style="border-radius: 5px"><span class="badge fw-bold fs-14">N° Dossier médical</span></th>  <th class="text-center" style="border-radius: 5px"><span class="badge fw-bold fs-14">Nom & prénom(s)</span></th> <th class="text-center" style="border-radius: 5px"><span class="badge fw-bold fs-14">Date de naissance</span></th> <th class="text-center" style="border-radius: 5px"><span class="badge fw-bold fs-14">N° téléphone</span></th>  <th class="text-center" style="border-radius: 5px"><span class="badge fw-bold fs-14">Sexe</span></th> <th class="text-center" style="border-radius: 5px"><span class="badge fw-bold fs-14">Actions</span></th></tr> </thead> <tbody id="tableBody" style="border-radius: 10px">';
                            for (var i = 0; i < patients.length; i++) {
                                var p = patients[i];
                                var isDec = !!p.is_deceased;
                                var pFullName = ((p.user && p.user.name ? p.user.name : '') + ' ' + (p.user && p.user.prenom ? p.user.prenom : '')).trim();
                                html += '<tr class="' + (isDec ? 'table-danger' : '') + '">';
                                html +=
                                    '<td class="text-center"><span class="badge text-dark fw-bold fs-14"> ' +
                                    (p.code_patient || '-') + '</span></td>';
                                html +=
                                    '<td class="text-center"><span class="badge text-dark fw-bold fs-14"> ' +
                                    pFullName + (isDec ? ' <span class="badge bg-danger text-white ms-1"><i class="fa-solid fa-skull-crossbones me-1"></i>DÉCÉDÉ</span>' : '') +
                                    '</span></td>';
                                html +=
                                    '<td class="text-center"><span class="badge text-dark fw-bold fs-14"> ' +
                                    (p.birth_date || '-') + '</span></td>';
                                html +=
                                    '<td class="text-center"><span class="badge text-dark fw-bold fs-14"> ' +
                                    (p.telephone || '-') + '</span></td>';
                                html +=
                                    '<td class="text-center"><span class="badge text-dark fw-bold fs-14"> ' +
                                    (p.gender || '-') + '</span></td>';
                                var ficheUrl = "{{ route('secretariat.patient.detail', ':id') }}".replace(':id', p.id);
                                html += '<td class="text-center text-nowrap">';
                                if (isDec) {
                                    var safeName = pFullName.replace(/'/g, "\\'");
                                    html += '<button type="button" class="btn btn-sm btn-danger me-2 fw-semibold" onclick="alertPatientDecede(\'' + safeName + '\', \'' + (p.deces_date || '') + '\', \'' + (p.deces_lieu || '') + '\')"><i class="fa-solid fa-ban me-1"></i>Décédé</button>';
                                } else {
                                    html += '<a href="#" class="btn btn-sm btn-primary me-2 fw-semibold" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Sélectionner" onclick="showUpdateForm(' +
                                        p.id +
                                        ')"><i class="fa-solid fa-pen-to-square me-1"></i>Sélectionner</a>';
                                }
                                html += '<a href="' + ficheUrl + '" class="btn btn-sm btn-info text-white fw-semibold shadow-sm" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Fiche"><i class="fa-solid fa-id-card-clip me-1"></i>Fiche</a>';
                                html += '</td>';

                                html += '</tr>';
                            }
                            html += '</tbody></table></div></div>';
                            $('#resultat-recherche-patient').html(html);
                            addPatient.style.display = 'none';
                            if (patients.length === 1 && patients[0].is_deceased) {
                                var p0 = patients[0];
                                var p0Name = ((p0.user && p0.user.name ? p0.user.name : '') + ' ' + (p0.user && p0.user.prenom ? p0.user.prenom : '')).trim();
                                alertPatientDecede(p0Name, p0.deces_date, p0.deces_lieu);
                            }

                        } else if (patients.length === 1) {
                            var patient = patients[0];
                            var userName = (patient.user && patient.user.name) ? patient.user.name : '';
                            var userPrenom = (patient.user && patient.user.prenom) ? patient.user.prenom : '';
                            var userEmail = (patient.user && patient.user.email) ? patient.user.email : '';
                            var resHabituelleName = (patient.residence_habituelle && patient.residence_habituelle.name) ? patient.residence_habituelle.name : '';
                            var resActuelleName = (patient.residence_actuelle && patient.residence_actuelle.name) ? patient.residence_actuelle.name : '';
                            var lieuNaissanceName = (patient.lieu_naissance && patient.lieu_naissance.name) ? patient.lieu_naissance.name : '';

                            // Remplir le formulaire avec les informations du patient
                            $('#patient_id').val(patient.id);
                            $('#name_up').val(userName);
                            $('#prenom_up').val(userPrenom);
                            $('#pays_up').val(patient.country || '');
                            $('#email_up').val(userEmail);
                            $('#code_patient').val(patient.code_patient || '');
                            $('#birth_date_up').val(patient.birth_date || '');
                            $('#numero_identite_up').val(patient.numero_identite || '');
                            $('#gender_up').val(patient.gender || '');
                            $('#telephone').val(patient.telephone || '');
                            $('#contact2_up').val(patient.contact2 || '');
                            $('#profession_up').val(patient.profession || '');
                            $('#type_piece_up').val(patient.type_piece || '');
                            $('#residence_habituelle_up').val(resHabituelleName);
                            $('#residence_actuelle_up').val(resActuelleName);
                            $('#situation_matrimoniale_up').val(patient.situation_matrimoniale || '');
                            $('#address_up').val(patient.address || '');
                            $('#lieu_naissance_up').val(lieuNaissanceName);
                            $('#nbre_enfant_up').val(patient.nbre_enfant || '');
                            $('#nom_personne_cas_urgence_up').val(patient.nom_personne_cas_urgence || '');
                            $('#telephone_personne_cas_urgence_up').val(patient.telephone_personne_cas_urgence || '');
                            $('#lien_personne_cas_urgence_up').val(patient.lien_personne_cas_urgence || '');

                            // Champs modifiable //
                            $('#residence_actuelle_up').prop('readonly', false);
                            $('#residence_habituelle_up').prop('readonly', false);
                            $('#contact2_up').prop('readonly', false);

                            // Champs d'identité non modifiables (lecture seule)
                            $('#birth_date_up').prop('readonly', true);
                            $('#name_up').prop('readonly', true);
                            $('#prenom_up').prop('readonly', true);
                            $('#gender_up').prop('readonly', true);
                            $('#email_up').prop('readonly', true);

                            // Champs non modifiable //
                            $('#lieu_naissance_up').prop('readonly', true);
                            $('#pays_up').prop('readonly', true);

                            //Champs select //
                            $('#residence_habituelle_up option').each(function() {
                                if (resHabituelleName && $(this).val() === resHabituelleName) {
                                    $(this).prop('selected', true);
                                }
                            });
                            $('#residence_actuelle_up option').each(function() {
                                if (resActuelleName && $(this).val() === resActuelleName) {
                                    $(this).prop('selected', true);
                                }
                            });
                            $('#profession_up option').each(function() {
                                if ($(this).val() === patient.profession) {
                                    $(this).prop('selected', true);
                                }
                            });

                            $('#type_piece_up option').each(function() {
                                if ($(this).val() === patient.type_piece) {
                                    $(this).prop('selected', true);
                                }
                            });
                            $('#situation_matrimoniale_up option').each(function() {
                                if ($(this).val() === patient.situation_matrimoniale) {
                                    $(this).prop('selected', true);
                                }
                            });

                            //champs radio button
                            $('#en_cours_de_scolarisation_up input[type="radio"]').each(function() {
                                if ($(this).val() === patient.en_cours_de_scolarisation) {
                                    $(this).prop('checked', true);
                                }
                            });
                            $('#tranche_age_up input[type="radio"]').each(function() {
                                if ($(this).val() === patient.tranche_age) {
                                    $(this).prop('checked', true);
                                }
                            });

                            $('#tabac_up input[type="radio"]').each(function() {
                                if ($(this).val() === patient.tabac) {
                                    $(this).prop('checked', true);
                                }
                            });
                            $('#alcool_up input[type="radio"]').each(function() {
                                if ($(this).val() === patient.alcool) {
                                    $(this).prop('checked', true);
                                }
                            });
                            $('#group_sanguin_up input[type="radio"]').each(function() {
                                if ($(this).val() === patient.group_sanguin) {
                                    $(this).prop('checked', true);
                                }
                            });

                            $('#type_population_up input[type="radio"]').each(function() {
                                if ($(this).val() === patient.type_population) {
                                    $(this).prop('checked', true);
                                    if ($(this).val() === 'autrePopulUp') {
                                        if (typeof autrePopulInputUp !== 'undefined' && autrePopulInputUp) {
                                            autrePopulInputUp.style.display = 'block';
                                        }
                                    } else {
                                        if (typeof autrePopulInputUp !== 'undefined' && autrePopulInputUp) {
                                            autrePopulInputUp.style.display = 'none';
                                        }
                                    }
                                }
                            });
                            resultatSearch.style.display = 'block';
                            updateForm.style.display = 'block';
                            addPatient.style.display = 'none';
                        } else {
                            Swal.fire({
                                text: "Aucun patient trouvé",
                                icon: "error",
                                button: "ok",
                            });

                        }
                    } else {
                        Swal.fire({
                            text: "Aucun patient trouvé",
                            icon: "error",
                            button: "ok",
                        });
                        resultatSearch.style.display = 'none';
                        updateForm.style.display = 'none';
                        addPatient.style.display = 'none';
                    }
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

    function showUpdateForm(patientId) {
        // Fetch patient details using AJAX and populate the update form
        $.ajax({
            url: "{{ route('secretariat.patient.showpatient', ['id' => ':id']) }}".replace(':id', patientId),
            method: 'GET',
            data: {
                patient_id: patientId
            },
            success: function(response) {
                var patient = response.patient;
                if (patient && patient.is_deceased) {
                    var pFullName = ((patient.user && patient.user.name ? patient.user.name : '') + ' ' + (patient.user && patient.user.prenom ? patient.user.prenom : '')).trim();
                    alertPatientDecede(pFullName, patient.deces_date, patient.deces_lieu);
                    return;
                }
                var userName = (patient.user && patient.user.name) ? patient.user.name : '';
                var userPrenom = (patient.user && patient.user.prenom) ? patient.user.prenom : '';
                var userEmail = (patient.user && patient.user.email) ? patient.user.email : '';
                var resHabituelleName = (patient.residence_habituelle && patient.residence_habituelle.name) ? patient.residence_habituelle.name : '';
                var resActuelleName = (patient.residence_actuelle && patient.residence_actuelle.name) ? patient.residence_actuelle.name : '';
                var lieuNaissanceName = (patient.lieu_naissance && patient.lieu_naissance.name) ? patient.lieu_naissance.name : '';

                $('#patient_id').val(patient.id);
                $('#name_up').val(userName);
                $('#prenom_up').val(userPrenom);
                $('#pays_up').val(patient.country || '');
                $('#email_up').val(userEmail);
                $('#code_patient').val(patient.code_patient || '');
                $('#birth_date_up').val(patient.birth_date || '');
                $('#numero_identite_up').val(patient.numero_identite || '');
                $('#gender_up').val(patient.gender || '');
                var tel = (patient.telephone || '').trim();
                if (tel && !tel.startsWith('+') && !tel.startsWith('00')) {
                    tel = '+225 ' + tel;
                }
                $('#telephone').val(tel);

                var tel2 = (patient.contact2 || '').trim();
                if (tel2 && !tel2.startsWith('+') && !tel2.startsWith('00')) {
                    tel2 = '+225 ' + tel2;
                }
                $('#contact2_up').val(tel2);

                $('#profession_up').val(patient.profession || '');
                $('#type_piece_up').val(patient.type_piece || '');
                $('#residence_habituelle_up').val(resHabituelleName);
                $('#residence_actuelle_up').val(resActuelleName);
                $('#temperature_up').val(patient.temperature || '');
                $('#situation_matrimoniale_up').val(patient.situation_matrimoniale || '');
                $('#address_up').val(patient.address || '');
                $('#lieu_naissance_up').val(lieuNaissanceName);
                $('#nbre_enfant_up').val(patient.nbre_enfant || '');
                $('#nom_personne_cas_urgence_up').val(patient.nom_personne_cas_urgence || '');
                $('#telephone_personne_cas_urgence_up').val(patient.telephone_personne_cas_urgence || '');
                $('#lien_personne_cas_urgence_up').val(patient.lien_personne_cas_urgence || '');

                // Champs modifiables //
                $('#telephone').prop('readonly', false);
                $('#contact2_up').prop('readonly', false);

                // Champs d'identité non modifiables (lecture seule)
                $('#birth_date_up').prop('readonly', true);
                $('#name_up').prop('readonly', true);
                $('#prenom_up').prop('readonly', true);
                $('#gender_up').prop('readonly', true);
                $('#email_up').prop('readonly', true);

                // Champs non modifiable //
                $('#lieu_naissance_up').prop('readonly', true);
                $('#pays_up').prop('readonly', true);

                //Champs select //
                $('#residence_habituelle_up option').each(function() {
                    if (resHabituelleName && $(this).val() === resHabituelleName) {
                        $(this).prop('selected', true);
                    }
                });
                $('#residence_actuelle_up option').each(function() {
                    if (resActuelleName && $(this).val() === resActuelleName) {
                        $(this).prop('selected', true);
                    }
                });
                $('#profession_up option').each(function() {
                    if ($(this).val() === patient.profession) {
                        $(this).prop('selected', true);
                    }
                });
                $('#type_piece_up option').each(function() {
                    if ($(this).val() === patient.type_piece) {
                        $(this).prop('selected', true);
                    }
                });
                $('#situation_matrimoniale_up option').each(function() {
                    if ($(this).val() === patient.situation_matrimoniale) {
                        $(this).prop('selected', true);
                    }
                });

                updateForm.style.display = 'block';
            }
        });
    }
    $('#editPatient').submit(function(e) {
        e.preventDefault();
        var statutAss = $(this).find('input[name="statut_assurance"]:checked').val();
        if (statutAss === 'assure' && !$('#type_assurance_id_dash').val()) {
            Swal.fire({
                icon: 'warning',
                title: 'Type d\'assurance requis',
                text: 'Veuillez sélectionner le type d\'assurance du patient avant de valider.',
                confirmButtonColor: '#005AEC'
            });
            $('#type_assurance_id_dash').focus();
            return;
        }
        var $btn = $(this).find('button[type="submit"]');
        var originalHtml = $btn.html();
        $btn.prop('disabled', true).addClass('opacity-75').html('<i class="fa fa-spinner fa-spin me-2"></i> Mise à jour en cours...');

        var formData = $(this).serialize();
        var patientId = $('#patient_id').val();

        $.ajax({
            url: "{{ route('secretariat.patient.updatepatient', ['id' => ':id']) }}".replace(':id',
                patientId),
            method: 'PUT',
            data: formData,
            success: function(response) {
                $btn.prop('disabled', false).removeClass('opacity-75').html(originalHtml);
                Swal.fire({
                    text: response.success,
                    icon: "success",
                    button: "ok",
                    confirmButtonColor: '#D7027B',
                    cancelButtonColor: '#005AEC',
                    showCancelButton: true,
                    cancelButtonText: "<a class='text-white' href='{{ route('secretariat.patient.list') }}'><i class='fa fa-eye'></i>&nbsp;Voir la liste</a>",
                    confirmButtonText: "<a class='text-white' href='{{ route('dashboard') }}'><i class='ti-save-alt'></i>&nbsp;Tableau de bord</a>",
                    reverseButtons: true,
                });
                $('#editPatient')[0].reset();
            },
            error: function(xhr) {
                $btn.prop('disabled', false).removeClass('opacity-75').html(originalHtml);
                var errors = xhr.responseJSON ? xhr.responseJSON.errors : {};
                for (var key in errors) {
                    var errorMessage = errors[key][0];
                    var inputElement = document.getElementById(key);
                    var inputElements = document.querySelectorAll(
                    '.form-control'); // Supposons que les IDs correspondent aux noms de champ

                    if (inputElement) {
                        var errorContainer = inputElement.closest(
                        '.form-group'); // Ajustez le sélecteur selon votre structure HTML
                        var errorSpan = document.createElement('span');
                        errorSpan.className = 'text-danger';
                        errorSpan.textContent = errorMessage;

                        if (errorMessage) {
                            errorContainer.appendChild(errorSpan);
                        }
                    }

                    var radioElements = document.querySelectorAll(
                    '.c-inputs-stacked'); // Sélectionnez tous les champs radio
                    radioElements.forEach(function(radioElement) {
                        radioElement.addEventListener('click', function() {
                            var errorContainer = radioElement.closest(
                            '.form-group');
                            var errorSpan = errorContainer.querySelector(
                                '.text-danger'
                                ); // Sélectionner l'élément span d'erreur existant

                            if (errorSpan) {
                                errorContainer.removeChild(
                                errorSpan); // Supprimer l'élément span d'erreur existant
                            }
                        });
                    });
                    var selectElements = document.querySelectorAll(
                    '.form-select'); // Sélectionnez tous les champs select
                    selectElements.forEach(function(selectElement) {
                        selectElement.addEventListener('click', function() {
                            var errorContainer = selectElement.closest(
                                '.form-group');
                            var errorSpan = errorContainer.querySelector(
                                '.text-danger'
                                ); // Sélectionner l'élément span d'erreur existant

                            if (errorSpan) {
                                errorContainer.removeChild(
                                errorSpan); // Supprimer l'élément span d'erreur existant
                            }
                        });
                    });

                    inputElements.forEach(function(inputElement) {
                        inputElement.addEventListener('click', function() {
                            var errorContainer = inputElement.closest(
                            '.form-group');
                            var errorSpan = errorContainer.querySelector(
                                '.text-danger'
                                ); // Sélectionner l'élément span d'erreur existant

                            if (errorSpan) {
                                errorContainer.removeChild(
                                errorSpan); // Supprimer l'élément span d'erreur existant
                            }
                        });

                        inputElement.addEventListener('input', function() {
                            var errorContainer = inputElement.closest(
                            '.form-group');
                            var errorSpan = errorContainer.querySelector(
                                '.text-danger'
                                ); // Sélectionner l'élément span d'erreur existant

                            if (errorSpan) {
                                errorContainer.removeChild(
                                errorSpan); // Supprimer l'élément span d'erreur existant
                            }
                        });
                    });
                }
                var errorMessage = '';
                for (var key in errors) {
                    errorMessage += errors[key][0] + '<br/>';
                }
                if (errors) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur de validation', // Corrected spelling here
                        html: '<div class="text-danger">' + errorMessage +
                        '</div>', // Added '+' operator here
                    });
                }
            }

        });
    });

/*  $(document).ready(function() {
        
        $("#seeForm").click(function() {
        $("#addPatient").show();
        
        });
    });  */


    $(document).ready(function() {
        function attachSelect2SearchDash($select, placeholderText) {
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
                dropdownParent: $('#searchPatientDashboardModal'),
                language: {
                    noResults: function () { return 'Aucun service trouvé'; }
                }
            });
            attachSelect2SearchDash($('#service_id_up'), 'Rechercher un service...');

            $('#prestation_service_id_up').select2({
                placeholder: 'Rechercher et sélectionner un ou plusieurs actes...',
                allowClear: true,
                closeOnSelect: false,
                width: '100%',
                minimumResultsForSearch: Infinity,
                dropdownParent: $('#searchPatientDashboardModal'),
                language: {
                    noResults: function () { return 'Aucun acte trouvé'; }
                }
            });
            attachSelect2SearchDash($('#prestation_service_id_up'), 'Rechercher un acte / prestation...');
        }

        // Charger les types d'assurance de l'hôpital
        $.ajax({
            url: "{{ route('secretariat.type_assurances') }}",
            method: 'GET',
            success: function(response) {
                var sel = $('#type_assurance_id_dash');
                sel.empty().append('<option value="">-- Sélectionner une assurance --</option>');
                if (Array.isArray(response)) {
                    $.each(response, function(i, item) {
                        var rawRed = parseFloat(item.reduction) || 0;
                        var pct = rawRed > 1 ? rawRed : Math.round(rawRed * 100);
                        var rate = rawRed > 1 ? (rawRed / 100) : rawRed;
                        sel.append('<option value="' + item.id + '" data-rate="' + rate + '" data-pct="' + pct + '">' + item.libelle + ' (' + pct + '% pris en charge)</option>');
                    });
                }
            }
        });

        var currentBaseTotalDash = 0;
        var checkedActesStateDash = {};

        function renderAssuredActesDash(items) {
            var $container = $('#actes_assurance_list_dash');
            var $bloc = $('#bloc_actes_assurance_dash');
            $container.empty();

            if (!items || items.length === 0) {
                $('#has_assured_selection_dash').val('0');
                $bloc.hide();
                return;
            }

            $('#has_assured_selection_dash').val('1');
            $.each(items, function (i, item) {
                var idStr = String(item.id);
                var isChecked = checkedActesStateDash.hasOwnProperty(idStr) ? checkedActesStateDash[idStr] : true;
                checkedActesStateDash[idStr] = isChecked;
                var safeLabel = $('<div>').text(item.label).html();
                var btnClass = isChecked ? 'bg-success text-white border-success' : 'bg-light text-secondary border';
                var btnHtml = isChecked
                    ? '<i class="fa-solid fa-shield-halved me-1"></i>Assuré'
                    : '<i class="fa-solid fa-xmark me-1"></i>Non assuré';
                var wrapBorder = isChecked ? 'border-success' : 'border-secondary-subtle';

                $container.append(
                    '<div class="col-12 col-sm-6 col-lg-3">' +
                        '<label class="d-flex align-items-center justify-content-between gap-2 px-2 py-1 rounded-10 border ' + wrapBorder + ' mb-0 bg-white shadow-xs acte-pill-dash" style="cursor:pointer; min-height:34px; transition:all 0.15s ease;">' +
                            '<input type="checkbox" class="d-none chk-acte-assure-dash" name="assured_prestation_ids[]" value="' + item.id + '" data-prix="' + item.prix + '"' + (isChecked ? ' checked' : '') + '>' +
                            '<span class="text-truncate fs-12 fw-semibold text-dark" title="' + safeLabel + '">' + safeLabel + '</span>' +
                            '<span class="d-inline-flex align-items-center gap-1 flex-shrink-0">' +
                                '<span class="fs-11 fw-bold text-muted">' + (parseFloat(item.prix) || 0).toLocaleString('fr-FR') + ' F</span>' +
                                '<span class="badge rounded-pill px-2 py-1 border acte-badge-dash ' + btnClass + '" style="font-size:10px; line-height:1;">' + btnHtml + '</span>' +
                            '</span>' +
                        '</label>' +
                    '</div>'
                );
            });
            $bloc.show();
        }

        function getAssuredBaseTotalDash() {
            var $checks = $('#actes_assurance_list_dash .chk-acte-assure-dash');
            if ($checks.length === 0) {
                return currentBaseTotalDash;
            }
            var sum = 0;
            $checks.filter(':checked').each(function () {
                sum += parseFloat($(this).data('prix')) || 0;
            });
            return sum;
        }

        $(document).on('change', '.chk-acte-assure-dash', function () {
            var idStr = String($(this).val());
            var checked = $(this).is(':checked');
            checkedActesStateDash[idStr] = checked;
            var $label = $(this).closest('label');
            var $badge = $label.find('.acte-badge-dash');
            if (checked) {
                $label.removeClass('border-secondary-subtle').addClass('border-success');
                $badge.removeClass('bg-light text-secondary').addClass('bg-success text-white border-success')
                    .html('<i class="fa-solid fa-shield-halved me-1"></i>Assuré');
            } else {
                $label.removeClass('border-success').addClass('border-secondary-subtle');
                $badge.removeClass('bg-success text-white border-success').addClass('bg-light text-secondary')
                    .html('<i class="fa-solid fa-xmark me-1"></i>Non assuré');
            }
            applyPricingDash(currentBaseTotalDash);
        });

        $('#btn_check_all_actes_dash').on('click', function () {
            $('#actes_assurance_list_dash .chk-acte-assure-dash').prop('checked', true).trigger('change');
        });

        $('#btn_uncheck_all_actes_dash').on('click', function () {
            $('#actes_assurance_list_dash .chk-acte-assure-dash').prop('checked', false).trigger('change');
        });

        function applyPricingDash(baseTotal) {
            currentBaseTotalDash = parseFloat(baseTotal) || 0;
            $('#montant_normal_dash').val(currentBaseTotalDash);
            $('#assure_total_dash').text(currentBaseTotalDash.toLocaleString('fr-FR') + ' Frs CFA');
            $('#non_assure_total_dash').text(currentBaseTotalDash.toLocaleString('fr-FR') + ' Frs CFA');

            if ($('#GRU05').is(':checked')) {
                $('#prix_up').text('0 Frs CFA (Gratuit GTC)');
                $('#montant_up').val(0);
                $('#assure_net_dash').text('0 Frs CFA (Gratuit GTC)');
                $('#non_assure_net_dash').text('0 Frs CFA (Gratuit GTC)');
                return;
            }

            var statut = $('#formUpdate input[name="statut_assurance"]:checked').val() || 'non_assure';
            if (statut === 'assure') {
                var opt = $('#type_assurance_id_dash').find('option:selected');
                var rate = parseFloat(opt.data('rate')) || 0;
                var pct = parseFloat(opt.data('pct')) || 0;
                var baseAssuree = getAssuredBaseTotalDash();
                var partAssurance = Math.round(baseAssuree * rate);
                var netPatient = Math.max(0, currentBaseTotalDash - partAssurance);

                $('#assure_taux_dash').text(pct);
                if (baseAssuree < currentBaseTotalDash && currentBaseTotalDash > 0) {
                    $('#assure_base_info_dash').text(' sur ' + baseAssuree.toLocaleString('fr-FR') + ' Frs CFA');
                } else {
                    $('#assure_base_info_dash').text('');
                }
                $('#assure_part_dash').text('- ' + partAssurance.toLocaleString('fr-FR') + ' Frs CFA');
                $('#assure_net_dash').text(netPatient.toLocaleString('fr-FR') + ' Frs CFA');
                $('#prix_up').text('À payer (patient) : ' + netPatient.toLocaleString('fr-FR') + ' Frs CFA');
                $('#montant_up').val(netPatient);
            } else {
                var rawReduit = $('#montant_reduit_dash').val();
                var hasReduit = rawReduit !== '' && rawReduit !== null && !isNaN(parseFloat(rawReduit)) && parseFloat(rawReduit) >= 0;
                var netPay = hasReduit ? parseFloat(rawReduit) : currentBaseTotalDash;

                $('#non_assure_net_dash').text(netPay.toLocaleString('fr-FR') + ' Frs CFA');
                $('#prix_up').text((hasReduit ? 'Montant réduit : ' : 'Prix global : ') + netPay.toLocaleString('fr-FR') + ' Frs CFA');
                $('#montant_up').val(netPay);
            }
        }

        function updateTotalPrestationsDash() {
            var selectedOptions = $('#prestation_service_id_up').find('option:selected');
            var selectedIds = $('#prestation_service_id_up').val() || [];
            if (!Array.isArray(selectedIds)) {
                selectedIds = selectedIds ? [selectedIds] : [];
            }

            if (selectedIds.length === 0) {
                renderAssuredActesDash([]);
                applyPricingDash(0);
                return;
            }

            var total = 0;
            var allHavePrice = true;
            var items = [];
            selectedOptions.each(function() {
                var p = $(this).data('prix');
                var cleanLabel = ($(this).text() || '').replace(/\s*\([^)]*(FCFA|Frs CFA)\)\s*$/i, '').trim();
                if (p === undefined || p === null || p === '') {
                    allHavePrice = false;
                } else {
                    var pv = parseFloat(p) || 0;
                    total += pv;
                    items.push({ id: $(this).val(), label: cleanLabel, prix: pv });
                }
            });

            if (allHavePrice) {
                renderAssuredActesDash(items);
                applyPricingDash(total);
            } else {
                $.ajax({
                    url: "{{ route('secretariat.prix_prestation') }}",
                    method: 'GET',
                    data: {
                        prestationServiceIds: selectedIds
                    },
                    success: function(response) {
                        var prix = parseFloat(response.prix) || 0;
                        var apiItems = Array.isArray(response.details)
                            ? response.details.map(function (d) { return { id: d.id, label: d.libelle, prix: parseFloat(d.prix) || 0 }; })
                            : [];
                        renderAssuredActesDash(apiItems);
                        applyPricingDash(prix);
                    },
                    error: function() {
                        $('#prix_up').text('Erreur lors de la récupération du prix.');
                    }
                });
            }
        }

        $('#formUpdate input[name="statut_assurance"]').on('change', function() {
            if ($(this).val() === 'assure') {
                $('#lbl_statut_assure_dash').removeClass('btn-outline-primary').addClass('btn-primary text-white shadow-xs');
                $('#ico_statut_assure_dash').removeClass('fa-regular fa-circle').addClass('fa-solid fa-circle-check');
                $('#lbl_statut_non_assure_dash').removeClass('btn-primary text-white shadow-xs').addClass('btn-outline-secondary');
                $('#ico_statut_non_assure_dash').removeClass('fa-solid fa-circle-check').addClass('fa-regular fa-circle');
                $('#bloc_assure_dash').slideDown(150);
                $('#bloc_non_assure_dash').slideUp(150);
                $('#montant_reduit_dash').val('');
            } else {
                $('#lbl_statut_non_assure_dash').removeClass('btn-outline-secondary').addClass('btn-primary text-white shadow-xs');
                $('#ico_statut_non_assure_dash').removeClass('fa-regular fa-circle').addClass('fa-solid fa-circle-check');
                $('#lbl_statut_assure_dash').removeClass('btn-primary text-white shadow-xs').addClass('btn-outline-primary');
                $('#ico_statut_assure_dash').removeClass('fa-solid fa-circle-check').addClass('fa-regular fa-circle');
                $('#bloc_assure_dash').slideUp(150);
                $('#bloc_non_assure_dash').slideDown(150);
                $('#type_assurance_id_dash').val('');
                $('#no_assurance_dash').val('');
            }
            applyPricingDash(currentBaseTotalDash);
        });

        $('#type_assurance_id_dash').on('change', function() {
            applyPricingDash(currentBaseTotalDash);
        });

        $('#montant_reduit_dash').on('input change', function() {
            applyPricingDash(currentBaseTotalDash);
        });

        $('#prestation_service_id_up').change(function() {
            var selectedIds = $(this).val() || [];
            if (!Array.isArray(selectedIds)) {
                selectedIds = selectedIds ? [selectedIds] : [];
            }
            var doctorlist = $('#doctor_id_up');
            doctorlist.empty();
            doctorlist.append('<option value="">Selectionner</option>');
            if (selectedIds.length > 0) {
                $.ajax({
                    url: '{{ route('secretariat.doctors', ':id') }}'.replace(':id', selectedIds.join(',')),
                    type: 'GET',
                    success: function(response) {
                        $.each(response, function(key, prestation) {
                            if (prestation.doctor && prestation.doctor.user) {
                                doctorlist.append('<option value="' + prestation.doctor.id + '">' + prestation.doctor.user.name + '</option>');
                            }
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
            }
            updateTotalPrestationsDash();
        });

        $('#GRU05').on('change', function() {
            updateTotalPrestationsDash();
        });
    });
    $(document).ready(function() {
        $('#service_id_up').change(function() {
            var service = $(this).val();
            var prestationlist = $('#prestation_service_id_up');
            prestationlist.empty();
            $('#prix_up').text('0 Frs CFA');
            $('#montant_up').val(0);
            if (service) {
                $.ajax({
                    url: '{{ route('secretariat.prestations', ':id') }}'.replace(':id',
                        service),
                    type: 'GET',
                    success: function(response) {
                        $.each(response, function(key, prestation) {
                            var label = (prestation.prestation_service && prestation.prestation_service.libelle)
                                ? prestation.prestation_service.libelle
                                : (prestation.description || 'Prestation');
                            var prix = parseFloat(prestation.prix) || 0;
                            prestationlist.append(
                                '<option value="' + prestation.id + '" data-prix="' + prix + '">' +
                                label + ' (' + prix.toLocaleString('fr-FR') + ' Frs CFA)' +
                                '</option>'
                            );
                        });
                        prestationlist.trigger('change');
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
            } else {
                prestationlist.trigger('change');
            }
        });
    });
    $(document).ready(function() {
        $('#service_id_up').change(function() {
            var service = $(this).val();
            var infirmierlist = $('#infirmier_id_up');
            infirmierlist.empty();
            infirmierlist.append('<option value="">Selectionner</option>');
            if (service) {
                $.ajax({
                    url: '{{ route('secretariat.infirmiers', ':id') }}'.replace(':id', service),
                    type: 'GET',
                    success: function(response) {
                        $.each(response, function(key, infirmier) {
                            infirmierlist.append('<option value="' + infirmier.id +
                                '">' + infirmier.user.name + '</option>');
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
            }
        });
    });

    /// Regions , Ville , commune ...

    $(document).ready(function() {
        $.ajax({
            url: "{{ route('secretariat.lieu_naissance') }}",
            method: 'GET',
            success: function(response) {
                var lieu_naissancelist = $('#lieu_naissance_up');
                lieu_naissancelist.empty();
                lieu_naissancelist.append('<option value="" >Selectionner</option>');

                $.each(response, function(key, lieu_naissance) {
                    lieu_naissancelist.append('<option value="' + lieu_naissance.id + '">' +
                        lieu_naissance.name + '</option>');
                });
            },
            error: function(xhr) {}
        });
    });
    $(document).ready(function() {
        $.ajax({
            url: "{{ route('secretariat.residence_actuelle') }}",
            method: 'GET',
            success: function(response) {
                var residence_habituellelist = $('#residence_habituelle_up');
                residence_habituellelist.empty();
                residence_habituellelist.append('<option value="">Selectionner</option>');

                $.each(response, function(key, residence_habituelle) {
                    residence_habituellelist.append('<option value="' + residence_habituelle
                        .id + '">' + residence_habituelle.name + '</option>');
                });
            },
            error: function(xhr) {}
        });
    });
    $(document).ready(function() {
        $.ajax({
            url: "{{ route('secretariat.residence_actuelle') }}",
            method: 'GET',
            success: function(response) {
                var residence_actuellelist = $('#residence_actuelle_up');
                residence_actuellelist.empty();
                residence_actuellelist.append('<option value="">Selectionner</option>');

                $.each(response, function(key, residence_actuelle) {
                    residence_actuellelist.append('<option value="' + residence_actuelle
                        .id + '">' + residence_actuelle.name + '</option>');
                });
            },
            error: function(xhr) {}
        });
    });
    $(document).ready(function() {
        $.ajax({
            url: "{{ route('secretariat.residence_habituelle') }}",
            method: 'GET',
            success: function(response) {
                var residence_habituellelist = $('#residence_habituelle_up');
                residence_habituellelist.empty();
                residence_habituellelist.append('<option value="">Selectionner</option>');

                $.each(response, function(key, residence_habituelle) {
                    residence_habituellelist.append('<option value="' + residence_habituelle
                        .id + '">' + residence_habituelle.name + '</option>');
                });
            },
            error: function(xhr) {}
        });
    });
    // Recuperation Services, Prestations de services, Infirmiers et Medecins //

    $(document).ready(function() {
        $.ajax({
            url: "{{ route('secretariat.hopitalservices') }}",
            method: 'GET',
            success: function(response) {
                var servicelist = $('#service_id_up');
                servicelist.empty();
                servicelist.append('<option value="">Selectionner</option>');

                $.each(response, function(key, service) {
                    servicelist.append('<option value="' + service.service.libelle + '">' + service
                        .service.libelle + '</option>');
                });
            },
            error: function(xhr) {}
        });
    });

    /// Liste des pays du monde //
    // Chargez le fichier JSON
    fetch('{{ asset('assets/src/countries-FR.json') }}')
        .then(response => response.json())
        .then(data => {
            const $selectPays = $('#autre_pays_up');
            $selectPays.empty().append('<option value="">Selectionner</option>');
            for (const code in data) {
                const nom = data[code];
                $selectPays.append(new Option(nom, nom, false, false));
            }
            $selectPays.trigger('change');
        })
        .catch(error => console.error('Erreur de chargement du fichier JSON :', error));


    fetch('{{ asset('assets/src/profession.json') }}')
        .then(response => response.json())
        .then(data => {
            const $selectProfession = $('#profession_up');
            $selectProfession.empty().append('<option value="">Selectionner</option>');
            for (const libelle in data) {
                const nom = data[libelle];
                $selectProfession.append(new Option(nom, nom, false, false));
            }
            $selectProfession.trigger('change');
        })
        .catch(error => console.error('Erreur de chargement du fichier JSON :', error));

</script>
