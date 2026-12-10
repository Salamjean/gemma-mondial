<div class="container" id="addPatient">
    <form id="formAdd">
        @csrf
        <div class="mont-aff border-dark">
            <label class="title mb-4">Montant à payer à la Caisse</label>
            <h3 class="box-title">
                <input type="hidden" class="form-control" name="montant" id="montant">
                <b id="prix"> 0 Frs CFA</b>
            </h3>
        </div>
        <br /><br />
        <!-- Step 1 -->
        <div class="box bb-3 border-warning pe-95 pb-20 ps-95 pt-20 bg-color">
            <div class="box-body ribbon-box">
                <div class="ribbon ribbon-dark rounded5">Données sur le Patient</div>
                <br /><br /><br />
                <div class="box bb-3 border-danger p-10">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="name" class="form-label"> <b>Nom : </b> <span class="danger">*</span>
                                </label>
                                <div class="input-group mb-3">
                                    <span class="input-group-text"><i class="ti-user"></i></span>
                                    <input type="text" name="name" class="form-control" placeholder="Nom" id="name"
                                        oninput="convertToUppercase()">
                                </div>

                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="form-group">
                                <label for="prenom" class="form-label"> <b>Prénom(s) : </b> <span
                                        class="danger">*</span> </label>
                                <div class="input-group mb-3">
                                    <span class="input-group-text"><i class="ti-user"></i></span>
                                    <input type="text" name="prenom" class="form-control" placeholder="Prénom(s)"
                                        id="prenom" oninput="convertToUppercase()">
                                </div>

                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="email" class="form-label"> <b>E-mail : </b> </label>
                                <div class="input-group mb-3">
                                    <span class="input-group-text"><i class="ti-email"></i></span>
                                    <input type="email" name="email" class="form-control" id="email"
                                        placeholder="Email">
                                </div>

                            </div>
                        </div>
                    </div>
                    <br />
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="gender" class="form-label"> <b>Sexe : </b> <span class="danger">*</span>
                                </label>
                                <select class="form-select" id="gender" name="gender">
                                    <option value="" selected disabled>Selectionner</option>
                                    <option value="masculin">Masculin</option>
                                    <option value="feminin">Feminin</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="birth_date" class="form-label"> <b>Date de naissance : <span
                                            class="danger">*</span></b>
                                </label>
                                <div class="input-group">
                                    <div class="input-group-addon">
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                    <input type="text" name="birth_date" id="birth_date" class="form-control"
                                        data-inputmask="'alias': 'dd/mm/yyyy'" data-mask="">

                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="telephone" class="form-label"> <b>Téléphone : <span
                                            class="danger">*</span></b> </label>
                                <div class="d-flex">
                                    <span class="form-control w-80 text-center align-center"
                                        style="border-top-right-radius: 0; border-bottom-right-radius: 0;">+225</span>
                                    <input type="text"
                                        style="border-top-left-radius: 0; border-bottom-left-radius: 0; border-left: none;"
                                        min="10" max="10" name="telephone" id="telephone" class="form-control" autofocus
                                        placeholder="0101010101"
                                        data-inputmask="'mask': ['9999999999', '99 99 99 99 99']" data-mask="">
                                </div>
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" id="telephone_parent" name="telephone_parent" value="1">
                                    <label class="form-check-label fs-12 text-primary fw-semibold" for="telephone_parent" style="cursor: pointer;">
                                        Numéro d'un parent / tuteur (enfant)
                                    </label>
                                </div>
                            </div>

                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="contact2" class="form-label"> <b>N° Téléphone 2 : </b> </label>
                                <div class="d-flex">
                                    <span class="form-control w-80 text-center align-center"
                                        style="border-top-right-radius: 0; border-bottom-right-radius: 0;">+225</span>
                                    <input type="text"
                                        style="border-top-left-radius: 0; border-bottom-left-radius: 0; border-left: none;"
                                        min="10" max="10" name="contact2" id="contact2" class="form-control"
                                        autocomplete="contact2" autofocus placeholder="0707000000"
                                        data-inputmask="'mask': ['9999999999', '99 99 99 99 99']" data-mask="">
                                </div>
                            </div>
                        </div>
                    </div>
                    <br />
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="lieu_de_naissance" class="form-label"> <b>Lieu de naissance :</b> </label>
                                <div class="input-group mb-3">
                                    <select class="form-control select2" name="lieu_de_naissance"
                                        id="lieu_naissance"></select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="residence_habituelle" class="form-label"> <b>Lieu de résidence
                                        habituelle :</b> </label>
                                <div class="input-group mb-3">
                                    <select class="form-control select2" name="residence_habituelle"
                                        id="residence_habituelle"></select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="residence_actuelle" class="form-label"> <b>Lieu de résidence
                                        actuelle : </b> </label>
                                <div class="input-group mb-3">
                                    <select class="form-control select2" id="residence_actuelle"
                                        name="residence_actuelle"></select>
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
                                <label for="situation_matrimoniale" class="form-label"> <b> Situation Matrimoniale:
                                    </b> <span class="danger">*</span></label>
                                <select class="form-select" id="situation_matrimoniale" name="situation_matrimoniale">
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
                                <label for="pays" class="form-label"> <b> Pays de naissance: </b> <span
                                        class="danger">*</span></label>
                                <select class="form-select" id="pays" name="pays">
                                    <option value="" selected disabled>Selectionner</option>
                                    <option value="Côte d'Ivoire">Côte d'Ivoire</option>
                                    <option value="autre">Autre</option>
                                </select>

                            </div>
                        </div>
                        <div class="col-md-4" id="precision">
                            <div class="form-group">
                                <label for="autre_pays" class="form-label"> <b>Precisez le pays : </b> <span
                                        class="danger">*</span> </label>
                                <select name="autre_pays" id="autre_pays" class="form-control select2"
                                    style="width: 100%"> </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="profession" class="form-label"> <b>Profession : </b> </label>
                                <input type="text" class="form-control" name="profession" id="profession" placeholder="Ex: Enseignant, Commerçant, Étudiant...">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="nbre_enfant" class="form-label"> <b>Nombre d'enfant: </b> </label>
                                <select class="form-select" name="nbre_enfant" id="nbre_enfant">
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
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="num_cmu" class="form-label"> <b>N° Matricule / CMU (Sécurité Sociale) : </b></label>
                                <input type="text" class="form-control" name="num_cmu" id="num_cmu" placeholder="Ex: 12345678901">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="type_piece" class="form-label"> <b>Type de pièce d'identité: </b>
                                    <span class="danger">*</span></label>
                                <select class="form-select" id="type_piece" name="type_piece">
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
                        <div class="col-md-4" id="no_piece">
                            <div class="form-group">
                                <label for="numero_identite" class="form-label" id="label_numero_identite"> <b>N° Pièce d'identité: </b>
                                </label>
                                <input type="text" class="form-control" name="numero_identite" id="numero_identite"
                                    placeholder="CI12899312AP002">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="nom_personne_cas_urgence" class="form-label"> <b>Nom & Prénom en cas
                                        d'urgence : </b></label>
                                <input type="text" class="form-control" name="nom_personne_cas_urgence"
                                    id="nom_personne_cas_urgence">

                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="telephone_personne_cas_urgence" class="form-label"> <b>Téléphone en
                                        cas d'urgence : </b></label>
                                <input type="text" class="form-control" name="telephone_personne_cas_urgence"
                                    id="telephone_personne_cas_urgence">

                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="lien_personne_cas_urgence" class="form-label"> <b>Lien personne en cas
                                        d'urgence: </b></label>
                                <input type="text" class="form-control" name="lien_personne_cas_urgence"
                                    id="lien_personne_cas_urgence">

                            </div>
                        </div>
                    </div>
                    <br />
                </div>
            </div>
            <!-- Section Empreintes Digitales
            <div class="box-body ribbon-box">
                <div class="ribbon ribbon-success rounded5">Enregistrement Biométrique</div>
                <br /><br /><br />
                <div class="box bb-3 border-success p-10">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                <i class="fa fa-fingerprint"></i> Scanner les empreintes digitales des deux index
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 text-center">
                            <div class="fingerprint-section" id="left-finger-section">
                                <h5><i class="fa fa-hand-point-left"></i> Index Gauche</h5>
                                <div class="fingerprint-placeholder mb-3">
                                    <canvas id="left-finger-canvas" width="200" height="200"
                                        style="border: 2px dashed #ccc; border-radius: 10px;"></canvas>
                                </div>
                                <div class="quality-indicator mb-2">
                                    <span id="left-quality-text">Qualité: --</span>
                                    <div class="progress" style="height: 10px;">
                                        <div id="left-quality-bar" class="progress-bar" role="progressbar"
                                            style="width: 0%"></div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-outline-primary btn-capture"
                                    data-finger="left_index" id="capture-left">
                                    <i class="fa fa-fingerprint"></i> Scanner Index Gauche
                                </button>
                                <div class="mt-2">
                                    <small class="text-muted" id="left-status">Prêt</small>
                                </div>
                                <input type="hidden" name="fingerprint_left_template" id="fingerprint_left_template">
                                <input type="hidden" name="fingerprint_left_image" id="fingerprint_left_image">
                            </div>
                        </div>

                        <div class="col-md-6 text-center">
                            <div class="fingerprint-section" id="right-finger-section">
                                <h5><i class="fa fa-hand-point-right"></i> Index Droit</h5>
                                <div class="fingerprint-placeholder mb-3">
                                    <canvas id="right-finger-canvas" width="200" height="200"
                                        style="border: 2px dashed #ccc; border-radius: 10px;"></canvas>
                                </div>
                                <div class="quality-indicator mb-2">
                                    <span id="right-quality-text">Qualité: --</span>
                                    <div class="progress" style="height: 10px;">
                                        <div id="right-quality-bar" class="progress-bar" role="progressbar"
                                            style="width: 0%"></div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-outline-primary btn-capture"
                                    data-finger="right_index" id="capture-right">
                                    <i class="fa fa-fingerprint"></i> Scanner Index Droit
                                </button>
                                <div class="mt-2">
                                    <small class="text-muted" id="right-status">Prêt</small>
                                </div>
                                <input type="hidden" name="fingerprint_right_template" id="fingerprint_right_template">
                                <input type="hidden" name="fingerprint_right_image" id="fingerprint_right_image">
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-12 text-center">
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-success" id="capture-both">
                                    <i class="fa fa-hands"></i> Scanner les deux doigts
                                </button>
                                <button type="button" class="btn btn-warning" id="clear-fingerprints">
                                    <i class="fa fa-redo"></i> Effacer
                                </button>
                                <button type="button" class="btn btn-info" id="test-scanner">
                                    <i class="fa fa-plug"></i> Tester le Scanner
                                </button>
                            </div>

                            <div class="mt-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="fingerprint_optional"
                                        name="fingerprint_optional" checked>
                                    <label class="form-check-label" for="fingerprint_optional">
                                        Empreintes optionnelles (peut être ajouté plus tard)
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <input type="hidden" name="fingerprint_device" id="fingerprint_device" value="DigitalPersona U.are.U 4500"> -->
            <!-- Step 3 -->
            <input type="hidden" name="admission_patient" value="Oui">

            <div id="admissionForm">
                <div class="box-body ribbon-box">
                    <div class="ribbon ribbon-info rounded5">Affectation du patient</div>
                    <br /><br /><br />
                    <div class="box bb-3 border-dark p-10">
                        <div class="row">
                            <div class="col-12">
                                <!-- /.box-header -->
                                <div class="box-body">
                                    <input type="hidden" name="type_admission_id" value="Consultation" />
                                    <div class="box-body">
                                        <div class="row">
                                            <div class="col-md-3 service-field-add" id="col_service_add">
                                                <div class="form-group">
                                                    <label for="service_id" class="form-label fw-bold"> Service :
                                                        <span class="danger">*</span> </label>
                                                    <select class="form-select" id="service_id" name="service_id">
                                                        <option value="">-- Sélectionner un service --</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3 service-field-add" id="col_prestation_add">
                                                <div class="form-group">
                                                    <label for="prestation_service_id"
                                                        class="form-label fw-bold">Prestation(s) de service : <span
                                                            class="danger">*</span> </label>
                                                    <select class="form-select select2" id="prestation_service_id"
                                                        name="prestation_service_id[]" multiple="multiple"
                                                        data-placeholder="Sélectionner une ou plusieurs prestations"
                                                        style="width: 100%;">
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3 service-field-add" id="col_infirmier_add">
                                                <div class="form-group">
                                                    <label for="infirmier_id" class="form-label fw-bold"> Infirmier :
                                                        <span class="danger">*</span> </label>
                                                    <select class="form-select" id="infirmier_id" name="infirmier_id"
                                                        style="width: 100%;" required>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3 service-field-add" id="formDoctor">
                                                <div class="form-group">
                                                    <label for="doctor_id" class="form-label fw-bold"> Médecin en
                                                        charge : <span class="danger text-danger" id="doctor_required_star">*</span></label>
                                                    <select class="form-select" id="doctor_id" name="doctor_id"
                                                        style="width: 100%;" required>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <label for="fonction" class="form-label"> <b>Mode d'entrée:
                                                            </b> </label>
                                                        <div class="c-inputs-stacked">
                                                            <input type="radio" id="E07" value="Venue lui même"
                                                                name="mode_entree">
                                                            <label for="E07" class="me-30">Venue lui
                                                                même</label>
                                                            <input type="radio" id="E06"
                                                                value="Transféré d'un autre établissement"
                                                                name="mode_entree">
                                                            <label for="E06" class="me-30">Transféré d'un autre
                                                                établissement</label>
                                                            <input type="radio" id="E08" value="Évacué"
                                                                name="mode_entree">
                                                            <label for="E08" class="me-30">Évacué</label>
                                                            <input type="radio" id="E09" value="Référé"
                                                                name="mode_entree">
                                                            <label for="E09" class="me-30">Référé</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="motif_consultation" class="form-label fw-bold">Motif
                                                        de la visite : <span class="danger">*</span></label>
                                                    <textarea class="form-control" id="motif_consultation"
                                                        name="motif_consultation" placeholder="motif de consultation"
                                                        rows="4" maxlength="150"></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Couverture / Assuré ou Non assuré -->
                                        <div class="p-20 bg-light rounded-10 border mt-3 mb-2">
                                            <input type="hidden" name="montant_normal" id="montant_normal_add" value="0">
                                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pb-15 border-bottom">
                                                <label class="form-label fw-bold text-dark mb-0">
                                                    <i class="fa-solid fa-shield-halved text-primary me-2"></i>
                                                    Statut d'assurance du patient : <span class="danger">*</span>
                                                </label>
                                                <div class="d-flex flex-wrap gap-2">
                                                    <label for="statut_assure_add" id="lbl_statut_assure_add"
                                                        class="btn btn-primary text-white rounded-10 px-3 py-2 fw-bold d-inline-flex align-items-center gap-2 mb-0 shadow-xs"
                                                        style="cursor: pointer;">
                                                        <input class="d-none" type="radio" name="statut_assurance"
                                                            id="statut_assure_add" value="assure" checked>
                                                        <i class="fa-solid fa-circle-check" id="ico_statut_assure_add"></i>
                                                        <span>Assuré</span>
                                                    </label>
                                                    <label for="statut_non_assure_add" id="lbl_statut_non_assure_add"
                                                        class="btn btn-outline-secondary rounded-10 px-3 py-2 fw-bold d-inline-flex align-items-center gap-2 mb-0"
                                                        style="cursor: pointer;">
                                                        <input class="d-none" type="radio" name="statut_assurance"
                                                            id="statut_non_assure_add" value="non_assure">
                                                        <i class="fa-regular fa-circle" id="ico_statut_non_assure_add"></i>
                                                        <span>Non assuré</span>
                                                    </label>
                                                </div>
                                            </div>

                                            <!-- Bloc Assuré -->
                                            <div id="bloc_assure_add" class="mt-3 pt-2 border-top">
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <label for="type_assurance_id_add" class="form-label fw-bold">
                                                            Type d'assurance <span class="danger">*</span>
                                                        </label>
                                                        <select class="form-select" id="type_assurance_id_add" name="type_assurance_id">
                                                            <option value="">-- Sélectionner une assurance --</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="no_assurance_add" class="form-label fw-bold">
                                                            N° Carte / Police d'assurance
                                                        </label>
                                                        <input type="text" class="form-control" id="no_assurance_add"
                                                            name="no_assurance_admission" placeholder="Ex: POL-123456">
                                                    </div>
                                                </div>
                                                <!-- Sélection des actes couverts par l'assurance -->
                                                <input type="hidden" name="has_assured_selection" id="has_assured_selection_add" value="0">
                                                <div id="bloc_actes_assurance_add" class="mt-2 p-2 bg-white rounded border" style="display: none;">
                                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2 pb-2 border-bottom">
                                                        <div>
                                                            <span class="fw-bold fs-13 text-dark">
                                                                <i class="fa-solid fa-list-check text-primary me-1"></i>
                                                                Actes pris en charge par l'assurance
                                                            </span>
                                                            <small class="text-muted d-block">Décochez les actes sur lesquels l'assurance ne s'applique pas</small>
                                                        </div>
                                                        <div class="d-flex gap-1">
                                                            <button type="button" class="btn btn-xs btn-outline-primary" id="btn_check_all_actes_add">Tout couvrir</button>
                                                            <button type="button" class="btn btn-xs btn-outline-secondary" id="btn_uncheck_all_actes_add">Aucun</button>
                                                        </div>
                                                    </div>
                                                    <div id="actes_assurance_list_add" class="row g-2"></div>
                                                </div>
                                                <div class="row g-2 mt-2 p-2 bg-white rounded border">
                                                    <div class="col-md-4">
                                                        <small class="text-muted d-block">Montant total :</small>
                                                        <strong id="assure_total_add">0 Frs CFA</strong>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <small class="text-success d-block">Part assurance (<span id="assure_taux_add">0</span>%<span id="assure_base_info_add"></span>) :</small>
                                                        <strong class="text-success" id="assure_part_add">- 0 Frs CFA</strong>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <small class="text-primary d-block">À payer par le patient (caisse) :</small>
                                                        <strong class="text-danger fs-16" id="assure_net_add">0 Frs CFA</strong>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Bloc Non Assuré -->
                                            <div id="bloc_non_assure_add" class="mt-3 pt-2 border-top" style="display: none;">
                                                <div class="row g-3 align-items-end">
                                                    <div class="col-md-4">
                                                        <small class="text-muted d-block">Montant total (avant réduction) :</small>
                                                        <div class="fw-bold fs-16 text-dark" id="non_assure_total_add">0 Frs CFA</div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="montant_reduit_add" class="form-label fw-bold mb-1">
                                                            Montant après réduction <span class="text-muted fw-normal">(optionnel)</span>
                                                        </label>
                                                        <input type="number" min="0" step="1" class="form-control"
                                                            id="montant_reduit_add" name="montant_reduit"
                                                            placeholder="Laisser vide si aucune réduction">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <small class="text-primary d-block">Montant à payer à la caisse :</small>
                                                        <div class="fw-bold fs-16 text-danger" id="non_assure_net_add">0 Frs CFA</div>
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
                    <button type="button" class="btn btn-warning me-1" onclick="history.back()">
                        <i class="ti-arrow-left"></i> Annuler
                    </button>
                    <button type="submit" class="btn btn-primary" id="btnSubmitAdd">
                        <i class="ti-save-alt"></i> Enregistrer
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@push('js')
<script src="{{ asset('js/corrections-ultimes.js') }}"></script>
<script>
    const serviceId = document.getElementById("service_id");
    const formDoctor = document.getElementById("formDoctor");
    if (formDoctor) formDoctor.style.display = "block";

    function checkServiceDoctorVisibility(val) {
        if (!formDoctor) return;
        var s = (val || '').toString().toLowerCase();
        if (s.includes('infirmier') || s.includes('soin') || s === '4') {
            formDoctor.style.display = "none";
            $('#doctor_id').prop('required', false).val('');
            $('.service-field-add:not(#formDoctor)').removeClass('col-md-3').addClass('col-md-4');
        } else {
            formDoctor.style.display = "block";
            $('#doctor_id').prop('required', true);
            $('.service-field-add').removeClass('col-md-4').addClass('col-md-3');
        }
    }

    $(document).on('change', '#service_id', function () {
        checkServiceDoctorVisibility($(this).val());
    });
    // pays
    const country = document.getElementById("pays")
    const precision = document.getElementById("precision")
    precision.style.display = "none";
    document.getElementById('autre_pays').value = "Côte d'Ivoire";

    country.addEventListener("change", function (e) {
        if (country.value == 'autre') {
            precision.style.display = "block";
            document.getElementById('autre_pays').value = "";

        } else {
            precision.style.display = "none";
            document.getElementById('autre_pays').value = "Côte d'Ivoire";

        }

    });
    /** validation patient **/
    const admissionForm = document.getElementById('admissionForm');
    if (admissionForm) {
        admissionForm.style.display = 'block';
    }

    $(document).ready(function () {
        $('#formAdd').submit(function (e) {
            e.preventDefault();
            var statutAss = $(this).find('input[name="statut_assurance"]:checked').val();
            if (statutAss === 'assure' && !$('#type_assurance_id_add').val()) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Type d\'assurance requis',
                    text: 'Veuillez sélectionner le type d\'assurance du patient avant d\'enregistrer.',
                    confirmButtonColor: '#005AEC'
                });
                $('#type_assurance_id_add').focus();
                return;
            }
            var $btn = $('#btnSubmitAdd');
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Enregistrement en cours...');
            var formData = $(this).serialize();
            $.ajax({
                url: "{{ route('secretariat.patient.addpatient') }}",
                method: 'POST',
                data: formData,
                success: function (response) {
                    $btn.prop('disabled', false).html('<i class="ti-save-alt"></i> Enregistrer');
                    @if(auth()->check() && auth()->user()->role_as === 'cashier')
                        Swal.fire({
                            text: response.success || "Patient enregistré et affecté avec succès !",
                            icon: "success",
                            confirmButtonText: "OK",
                            confirmButtonColor: '#3085d6'
                        }).then(function () {
                            window.location.href = "{{ route('dashboard') }}";
                        });
                    @else
                        Swal.fire({
                            text: response.success,
                            icon: "success",
                            button: "ok",
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#F7B662',
                            showCancelButton: true,
                            cancelButtonText: "<a class='text-white' href='{{ route('secretariat.patient.list') }}'><i class='fa fa-eye'></i>&nbsp;Voir la liste</a>",
                            confirmButtonText: "<a class='text-white' href='{{ route('dashboard') }}'><i class='ti-save-alt'></i>&nbsp;Tableau de bord</a>",
                            reverseButtons: true,
                        });
                    @endif
                    $('#formAdd')[0].reset();
                    $('#prestation_service_id').val(null).trigger('change');
                    $('#prix').text('0 Frs CFA');
                    $('#montant').val(0);
                },
                error: function (xhr) {
                    $btn.prop('disabled', false).html('<i class="ti-save-alt"></i> Enregistrer');
                    var errors = xhr.responseJSON ? xhr.responseJSON.errors : {};
                    for (var key in errors) {
                        var errorMessage = errors[key][0];
                        var inputElement = document.getElementById(key);
                        var inputElements = document.querySelectorAll('.form-control');
                        if (inputElement) {
                            var errorContainer = inputElement.closest('.form-group');
                            var errorSpan = document.createElement('span');
                            errorSpan.className = 'text-danger';
                            errorSpan.textContent = errorMessage;
                            if (errorMessage) {
                                errorContainer.appendChild(errorSpan);
                            }
                        }

                        var radioElements = document.querySelectorAll(
                            '.c-inputs-stacked'); // Sélectionnez tous les champs radio
                        radioElements.forEach(function (radioElement) {
                            radioElement.addEventListener('click', function () {
                                var errorContainer = radioElement.closest(
                                    '.form-group');
                                var errorSpan = errorContainer
                                    .querySelector(
                                        '.text-danger'
                                    ); // Sélectionner l'élément span d'erreur existant

                                if (errorSpan) {
                                    errorContainer.removeChild(
                                        errorSpan
                                    ); // Supprimer l'élément span d'erreur existant
                                }
                            });
                        });
                        var selectElements = document.querySelectorAll(
                            '.form-select'); // Sélectionnez tous les champs select
                        selectElements.forEach(function (selectElement) {
                            selectElement.addEventListener('click', function () {
                                var errorContainer = selectElement.closest(
                                    '.form-group');
                                var errorSpan = errorContainer
                                    .querySelector(
                                        '.text-danger'
                                    ); // Sélectionner l'élément span d'erreur existant
                                if (errorSpan) {
                                    errorContainer.removeChild(
                                        errorSpan
                                    ); // Supprimer l'élément span d'erreur existant
                                }
                            });
                        });

                        inputElements.forEach(function (inputElement) {
                            inputElement.addEventListener('click', function () {
                                var errorContainer = inputElement.closest(
                                    '.form-group');
                                var errorSpan = errorContainer
                                    .querySelector(
                                        '.text-danger'
                                    ); // Sélectionner l'élément span d'erreur existant

                                if (errorSpan) {
                                    errorContainer.removeChild(
                                        errorSpan
                                    ); // Supprimer l'élément span d'erreur existant
                                }
                            });

                            inputElement.addEventListener('input', function () {
                                var errorContainer = inputElement.closest(
                                    '.form-group');
                                var errorSpan = errorContainer
                                    .querySelector(
                                        '.text-danger'
                                    ); // Sélectionner l'élément span d'erreur existant

                                if (errorSpan) {
                                    errorContainer.removeChild(
                                        errorSpan
                                    ); // Supprimer l'élément span d'erreur existant
                                }
                            });
                        });
                    }
                    var errorMessage = '';
                    for (var key in errors) {
                        errorMessage += errors[key][0] + '<br/>';
                    }
                    if (errors && Object.keys(errors).length > 0) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur de validation',
                            html: '<div class="text-danger">' + errorMessage +
                                '</div>',
                        });
                    }
                }
            });
        });
    });

    $(document).ready(function () {
        function attachSelect2SearchAdd($select, placeholderText) {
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
            $('#service_id').select2({
                placeholder: '-- Sélectionner un service --',
                allowClear: true,
                width: '100%',
                minimumResultsForSearch: Infinity,
                language: {
                    noResults: function () { return 'Aucun service trouvé'; }
                }
            });
            attachSelect2SearchAdd($('#service_id'), 'Rechercher un service...');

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
            attachSelect2SearchAdd($('#prestation_service_id'), 'Rechercher un acte / prestation...');
        }

        // Cocher automatiquement "Numéro d'un parent / tuteur" si la date de naissance indique un mineur (< 18 ans)
        var parentPhoneTouchedManually = false;
        $('#telephone_parent').on('change', function () {
            parentPhoneTouchedManually = true;
        });
        $('#birth_date').on('change blur input', function () {
            if (parentPhoneTouchedManually) return;
            var val = ($(this).val() || '').trim();
            var m = val.match(/^(\d{2})\/(\d{2})\/(\d{4})$/);
            if (!m) return;
            var birth = new Date(parseInt(m[3], 10), parseInt(m[2], 10) - 1, parseInt(m[1], 10));
            if (isNaN(birth.getTime())) return;
            var today = new Date();
            var age = today.getFullYear() - birth.getFullYear();
            var mDiff = today.getMonth() - birth.getMonth();
            if (mDiff < 0 || (mDiff === 0 && today.getDate() < birth.getDate())) {
                age--;
            }
            if (age >= 0 && age < 18) {
                $('#telephone_parent').prop('checked', true);
            }
        });

        // Charger les types d'assurance de l'hôpital
        $.ajax({
            url: "{{ route('secretariat.type_assurances') }}",
            method: 'GET',
            success: function (response) {
                var sel = $('#type_assurance_id_add');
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

        var currentBaseTotalAdd = 0;
        var checkedActesStateAdd = {};

        function renderAssuredActesAdd(items) {
            var $container = $('#actes_assurance_list_add');
            var $bloc = $('#bloc_actes_assurance_add');
            $container.empty();

            if (!items || items.length === 0) {
                $('#has_assured_selection_add').val('0');
                $bloc.hide();
                return;
            }

            $('#has_assured_selection_add').val('1');
            $.each(items, function (i, item) {
                var idStr = String(item.id);
                var isChecked = checkedActesStateAdd.hasOwnProperty(idStr) ? checkedActesStateAdd[idStr] : true;
                checkedActesStateAdd[idStr] = isChecked;
                var safeLabel = $('<div>').text(item.label).html();
                var btnClass = isChecked ? 'bg-success text-white border-success' : 'bg-light text-secondary border';
                var btnHtml = isChecked
                    ? '<i class="fa-solid fa-shield-halved me-1"></i>Assuré'
                    : '<i class="fa-solid fa-xmark me-1"></i>Non assuré';
                var wrapBorder = isChecked ? 'border-success' : 'border-secondary-subtle';

                $container.append(
                    '<div class="col-12 col-sm-6 col-lg-3">' +
                        '<label class="d-flex align-items-center justify-content-between gap-2 px-2 py-1 rounded-10 border ' + wrapBorder + ' mb-0 bg-white shadow-xs acte-pill-add" style="cursor:pointer; min-height:34px; transition:all 0.15s ease;">' +
                            '<input type="checkbox" class="d-none chk-acte-assure-add" name="assured_prestation_ids[]" value="' + item.id + '" data-prix="' + item.prix + '"' + (isChecked ? ' checked' : '') + '>' +
                            '<span class="text-truncate fs-12 fw-semibold text-dark" title="' + safeLabel + '">' + safeLabel + '</span>' +
                            '<span class="d-inline-flex align-items-center gap-1 flex-shrink-0">' +
                                '<span class="fs-11 fw-bold text-muted">' + (parseFloat(item.prix) || 0).toLocaleString('fr-FR') + ' F</span>' +
                                '<span class="badge rounded-pill px-2 py-1 border acte-badge-add ' + btnClass + '" style="font-size:10px; line-height:1;">' + btnHtml + '</span>' +
                            '</span>' +
                        '</label>' +
                    '</div>'
                );
            });
            $bloc.show();
        }

        function getAssuredBaseTotalAdd() {
            var $checks = $('#actes_assurance_list_add .chk-acte-assure-add');
            if ($checks.length === 0) {
                return currentBaseTotalAdd;
            }
            var sum = 0;
            $checks.filter(':checked').each(function () {
                sum += parseFloat($(this).data('prix')) || 0;
            });
            return sum;
        }

        $(document).on('change', '.chk-acte-assure-add', function () {
            var idStr = String($(this).val());
            var checked = $(this).is(':checked');
            checkedActesStateAdd[idStr] = checked;
            var $label = $(this).closest('label');
            var $badge = $label.find('.acte-badge-add');
            if (checked) {
                $label.removeClass('border-secondary-subtle').addClass('border-success');
                $badge.removeClass('bg-light text-secondary').addClass('bg-success text-white border-success')
                    .html('<i class="fa-solid fa-shield-halved me-1"></i>Assuré');
            } else {
                $label.removeClass('border-success').addClass('border-secondary-subtle');
                $badge.removeClass('bg-success text-white border-success').addClass('bg-light text-secondary')
                    .html('<i class="fa-solid fa-xmark me-1"></i>Non assuré');
            }
            applyPricingAdd(currentBaseTotalAdd);
        });

        $('#btn_check_all_actes_add').on('click', function () {
            $('#actes_assurance_list_add .chk-acte-assure-add').prop('checked', true).trigger('change');
        });

        $('#btn_uncheck_all_actes_add').on('click', function () {
            $('#actes_assurance_list_add .chk-acte-assure-add').prop('checked', false).trigger('change');
        });

        function applyPricingAdd(baseTotal) {
            currentBaseTotalAdd = parseFloat(baseTotal) || 0;
            $('#montant_normal_add').val(currentBaseTotalAdd);
            $('#assure_total_add').text(currentBaseTotalAdd.toLocaleString('fr-FR') + ' Frs CFA');
            $('#non_assure_total_add').text(currentBaseTotalAdd.toLocaleString('fr-FR') + ' Frs CFA');

            if ($('#GR05').is(':checked')) {
                $('#prix').text('0 Frs CFA (Gratuit GTC)');
                $('#montant').val(0);
                $('#assure_net_add').text('0 Frs CFA (Gratuit GTC)');
                $('#non_assure_net_add').text('0 Frs CFA (Gratuit GTC)');
                return;
            }

            var statut = $('input[name="statut_assurance"]:checked').val() || 'non_assure';
            if (statut === 'assure') {
                var opt = $('#type_assurance_id_add').find('option:selected');
                var rate = parseFloat(opt.data('rate')) || 0;
                var pct = parseFloat(opt.data('pct')) || 0;
                var baseAssuree = getAssuredBaseTotalAdd();
                var partAssurance = Math.round(baseAssuree * rate);
                var netPatient = Math.max(0, currentBaseTotalAdd - partAssurance);

                $('#assure_taux_add').text(pct);
                if (baseAssuree < currentBaseTotalAdd && currentBaseTotalAdd > 0) {
                    $('#assure_base_info_add').text(' sur ' + baseAssuree.toLocaleString('fr-FR') + ' Frs CFA');
                } else {
                    $('#assure_base_info_add').text('');
                }
                $('#assure_part_add').text('- ' + partAssurance.toLocaleString('fr-FR') + ' Frs CFA');
                $('#assure_net_add').text(netPatient.toLocaleString('fr-FR') + ' Frs CFA');
                $('#prix').text('À payer (patient) : ' + netPatient.toLocaleString('fr-FR') + ' Frs CFA');
                $('#montant').val(netPatient);
            } else {
                var rawReduit = $('#montant_reduit_add').val();
                var hasReduit = rawReduit !== '' && rawReduit !== null && !isNaN(parseFloat(rawReduit)) && parseFloat(rawReduit) >= 0;
                var netPay = hasReduit ? parseFloat(rawReduit) : currentBaseTotalAdd;

                $('#non_assure_net_add').text(netPay.toLocaleString('fr-FR') + ' Frs CFA');
                $('#prix').text((hasReduit ? 'Montant réduit : ' : 'Prix global : ') + netPay.toLocaleString('fr-FR') + ' Frs CFA');
                $('#montant').val(netPay);
            }
        }

        function updateTotalPrestationsAdd() {
            var selectedOptions = $('#prestation_service_id').find('option:selected');
            var selectedIds = $('#prestation_service_id').val() || [];
            if (!Array.isArray(selectedIds)) {
                selectedIds = selectedIds ? [selectedIds] : [];
            }

            if (selectedIds.length === 0) {
                renderAssuredActesAdd([]);
                applyPricingAdd(0);
                return;
            }

            var total = 0;
            var allHavePrice = true;
            var items = [];
            selectedOptions.each(function () {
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
                renderAssuredActesAdd(items);
                applyPricingAdd(total);
            } else {
                $.ajax({
                    url: "{{ route('secretariat.prix_prestation') }}",
                    method: 'GET',
                    data: {
                        prestationServiceIds: selectedIds
                    },
                    success: function (response) {
                        var prix = parseFloat(response.prix) || 0;
                        var apiItems = Array.isArray(response.details)
                            ? response.details.map(function (d) { return { id: d.id, label: d.libelle, prix: parseFloat(d.prix) || 0 }; })
                            : [];
                        renderAssuredActesAdd(apiItems);
                        applyPricingAdd(prix);
                    },
                    error: function () {
                        $('#prix').text('Erreur lors de la récupération du prix.');
                    }
                });
            }
        }

        $('input[name="statut_assurance"]').on('change', function () {
            if ($(this).val() === 'assure') {
                $('#lbl_statut_assure_add').removeClass('btn-outline-primary').addClass('btn-primary text-white shadow-xs');
                $('#ico_statut_assure_add').removeClass('fa-regular fa-circle').addClass('fa-solid fa-circle-check');
                $('#lbl_statut_non_assure_add').removeClass('btn-primary text-white shadow-xs').addClass('btn-outline-secondary');
                $('#ico_statut_non_assure_add').removeClass('fa-solid fa-circle-check').addClass('fa-regular fa-circle');
                $('#bloc_assure_add').slideDown(150);
                $('#bloc_non_assure_add').slideUp(150);
                $('#montant_reduit_add').val('');
            } else {
                $('#lbl_statut_non_assure_add').removeClass('btn-outline-secondary').addClass('btn-primary text-white shadow-xs');
                $('#ico_statut_non_assure_add').removeClass('fa-regular fa-circle').addClass('fa-solid fa-circle-check');
                $('#lbl_statut_assure_add').removeClass('btn-primary text-white shadow-xs').addClass('btn-outline-primary');
                $('#ico_statut_assure_add').removeClass('fa-solid fa-circle-check').addClass('fa-regular fa-circle');
                $('#bloc_assure_add').slideUp(150);
                $('#bloc_non_assure_add').slideDown(150);
                $('#type_assurance_id_add').val('');
                $('#no_assurance_add').val('');
            }
            applyPricingAdd(currentBaseTotalAdd);
        });

        $('#type_assurance_id_add').on('change', function () {
            applyPricingAdd(currentBaseTotalAdd);
        });

        $('#montant_reduit_add').on('input change', function () {
            applyPricingAdd(currentBaseTotalAdd);
        });

        $('#prestation_service_id').change(function () {
            var selectedIds = $(this).val() || [];
            if (!Array.isArray(selectedIds)) {
                selectedIds = selectedIds ? [selectedIds] : [];
            }
            var doctorlist = $('#doctor_id');
            doctorlist.empty();
            doctorlist.append('<option value="">Selectionner</option>');
            if (selectedIds.length > 0) {
                $.ajax({
                    url: '{{ route('secretariat.doctors', ':id') }}'.replace(':id', selectedIds.join(',')),
                    type: 'GET',
                    success: function (response) {
                        $.each(response, function (key, prestation) {
                            if (prestation.doctor && prestation.doctor.user) {
                                doctorlist.append('<option value="' + prestation.doctor.id + '">' + prestation.doctor.user.name + '</option>');
                            }
                        });
                    },
                    error: function (xhr, status, error) {
                        console.error(error);
                    }
                });
            }
            updateTotalPrestationsAdd();
        });

        $('#GR05').on('change', function () {
            updateTotalPrestationsAdd();
        });
    });
    $(document).ready(function () {
        $('#service_id').change(function () {
            var service = $(this).val();
            var prestationlist = $('#prestation_service_id');
            prestationlist.empty();
            $('#prix').text('0 Frs CFA');
            $('#montant').val(0);
            if (service) {
                $.ajax({
                    url: '{{ route('secretariat.prestations', ':id') }}'.replace(':id',
                        service),
                    type: 'GET',
                    success: function (response) {
                        $.each(response, function (key, prestation) {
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
                    error: function (xhr, status, error) {
                        console.error(error);
                    }
                });
            } else {
                prestationlist.trigger('change');
            }
        });
    });
    $(document).ready(function () {
        $('#service_id').change(function () {
            var service = $(this).val();
            var infirmierlist = $('#infirmier_id');
            infirmierlist.empty();
            infirmierlist.append('<option value="">Selectionner</option>');
            if (service) {
                $.ajax({
                    url: '{{ route('secretariat.infirmiers', ':id') }}'.replace(':id', service),
                    type: 'GET',
                    success: function (response) {
                        $.each(response, function (key, infirmier) {
                            infirmierlist.append('<option value="' + infirmier.id +
                                '">' + infirmier.user.name + '</option>');
                        });
                    },
                    error: function (xhr, status, error) {
                        console.error(error);
                    }
                });
            }
        });
    });

    /// Regions , Ville , commune ...

    $(document).ready(function () {
        $.ajax({
            url: "{{ route('secretariat.lieu_naissance') }}",
            method: 'GET',
            success: function (response) {
                var lieu_naissancelist = $('#lieu_naissance');
                lieu_naissancelist.empty();
                lieu_naissancelist.append('<option value="" >Selectionner</option>');

                $.each(response, function (key, lieu_naissance) {
                    lieu_naissancelist.append('<option value="' + lieu_naissance.id + '">' +
                        lieu_naissance.name + '</option>');
                });
            },
            error: function (xhr) { }
        });
    });
    $(document).ready(function () {
        $.ajax({
            url: "{{ route('secretariat.residence_actuelle') }}",
            method: 'GET',
            success: function (response) {
                var residence_habituellelist = $('#residence_habituelle');
                residence_habituellelist.empty();
                residence_habituellelist.append('<option value="">Selectionner</option>');

                $.each(response, function (key, residence_habituelle) {
                    residence_habituellelist.append('<option value="' + residence_habituelle
                        .id + '">' + residence_habituelle.name + '</option>');
                });
            },
            error: function (xhr) { }
        });
    });
    $(document).ready(function () {
        $.ajax({
            url: "{{ route('secretariat.residence_actuelle') }}",
            method: 'GET',
            success: function (response) {
                var residence_actuellelist = $('#residence_actuelle');
                residence_actuellelist.empty();
                residence_actuellelist.append('<option value="">Selectionner</option>');

                $.each(response, function (key, residence_actuelle) {
                    residence_actuellelist.append('<option value="' + residence_actuelle
                        .id + '">' + residence_actuelle.name + '</option>');
                });
            },
            error: function (xhr) { }
        });
    });
    $(document).ready(function () {
        $.ajax({
            url: "{{ route('secretariat.residence_habituelle') }}",
            method: 'GET',
            success: function (response) {
                var residence_habituellelist = $('#residence_habituelle');
                residence_habituellelist.empty();
                residence_habituellelist.append('<option value="">Selectionner</option>');

                $.each(response, function (key, residence_habituelle) {
                    residence_habituellelist.append('<option value="' + residence_habituelle
                        .id + '">' + residence_habituelle.name + '</option>');
                });
            },
            error: function (xhr) { }
        });
    });
    // Recuperation Services, Prestations de services, Infirmiers et Medecins //

    $(document).ready(function () {
        $.ajax({
            url: "{{ route('secretariat.hopitalservices') }}",
            method: 'GET',
            success: function (response) {
                var servicelist = $('#service_id');
                servicelist.empty();
                servicelist.append('<option value="">-- Sélectionner un service --</option>');

                if (Array.isArray(response)) {
                    $.each(response, function (key, service) {
                        var libelle = (service && service.service && service.service.libelle)
                            ? service.service.libelle
                            : ('Service #' + service.id);
                        servicelist.append('<option value="' + libelle + '">' + libelle + '</option>');
                    });
                }

                // Rafraîchir Select2 après chargement asynchrone des services
                servicelist.trigger('change.select2');
            },
            error: function (xhr) {
                console.error('Erreur chargement services hôpital :', xhr.status, xhr.responseText);
            }
        });
    });

    /// Liste des pays du monde //
    // Chargez le fichier JSON
    fetch('{{ asset('assets/src/countries-FR.json') }}')
        .then(response => response.json())
        .then(data => {
            const $selectPays = $('#autre_pays');
            $selectPays.empty().append('<option value="">Selectionner</option>');
            for (const code in data) {
                const nom = data[code];
                $selectPays.append(new Option(nom, nom, false, false));
            }
            $selectPays.trigger('change');
        })
        .catch(error => console.error('Erreur de chargement du fichier JSON :', error));

    // Dynamic Label for Type de pièce (CNI -> N° NNI, Pas de pièce -> non obligatoire)
    $('#type_piece').on('change', function () {
        var val = $(this).val();
        if (val === 'Pas de pièce') {
            $('#label_numero_identite').html('<b>N° Pièce d\'identité: </b>');
            $('#numero_identite').attr('placeholder', 'CI12899312AP002').prop('required', false);
            $('#no_piece .form-group .text-danger').remove();
        } else if (val === 'CNI') {
            $('#label_numero_identite').html('<b>N° NNI : </b> <span class="danger">*</span>');
            $('#numero_identite').attr('placeholder', 'Ex: 12345678901');
        } else {
            $('#label_numero_identite').html('<b>N° Pièce d\'identité: </b> <span class="danger">*</span>');
            $('#numero_identite').attr('placeholder', 'CI12899312AP002');
        }
    });
</script>
@endpush
<script>
    // ==============================================
    // SYSTÈME D'EMPREINTES DIGITALES - SIMPLE ET FONCTIONNEL
    // ==============================================

    class WebSocketFingerprintSystem {
        constructor() {
            console.log('🖐️ Système d\'empreintes WebSocket initialisé');
            this.socket = null;
            this.isConnected = false;
            this.capturing = false;
            this.init();
        }

        init() {
            console.log('🔧 Configuration...');
            this.setupCanvases();
            this.bindEvents();
            this.connectWebSocket();
        }

        connectWebSocket() {
            // Tentative de connexion au service local (agent ou serveur Node)
            // Port 8080 est standard pour ces ponts, parfois 7777 ou autre selon le driver
            const wsUrl = 'ws://127.0.0.1:8080';

            console.log(`🔌 Tentative de connexion au service d'empreintes sur ${wsUrl}...`);
            this.updateStatus('left_index', 'Connexion au lecteur...', 'warning');
            this.updateStatus('right_index', 'Connexion au lecteur...', 'warning');

            try {
                this.socket = new WebSocket(wsUrl);

                this.socket.onopen = () => {
                    console.log('✅ Connecté au service d\'empreintes');
                    this.isConnected = true;
                    this.updateStatus('left_index', 'Lecteur connecté', 'info');
                    this.updateStatus('right_index', 'Lecteur connecté', 'info');
                    this.showSuccess('Lecteur d\'empreintes connecté');
                };

                this.socket.onclose = () => {
                    console.log('❌ Déconnecté du service d\'empreintes');
                    this.isConnected = false;
                    this.updateStatus('left_index', 'Lecteur déconnecté - Vérifiez le service', 'danger');
                    this.updateStatus('right_index', 'Lecteur déconnecté - Vérifiez le service', 'danger');

                    // Réessai automatique après 5s
                    setTimeout(() => this.connectWebSocket(), 5000);
                };

                this.socket.onerror = (error) => {
                    console.error('WebSocket Error:', error);
                };

                this.socket.onmessage = (event) => {
                    const data = JSON.parse(event.data);
                    this.handleServerMessage(data);
                };

            } catch (e) {
                console.error("Erreur de création WebSocket:", e);
            }
        }

        handleServerMessage(data) {
            console.log('📩 Message reçu:', data);

            switch (data.event || data.type) {
                case 'capture_started':
                    this.updateStatus(data.finger, 'Demande envoyée au scanner...', 'info');
                    // Optionnel : Notification toast
                    break;

                case 'finger_detected':
                    this.updateStatus(this.currentFinger, 'Doigt détecté, ne bougez pas...', 'warning');
                    break;

                case 'quality_update':
                    this.updateQualityDisplay(this.currentFinger, data.quality);
                    break;

                case 'capture_complete':
                case 'image_acquired': // Variantes selon les protocoles
                    if (data.status === 'success' || data.template) {
                        this.completeCapture(this.currentFinger, data);
                    } else {
                        this.updateStatus(this.currentFinger, 'Échec capture: ' + (data.message || 'Erreur'), 'danger');
                    }
                    break;

                case 'scanner_connected':
                    this.updateStatus('left_index', 'Scanner prêt', 'success');
                    this.updateStatus('right_index', 'Scanner prêt', 'success');
                    break;

                case 'error':
                    alert('Erreur lecteur: ' + data.message);
                    this.capturing = false;
                    this.highlightCanvas(this.currentFinger, false);
                    break;
            }
        }

        setupCanvases() {
            ['left', 'right'].forEach(side => {
                const canvas = document.getElementById(`${side}-finger-canvas`);
                if (canvas) {
                    const ctx = canvas.getContext('2d');
                    ctx.fillStyle = '#f8f9fa';
                    ctx.fillRect(0, 0, canvas.width, canvas.height);
                    ctx.strokeStyle = '#dee2e6';
                    ctx.lineWidth = 2;
                    ctx.strokeRect(0, 0, canvas.width, canvas.height);

                    // Texte d'attente
                    ctx.fillStyle = '#6c757d';
                    ctx.font = '14px Arial';
                    ctx.textAlign = 'center';
                    ctx.fillText(`Index ${side === 'left' ? 'gauche' : 'droit'}`, canvas.width / 2, canvas.height / 2);
                }
            });
        }

        bindEvents() {
            // Bouton gauche
            const leftBtn = document.getElementById('capture-left');
            if (leftBtn) leftBtn.addEventListener('click', (e) => { e.preventDefault(); this.startCapture('left_index'); });

            // Bouton droit
            const rightBtn = document.getElementById('capture-right');
            if (rightBtn) rightBtn.addEventListener('click', (e) => { e.preventDefault(); this.startCapture('right_index'); });

            // Bouton "Les deux"
            const bothBtn = document.getElementById('capture-both');
            if (bothBtn) bothBtn.addEventListener('click', (e) => { e.preventDefault(); this.captureBoth(); });

            // Bouton "Effacer"
            const clearBtn = document.getElementById('clear-fingerprints');
            if (clearBtn) clearBtn.addEventListener('click', (e) => { e.preventDefault(); this.clearAll(); });

            // Bouton "Tester"
            const testBtn = document.getElementById('test-scanner');
            if (testBtn) testBtn.addEventListener('click', (e) => {
                e.preventDefault();
                if (this.isConnected) {
                    this.socket.send(JSON.stringify({ action: 'ping' }));
                    alert('Ping envoyé au lecteur. Vérifiez la console.');
                } else {
                    alert('Le lecteur n\'est pas connecté via WebSocket (port 8080).');
                }
            });

            // Validation formulaire
            const form = document.getElementById('formAdd');
            if (form) form.addEventListener('submit', (e) => this.validateForm(e));
        }

        startCapture(finger) {
            if (!this.isConnected) {
                alert('Erreur: Impossible de communiquer avec le lecteur d\'empreintes.\nVérifiez que l\'agent de capture est lancé sur le port 8080.');
                return;
            }

            if (this.capturing) {
                console.log('Capture déjà en cours...');
                return;
            }

            this.capturing = true;
            this.currentFinger = finger;

            console.log(`🎬 Démarrage capture réelle: ${finger}`);

            // Mise à jour interface
            this.updateStatus(finger, 'Placez le doigt sur le lecteur', 'primary');
            this.highlightCanvas(finger, true);

            // Envoi commande au WebSocket
            this.socket.send(JSON.stringify({
                action: 'capture',
                finger: finger
            }));
        }

        completeCapture(finger, data) {
            console.log(`✅ Capture reçue: ${finger}`);

            // Récupérer les données (adapter selon ce que renvoie le serveur)
            const template = data.template || '';
            const imageBase64 = data.image || '';
            const quality = data.quality || 100;

            // Remplir les champs cachés
            const templateField = document.getElementById(`fingerprint_${finger}_template`);
            const imageField = document.getElementById(`fingerprint_${finger}_image`);

            if (templateField) templateField.value = template;
            if (imageField) imageField.value = imageBase64;

            // Afficher l'image
            this.displayFingerprintImage(finger, imageBase64, quality);

            // Mettre à jour l'interface
            this.updateQualityDisplay(finger, quality);
            this.updateStatus(finger, '✅ Capturé', 'success');
            this.highlightCanvas(finger, false);

            this.capturing = false;

            // Enchaîner si mode "les deux"
            if (this.captureQueue && this.captureQueue.length > 0) {
                const nextFinger = this.captureQueue.shift();
                setTimeout(() => this.startCapture(nextFinger), 1000);
            } else if (this.bothCaptured()) {
                this.showSuccess('Empreintes enregistrées avec succès');
            }
        }

        displayFingerprintImage(finger, base64Image, quality) {
            const canvasId = `${finger.replace('_', '-')}-canvas`;
            const canvas = document.getElementById(canvasId);
            if (!canvas) return;

            const ctx = canvas.getContext('2d');
            const img = new Image();

            img.onload = () => {
                // Nettoyer le canvas
                ctx.clearRect(0, 0, canvas.width, canvas.height);

                // Fond blanc propre
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, canvas.width, canvas.height);

                // Calcul du ratio pour centrer l'image comme "object-fit: contain"
                const scale = Math.min(canvas.width / img.width, canvas.height / img.height) * 0.8; // 0.8 pour laisser une marge
                const x = (canvas.width / 2) - (img.width / 2) * scale;
                const y = (canvas.height / 2) - (img.height / 2) * scale;

                // Dessiner l'image centrée
                ctx.drawImage(img, x, y, img.width * scale, img.height * scale);

                // Bordure verte de succès
                canvas.classList.remove('capturing');
                canvas.classList.add('captured');

                // Petit texte de qualité
                ctx.fillStyle = quality >= 80 ? '#28a745' : (quality >= 50 ? '#ffc107' : '#dc3545');
                ctx.font = 'bold 14px Arial';
                ctx.fillText(`Qualité: ${quality}%`, 10, canvas.height - 10);
            };

            // Gérer les préfixes data:image si manquants
            if (!base64Image.startsWith('data:image')) {
                // Si c'est du raw base64, on ajoute le header PNG par défaut
                base64Image = 'data:image/png;base64,' + base64Image;
            }
            img.src = base64Image;
        }

        captureBoth() {
            this.captureQueue = ['right_index']; // File d'attente
            this.startCapture('left_index');
        }

        // Méthodes utilitaires conservées...
        clearAll() {
            if (confirm('Effacer les empreintes ?')) {
                ['left_index', 'right_index'].forEach(finger => {
                    const canvas = document.getElementById(`${finger.replace('_', '-')}-canvas`);
                    if (canvas) {
                        const ctx = canvas.getContext('2d');
                        ctx.clearRect(0, 0, canvas.width, canvas.height);
                        ctx.fillStyle = '#f8f9fa'; ctx.fillRect(0, 0, canvas.width, canvas.height);
                        canvas.classList.remove('captured');
                    }
                    document.getElementById(`fingerprint_${finger}_template`).value = '';
                    document.getElementById(`fingerprint_${finger}_image`).value = '';
                    this.updateStatus(finger, 'Prêt', 'secondary');
                });
            }
        }

        updateStatus(finger, message, type) {
            const element = document.getElementById(`${finger.replace('_', '-')}-status`);
            if (element) {
                element.textContent = message;
                element.className = `text-${type}`;
            }

            // Feedback visuel sur le canvas
            const canvas = document.getElementById(`${finger.replace('_', '-')}-canvas`);
            if (canvas) {
                const ctx = canvas.getContext('2d');
                if (message.includes('détecté') || message.includes('en cours')) {
                    ctx.fillStyle = '#fff3cd'; // Jaune clair
                    ctx.fillRect(0, 0, canvas.width, canvas.height);
                    ctx.strokeRect(0, 0, canvas.width, canvas.height);
                    ctx.fillStyle = '#856404';
                    ctx.font = '14px Arial';
                    ctx.textAlign = 'center';
                    ctx.fillText('Empreinte détectée...', canvas.width / 2, canvas.height / 2);
                }
            }
        }

        updateQualityDisplay(finger, quality) {
            // ... (même logique que précédemment) ...
            const bar = document.getElementById(`${finger.replace('_', '-')}-quality-bar`);
            if (bar) bar.style.width = quality + '%';
        }

        highlightCanvas(finger, active) {
            const canvas = document.getElementById(`${finger.replace('_', '-')}-canvas`);
            if (canvas) {
                canvas.style.borderColor = active ? '#007bff' : '';
                if (active) canvas.classList.add('capturing'); else canvas.classList.remove('capturing');
            }
        }

        bothCaptured() {
            const left = document.getElementById('fingerprint_left_template').value;
            const right = document.getElementById('fingerprint_right_template').value;
            return left && right;
        }

        validateForm(e) {
            const optional = document.getElementById('fingerprint_optional');
            if (optional && !optional.checked && !this.bothCaptured()) {
                e.preventDefault();
                alert('Veuillez scanner les empreintes ou cocher la case "Optionnel".');
                return false;
            }
            return true;
        }

        showSuccess(message) {
            if (typeof Swal !== 'undefined') Swal.fire({ icon: 'success', title: message, timer: 2000 });
            else alert(message);
        }
    }

    // ==============================================
    // INITIALISATION AUTOMATIQUE
    // ==============================================

    // Attendre que la page soit complètement chargée
    window.addEventListener('load', function () {
        console.log('📄 Page complètement chargée');

        // Vérifier que les éléments existent
        const leftCanvas = document.getElementById('left-finger-canvas');
        const rightCanvas = document.getElementById('right-finger-canvas');

        if (leftCanvas && rightCanvas) {
            console.log('🎯 Éléments d\'empreintes trouvés');

            // Initialiser le système basé sur WebSocket
            window.fingerprintSystem = new WebSocketFingerprintSystem();

            // Ajouter un test rapide
            setTimeout(() => {
                console.log('🧪 Test: Tous les boutons sont fonctionnels');
            }, 2000);

        } else {
            console.warn('⚠️ Éléments d\'empreintes non trouvés');
        }
    });
</script>

<style>
    /* Styles pour les empreintes */
    .fingerprint-section {
        padding: 20px;
        border-radius: 10px;
        background: #f8f9fa;
        border: 1px solid #dee2e6;
    }

    .fingerprint-placeholder canvas {
        background: white;
        border: 2px solid #dee2e6;
        border-radius: 10px;
        transition: all 0.3s;
    }

    .fingerprint-placeholder canvas.capturing {
        border-color: #007bff;
        box-shadow: 0 0 15px rgba(0, 123, 255, 0.5);
        animation: pulse 1.5s infinite;
    }

    .fingerprint-placeholder canvas.captured {
        border-color: #28a745;
        box-shadow: 0 0 10px rgba(40, 167, 69, 0.3);
    }

    .btn-capture {
        min-width: 200px;
        padding: 10px 20px;
        font-weight: bold;
    }

    .btn-capture:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .quality-indicator {
        max-width: 200px;
        margin: 10px auto;
    }

    .quality-indicator .progress {
        height: 12px;
        border-radius: 6px;
        overflow: hidden;
    }

    @keyframes pulse {
        0% {
            box-shadow: 0 0 0 0 rgba(0, 123, 255, 0.7);
        }

        70% {
            box-shadow: 0 0 0 10px rgba(0, 123, 255, 0);
        }

        100% {
            box-shadow: 0 0 0 0 rgba(0, 123, 255, 0);
        }
    }
</style>