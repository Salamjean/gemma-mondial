<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\Consultation;
use App\Models\Declaration;
use App\Models\HospitalRestriction;
use App\Models\PassagePatient;
use App\Services\AuditLogService;
use App\Support\HospitalPermissions;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Espace administrateur : supervision des hôpitaux (hors DMHP) attribués par le super admin.
 * Toutes les données sont limitées à ces hôpitaux.
 */
class AdminSpaceController extends Controller
{
    private function admin()
    {
        return Auth::user()->admin;
    }

    /** Hôpitaux supervisés par l'administrateur connecté. */
    private function supervisedHospitals(): Collection
    {
        return $this->admin()->supervisedHospitals()->orderBy('label')->get();
    }

    /**
     * Compte par hôpital (et au total) pour une requête donnée, limitée aux hôpitaux et à l'année.
     */
    private function countByHospital($query, array $hospitalIds, int $year, string $dateColumn = 'created_at', ?string $distinct = null): Collection
    {
        $select = $distinct ? DB::raw("COUNT(DISTINCT {$distinct}) as total") : DB::raw('COUNT(*) as total');

        return $query->whereIn('hospital_id', $hospitalIds)
            ->whereYear($dateColumn, $year)
            ->select('hospital_id', $select)
            ->groupBy('hospital_id')
            ->pluck('total', 'hospital_id');
    }

