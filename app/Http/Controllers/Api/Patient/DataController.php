<?php

namespace App\Http\Controllers\Api\Patient;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patient\PatientRequest;
use App\Models\Patient;
use App\Models\RendezVous;
use App\Models\SubPrefecture;
use App\Models\User;
use App\Repositories\Patient\PatientRepository;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;

class DataController extends Controller
{
    public function updateFcmToken(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fcm_token' => 'required_without_all:token,device_token,push_token|nullable|string',
            'token' => 'nullable|string',
            'device_token' => 'nullable|string',
            'push_token' => 'nullable|string',
            'device_type' => 'nullable|string|max:50',
            'platform' => 'nullable|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Le champ token ou fcm_token est requis.',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $fcmToken = $request->input('fcm_token')
                ?: ($request->input('token')
                ?: ($request->input('device_token')
                ?: $request->input('push_token')));

            $rawDevice = strtolower(trim($request->input('device_type')
                ?: ($request->input('platform')
                ?: ($request->input('type') ?: ''))));

            if (str_contains($rawDevice, 'ios') || str_contains($rawDevice, 'iphone') || str_contains($rawDevice, 'ipad') || str_contains($rawDevice, 'apple')) {
                $deviceType = 'ios';
            } elseif (str_contains($rawDevice, 'android')) {
                $deviceType = 'android';
            } else {
                $deviceType = $rawDevice ?: 'android';
            }

            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Utilisateur non authentifié.'
                ], 401);
            }

            // 1. Sauvegarder sur l'utilisateur
            $user->fcm_token = $fcmToken;
            $user->device_type = $deviceType;
            $user->save();

            // 2. Sauvegarder sur le profil patient s'il existe
            if ($user->patient) {
                $user->patient->fcm_token = $fcmToken;
                $user->patient->device_type = $deviceType;
                $user->patient->save();

                // 3. Synchroniser également avec OneSignalToken pour compatibilité
                try {
                    \App\Models\OneSignalToken::where('patient_id', $user->patient->id)
                        ->orWhere('token', $fcmToken)
                        ->delete();

                    \App\Models\OneSignalToken::create([
                        'patient_id' => $user->patient->id,
                        'token' => $fcmToken
                    ]);
                } catch (\Exception $ex) {
                    Log::warning('OneSignalToken sync warning: ' . $ex->getMessage());
                }
            }

            return response()->json([
                'status' => 'success',
                'message' => 'FCM Token (Push Notification) mis à jour avec succès.',
                'fcm_token' => $fcmToken,
                'device_type' => $deviceType,
                'user_id' => $user->id,
                'patient_id' => optional($user->patient)->id,
            ], 200);
        } catch (\Exception $e) {
            Log::error('Erreur updateFcmToken: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Erreur lors de la mise à jour du FCM Token: ' . $e->getMessage()
            ], 500);
        }
    }

    public function createRendezVous(Request $request)
    {
        // Validation
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'heure' => 'required|string',
            'motif' => 'required|string',
            'doctor_id' => 'nullable|integer',
            'notes' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation échouée',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $patient = Auth::user()->patient;
            if (!$patient) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Profil patient introuvable.'
                ], 404);
            }

            $doctorId = $request->doctor_id;
            if ($doctorId) {
                // Trouver le bon ID de médecin (soit ID table doctors, soit user_id)
                $doc = \App\Models\Doctor::where('id', $doctorId)->orWhere('user_id', $doctorId)->first();
                if ($doc) {
                    $doctorId = $doc->id;
                }
            } else {
                // Si non spécifié, prendre un médecin de l'hôpital du patient
                $hospitalId = $patient->hospital_id ?? 1;
                $firstDoc = \App\Models\Doctor::where('hospital_id', $hospitalId)->first();
                $doctorId = optional($firstDoc)->id ?? 1;
            }

            // Gérer l'image si fournie
            $imageName = '';
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->storeAs('public/rendez-vous', $imageName);
            }

            // Créer le rendez-vous
            $rendezVous = new RendezVous();
            $rendezVous->title = $request->title;
            $rendezVous->date = $request->date;
            $rendezVous->heure = $request->heure;
            $rendezVous->motif = $request->motif;
            $rendezVous->image = $imageName;
            $rendezVous->patient_id = $patient->id;
            $rendezVous->doctor_id = $doctorId;
            $rendezVous->status = 'pending';

            // Sauvegarder les données supplémentaires dans un champ JSON
            $rendezVous->details = json_encode([
                'heure' => $request->heure,
                'motif' => $request->motif,
                'notes' => $request->notes,
                'duree' => $request->duree ?? '30 minutes',
            ]);

            $rendezVous->save();

            return response()->json([
                'status' => 'success',
                'message' => 'Rendez-vous créé avec succès',
                'rendez_vous' => $rendezVous
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Erreur lors de la création du rendez-vous: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getDoctors()
    {
        try {
            // Jointure entre users et doctors
            $doctors = User::select(
                'users.id',
                'users.name',
                'users.prenom',
                'users.email',
                'doctors.contact as telephone',
                'doctors.img_url as photo',
                'doctors.type_name as specialite',
                'doctors.service_hospital_id'
            )
                ->join('doctors', 'users.id', '=', 'doctors.user_id')
                ->where('users.role_as', 'doctor')
                ->orderBy('users.name')
                ->get()
                ->map(function ($doctor) {
                    return [
                        'id' => $doctor->id,
                        'name' => 'Dr. ' . trim($doctor->name . ' ' . $doctor->prenom),
                        'specialite' => $doctor->specialite ?? 'Médecin Généraliste',
                        'email' => $doctor->email ?? 'Non spécifié',
                        'telephone' => $doctor->telephone ?? 'Non spécifié',
                        'photo' => $doctor->photo ? asset('assets/uploads/doctor/' . $doctor->photo) : null,
                        'service_hospital_id' => $doctor->service_hospital_id,
                    ];
                });

            return response()->json([
                'status' => 'success',
                'doctors' => $doctors,
                'total' => $doctors->count(),
            ], 200);
        } catch (\Exception $e) {
            Log::error('ERREUR getDoctors: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'Erreur serveur'], 500);
        }
    }
    public function instance()
    {
        return new PatientRepository();
    }

    public function show()
    {
        return response(['patient' => Patient::where('id', Auth::user()->patient->id)->with('user', 'habitualResidence', 'currentResidence', 'lieuNaissance', 'hospital')->first()], 200);
    }

    public function cities()
    {
        return response(['cities' => SubPrefecture::all()], 200);
    }

    public function update(PatientRequest $request)
    {
        $res = $this->instance()->update($request);

        if (($res['status'] ?? 'error') === 'error') {
            return response()->json([
                'status' => 'error',
                'message' => $res['message'] ?? 'Erreur lors de la mise à jour'
            ], 400);
        }

        return response()->json([
            'status' => 'success',
            'message' => $res['message'] ?? 'Données mises à jour avec succès',
            'patient' => $res['patient'] ?? null,
            'photo_url' => $res['photo_url'] ?? null,
        ], 200);
    }

    public function consultations()
    {
        $consultations = $this->instance()->consultations();

        $total = $consultations->count();
        $enAttente = $consultations->filter(function ($c) {
            return ($c->status == 0 && ($c->call_status === 'pending' || $c->call_status === 'payment_pending' || empty($c->call_status))) 
                || in_array($c->call_status, ['pending', 'payment_pending']);
        })->count();

        $enCours = $consultations->filter(function ($c) {
            return in_array($c->call_status, ['calling', 'in_progress', 'accepted', 'in_call']) || ($c->is_call_active ?? 0) == 1;
        })->count();

        $terminees = $consultations->filter(function ($c) {
            return $c->status == 1 || in_array($c->call_status, ['completed', 'ended', 'doctor_ended']);
        })->count();

        $annulees = $consultations->filter(function ($c) {
            return $c->status == 2 || in_array($c->call_status, ['cancelled', 'rejected']);
        })->count();

        return response([
            'status' => 'success',
            'total' => $total,
            'stats' => [
                'total' => $total,
                'en_attente' => $enAttente,
                'en_cours' => $enCours,
                'terminees' => $terminees,
                'annulees' => $annulees,
            ],
            'consultations' => $consultations
        ], 200);
    }

    public function declarations()
    {
        $declarations = $this->instance()->declarations();
        $total = $declarations->count();
        $naissances = $declarations->filter(fn($d) => !is_null($d->naissance))->count();
        $deces = $declarations->filter(fn($d) => !is_null($d->deces))->count();

        return response([
            'status' => 'success',
            'total' => $total,
            'stats' => [
                'total' => $total,
                'naissances' => $naissances,
                'deces' => $deces,
            ],
            'declarations' => $declarations
        ], 200);
    }

    public function detailDeclaration($id)
    {
        try {
            $patient = Auth::user()->patient;
            if (!$patient) {
                return response()->json(['status' => 'error', 'message' => 'Patient introuvable.'], 404);
            }

            $declaration = \App\Models\Declaration::where('id', $id)
                ->where('patient_id', $patient->id)
                ->with([
                    'doctor.user',
                    'hospital',
                    'naissance',
                    'deces',
                    'decesPatient',
                    'patient.user',
                    'consultation.registre'
                ])
                ->first();

            if (!$declaration) {
                return response()->json(['status' => 'error', 'message' => 'Déclaration introuvable.'], 404);
            }

            $type = !is_null($declaration->naissance) ? 'Naissance' : (!is_null($declaration->deces) ? 'Décès' : ($declaration->type ?? 'Médicale'));
            $docUser = optional($declaration->doctor)->user;
            $doctorName = $docUser ? ('Dr. ' . trim(($docUser->name ?? '') . ' ' . ($docUser->prenom ?? ''))) : 'Non renseigné';
            $hospitalName = optional($declaration->hospital)->label 
                ?? optional($declaration->hospital)->nom_direction_generale 
                ?? 'Hôpital Général';

            $printUrl = null;
            if ($declaration->naissance) {
                $printUrl = url("/impression/declaration/naissance/{$declaration->naissance->id}");
            } elseif ($declaration->deces) {
                $printUrl = url("/impression/declaration/deces/{$declaration->deces->id}");
            }

            return response()->json([
                'status' => 'success',
                'declaration' => [
                    'id' => $declaration->id,
                    'type' => $type,
                    'date' => $declaration->date ?? date('Y-m-d', strtotime($declaration->created_at)),
                    'code_declaration' => $declaration->code ?? ('DECL-' . str_pad($declaration->id, 5, '0', STR_PAD_LEFT)),
                    'doctor' => [
                        'name' => $doctorName,
                        'telephone' => optional($declaration->doctor)->contact,
                    ],
                    'hospital' => [
                        'name' => $hospitalName,
                    ],
                    'naissance' => $declaration->naissance,
                    'deces' => $declaration->deces ?? $declaration->decesPatient,
                    'print_pdf_url' => $printUrl,
                    'created_at' => date('Y-m-d H:i:s', strtotime($declaration->created_at)),
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Erreur serveur: ' . $e->getMessage()], 500);
        }
    }

    public function rendezVous()
    {
        try {
            Log::info('=== DEBUT rendezVous() ===');

            $authUser = Auth::user();

            if (!$authUser) {
                return response(['error' => 'Non authentifié'], 401);
            }

            $patient = $authUser->patient;

            if (!$patient) {
                return response(['error' => 'Patient non trouvé'], 404);
            }

            $patientId = $patient->id;
            Log::info("Patient ID récupéré: {$patientId}");

            // CORRECTION: Enlever 'r.heure' et 'r.motif' qui n'existent pas sur la table rendez_vouses
            $rdvItems = DB::table('rendez_vouses as r')
                ->select(
                    'r.id',
                    'r.title',
                    'r.date',
                    'r.heure',
                    'r.motif',
                    'r.image',
                    'r.status',
                    'r.details',
                    'r.doctor_id',
                    'r.consultation_id',
                    'r.created_at',
                    'r.updated_at',
                    'h.id as hospital_id',
                    'h.nom_direction_generale as hospital_name',
                    'h.label as label',
                    'h.label as hospital_label',
                    'u.name as doctor_name',
                    'u.prenom as doctor_prenom',
                    'u.email as doctor_email',
                    'd.contact as doctor_telephone',
                    'd.img_url as doctor_photo',
                    'd.type_name as doctor_type',
                    'd.type_doctor_id',
                    'd.service_hospital_id'
                )
                ->leftJoin('consultations as c', 'r.consultation_id', '=', 'c.id')
                ->leftJoin('users as u', function ($join) {
                    $join->on('r.doctor_id', '=', 'u.id')
                        ->where('u.role_as', 'doctor');
                })
                ->leftJoin('doctors as d', 'u.id', '=', 'd.user_id')
                ->leftJoin('hospitals as h', function ($join) {
                    $join->on('c.hospital_id', '=', 'h.id')
                        ->orOn('d.hospital_id', '=', 'h.id');
                })
                ->where('r.patient_id', $patientId)
                ->get();

            $existingConsultationIds = $rdvItems->pluck('consultation_id')->filter()->toArray();

            $onlineConsultations = DB::table('consultations as c')
                ->select(
                    'c.id',
                    'c.motif_consultation',
                    'c.desired_date',
                    'c.desired_time',
                    'c.date_consultation',
                    'c.status',
                    'c.call_status',
                    'c.doctor_id',
                    'c.hospital_id',
                    'c.created_at',
                    'c.updated_at',
                    'h.nom_direction_generale as hospital_name',
                    'h.label as label',
                    'h.label as hospital_label',
                    'u.name as doctor_name',
                    'u.prenom as doctor_prenom',
                    'u.email as doctor_email',
                    'd.contact as doctor_telephone',
                    'd.img_url as doctor_photo',
                    'd.type_name as doctor_type',
                    'd.service_hospital_id'
                )
                ->leftJoin('hospitals as h', 'c.hospital_id', '=', 'h.id')
                ->leftJoin('users as u', function ($join) {
                    $join->on('c.doctor_id', '=', 'u.id')
                        ->where('u.role_as', 'doctor');
                })
                ->leftJoin('doctors as d', 'u.id', '=', 'd.user_id')
                ->where('c.patient_id', $patientId)
                ->when(!empty($existingConsultationIds), function ($q) use ($existingConsultationIds) {
                    $q->whereNotIn('c.id', $existingConsultationIds);
                })
                ->get();

            $formattedRdv = $rdvItems->map(function ($rdv) {
                $details = [];
                if (!empty($rdv->details)) {
                    if (is_array($rdv->details)) {
                        $details = $rdv->details;
                    } elseif (is_string($rdv->details)) {
                        $decoded = json_decode($rdv->details, true);
                        if (is_array($decoded)) {
                            $details = $decoded;
                        } else {
                            $details = ['raw' => $rdv->details];
                        }
                    }
                }

                $doctorFullName = 'Médecin non spécifié';
                if ($rdv->doctor_name && $rdv->doctor_prenom) {
                    $doctorFullName = 'Dr. ' . trim($rdv->doctor_name . ' ' . $rdv->doctor_prenom);
                } elseif ($rdv->doctor_name) {
                    $doctorFullName = 'Dr. ' . $rdv->doctor_name;
                }

                $specialite = $rdv->doctor_type ?? 'Médecin Généraliste';
                $photo = $rdv->doctor_photo ? asset('assets/uploads/doctor/' . $rdv->doctor_photo) : null;
                $hName = $rdv->hospital_name ?? ($details['hospital_name'] ?? null);
                $hLabel = $rdv->label ?? ($rdv->hospital_label ?? ($details['label'] ?? ($details['hospital_label'] ?? $hName)));

                return [
                    'id' => $rdv->id,
                    'title' => $rdv->title,
                    'date' => $rdv->date,
                    'heure' => $rdv->heure ?? ($details['heure'] ?? null),
                    'motif' => $rdv->motif ?? ($details['motif'] ?? ($rdv->title ?? 'Non spécifié')),
                    'notes' => $details['notes'] ?? null,
                    'image' => $rdv->image ? asset('storage/' . $rdv->image) : null,
                    'status' => $rdv->status,
                    'doctor_id' => $rdv->doctor_id,
                    'doctor_name' => $doctorFullName,
                    'doctor_specialite' => $specialite,
                    'doctor_photo' => $photo,
                    'doctor_email' => $rdv->doctor_email,
                    'doctor_telephone' => $rdv->doctor_telephone,
                    'doctor_type' => $rdv->doctor_type,
                    'service_hospital_id' => $rdv->service_hospital_id,
                    'hospital_id' => $rdv->hospital_id ?? ($details['hospital_id'] ?? null),
                    'hospital_name' => $hName,
                    'hospital_label' => $hLabel,
                    'label' => $hLabel,
                    'created_at' => date('Y-m-d H:i:s', strtotime($rdv->created_at)),
                    'updated_at' => date('Y-m-d H:i:s', strtotime($rdv->updated_at)),
                    'details' => array_merge($details, [
                        'hospital_name' => $hName,
                        'hospital_label' => $hLabel,
                        'label' => $hLabel,
                    ]),
                ];
            });

            $formattedOnline = $onlineConsultations->map(function ($c) {
                $doctorFullName = 'Médecin Généraliste';
                if ($c->doctor_name && $c->doctor_prenom) {
                    $doctorFullName = 'Dr. ' . trim($c->doctor_name . ' ' . $c->doctor_prenom);
                } elseif ($c->doctor_name) {
                    $doctorFullName = 'Dr. ' . $c->doctor_name;
                } elseif ($c->hospital_name || $c->label) {
                    $doctorFullName = 'Médecin Généraliste (' . ($c->label ?: $c->hospital_name) . ')';
                }

                $date = $c->desired_date ?: ($c->date_consultation ?: date('Y-m-d', strtotime($c->created_at)));
                $heure = $c->desired_time ?: date('H:i', strtotime($c->created_at));
                $motif = $c->motif_consultation ?: 'Téléconsultation en ligne';
                $hName = $c->hospital_name;
                $hLabel = $c->label ?? $c->hospital_name;

                $status = 'pending';
                if ($c->call_status === 'completed' || $c->status == 1) {
                    $status = 'complete';
                } elseif ($c->call_status === 'rejected' || $c->status == 2) {
                    $status = 'cancelled';
                }

                $statusText = 'Payé / Transmis à l\'hôpital';
                if ($c->call_status === 'payment_pending') {
                    $statusText = 'En attente de paiement';
                } elseif ($c->call_status === 'calling' || $c->call_status === 'in_progress') {
                    $statusText = 'Téléconsultation en cours';
                } elseif ($c->call_status === 'completed') {
                    $statusText = 'Téléconsultation terminée';
                }

                return [
                    'id' => 'online_' . $c->id,
                    'title' => 'Téléconsultation : ' . $motif,
                    'date' => $date,
                    'heure' => $heure,
                    'motif' => $motif,
                    'notes' => 'Hôpital: ' . ($hLabel ?? 'Général') . ' | Statut: ' . $statusText,
                    'image' => null,
                    'status' => $status,
                    'doctor_id' => $c->doctor_id,
                    'doctor_name' => $doctorFullName,
                    'doctor_specialite' => $c->doctor_type ?? 'Médecin Généraliste',
                    'doctor_photo' => $c->doctor_photo ? asset('assets/uploads/doctor/' . $c->doctor_photo) : null,
                    'doctor_email' => $c->doctor_email,
                    'doctor_telephone' => $c->doctor_telephone,
                    'doctor_type' => $c->doctor_type ?? 'Téléconsultation',
                    'service_hospital_id' => $c->service_hospital_id,
                    'hospital_id' => $c->hospital_id,
                    'hospital_name' => $hName,
                    'hospital_label' => $hLabel,
                    'label' => $hLabel,
                    'created_at' => date('Y-m-d H:i:s', strtotime($c->created_at)),
                    'updated_at' => date('Y-m-d H:i:s', strtotime($c->updated_at)),
                    'details' => [
                        'heure' => $heure,
                        'motif' => $motif,
                        'hospital_name' => $hName,
                        'hospital_label' => $hLabel,
                        'label' => $hLabel,
                        'call_status' => $c->call_status,
                        'status_label' => $statusText,
                        'is_online' => true,
                    ],
                ];
            });

            $allRdv = $formattedRdv->concat($formattedOnline)->sortByDesc('created_at')->values();

            $today = date('Y-m-d');
            $total = $allRdv->count();

            $aVenir = $allRdv->filter(function ($r) use ($today) {
                if (in_array($r['status'] ?? '', ['cancelled', 'complete'])) {
                    return false;
                }
                if (in_array($r['status'] ?? '', ['pending', 'en_attente'])) {
                    return true;
                }
                $rDate = !empty($r['date']) ? date('Y-m-d', strtotime($r['date'])) : null;
                return $rDate && $rDate >= $today;
            })->count();

            $enAttente = $allRdv->filter(function ($r) {
                return in_array($r['status'] ?? '', ['pending', 'en_attente']);
            })->count();

            $termines = $allRdv->filter(function ($r) {
                return in_array($r['status'] ?? '', ['complete', 'termine', 'effectue']);
            })->count();

            $annules = $allRdv->filter(function ($r) {
                return in_array($r['status'] ?? '', ['cancelled', 'annule', 'rejete']);
            })->count();

            Log::info('Nombre de rendez-vous trouvés: ' . $total);
            Log::info('=== FIN rendezVous() ===');

            return response([
                'success' => true,
                'status' => 'success',
                'total' => $total,
                'count' => $total,
                'stats' => [
                    'total' => $total,
                    'a_venir' => $aVenir,
                    'en_attente' => $enAttente,
                    'termines' => $termines,
                    'annules' => $annules,
                ],
                'rdv' => $allRdv
            ], 200);

        } catch (\Exception $e) {
            Log::error('ERREUR dans rendezVous(): ' . $e->getMessage());
            Log::error('Trace: ' . $e->getTraceAsString());

            return response([
                'success' => false,
                'message' => 'Erreur lors de la récupération des rendez-vous',
                'error' => config('app.debug') ? $e->getMessage() : 'Erreur interne'
            ], 500);
        }
    }

    public function detailRendezVous($id)
    {
        try {
            $patient = Auth::user()->patient;
            if (!$patient) {
                return response()->json(['status' => 'error', 'message' => 'Patient non trouvé'], 404);
            }

            // Cas d'une téléconsultation virtuelle
            if (is_string($id) && str_starts_with($id, 'online_')) {
                $consultId = substr($id, 7);
                $c = \App\Models\Consultation::where('id', $consultId)
                    ->where('patient_id', $patient->id)
                    ->with(['hospital', 'doctor.user', 'prestationHospital.prestationService.service'])
                    ->first();

                if (!$c) {
                    return response()->json(['status' => 'error', 'message' => 'Rendez-vous introuvable'], 404);
                }

                $docUser = optional($c->doctor)->user;
                $docName = $docUser ? ('Dr. ' . trim(($docUser->name ?? '') . ' ' . ($docUser->prenom ?? ''))) : 'Médecin Généraliste';
                $specialite = optional($c->doctor)->type_name ?? 'Médecin Généraliste';
                $hospitalName = optional($c->hospital)->label ?? optional($c->hospital)->nom_direction_generale ?? 'Hôpital Général';

                $date = $c->desired_date ?: ($c->date_consultation ?: date('Y-m-d', strtotime($c->created_at)));
                $heure = $c->desired_time ?: date('H:i', strtotime($c->created_at));

                return response()->json([
                    'status' => 'success',
                    'rendez_vous' => [
                        'id' => 'online_' . $c->id,
                        'title' => 'Téléconsultation : ' . ($c->motif_consultation ?: 'Consultation en ligne'),
                        'date' => $date,
                        'heure' => $heure,
                        'motif' => $c->motif_consultation ?: 'Téléconsultation en ligne',
                        'notes' => 'Téléconsultation médicale en ligne',
                        'status' => $c->call_status === 'completed' || $c->status == 1 ? 'complete' : ($c->call_status === 'rejected' ? 'cancelled' : 'pending'),
                        'is_online' => true,
                        'doctor' => [
                            'id' => $c->doctor_id,
                            'name' => $docName,
                            'specialite' => $specialite,
                            'telephone' => optional($c->doctor)->contact ?? 'Non spécifié',
                            'email' => optional($docUser)->email ?? 'Non spécifié',
                            'photo' => optional($c->doctor)->img_url ? asset('assets/uploads/doctor/' . $c->doctor->img_url) : null,
                        ],
                        'hospital' => [
                            'id' => $c->hospital_id,
                            'name' => $hospitalName,
                            'contact' => optional($c->hospital)->contact ?? 'Non spécifié',
                        ],
                        'created_at' => date('Y-m-d H:i:s', strtotime($c->created_at)),
                    ]
                ], 200);
            }

            // Cas d'un rendez-vous en présentiel
            $rdv = RendezVous::where('id', $id)
                ->where('patient_id', $patient->id)
                ->with(['doctor.user', 'doctor.hospital', 'consultation.hospital'])
                ->first();

            if (!$rdv) {
                return response()->json(['status' => 'error', 'message' => 'Rendez-vous introuvable'], 404);
            }

            $details = is_string($rdv->details) ? (json_decode($rdv->details, true) ?? []) : ($rdv->details ?? []);
            $doctorUser = optional($rdv->doctor)->user;
            $doctorName = $doctorUser ? ('Dr. ' . trim(($doctorUser->name ?? '') . ' ' . ($doctorUser->prenom ?? ''))) : 'Dr. Non assigné';
            $specialite = optional($rdv->doctor)->type_name ?? 'Médecin Généraliste';
            $hospital = optional($rdv->doctor)->hospital ?? optional(optional($rdv->consultation)->hospital)->label;
            $hospitalName = is_object($hospital) ? ($hospital->label ?: ($hospital->nom_direction_generale ?: 'Hôpital Général')) : ($hospital ?: 'Hôpital Général');

            return response()->json([
                'status' => 'success',
                'rendez_vous' => [
                    'id' => $rdv->id,
                    'title' => $rdv->title,
                    'date' => $rdv->date,
                    'heure' => $rdv->heure ?: ($details['heure'] ?? 'Non spécifiée'),
                    'motif' => $rdv->motif ?: ($details['motif'] ?? ($rdv->title ?? 'Non spécifié')),
                    'notes' => $details['notes'] ?? null,
                    'status' => $rdv->status,
                    'image' => $rdv->image ? asset('storage/' . $rdv->image) : null,
                    'is_online' => false,
                    'doctor' => [
                        'id' => $rdv->doctor_id,
                        'name' => $doctorName,
                        'specialite' => $specialite,
                        'telephone' => optional($rdv->doctor)->contact ?? 'Non spécifié',
                        'email' => optional($doctorUser)->email ?? 'Non spécifié',
                        'photo' => optional($rdv->doctor)->img_url ? asset('assets/uploads/doctor/' . $rdv->doctor->img_url) : null,
                    ],
                    'hospital' => [
                        'name' => $hospitalName,
                    ],
                    'created_at' => date('Y-m-d H:i:s', strtotime($rdv->created_at)),
                    'details' => $details,
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Erreur serveur: ' . $e->getMessage()], 500);
        }
    }

    public function deleteRendezVous($id)
    {
        $patient = Auth::user()->patient;
        $rdv = RendezVous::where('id', $id)
            ->where('patient_id', optional($patient)->id)
            ->first();

        if ($rdv) {
            $rdv->delete();
            return response(['status' => 'success', 'message' => 'Rendez-vous supprimé avec succès'], 200);
        }

        return response(['status' => 'error', 'message' => 'Rendez-vous introuvable'], 404);
    }

    public function checkActiveCall()
    {
        try {
            $patient = Auth::user()->patient;
            if (!$patient) {
                return response()->json(['has_active_call' => false], 200);
            }

            $activeConsultation = \App\Models\Consultation::where('patient_id', $patient->id)
                ->where('status', 0)
                ->where(function ($q) {
                    $q->where('is_call_active', 1)
                      ->orWhereIn('call_status', ['calling', 'accepted', 'in_call']);
                })
                ->latest('updated_at')
                ->first();

            if (!$activeConsultation) {
                return response()->json(['has_active_call' => false], 200);
            }

            $docUser = optional(optional($activeConsultation->doctor)->user);
            $doctorName = trim(($docUser->name ?? '') . ' ' . ($docUser->prenom ?? ''));
            $docNameFull = $doctorName ? ('Dr. ' . $doctorName) : 'Médecin de garde';

            $livekitUrl = config('services.livekit.url', 'wss://gemma-14fckk2m.livekit.cloud');
            $patientUser = Auth::user();
            $patientName = trim(($patientUser->name ?? '') . ' ' . ($patientUser->prenom ?? '')) ?: 'Patient';

            $channel = $activeConsultation->call_channel ?: ('consultation_' . $activeConsultation->id . '_' . \Illuminate\Support\Str::random(10));
            if (empty($activeConsultation->call_channel)) {
                $activeConsultation->call_channel = $channel;
                $activeConsultation->save();
            }

            $token = \App\Services\LiveKitTokenService::generateToken(
                $channel,
                'patient_' . $patient->id,
                $patientName
            );

            return response()->json([
                'has_active_call' => true,
                'call' => [
                    'consultation_id' => $activeConsultation->id,
                    'doctor_id' => $activeConsultation->doctor_id,
                    'doctor_name' => $docNameFull,
                    'doctor_photo' => ($docUser && $docUser->photo) ? asset('storage/' . $docUser->photo) : null,
                    'patient_name' => $patientName,
                    'prestation' => optional(optional($activeConsultation->prestationHospital)->prestationService)->libelle ?? $activeConsultation->motif_consultation ?? 'Téléconsultation en direct',
                    'channel' => $channel,
                    'token' => $token,
                    'livekit_url' => $livekitUrl,
                    'call_status' => $activeConsultation->call_status ?: 'calling',
                    'is_call_active' => (bool) $activeConsultation->is_call_active,
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['has_active_call' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function acceptCall(Request $request)
    {
        try {
            $patient = Auth::user()->patient;
            if (!$patient) {
                return response()->json(['status' => 'error', 'message' => 'Patient non trouvé'], 404);
            }

            $activeConsultation = \App\Models\Consultation::where('patient_id', $patient->id)
                ->where('is_call_active', 1)
                ->first();

            if ($activeConsultation) {
                $activeConsultation->update(['call_status' => 'accepted']);
            }

            return response()->json(['status' => 'success', 'message' => 'Appel accepté']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function rejectCall(Request $request)
    {
        try {
            $patient = Auth::user()->patient;
            if (!$patient) {
                return response()->json(['status' => 'error', 'message' => 'Patient non trouvé'], 404);
            }

            $activeConsultation = \App\Models\Consultation::where('patient_id', $patient->id)
                ->where('is_call_active', 1)
                ->first();

            if ($activeConsultation) {
                $activeConsultation->update([
                    'is_call_active' => false,
                    'call_status' => 'rejected'
                ]);
            }

            return response()->json(['status' => 'success', 'message' => 'Appel refusé']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function endCall(Request $request)
    {
        try {
            $patient = Auth::user()->patient;
            if (!$patient) {
                return response()->json(['status' => 'error', 'message' => 'Patient non trouvé'], 404);
            }

            $reason = $request->input('reason', 'ended');
            $duration = (int) $request->input('duration', 0);

            $activeConsultation = \App\Models\Consultation::where('patient_id', $patient->id)
                ->where('is_call_active', 1)
                ->first();

            if ($activeConsultation) {
                $updateData = [
                    'is_call_active' => false,
                    'call_status' => $reason,
                    'call_ended_at' => now(),
                ];
                if ($duration > 0) {
                    $updateData['call_duration'] = $duration;
                }
                $activeConsultation->update($updateData);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Appel terminé avec succès'
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function callHistory()
    {
        try {
            $patient = Auth::user()->patient;
            if (!$patient) {
                return response()->json(['status' => 'error', 'message' => 'Patient non trouvé'], 404);
            }

            $calls = \App\Models\Consultation::where('patient_id', $patient->id)
                ->where(function ($q) {
                    $q->whereNotNull('call_started_at')
                      ->orWhereNotNull('call_ended_at')
                      ->orWhereIn('call_status', ['ended', 'rejected', 'patient_left', 'accepted']);
                })
                ->with(['doctor.user', 'prestationHospital.prestationService'])
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($consultation) {
                    $doctorUser = optional(optional($consultation->doctor)->user);
                    $doctorName = trim(($doctorUser->name ?? '') . ' ' . ($doctorUser->prenom ?? ''));
                    $doctorPhoto = optional($consultation->doctor)->img_url 
                        ? asset('assets/uploads/doctor/' . $consultation->doctor->img_url) 
                        : null;
                    $specialite = optional($consultation->doctor)->type_name ?? 'Médecin Généraliste';

                    return [
                        'id' => $consultation->id,
                        'doctor_name' => $doctorName,
                        'doctor_specialite' => $specialite,
                        'doctor_photo' => $doctorPhoto,
                        'prestation' => optional(optional($consultation->prestationHospital)->prestationService)->libelle ?? 'Consultation',
                        'call_status' => $consultation->call_status ?? 'ended',
                        'call_duration' => (int) ($consultation->call_duration ?? 0),
                        'started_at' => $consultation->call_started_at ? date('Y-m-d H:i', strtotime($consultation->call_started_at)) : date('Y-m-d H:i', strtotime($consultation->created_at)),
                        'ended_at' => $consultation->call_ended_at ? date('Y-m-d H:i', strtotime($consultation->call_ended_at)) : null,
                    ];
                });

            return response()->json([
                'status' => 'success',
                'calls' => $calls,
                'total' => $calls->count(),
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function getServices()
    {
        try {
            // Récupérer les prestations/services disponibles pour téléconsultation (hors hôpitaux DMHP)
            $prestations = \App\Models\PrestationHospital::with(['prestationService.service', 'serviceHospital.service'])
                ->whereHas('serviceHospital.hospital', function ($hq) {
                    $hq->where('is_ucp_fm', false)->orWhereNull('is_ucp_fm');
                })
                ->get()
                ->map(function ($ph) {
                    $libelle = optional($ph->prestationService)->libelle 
                        ?? optional(optional($ph->serviceHospital)->service)->libelle 
                        ?? 'Consultation Générale';

                    $serviceName = optional(optional(optional($ph->prestationService)->service))->libelle 
                        ?? optional(optional($ph->serviceHospital)->service)->libelle 
                        ?? 'Médecine Générale';

                    $prix = (int) ($ph->prix ?? 1000);

                    return [
                        'id' => $ph->id,
                        'prestation_hospital_id' => $ph->id,
                        'libelle' => $libelle,
                        'service' => $serviceName,
                        'prix' => $prix,
                        'montant' => $prix,
                    ];
                });

            // Si aucune prestation d'hôpital n'est encore configurée, utiliser la table Services (hors DMHP)
            if ($prestations->isEmpty()) {
                $prestations = \App\Models\Service::excludingDmhpOnly()->get()->map(function ($s) {
                    return [
                        'id' => $s->id,
                        'prestation_hospital_id' => $s->id,
                        'libelle' => $s->libelle,
                        'service' => $s->libelle,
                        'prix' => 1000,
                        'montant' => 1000,
                    ];
                });
            }

            return response()->json([
                'status' => 'success',
                'services' => $prestations,
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function getHospitals(?Request $request = null)
    {
        try {
            $query = \App\Models\Hospital::with(['localiteH', 'user'])
                ->where('delete', 0)
                ->where(function ($q) {
                    $q->where('is_ucp_fm', false)->orWhereNull('is_ucp_fm');
                });

            if ($request && $request->filled('search')) {
                $search = $request->get('search');
                $query->where(function ($q) use ($search) {
                    $q->where('label', 'like', "%{$search}%")
                        ->orWhere('nom_direction_generale', 'like', "%{$search}%")
                        ->orWhere('district_sanitaire', 'like', "%{$search}%");
                });
            }

            if ($request && $request->filled('district')) {
                $query->where('district_sanitaire', $request->get('district'));
            }

            $hospitals = $query->orderBy('label')
                ->get()
                ->map(function ($h) {
                    $name = $h->label ?: ($h->nom_direction_generale ?: ($h->reference ?: 'Hôpital #' . $h->id));
                    return [
                        'id' => $h->id,
                        'nom' => $name,
                        'name' => $name,
                        'label' => $h->label ?: $name,
                        'reference' => $h->reference,
                        'contact' => $h->contact ?: 'Non renseigné',
                        'email' => $h->user ? $h->user->email : null,
                        'district' => $h->district_sanitaire ?: 'Général',
                        'localite' => $h->localiteH ? $h->localiteH->label : null,
                        'photo' => $h->img_url ? asset('assets/uploads/hospital/' . $h->img_url) : null,
                        'is_teleconsultation_active' => (bool) ($h->is_teleconsultation_active ?? true),
                        'status' => $h->status,
                    ];
                });

            return response()->json([
                'status' => 'success',
                'total' => $hospitals->count(),
                'hospitals' => $hospitals,
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function getHospitalDetail($id)
    {
        try {
            $hospital = \App\Models\Hospital::with(['localiteH', 'user'])
                ->where('delete', 0)
                ->find($id);

            if (!$hospital) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Hôpital introuvable',
                ], 404);
            }

            $name = $hospital->label ?: ($hospital->nom_direction_generale ?: ($hospital->reference ?: 'Hôpital #' . $hospital->id));

            return response()->json([
                'status' => 'success',
                'hospital' => [
                    'id' => $hospital->id,
                    'nom' => $name,
                    'name' => $name,
                    'label' => $hospital->label ?: $name,
                    'reference' => $hospital->reference,
                    'contact' => $hospital->contact ?: 'Non renseigné',
                    'email' => $hospital->user ? $hospital->user->email : null,
                    'district' => $hospital->district_sanitaire ?: 'Général',
                    'localite' => $hospital->localiteH ? $hospital->localiteH->label : null,
                    'photo' => $hospital->img_url ? asset('assets/uploads/hospital/' . $hospital->img_url) : null,
                    'is_teleconsultation_active' => (bool) ($hospital->is_teleconsultation_active ?? true),
                    'status' => $hospital->status,
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function getPendingPaidConsultation()
    {
        try {
            $patient = Auth::user()->patient;
            if (!$patient) {
                return response()->json(['has_pending_paid' => false], 200);
            }

            $paidConsultation = \App\Models\Consultation::where('patient_id', $patient->id)
                ->where('status', 0)
                ->where('montant', '>=', 100)
                ->where('call_status', '!=', 'payment_pending')
                ->whereNotIn('call_status', ['completed'])
                ->latest('updated_at')
                ->first();

            if (!$paidConsultation) {
                return response()->json(['has_pending_paid' => false], 200);
            }

            $hospital = \App\Models\Hospital::find($paidConsultation->hospital_id);
            $hospitalName = $hospital ? ($hospital->label ?: ($hospital->nom_direction_generale ?: $hospital->reference)) : 'Hôpital';

            return response()->json([
                'has_pending_paid' => true,
                'consultation' => [
                    'id' => $paidConsultation->id,
                    'motif' => $paidConsultation->motif_consultation ?? 'Consultation médicale',
                    'montant' => (int) $paidConsultation->montant,
                    'prestation_hospital_id' => $paidConsultation->prestation_hospital_id,
                    'hospital_id' => $paidConsultation->hospital_id,
                    'hospital_name' => $hospitalName,
                    'desired_date' => $paidConsultation->desired_date ?? ($paidConsultation->date_consultation ? date('Y-m-d', strtotime($paidConsultation->date_consultation)) : null),
                    'desired_time' => $paidConsultation->desired_time,
                    'created_at' => $paidConsultation->created_at ? $paidConsultation->created_at->format('Y-m-d H:i') : null,
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['has_pending_paid' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function requestOnlineConsultation(Request $request)
    {
        try {
            $patient = Auth::user()->patient;
            if (!$patient) {
                return response()->json(['status' => 'error', 'message' => 'Patient non trouvé'], 404);
            }

            $livekitUrl = config('services.livekit.url', 'wss://gemma-14fckk2m.livekit.cloud');
            $patientName = trim((Auth::user()->name ?? '') . ' ' . (Auth::user()->prenom ?? '')) ?: 'Patient';

            // 1. Vérifier si le patient a DÉJÀ une consultation RÉELLEMENT payée (non en attente de paiement)
            $existingPaid = \App\Models\Consultation::where('patient_id', $patient->id)
                ->where('status', 0)
                ->where('montant', '>=', 100)
                ->where('call_status', '!=', 'payment_pending')
                ->whereNotIn('call_status', ['completed'])
                ->latest('updated_at')
                ->first();

            if ($existingPaid) {
                $channel = $existingPaid->call_channel ?: ('online_consultation_' . $patient->id . '_' . time());
                $existingPaid->update([
                    'call_status' => 'pending',
                ]);

                $token = \App\Services\LiveKitTokenService::generateToken($channel, 'patient_' . $patient->id, $patientName);

                $hObjAlready = \App\Models\Hospital::find($existingPaid->hospital_id);
                $hName = $hObjAlready ? ($hObjAlready->label ?: ($hObjAlready->nom_direction_generale ?: $hObjAlready->reference)) : 'Hôpital';

                return response()->json([
                    'status' => 'success',
                    'already_paid' => true,
                    'consultation_id' => $existingPaid->id,
                    'channel' => $channel,
                    'livekit_url' => $livekitUrl,
                    'token' => $token,
                    'service' => $existingPaid->motif_consultation ?? 'Consultation médicale',
                    'prestation_hospital_id' => $existingPaid->prestation_hospital_id,
                    'hospital_id' => $existingPaid->hospital_id,
                    'hospital_name' => $hName,
                    'desired_date' => $existingPaid->desired_date,
                    'desired_time' => $existingPaid->desired_time,
                    'montant' => (int) $existingPaid->montant,
                    'message' => 'Votre demande de téléconsultation a déjà été réglée et est enregistrée auprès de l\'hôpital sélectionné.'
                ], 200);
            }

            $prestationHospitalId = $request->input('prestation_hospital_id') 
                ?? $request->input('service_id') 
                ?? $request->input('prestation_id');

            if ($prestationHospitalId && !is_numeric($prestationHospitalId)) {
                $prestationHospitalId = null;
            }
            if ($prestationHospitalId) {
                $prestationHospitalId = (int) $prestationHospitalId;
            }

            $rawHospitalId = $request->input('hospital_id') ?: ($patient->hospital_id ?? 1);
            $hospitalId = (int) $rawHospitalId;
            if ($hospitalId <= 0) {
                $hospitalId = 1;
            }

            $desiredDate = $request->input('desired_date');
            if (empty($desiredDate) || strlen($desiredDate) < 8) {
                $desiredDate = date('Y-m-d');
            }

            $desiredTime = $request->input('desired_time');
            if (empty($desiredTime)) {
                $desiredTime = date('H:i');
            }

            $motif = $request->input('motif');
            $ph = null;
            if ($prestationHospitalId) {
                $ph = \App\Models\PrestationHospital::with(['prestationService.service', 'serviceHospital.service'])->find($prestationHospitalId);
                if ($ph && !$motif) {
                    $motif = optional($ph->prestationService)->libelle 
                        ?? optional(optional($ph->serviceHospital)->service)->libelle;
                } else if (!$motif) {
                    $serv = \App\Models\Service::find($prestationHospitalId);
                    if ($serv) {
                        $motif = $serv->libelle;
                    }
                }
            }

            if (!$motif) {
                $motif = 'Téléconsultation en ligne';
            }

            $servicePrice = $ph ? (int) ($ph->prix ?? 1000) : 1000;
            $amount = (int) $request->input('amount', $servicePrice);
            if ($amount <= 0) {
                $amount = $servicePrice;
            }

            // Nettoyer les anciens essais de paiement non aboutis (unpaid)
            \App\Models\Consultation::where('patient_id', $patient->id)
                ->where('call_status', 'payment_pending')
                ->delete();

            // Clore tout ancien appel actif non terminé pour ce patient
            \App\Models\Consultation::where('patient_id', $patient->id)
                ->where('is_call_active', 1)
                ->update([
                    'is_call_active' => false,
                    'call_status' => 'cancelled',
                    'call_ended_at' => now(),
                ]);

            $channel = 'online_consultation_' . $patient->id . '_' . time();
            $consultation = \App\Models\Consultation::create([
                'patient_id' => $patient->id,
                'doctor_id' => null, // Non assigné pour le moment (tous les médecins généralistes de l'hôpital sélectionné recevront la demande)
                'status' => 0,
                'is_call_active' => false, // Ne pas sonner en direct, c'est une demande programmée avec rdv
                'call_status' => 'payment_pending',
                'call_channel' => $channel,
                'call_started_at' => null,
                'date_consultation' => $desiredDate,
                'desired_date' => $desiredDate,
                'desired_time' => $desiredTime,
                'admission_id' => null,
                'prestation_hospital_id' => $prestationHospitalId,
                'motif_consultation' => $motif,
                'hospital_id' => $hospitalId,
                'montant' => $amount,
            ]);

            try {
                \App\Models\RendezVous::create([
                    'title' => 'Téléconsultation : ' . $motif,
                    'date' => $desiredDate,
                    'heure' => $desiredTime,
                    'motif' => $motif,
                    'patient_id' => $patient->id,
                    'doctor_id' => 0,
                    'consultation_id' => $consultation->id,
                    'status' => 'pending',
                    'image' => null,
                    'details' => json_encode([
                        'heure' => $desiredTime,
                        'motif' => $motif,
                        'hospital_id' => $hospitalId,
                        'is_online' => true,
                    ])
                ]);
            } catch (\Throwable $eRdv) {
                \Illuminate\Support\Facades\Log::warning("Erreur création rendez_vous lié: " . $eRdv->getMessage());
            }

            $token = null;
            try {
                $token = \App\Services\LiveKitTokenService::generateToken($channel, 'patient_' . $patient->id, $patientName);
            } catch (\Throwable $tkErr) {
                \Illuminate\Support\Facades\Log::warning("LiveKit token generation warning: " . $tkErr->getMessage());
                $token = "token_consultation_" . $consultation->id;
            }

            // Génération de la session de paiement Wave Checkout API
            $waveLaunchUrl = null;
            $waveSessionId = null;
            $paymentMethod = strtolower($request->input('payment_method', 'wave'));
            $waveApiKey = env('WAVE_API_KEY') ?? config('services.wave.api_key');

            if ($paymentMethod === 'wave' && $waveApiKey) {
                try {
                    $client = new \GuzzleHttp\Client();
                    $appUrl = config('app.url', 'https://gemma.app');
                    if (!str_starts_with($appUrl, 'https://')) {
                        $appUrl = 'https://gemma.app';
                    }
                    $response = $client->post('https://api.wave.com/v1/checkout/sessions', [
                        'headers' => [
                            'Authorization' => 'Bearer ' . $waveApiKey,
                            'Content-Type'  => 'application/json',
                        ],
                        'json' => [
                            'amount'           => (string) $amount,
                            'currency'         => 'XOF',
                            'error_url'        => $appUrl . '/dashboard?payment=failed',
                            'success_url'      => $appUrl . '/dashboard?payment=success',
                            'client_reference' => 'CONSULTATION_' . $consultation->id,
                        ],
                        'verify' => false,
                        'http_errors' => false,
                        'timeout' => 10,
                    ]);

                    if ($response->getStatusCode() === 200 || $response->getStatusCode() === 201) {
                        $waveData = json_decode($response->getBody()->getContents(), true);
                        $waveSessionId = $waveData['id'] ?? null;
                        $waveLaunchUrl = $waveData['wave_launch_url'] ?? $waveData['wave_checkout_url'] ?? null;
                    }
                } catch (\Throwable $wErr) {
                    \Illuminate\Support\Facades\Log::warning("Wave API Checkout Exception: " . $wErr->getMessage());
                }
            }

            $hObj = \App\Models\Hospital::find($hospitalId);
            $hospitalName = $hObj ? ($hObj->label ?: ($hObj->nom_direction_generale ?: $hObj->reference)) : 'Hôpital';

            return response()->json([
                'status' => 'success',
                'consultation_id' => $consultation->id,
                'channel' => $channel,
                'livekit_url' => config('services.livekit.url', 'wss://gemma-14fckk2m.livekit.cloud'),
                'token' => $token,
                'service' => $motif,
                'hospital_id' => $hospitalId,
                'hospital_name' => $hospitalName,
                'desired_date' => $desiredDate,
                'desired_time' => $desiredTime,
                'wave_session_id' => $waveSessionId,
                'wave_launch_url' => $waveLaunchUrl,
            ], 201);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Erreur requestOnlineConsultation: " . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function verifyWavePayment(Request $request, $id)
    {
        try {
            $consultation = \App\Models\Consultation::find($id);
            if (!$consultation) {
                return response()->json(['paid' => false, 'message' => 'Consultation non trouvée'], 404);
            }

            // Si déjà validée et payée
            if ($consultation->call_status !== 'payment_pending' && $consultation->montant >= 100) {
                return response()->json(['paid' => true, 'status' => 'succeeded', 'consultation_id' => $consultation->id]);
            }

            $sessionId = $request->query('session_id');
            $waveApiKey = env('WAVE_API_KEY') ?? config('services.wave.api_key');

            if ($sessionId && $waveApiKey) {
                try {
                    $client = new \GuzzleHttp\Client();
                    $response = $client->get("https://api.wave.com/v1/checkout/sessions/{$sessionId}", [
                        'headers' => [
                            'Authorization' => 'Bearer ' . $waveApiKey,
                            'Accept'        => 'application/json',
                        ],
                        'verify' => false,
                        'http_errors' => false,
                        'timeout' => 8,
                    ]);

                    if ($response->getStatusCode() === 200) {
                        $waveData = json_decode($response->getBody()->getContents(), true);
                        $paymentStatus = strtolower($waveData['payment_status'] ?? '');
                        $checkoutStatus = strtolower($waveData['checkout_status'] ?? '');

                        if ($paymentStatus === 'succeeded' || $checkoutStatus === 'complete') {
                            $consultation->update([
                                'montant' => (int) ($waveData['amount'] ?? $consultation->montant),
                                'is_call_active' => false,
                                'call_status' => 'pending',
                            ]);
                            return response()->json(['paid' => true, 'status' => 'succeeded', 'consultation_id' => $consultation->id]);
                        }
                    }
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::warning("Wave Payment Verification Exception: " . $e->getMessage());
                }
            }

            // Si l'utilisateur clique sur la validation explicite du paiement (ex: Mobile Money ou mode test local)
            if ($request->query('confirm') === '1' || $request->input('confirm') === 1) {
                $consultation->update([
                    'is_call_active' => false,
                    'call_status' => 'pending',
                ]);
                return response()->json([
                    'paid' => true,
                    'status' => 'succeeded',
                    'consultation_id' => $consultation->id
                ]);
            }

            return response()->json([
                'paid' => false,
                'status' => 'payment_pending',
                'message' => 'Le paiement n\'a pas encore été validé.',
                'consultation_id' => $consultation->id
            ]);
        } catch (\Exception $e) {
            return response()->json(['paid' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function waveWebhook(Request $request)
    {
        try {
            $data = $request->all();
            $event = $data['type'] ?? null;

            if ($event === 'checkout.session.completed') {
                $session = $data['data'] ?? [];
                $clientRef = $session['client_reference'] ?? '';
                if (str_starts_with($clientRef, 'CONSULTATION_')) {
                    $consultationId = (int) str_replace('CONSULTATION_', '', $clientRef);
                    $consultation = \App\Models\Consultation::find($consultationId);
                    if ($consultation) {
                        $consultation->update([
                            'montant' => (int) ($session['amount'] ?? 100),
                            'is_call_active' => false,
                            'call_status' => 'pending',
                        ]);
                    }
                }
            }
            return response()->json(['status' => 'received'], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function checkOnlineConsultationStatus($id)
    {
        try {
            $consultation = \App\Models\Consultation::findOrFail($id);
            $assigned = !is_null($consultation->doctor_id);
            $doctorName = null;

            if ($assigned && $consultation->doctor) {
                $doctorUser = $consultation->doctor->user;
                $doctorName = trim(($doctorUser->name ?? '') . ' ' . ($doctorUser->prenom ?? ''));
            }

            return response()->json([
                'consultation_id' => $consultation->id,
                'is_call_active' => (bool)$consultation->is_call_active,
                'call_status' => $consultation->call_status,
                'assigned' => $assigned,
                'doctor_name' => $doctorName,
                'channel' => $consultation->call_channel,
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Récupère la toute dernière consultation du patient connecté avec tous ses détails et documents
     */
    public function latestConsultation()
    {
        try {
            $patient = Auth::user()->patient;
            if (!$patient) {
                return response()->json(['status' => 'error', 'message' => 'Profil patient non trouvé'], 404);
            }

            // Récupérer la dernière consultation créée
            $latest = \App\Models\Consultation::where('patient_id', $patient->id)
                ->orderByDesc('created_at')
                ->first();

            if (!$latest) {
                return response()->json([
                    'status' => 'success',
                    'consultation' => null,
                    'documents' => null,
                    'meta' => null,
                    'message' => 'Aucune consultation trouvée pour ce patient.'
                ], 200);
            }

            return $this->parcoursDetail($latest->id);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Erreur lors de la récupération de la dernière consultation: ' . $e->getMessage()], 500);
        }
    }

    public function parcoursDetail($id)
    {
        try {
            $patient = Auth::user()->patient;
            if (!$patient) {
                return response()->json(['status' => 'error', 'message' => 'Patient non trouvé'], 404);
            }

            $consultation = \App\Models\Consultation::with([
                'patient.user',
                'patient.lieuNaissance',
                'patient.currentResidence',
                'hospital.user',
                'doctor.user',
                'infirmier.user',
                'admission.infirmier.user',
                'admission.doctor.user',
                'admission.cashier.user',
                'admission.secretariat.user',
                'prestationHospital.prestationService.service',
                'registre.registreConsultationCurative',
                'registre.registreAccouchement',
                'registre.registreConsultationPreNatale',
                'registre.registreConsultationPostNatale',
                'ordonnance.prescriptions.drug',
                'ordonnance.prescriptions.drugHospital.drug',
                'ordonnances.prescriptions.drug',
                'ordonnances.prescriptions.drugHospital.drug',
                'examen.examens',
                'bulletinExamen.examens',
                'arret',
                'declaration',
                'hospitalisation'
            ])
            ->where('patient_id', $patient->id)
            ->findOrFail($id);

            $hospitalName = optional($consultation->hospital)->label 
                ?: (optional(optional($consultation->hospital)->user)->name 
                ?: (optional($consultation->hospital)->name 
                ?: 'Hôpital Général'));

            $serviceName = optional(optional($consultation->prestationHospital)->prestationService)->libelle 
                ?? optional(optional(optional(optional($consultation->prestationHospital)->prestationService)->service))->libelle 
                ?? 'Consultation générale';

            $isOnline = !empty($consultation->call_channel) || !empty($consultation->desired_date) || empty($consultation->admission_id);

            // 1. Doctor
            $doctorUser = optional($consultation->doctor)->user ?: optional(optional($consultation->admission)->doctor)->user;
            $doctorName = $doctorUser ? trim(($doctorUser->name ?? '') . ' ' . ($doctorUser->prenom ?? '')) : null;
            if ($doctorName) {
                $doctorName = 'Dr. ' . $doctorName;
            } else {
                $doctorName = 'En attente d\'attribution';
            }

            // 2. Infirmier
            $infirmierUser = optional($consultation->infirmier)->user ?: optional(optional($consultation->admission)->infirmier)->user;
            $infirmierName = $infirmierUser ? trim(($infirmierUser->name ?? '') . ' ' . ($infirmierUser->prenom ?? '')) : null;
            if (!$infirmierName) {
                $infirmierName = $isOnline ? 'Non applicable (Consultation en ligne)' : 'Non attribué lors du tri';
            }

            // 3. Secrétariat / Caisse
            $cashierUser = optional(optional($consultation->admission)->cashier)->user;
            $secretariatUser = optional(optional($consultation->admission)->secretariat)->user;
            $caissiereName = $cashierUser ? trim(($cashierUser->name ?? '') . ' ' . ($cashierUser->prenom ?? '')) : null;
            if (!$caissiereName && $secretariatUser) {
                $caissiereName = trim(($secretariatUser->name ?? '') . ' ' . ($secretariatUser->prenom ?? ''));
            }

            if (!$caissiereName) {
                $caissiereName = $isOnline ? 'Paiement numérique (En ligne)' : 'Accueil Hôpital / Guichet Général';
            }

            // Documents & URLs PDF
            $ordonnance = $consultation->ordonnance ?: (optional($consultation->ordonnances)->first());
            $examen = $consultation->examen;
            $arret = $consultation->arret;
            $declaration = $consultation->declaration;

            $documents = [
                'ordonnance' => $ordonnance ? [
                    'id' => $ordonnance->id,
                    'pdf_url' => url('api/v1/patient/documents/ordonnance/' . $ordonnance->id . '/pdf'),
                    'prescriptions_count' => $ordonnance->prescriptions ? $ordonnance->prescriptions->count() : 0,
                    'created_at' => $ordonnance->created_at,
                ] : null,
                'bulletin_examen' => $examen ? [
                    'id' => $examen->id,
                    'pdf_url' => url('api/v1/patient/documents/examen/' . $examen->id . '/pdf'),
                    'code_bulletin' => $examen->code_bulletin,
                    'examens_count' => $examen->examens ? $examen->examens->count() : 0,
                    'created_at' => $examen->created_at,
                ] : null,
                'arret_travail' => $arret ? [
                    'id' => $arret->id,
                    'pdf_url' => url('api/v1/patient/documents/arret/' . $arret->id . '/pdf'),
                    'duree' => $arret->nbre_jour ? $arret->nbre_jour . ' jour(s)' : null,
                    'motif' => $arret->motif,
                    'created_at' => $arret->created_at,
                ] : null,
                'declaration' => $declaration ? [
                    'id' => $declaration->id,
                    'pdf_url' => url('api/v1/patient/documents/' . ($declaration->naissance ? 'birth' : 'death') . '/' . $declaration->id . '/pdf'),
                    'type' => $declaration->naissance ? 'naissance' : 'deces',
                    'created_at' => $declaration->created_at,
                ] : null,
            ];

            return response()->json([
                'status' => 'success',
                'consultation' => $consultation,
                'documents' => $documents,
                'meta' => [
                    'hospital_name' => $hospitalName,
                    'service_name' => $serviceName,
                    'doctor_name' => $doctorName,
                    'infirmier_name' => $infirmierName,
                    'caissiere_name' => $caissiereName,
                    'is_online' => $isOnline,
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Consultation introuvable: ' . $e->getMessage()], 404);
        }
    }

    public function downloadDocumentPdf($type, $id)
    {
        try {
            set_time_limit(120);

            if ($type === 'ordonnance') {
                $ordonnance = \App\Models\Ordonnance::with(['consultation.hospital', 'consultation.doctor.user', 'prescriptions.drug', 'patient.user'])->findOrFail($id);
                $pdf = Pdf::loadView('users.doctor.consultation.formulaire.post-consultation.pdf.ordonnance', ['ordonnance' => $ordonnance]);
            } elseif ($type === 'examen' || $type === 'bulletin') {
                $bulletin = \App\Models\BulletinExamen::with(['consultation.hospital', 'consultation.doctor.user', 'examens', 'consultation.patient.user'])->findOrFail($id);
                $pdf = Pdf::loadView('users.doctor.consultation.formulaire.post-consultation.pdf.examen', ['bulletin' => $bulletin]);
            } elseif ($type === 'arret') {
                $arret = \App\Models\ArretTravail::with(['consultation.hospital', 'consultation.doctor.user', 'patient.user'])->findOrFail($id);
                $pdf = Pdf::loadView('users.doctor.consultation.formulaire.post-consultation.pdf.arret', ['arret' => $arret]);
            } elseif ($type === 'death' || $type === 'deces') {
                $declaration = \App\Models\Declaration::with(['hospital', 'doctor.user', 'patient.user', 'deces', 'decesPatient'])->findOrFail($id);
                $pdf = Pdf::loadView('users.doctor.declaration.pdf.deces', ['declaration' => $declaration]);
            } elseif ($type === 'birth' || $type === 'naissance') {
                $declaration = \App\Models\Declaration::with(['hospital', 'doctor.user', 'patient.user', 'naissance'])->findOrFail($id);
                $pdf = Pdf::loadView('users.doctor.declaration.pdf.naissance', ['declaration' => $declaration]);
            } else {
                return response()->json(['status' => 'error', 'message' => 'Type de document non supporté: ' . $type], 400);
            }

            $pdf->setPaper('A4', 'portrait')->render();

            $response = new Response();
            $response->setContent($pdf->output())->header('Content-Type', 'application/pdf');
            $response->header('Content-Disposition', "inline; filename={$type}_{$id}_" . date('dmY') . ".pdf");

            return $response;
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Erreur lors de la génération du PDF: ' . $e->getMessage()], 500);
        }
    }
}


