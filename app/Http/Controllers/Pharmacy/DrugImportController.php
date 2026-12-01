<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\Drug;
use App\Models\DrugHospital;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/**
 * Import en masse des médicaments internes de la pharmacie de l'hôpital depuis un fichier Excel.
 * Crée automatiquement les médicaments absents du catalogue global (table drugs).
 *
 * Ordre des colonnes attendu :
 *  A Code (optionnel) | B Désignation Médicament (obligatoire) | C Unité (optionnelle) | D Quantité | E Prix (FCFA)
 */
class DrugImportController extends Controller
{
    private const HEADERS = [
        'Code',
        'Désignation Médicament',
        'Unité',
        'Quantité',
        'Prix (FCFA)',
    ];

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ], [
            'file.required' => 'Veuillez sélectionner un fichier Excel.',
            'file.mimes' => 'Le fichier doit être au format .xlsx, .xls ou .csv.',
        ]);

        $pharmacy = Auth::user()->pharmacy;
        if (!$pharmacy) {
            return back()->with('error', 'Pharmacie introuvable pour ce compte.');
        }

        $pharmacyId = $pharmacy->id;
        $hospitalId = $pharmacy->hospital_id;

        try {
            $rows = IOFactory::load($request->file('file')->getRealPath())
                ->getActiveSheet()
                ->toArray(null, true, true, false);
        } catch (\Throwable $e) {
            Log::error('Import médicaments pharmacie : lecture du fichier impossible - ' . $e->getMessage());
            return back()->with('error', 'Impossible de lire le fichier. Vérifiez qu\'il s\'agit bien d\'un fichier Excel valide.');
        }

        // Index des médicaments existants dans le catalogue global (par code et par nom normalisé)
        $allDrugs = Drug::all();
        $drugsByCode = $allDrugs
            ->filter(fn ($d) => !empty($d->code))
            ->mapWithKeys(fn ($d) => [$this->normalize($d->code) => $d]);
        $drugsByName = $allDrugs
            ->filter(fn ($d) => !empty($d->name))
            ->mapWithKeys(fn ($d) => [$this->normalize($d->name) => $d]);

        $drugsCatalogCreated = 0;
        $stockCreated = 0;
        $stockUpdated = 0;
        $messages = [];

        foreach ($rows as $index => $row) {
            $line = $index + 1;
            $row = array_map(
                fn ($v) => is_string($v) ? trim($v) : (is_null($v) ? '' : trim((string) $v)),
                array_pad($row, 5, '')
            );
            [$code, $name, $unite, $rawQuantity, $rawPrice] = array_slice($row, 0, 5);

            // Ignorer les lignes totalement vides
            if ($code === '' && $name === '' && $unite === '' && $rawQuantity === '' && $rawPrice === '') {
                continue;
            }

            // Ignorer la ligne d'en-tête si présente
            if (
                $index === 0
                && (
                    Str::contains($this->normalize($name), ['designation', 'medicament', 'nom', 'libelle'])
                    || Str::contains($this->normalize($code), ['code'])
                )
            ) {
                continue;
            }

            if ($name === '') {
                $messages[] = "Ligne {$line} : désignation du médicament manquante.";
                continue;
            }

            $quantity = $this->parseInt($rawQuantity);
            if ($quantity === null) {
                $messages[] = "Ligne {$line} ({$name}) : quantité invalide (« {$rawQuantity} »).";
                continue;
            }

            $price = $this->parseInt($rawPrice);
            if ($price === null) {
                $messages[] = "Ligne {$line} ({$name}) : prix invalide (« {$rawPrice} »).";
                continue;
            }

            $uniteValue = $unite !== '' ? $unite : 'Unité';

            try {
                // 1. Rechercher le médicament dans le catalogue global (par code puis par nom)
                $drug = null;
                if ($code !== '') {
                    $drug = $drugsByCode->get($this->normalize($code));
                }
                if (!$drug) {
                    $drug = $drugsByName->get($this->normalize($name));
                }

                // 2. S'il n'existe pas encore dans la liste globale, le créer automatiquement
                if (!$drug) {
                    $finalCode = $code !== '' ? $code : $this->generateUniqueCode($drugsByCode);
                    $drug = Drug::create([
                        'code' => $finalCode,
                        'name' => $name,
                        'unite' => $uniteValue,
                    ]);
                    $drugsByCode->put($this->normalize($drug->code), $drug);
                    $drugsByName->put($this->normalize($drug->name), $drug);
                    $drugsCatalogCreated++;
                }

                // 3. Ajouter ou mettre à jour le médicament en interne dans la pharmacie de l'hôpital
                $drugHospital = DrugHospital::where('hospital_id', $hospitalId)
                    ->where('drug_id', $drug->id)
                    ->first();

                if (!$drugHospital) {
                    $drugHospital = new DrugHospital();
                    $drugHospital->hospital_id = $hospitalId;
                    $drugHospital->pharmacy_id = $pharmacyId;
                    $drugHospital->drug_id = $drug->id;
                    $drugHospital->price = $price;
                    $drugHospital->quantity = $quantity;
                    $drugHospital->status = 0;
                    $drugHospital->save();
                    $stockCreated++;
                } else {
                    $drugHospital->pharmacy_id = $pharmacyId;
                    $drugHospital->price = $price;
                    $drugHospital->quantity = $quantity;
                    $drugHospital->status = 0;
                    $drugHospital->save();
                    $stockUpdated++;
                }
            } catch (\Throwable $e) {
                Log::error("Import médicaments pharmacie ligne {$line} : " . $e->getMessage());
                $messages[] = "Ligne {$line} ({$name}) : erreur lors de l'enregistrement.";
            }
        }

        if ($stockCreated > 0 || $stockUpdated > 0) {
            AuditLogService::log(
                'IMPORT_EXCEL',
                'PHARMACIE',
                "Import Excel de {$stockCreated} médicament(s) ajouté(s), {$stockUpdated} mis à jour (dont {$drugsCatalogCreated} créé(s) dans le catalogue)",
                [
                    'catalogue_crees' => $drugsCatalogCreated,
                    'ajoutes' => $stockCreated,
                    'mis_a_jour' => $stockUpdated,
                    'ignores' => count($messages),
                ],
                null,
                $hospitalId
            );
        }

        return redirect()->route('pharmacy.drug.index')->with('import_report', [
            'catalog_created' => $drugsCatalogCreated,
            'stock_created' => $stockCreated,
            'stock_updated' => $stockUpdated,
            'messages' => $messages,
        ]);
    }

    public function template()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Médicaments Pharmacie');

        $sheet->fromArray(self::HEADERS, null, 'A1');
        $sheet->fromArray([
            ['MED-001', 'Paracétamol 500mg', 'Boîte', 100, 500],
            ['MED-002', 'Amoxicilline 500mg', 'Boîte', 50, 1500],
            ['', 'Sérum physiologique 500ml', 'Flacon', 40, 1000],
            ['MED-004', 'Compresse stérile', 'Paquet', 80, 750],
        ], null, 'A2');

        $sheet->getStyle('A1:E1')->getFont()->setBold(true);
        foreach (range('A', 'E') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return response()->streamDownload(function () use ($spreadsheet) {
            (new Xlsx($spreadsheet))->save('php://output');
        }, 'modele_import_medicaments_pharmacie.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function normalize(?string $value): string
    {
        return Str::lower(Str::ascii(trim((string) $value)));
    }

    private function parseInt(string $raw): ?int
    {
        if ($raw === '') {
            return 0;
        }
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

    private function generateUniqueCode($drugsByCode): string
    {
        do {
            $code = 'MED-' . strtoupper(Str::random(6));
        } while ($drugsByCode->has($this->normalize($code)));

        return $code;
    }
}
