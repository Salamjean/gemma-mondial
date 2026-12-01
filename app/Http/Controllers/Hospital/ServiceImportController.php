<?php

namespace App\Http\Controllers\Hospital;

use App\Http\Controllers\Controller;
use App\Models\PrestationHospital;
use App\Models\PrestationService;
use App\Models\Service;
use App\Models\ServiceHospital;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/**
 * Import en masse des services et de leurs actes médicaux (prestations) depuis un fichier Excel.
 *
 * Ordre des colonnes attendu :
 *  A Service | B Acte médical / Prestation | C Prix (FCFA) | D Description (optionnelle)
 */
class ServiceImportController extends Controller
{
    private const HEADERS = [
        'Service',
        'Acte médical / Prestation',
        'Prix (FCFA)',
        'Description',
    ];

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ], [
            'file.required' => 'Veuillez sélectionner un fichier Excel.',
            'file.mimes' => 'Le fichier doit être au format .xlsx, .xls ou .csv.',
        ]);

        $hospital = Auth::user()->hospital;
        if (!$hospital) {
            return back()->with('error', 'Structure hospitalière introuvable pour ce compte.');
        }
        $hospitalId = $hospital->id;

        try {
            $rows = IOFactory::load($request->file('file')->getRealPath())
                ->getActiveSheet()
                ->toArray(null, true, true, false);
        } catch (\Throwable $e) {
            Log::error('Import services/actes : lecture du fichier impossible - ' . $e->getMessage());
            return back()->with('error', 'Impossible de lire le fichier. Vérifiez qu\'il s\'agit bien d\'un fichier Excel valide.');
        }

        // Index des services existants (insensible à la casse et aux accents)
        $servicesByNorm = Service::all()
            ->mapWithKeys(fn ($s) => [$this->normalize($s->libelle) => $s]);

        $servicesCreated = 0;
        $actesCreated = 0;
        $actesUpdated = 0;
        $messages = [];
        $lastServiceName = '';

        foreach ($rows as $index => $row) {
            $line = $index + 1;
            $row = array_map(
                fn ($v) => is_string($v) ? trim($v) : (is_null($v) ? '' : trim((string) $v)),
                array_pad($row, 4, '')
            );
            [$serviceName, $acteName, $rawPrix, $description] = array_slice($row, 0, 4);

            // Ligne complètement vide
            if ($serviceName === '' && $acteName === '' && $rawPrix === '' && $description === '') {
                continue;
            }

            // Ignorer la ligne d'en-tête si présente
            if (
                $index === 0
                && Str::contains($this->normalize($serviceName), ['service', 'departement'])
                && Str::contains($this->normalize($acteName), ['acte', 'prestation', 'libelle'])
            ) {
                continue;
            }

            // Si la cellule Service est fusionnée/vide sur une ligne suivante, reprendre le dernier service lu
            if ($serviceName === '' && $lastServiceName !== '') {
                $serviceName = $lastServiceName;
            }

            if ($serviceName === '') {
                $messages[] = "Ligne {$line} : nom du service manquant.";
                continue;
            }

            $lastServiceName = $serviceName;

            if ($acteName === '') {
                $messages[] = "Ligne {$line} ({$serviceName}) : nom de l'acte médical manquant.";
                continue;
            }

            $prix = $this->parsePrix($rawPrix);
            if ($prix === null) {
                $messages[] = "Ligne {$line} ({$serviceName} / {$acteName}) : prix invalide (« {$rawPrix} »).";
                continue;
            }

            try {
                // 1. Trouver ou créer le Service global
                $normService = $this->normalize($serviceName);
                $serviceModel = $servicesByNorm->get($normService);
                if (!$serviceModel) {
                    $serviceModel = Service::create([
                        'libelle' => $serviceName,
                        'status' => 0,
                    ]);
                    $servicesByNorm->put($normService, $serviceModel);
                }

                // 2. Rattacher le service à l'hôpital si pas encore présent
                $serviceHospital = ServiceHospital::where('hospital_id', $hospitalId)
                    ->where('service_id', $serviceModel->id)
                    ->first();
                if (!$serviceHospital) {
                    $serviceHospital = new ServiceHospital();
                    $serviceHospital->hospital_id = $hospitalId;
                    $serviceHospital->service_id = $serviceModel->id;
                    $serviceHospital->status = 0;
                    $serviceHospital->save();
                    $servicesCreated++;
                }

                // 3. Trouver ou créer la PrestationService (insensible à la casse/accents dans ce service)
                $normActe = $this->normalize($acteName);
                $prestationService = PrestationService::where('service_id', $serviceModel->id)
                    ->get()
                    ->first(fn ($ps) => $this->normalize($ps->libelle) === $normActe);

                if (!$prestationService) {
                    $prestationService = PrestationService::create([
                        'service_id' => $serviceModel->id,
                        'libelle' => $acteName,
                        'status' => 0,
                    ]);
                }

                // 4. Créer ou mettre à jour la PrestationHospital
                $prestationHospital = PrestationHospital::where('service_hospital_id', $serviceHospital->id)
                    ->where('prestation_service_id', $prestationService->id)
                    ->first();

                if (!$prestationHospital) {
                    $prestationHospital = new PrestationHospital();
                    $prestationHospital->service_hospital_id = $serviceHospital->id;
                    $prestationHospital->prestation_service_id = $prestationService->id;
                    $prestationHospital->prix = $prix;
                    $prestationHospital->description = $description !== '' ? $description : null;
                    $prestationHospital->status = 0;
                    $prestationHospital->save();
                    $actesCreated++;
                } else {
                    $prestationHospital->prix = $prix;
                    if ($description !== '') {
                        $prestationHospital->description = $description;
                    }
                    $prestationHospital->save();
                    $actesUpdated++;
                }
            } catch (\Throwable $e) {
                Log::error("Import services/actes ligne {$line} : " . $e->getMessage());
                $messages[] = "Ligne {$line} ({$serviceName} / {$acteName}) : erreur lors de l'enregistrement.";
            }
        }

        if ($servicesCreated > 0 || $actesCreated > 0 || $actesUpdated > 0) {
            AuditLogService::log(
                'IMPORT_EXCEL',
                'SERVICE',
                "Import Excel de {$servicesCreated} service(s), {$actesCreated} acte(s) ajouté(s), {$actesUpdated} acte(s) mis à jour",
                [
                    'services_crees' => $servicesCreated,
                    'actes_crees' => $actesCreated,
                    'actes_mis_a_jour' => $actesUpdated,
                    'ignores' => count($messages),
                ],
                null,
                $hospitalId
            );
        }

        return redirect()->route('hospital.service.index')->with('import_report', [
            'services_created' => $servicesCreated,
            'actes_created' => $actesCreated,
            'actes_updated' => $actesUpdated,
            'messages' => $messages,
        ]);
    }

    public function template()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Services et Actes');

        $sheet->fromArray(self::HEADERS, null, 'A1');
        $sheet->fromArray([
            ['Médecine Générale', 'Consultation générale', 5000, 'Consultation standard adulte'],
            ['Médecine Générale', 'Suivi médical', 3000, 'Visite de contrôle'],
            ['Pédiatrie', 'Consultation pédiatrique', 6000, 'Enfants de 0 à 15 ans'],
            ['Soins Infirmiers', 'Pansement simple', 2000, 'Soins infirmiers courants'],
            ['Soins Infirmiers', 'Injection intramusculaire', 1500, ''],
        ], null, 'A2');

        $sheet->getStyle('A1:D1')->getFont()->setBold(true);
        foreach (range('A', 'D') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return response()->streamDownload(function () use ($spreadsheet) {
            (new Xlsx($spreadsheet))->save('php://output');
        }, 'modele_import_services_actes.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function normalize(?string $value): string
    {
        return Str::lower(Str::ascii(trim((string) $value)));
    }

    private function parsePrix(string $raw): ?int
    {
        if ($raw === '') {
            return 0;
        }
        // Supprimer les espaces, séparateurs de milliers et suffixes monétaires (FCFA, Frs, XOF...)
        $cleaned = preg_replace('/[^\d.,-]/', '', str_replace([' ', "\xc2\xa0"], '', $raw));
        if ($cleaned === '' || $cleaned === '-') {
            return null;
        }
        $cleaned = str_replace(',', '.', $cleaned);
        if (!is_numeric($cleaned)) {
            return null;
        }
        $val = (int) round((float) $cleaned);
        return $val >= 0 ? $val : null;
    }
}