    public function dashboard(Request $request)
    {
        $hospitals = $this->supervisedHospitals();
        $allIds = $hospitals->pluck('id')->all();

        $year = (int) $request->input('year', now()->year);
        $years = range(now()->year, now()->year - 4);

        // Filtre par hôpital : uniquement parmi les hôpitaux supervisés
        $selectedId = (int) $request->input('hospital_id');
        $scopeIds = in_array($selectedId, $allIds, true) ? [$selectedId] : $allIds;
        if (!in_array($selectedId, $allIds, true)) {
            $selectedId = null;
        }

        $stats = ['patients' => 0, 'admissions' => 0, 'consultations' => 0, 'births' => 0, 'deaths' => 0];
        $monthly = ['admissions' => array_fill(0, 12, 0), 'consultations' => array_fill(0, 12, 0)];
        $perHospital = collect();

        if (!empty($scopeIds)) {
            $patients = $this->countByHospital(PassagePatient::query(), $scopeIds, $year, 'created_at', 'patient_id');
            $admissions = $this->countByHospital(Admission::query(), $scopeIds, $year);
            $consultations = $this->countByHospital(Consultation::query(), $scopeIds, $year);
            $births = $this->countByHospital(Declaration::where('type', 'birth'), $scopeIds, $year);
            $deaths = $this->countByHospital(Declaration::where('type', 'death'), $scopeIds, $year);

            $stats = [
                'patients' => (int) PassagePatient::whereIn('hospital_id', $scopeIds)->whereYear('created_at', $year)->distinct()->count('patient_id'),
                'admissions' => (int) $admissions->sum(),
                'consultations' => (int) $consultations->sum(),
                'births' => (int) $births->sum(),
                'deaths' => (int) $deaths->sum(),
            ];

            foreach (['admissions' => Admission::class, 'consultations' => Consultation::class] as $key => $model) {
                $rows = $model::whereIn('hospital_id', $scopeIds)
                    ->whereYear('created_at', $year)
                    ->select(DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(*) as total'))
                    ->groupBy('month')
                    ->pluck('total', 'month');
                foreach ($rows as $month => $total) {
                    $monthly[$key][$month - 1] = (int) $total;
                }
            }

            $perHospital = $hospitals->whereIn('id', $scopeIds)->map(fn ($hospital) => [
                'hospital' => $hospital,
                'patients' => (int) ($patients[$hospital->id] ?? 0),
                'admissions' => (int) ($admissions[$hospital->id] ?? 0),
                'consultations' => (int) ($consultations[$hospital->id] ?? 0),
                'births' => (int) ($births[$hospital->id] ?? 0),
                'deaths' => (int) ($deaths[$hospital->id] ?? 0),
            ])->values();
        }

        return view('users.admin.dashboard', [
            'title' => 'Tableau de bord',
            'hospitals' => $hospitals,
            'selectedId' => $selectedId,
            'year' => $year,
            'years' => $years,
            'stats' => $stats,
            'monthly' => $monthly,
            'perHospital' => $perHospital,
        ]);
    }

    public function hospitals()
    {
        $hospitals = $this->admin()->supervisedHospitals()->with('localiteH')->orderBy('label')->get();
        $restrictionCounts = HospitalRestriction::whereIn('hospital_id', $hospitals->pluck('id'))
            ->selectRaw('hospital_id, COUNT(*) as total')
            ->groupBy('hospital_id')
            ->pluck('total', 'hospital_id');

        return view('users.admin.hospitals', [
            'title' => 'Mes hôpitaux',
            'hospitals' => $hospitals,
            'restrictionCounts' => $restrictionCounts,
        ]);
    }

    /** Hôpital supervisé par l'administrateur connecté (404 sinon). */
    private function findSupervised($hospitalId)
    {
        return $this->admin()->supervisedHospitals()->where('hospitals.id', $hospitalId)->firstOrFail();
    }

    /**
     * Ouvre l'hôpital : l'administrateur se connecte en tant que ce compte hôpital,
     * avec tous les droits. Son identité est gardée en session pour revenir à son espace.
     */
    public function openHospital(Request $request, $hospitalId)
    {
        $hospital = $this->findSupervised($hospitalId);
        $hospitalUser = $hospital->user;

        if (!$hospitalUser || $hospitalUser->role_as !== 'hospital') {
            return back()->with('error', "Le compte de cet hôpital est introuvable.");
        }

        $adminUser = Auth::user();
        AuditLogService::log('OUVERTURE_HOPITAL', 'ADMINISTRATEUR', "L'administrateur {$adminUser->name} ouvre l'hôpital {$hospital->label}", [
            'admin_user_id' => $adminUser->id,
            'hospital_id' => $hospital->id,
        ], $adminUser->id, $hospital->id);

        Auth::login($hospitalUser);
        $request->session()->regenerate();
        $request->session()->put(HospitalPermissions::IMPERSONATOR_KEY, $adminUser->id);
        $request->session()->put(HospitalPermissions::IMPERSONATED_HOSPITAL_KEY, $hospital->id);

        return redirect()->route('dashboard')->with('success', "Vous agissez maintenant dans l'hôpital {$hospital->label}.");
    }

    /** Quitte l'hôpital ouvert et revient à l'espace administrateur. */
    public function leaveHospital(Request $request)
    {
        $adminId = $request->session()->get(HospitalPermissions::IMPERSONATOR_KEY);
        $hospitalId = $request->session()->get(HospitalPermissions::IMPERSONATED_HOSPITAL_KEY);

        // Aucun hôpital ouvert : l'administrateur reste simplement sur son espace
        if (!$adminId && Auth::user()?->role_as === 'admin') {
            return redirect()->route('admin.hospitals');
        }
        $adminUser = $adminId ? \App\Models\User::find($adminId) : null;
        $admin = $adminUser?->admin()->withTrashed()->first();

        $request->session()->forget([HospitalPermissions::IMPERSONATOR_KEY, HospitalPermissions::IMPERSONATED_HOSPITAL_KEY]);

        if (!$adminUser || $adminUser->role_as !== 'admin' || !$admin || !$admin->isActive()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect('/login')->withErrors('Session administrateur expirée. Veuillez vous reconnecter.');
        }

        Auth::login($adminUser);
        $request->session()->regenerate();

        AuditLogService::log('FERMETURE_HOPITAL', 'ADMINISTRATEUR', "L'administrateur {$adminUser->name} revient à son espace", [
            'admin_user_id' => $adminUser->id,
            'hospital_id' => $hospitalId,
        ], $adminUser->id, $hospitalId);

        return redirect()->route('admin.hospitals')->with('success', 'Vous êtes revenu à votre espace administrateur.');
    }

    /** Tableau des droits du compte hôpital (modules × actions). */
    public function access($hospitalId)
    {
        $hospital = $this->findSupervised($hospitalId);

        return view('users.admin.access', [
            'title' => "Accès — {$hospital->label}",
            'hospital' => $hospital,
            'modules' => HospitalPermissions::modules(),
            'actions' => HospitalPermissions::actions(),
            'available' => HospitalPermissions::availableActions(),
            'restricted' => HospitalPermissions::restrictionsFor($hospital->id),
        ]);
    }

    public function updateAccess(Request $request, $hospitalId)
    {
        $hospital = $this->findSupervised($hospitalId);
        $available = HospitalPermissions::availableActions();

        // Cases cochées = actions autorisées ; tout ce qui est disponible et non coché est retiré
        $allowed = collect($request->input('allowed', []))
            ->flatMap(fn ($actions, $module) => collect((array) $actions)->map(fn ($action) => "{$module}.{$action}"))
            ->flip();

        $restrictions = [];
        foreach ($available as $module => $actions) {
            foreach (array_keys($actions) as $action) {
                if (!$allowed->has("{$module}.{$action}")) {
                    $restrictions[] = [
                        'hospital_id' => $hospital->id,
                        'module' => $module,
                        'action' => $action,
                        'created_by' => Auth::id(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
        }

        HospitalRestriction::where('hospital_id', $hospital->id)->delete();
        if ($restrictions) {
            HospitalRestriction::insert($restrictions);
        }

        AuditLogService::log('MODIFICATION_ACCES', 'ADMINISTRATEUR', "Mise à jour des accès de l'hôpital {$hospital->label}", [
            'hospital_id' => $hospital->id,
            'droits_retires' => array_map(fn ($r) => "{$r['module']}.{$r['action']}", $restrictions),
        ], null, $hospital->id);

        return redirect()->route('admin.hospitals.access', $hospital->id)
            ->with('success', count($restrictions) ? count($restrictions) . ' droit(s) retiré(s) pour cet hôpital.' : 'Tous les droits sont autorisés pour cet hôpital.');
    }

    public function profile()
    {
        return view('users.admin.profile', [
            'title' => 'Mon profil',
            'user' => Auth::user(),
            'admin' => $this->admin(),
        ]);
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'prenom' => 'nullable|string|max:100',
            'contact' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:255',
            'password' => 'nullable|min:6|confirmed',
        ], [
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            'password.min' => 'Le mot de passe doit contenir au moins 6 caractères.',
        ]);

        $user = Auth::user();
        $user->name = $request->name;
        $user->prenom = $request->prenom;
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        $admin = $this->admin();
        $admin->contact = $request->contact ?? '';
        $admin->address = $request->address;
        $admin->save();

        AuditLogService::log('MODIFICATION_PROFIL', 'ADMINISTRATEUR', "Mise à jour du profil de l'administrateur {$user->name}", ['admin_id' => $admin->id]);

        return redirect()->route('admin.profile')->with('success', 'Profil mis à jour avec succès.');
    }
}
