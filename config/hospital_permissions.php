<?php

/*
| Droits du compte hôpital que l'administrateur peut retirer, par module et par action.
| Chaque module regroupe des préfixes de noms de routes (routes/web_hospital.php).
| L'action d'une route est déduite de la dernière partie de son nom (voir "actions").
*/

return [

    'actions' => [
        'add' => 'Ajouter',
        'edit' => 'Modifier',
        'status' => 'Activer / Désactiver',
        'delete' => 'Supprimer',
    ],

    // Dernière partie du nom de route => action
    'route_actions' => [
        'add' => 'add',
        'create' => 'add',
        'store' => 'add',
        'storeDoctor' => 'add',
        'storeSageF' => 'add',
        'store.patient' => 'add',
        'store.enfant' => 'add',
        'update' => 'edit',
        'edit' => 'edit',
        'chief' => 'edit',
        'delete.watermark' => 'edit',
        'status' => 'status',
        'delete' => 'delete',
        'destroy' => 'delete',
    ],

    'modules' => [
        'doctor' => ['label' => 'Médecins & sages-femmes', 'prefixes' => ['hospital.doctor.']],
        'infirmier' => ['label' => 'Infirmiers', 'prefixes' => ['hospital.infirmier.']],
        'pharmacy' => ['label' => 'Pharmaciens', 'prefixes' => ['hospital.pharmacy.']],
        'secretariat' => ['label' => 'Secrétaires', 'prefixes' => ['hospital.secretariat.']],
        'cashier' => ['label' => 'Caissières', 'prefixes' => ['hospital.cashier.']],
        'accountant' => ['label' => 'Comptables', 'prefixes' => ['hospital.accountant.']],
        'service' => ['label' => 'Services', 'prefixes' => ['hospital.service.']],
        'bedroom' => ['label' => 'Chambres & lits', 'prefixes' => ['hospital.bedroom.', 'hospital.bed.']],
        'type_doctor' => ['label' => 'Spécialités médicales', 'prefixes' => ['hospital.type.doctor.']],
        'type_consultation' => ['label' => 'Types de consultation', 'prefixes' => ['hospital.type.consultation.']],
        'type_examen' => ['label' => "Types d'examen", 'prefixes' => ['hospital.type.examen.']],
        'type_assurance' => ['label' => 'Assurances', 'prefixes' => ['hospital.type.assurance.']],
        'declaration' => ['label' => 'Déclarations (naissances & décès)', 'prefixes' => ['hospital.declaration.']],
        'profile' => ['label' => "Profil de l'hôpital", 'prefixes' => ['hospital.update', 'hospital.delete.watermark']],
    ],
];
