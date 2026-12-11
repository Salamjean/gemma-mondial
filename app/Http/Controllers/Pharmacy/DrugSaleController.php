<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\CareRequested;
use App\Models\DrugHospital;
use App\Models\DrugSale;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class DrugSaleController extends Controller
{


    public function pending()
    {
        $hospitalId = Auth::user()->pharmacy->hospital_id;
        $payments = DrugSale::whereDate('created_at', date('Y-m-d'))->with('careRequested.admission.patient.user', 'hospitalisationDrugRequested')->where('status', 'pending')
            ->where('hospital_id', $hospitalId)
            ->get();

        return view('users.pharmacist.sale.pending', compact('payments'));
    }

    public function history()
    {
        $hospitalId = Auth::user()->pharmacy->hospital_id;
        $payments = DrugSale::where('hospital_id', $hospitalId)
            ->where('status', '!=', 'cancelled')
            ->where(function ($q) {
                $q->whereDate('created_at', '<', date('Y-m-d'))
                  ->orWhere('status', 'success');
            })
            ->with('careRequested')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return view('users.pharmacist.sale.history', [
            'payments' => $payments,
            'isCancelledPage' => false,
        ]);
    }

    public function cancelled()
    {
        $hospitalId = Auth::user()->pharmacy->hospital_id;
        $payments = DrugSale::where('hospital_id', $hospitalId)
            ->where('status', 'cancelled')
            ->with('careRequested', 'ordonnance.consultation.patient.user', 'hospitalisationDrugRequested.hospitalisation.consultation.patient.user')
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get();

        return view('users.pharmacist.sale.history', [
            'payments' => $payments,
            'isCancelledPage' => true,
        ]);
    }

    public function indicate()
    {
        $payments = DrugSale::where('pharmacy_id', Auth::user()->pharmacy->id)
            ->where('status', 'success')
            ->whereDate('created_at', date('Y-m-d'))
            ->get();
        $phamarcy = Auth::user()->pharmacy;

        $pdf = Pdf::loadView('users.pharmacist.indicate', ['payments' => $payments, 'pharmacy' => $phamarcy]);
        $pdf->setPaper('A4', 'portrait');
        $pdf->render();

        $response = new Response();
        $response->setContent($pdf->output());
        $response->header('Content-Type', 'application/pdf');
        $response->header('Content-Disposition', 'inline; filename="payment_of_' . date('d-m-Y') . '.pdf"');

        return $response;
    }

    public function show($id)
    {

        $payment = DrugSale::findOrFail($id);

        return view('users.pharmacist.sale.show', compact('payment'));
    }

    public function detail($id)
    {

        $payment = DrugSale::findOrFail($id);

        return view('users.pharmacist.sale.detail', compact('payment'));
    }

    public function pay($id)
    {
        try {

            $payment = DrugSale::findOrFail($id);

            if ($payment->type == 'care_requested')
                $care = CareRequested::findOrFail($payment->care_requested_id);

            if ($payment->status == 'success')
                return back()->with('error', 'Paiement déja effectuer.');

            // Gestion du stock avant de valider le paiement
            $this->updateDrugStock($payment);

            if ($payment->type == 'hospitalisation') {
                $payment->price = 0;
            }
            $payment->status = 'success';
            $payment->pharmacy_id = Auth::user()->pharmacy->id;
            $payment->save();

            if ($payment->type == 'care_requested') {
                $care->status = 'payment_success';
                $care->save();
            }

            // Générer l'écriture comptable automatique uniquement si le montant > 0 (les protocoles à 0 FCFA ne font que décompter le stock)
            if (floatval($payment->price ?? 0) > 0) {
                \App\Services\AccountingService::recordDrugSaleEntry($payment);
            }

            return redirect()->route('dashboard')->with('success', 'Paiement effectué avec succès. Stock mis à jour.');

        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors du paiement: ' . $e->getMessage());
        }
    }

    /**
     * Retire un médicament d'un protocole en attente côté pharmacie
     */
    public function removeProtocolItem($id)
    {
        try {
            $hospitalId = Auth::user()->pharmacy->hospital_id;
            $protocol = \App\Models\TherapeutiqueProtocol::findOrFail($id);

            $sale = DrugSale::where('hospitalisation_drug_requested_id', $protocol->hospitalisation_drug_requested_id)
                ->where('hospital_id', $hospitalId)
                ->first();

            if (!$sale) {
                return back()->with('error', 'Protocole introuvable pour votre établissement.');
            }

            if ($sale->status === 'success') {
                return back()->with('error', 'Impossible de retirer un produit d\'un protocole déjà validé.');
            }

            $protocol->delete();

            return back()->with('success', 'Produit retiré du protocole avec succès.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Erreur lors de la suppression du produit : ' . $e->getMessage());
        }
    }

    /**
     * Annule une vente déjà validée à la pharmacie et remet les médicaments en stock
     */
    public function cancel($id)
    {
        try {
            $hospitalId = Auth::user()->pharmacy->hospital_id;
            $sale = DrugSale::findOrFail($id);

            if ($hospitalId && $sale->hospital_id && (int) $sale->hospital_id !== (int) $hospitalId) {
                return back()->with('error', 'Action non autorisée pour cet établissement.');
            }

            if ($sale->status === 'cancelled') {
                return back()->with('info', 'Cette vente est déjà annulée.');
            }

            if ($sale->status !== 'success') {
                return back()->with('error', 'Impossible d\'annuler un paiement en attente. Seules les ventes validées peuvent être annulées.');
            }

            // Remettre les quantités en stock
            $restoredQty = $this->restoreDrugStock($sale, $hospitalId);

            $sale->status = 'cancelled';
            $sale->save();

            if ($sale->type === 'care_requested' && $sale->care_requested_id) {
                $care = CareRequested::find($sale->care_requested_id);
                if ($care) {
                    $care->status = 'pending';
                    $care->save();
                }
            }

            try {
                if (class_exists(\App\Services\AuditLogService::class)) {
                    \App\Services\AuditLogService::log(
                        'ANNULATION_VENTE_PHARMACIE',
                        'PHARMACIE',
                        "Annulation de la vente pharmacie #{$sale->id} ({$sale->type}) de {$sale->price} FCFA ({$restoredQty} unité(s) remise(s) en stock)",
                        ['drug_sale_id' => $sale->id, 'type' => $sale->type, 'price' => $sale->price, 'restored_qty' => $restoredQty]
                    );
                }
            } catch (\Throwable $e) {
                // Ignorer si l'audit échoue
            }

            $msg = $restoredQty > 0
                ? "Vente annulée avec succès. {$restoredQty} unité(s) remise(s) en stock."
                : "Vente annulée avec succès (aucun article lié à remettre en stock sur cette vente).";

            return back()->with('success', $msg);
        } catch (\Throwable $e) {
            return back()->with('error', 'Erreur lors de l\'annulation : ' . $e->getMessage());
        }
    }

    /**
     * Réintègre une vente annulée côté pharmacie
     */
    public function reinstate($id)
    {
        try {
            $hospitalId = Auth::user()->pharmacy->hospital_id;
            $sale = DrugSale::findOrFail($id);

            if ($hospitalId && $sale->hospital_id && (int) $sale->hospital_id !== (int) $hospitalId) {
                return back()->with('error', 'Action non autorisée pour cet établissement.');
            }

            if ($sale->status !== 'cancelled') {
                return back()->with('info', 'Seule une vente annulée peut être réintégrée.');
            }

            if ($sale->type === 'direct') {
                // Vérifier puis redéduire le stock pour les ventes directes
                $items = is_array($sale->items) ? $sale->items : [];
                $toDeduct = [];
                foreach ($items as $item) {
                    $qty = max(1, (int) ($item['quantity'] ?? 1));
                    $dh = !empty($item['drug_hospital_id'])
                        ? DrugHospital::where('id', $item['drug_hospital_id'])->where('hospital_id', $hospitalId)->first()
                        : (!empty($item['drug_id']) ? DrugHospital::where('drug_id', $item['drug_id'])->where('hospital_id', $hospitalId)->first() : null);

                    if ($dh) {
                        if ($dh->quantity < $qty) {
                            return back()->with('error', "Stock insuffisant pour réintégrer « " . ($item['name'] ?? 'Médicament') . " » (disponible : {$dh->quantity}, demandé : {$qty}).");
                        }
                        $toDeduct[] = ['model' => $dh, 'qty' => $qty];
                    }
                }
                foreach ($toDeduct as $entry) {
                    $entry['model']->quantity -= $entry['qty'];
                    $entry['model']->save();
                }

                $sale->status = 'success';
                $sale->save();

                return redirect()->route('pharmacy.payment.history')
                    ->with('success', 'Vente réintégrée avec succès et stock mis à jour.');
            }

            // Pour les autres types (protocole / ordonnance / soins), repasser en attente et ouvrir la page de validation
            $sale->status = 'pending';
            $sale->save();

            return redirect()->route('pharmacy.payment.show', $sale->id)
                ->with('success', 'Vente réintégrée. Veuillez la valider à nouveau ci-dessous.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Erreur lors de la réintégration : ' . $e->getMessage());
        }
    }

    /**
     * Restaure le stock de médicaments lors de l'annulation d'une vente et retourne le nombre d'unités restaurées
     */
    private function restoreDrugStock(DrugSale $sale, $hospitalId): int
    {
        $restoredQty = 0;

        if ($sale->type === 'direct') {
            $rawItems = $sale->items;
            if (is_string($rawItems)) {
                $rawItems = json_decode($rawItems, true);
            }
            $items = is_array($rawItems) ? $rawItems : [];
            foreach ($items as $item) {
                $qty = max(1, (int) ($item['quantity'] ?? 1));
                $dh = null;
                if (!empty($item['drug_hospital_id'])) {
                    $dh = DrugHospital::find((int) $item['drug_hospital_id']);
                }
                if (!$dh && !empty($item['drug_id'])) {
                    $dh = DrugHospital::where('drug_id', (int) $item['drug_id'])
                        ->where('hospital_id', $hospitalId)
                        ->first();
                }
                if ($dh) {
                    $dh->increment('quantity', $qty);
                    $restoredQty += $qty;
                }
            }
        } elseif ($sale->type === 'hospitalisation' && $sale->hospitalisationDrugRequested) {
            $protocols = $sale->hospitalisationDrugRequested->therapeutiqueProtocols()->get();
            foreach ($protocols as $protocol) {
                $qty = max(1, (int) ($protocol->quantity ?? 1));
                $dh = !empty($protocol->drug_hospital_id)
                    ? DrugHospital::find((int) $protocol->drug_hospital_id)
                    : (!empty($protocol->drug_id) ? DrugHospital::where('drug_id', (int) $protocol->drug_id)->where('hospital_id', $hospitalId)->first() : null);
                if ($dh) {
                    $dh->increment('quantity', $qty);
                    $restoredQty += $qty;
                }
            }
        } elseif ($sale->type === 'care_requested' && $sale->careRequested) {
            foreach ($sale->careRequested->careRequestedDrugs()->get() as $drugItem) {
                $qty = max(1, (int) ($drugItem->quantity ?? 1));
                $dh = DrugHospital::where('drug_id', (int) $drugItem->drug_id)->where('hospital_id', $hospitalId)->first();
                if ($dh) {
                    $dh->increment('quantity', $qty);
                    $restoredQty += $qty;
                }
            }
        } elseif ($sale->ordonnance) {
            foreach ($sale->ordonnance->prescriptions()->get() as $drugItem) {
                $qty = max(1, (int) ($drugItem->quantity ?? 1));
                $dh = DrugHospital::where('drug_id', (int) $drugItem->drug_id)->where('hospital_id', $hospitalId)->first();
                if ($dh) {
                    $dh->increment('quantity', $qty);
                    $restoredQty += $qty;
                }
            }
        }

        return $restoredQty;
    }

    /**
     * S'assure que les colonnes de vente directe (notamment items) existent sur drug_sales
     */
    private function ensureDirectSaleColumns(): void
    {
        try {
            if (Schema::hasTable('drug_sales')) {
                $missing = [
                    'patient_name' => !Schema::hasColumn('drug_sales', 'patient_name'),
                    'mode_paiement' => !Schema::hasColumn('drug_sales', 'mode_paiement'),
                    'items' => !Schema::hasColumn('drug_sales', 'items'),
                    'is_assure' => !Schema::hasColumn('drug_sales', 'is_assure'),
                    'price_normal' => !Schema::hasColumn('drug_sales', 'price_normal'),
                    'assurance_amount' => !Schema::hasColumn('drug_sales', 'assurance_amount'),
                ];
                if (in_array(true, $missing, true)) {
                    Schema::table('drug_sales', function (\Illuminate\Database\Schema\Blueprint $table) use ($missing) {
                        if ($missing['patient_name']) $table->string('patient_name')->nullable();
                        if ($missing['mode_paiement']) $table->string('mode_paiement', 50)->nullable();
                        if ($missing['items']) $table->json('items')->nullable();
                        if ($missing['is_assure']) $table->boolean('is_assure')->default(false);
                        if ($missing['price_normal']) $table->integer('price_normal')->nullable();
                        if ($missing['assurance_amount']) $table->integer('assurance_amount')->default(0);
                    });
                }
            }
        } catch (\Throwable $e) {
            // Ignorer si l'utilisateur DB n'a pas le privilège ALTER
        }
    }

    /**
     * Met à jour le stock de médicaments après une vente
     */
    private function updateDrugStock($payment)
    {
        $hospitalId = Auth::user()->pharmacy->hospital_id;

        // Récupérer les médicaments selon le type de vente
        $drugs = [];

        if ($payment->type == 'care_requested' && $payment->careRequested) {
            // Médicaments d'une demande de soin
            $drugs = $payment->careRequested->careRequestedDrugs()
                ->with('drug')
                ->get();

            foreach ($drugs as $drugItem) {
                $this->decrementStock($drugItem->drug_id, $drugItem->quantity, $hospitalId, $payment->id);
            }

        } elseif ($payment->type == 'hospitalisation' && $payment->hospitalisationDrugRequested) {
            // Médicaments d'un protocole d'hospitalisation / mise en observation (décompte du stock)
            $protocols = $payment->hospitalisationDrugRequested->therapeutiqueProtocols()->get();
            if ($protocols->isNotEmpty()) {
                foreach ($protocols as $protocol) {
                    $qty = max(1, (int) ($protocol->quantity ?? 1));
                    if (!empty($protocol->drug_hospital_id)) {
                        $drugHospital = DrugHospital::find($protocol->drug_hospital_id);
                        if ($drugHospital) {
                            if ($drugHospital->quantity < $qty) {
                                throw new \Exception("Stock insuffisant pour un médicament du protocole. Disponible: {$drugHospital->quantity}, Demandé: {$qty}");
                            }
                            $drugHospital->quantity -= $qty;
                            $drugHospital->save();
                            Log::info("Stock protocole mis à jour - DrugHospital ID: {$drugHospital->id}, Quantité: {$qty}, Restant: {$drugHospital->quantity}, Vente ID: {$payment->id}");
                        }
                    } elseif (!empty($protocol->drug_id)) {
                        $this->decrementStock($protocol->drug_id, $qty, $hospitalId, $payment->id);
                    }
                }
            } elseif (!empty($payment->hospitalisationDrugRequested->drug_id)) {
                $this->decrementStock(
                    $payment->hospitalisationDrugRequested->drug_id,
                    $payment->hospitalisationDrugRequested->quantity ?? 1,
                    $hospitalId,
                    $payment->id
                );
            }

        } elseif ($payment->ordonnance) {
            // Médicaments d'une ordonnance (prescriptions)
            $drugs = $payment->ordonnance->prescriptions()
                ->with('drug')
                ->get();

            foreach ($drugs as $drugItem) {
                $this->decrementStock($drugItem->drug_id, $drugItem->quantity, $hospitalId, $payment->id);
            }
        }
    }

    /**
     * Décrémente le stock d'un médicament spécifique
     */
    private function decrementStock($drugId, $quantity, $hospitalId, $saleId)
    {
        $drugHospital = \App\Models\DrugHospital::where('drug_id', $drugId)
            ->where('hospital_id', $hospitalId)
            ->first();

        if (!$drugHospital) {
            Log::warning("Médicament ID {$drugId} non trouvé dans le stock de l'hôpital {$hospitalId}");
            throw new \Exception("Médicament non disponible dans le stock de l'hôpital.");
        }

        // Vérifier si le stock est suffisant
        if ($drugHospital->quantity < $quantity) {
            Log::error("Stock insuffisant pour le médicament ID {$drugId}. Disponible: {$drugHospital->quantity}, Demandé: {$quantity}");
            throw new \Exception("Stock insuffisant pour le médicament. Disponible: {$drugHospital->quantity}, Demandé: {$quantity}");
        }

        // Décrémenter le stock
        $drugHospital->quantity -= $quantity;
        $drugHospital->save();

        // Enregistrer dans les logs pour traçabilité
        Log::info("Stock mis à jour - Médicament ID: {$drugId}, Quantité vendue: {$quantity}, Stock restant: {$drugHospital->quantity}, Vente ID: {$saleId}");

        // Alerte si le stock est faible (moins de 10)
        if ($drugHospital->quantity < 10) {
            Log::warning("ALERTE STOCK FAIBLE - Médicament ID: {$drugId}, Quantité restante: {$drugHospital->quantity}");
        }
    }

    /**
     * Page d'encaissement direct de médicaments (sans dépendance à une ordonnance numérique du médecin).
     */
    public function directSale()
    {
        $pharmacy = Auth::user()->pharmacy;
        $drugs = DrugHospital::with('drug')
            ->where('hospital_id', $pharmacy->hospital_id)
            ->where('status', 0)
            ->whereHas('drug')
            ->get()
            ->sortBy(fn ($item) => strtolower($item->drug->name ?? ''))
            ->values();

        return view('users.pharmacist.sale.direct', compact('drugs'));
    }

    /**
     * Valide un encaissement direct de médicaments choisis sur une ordonnance et décrémente le stock.
     */
    public function storeDirectSale(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.drug_hospital_id' => 'required|integer',
            'items.*.quantity' => 'required|integer|min:1',
            'patient_name' => 'nullable|string|max:255',
            'mode_paiement' => 'nullable|in:espece,mobile_money',
            'statut_assurance' => 'nullable|in:assure,non_assure',
        ], [
            'items.required' => 'Veuillez sélectionner au moins un médicament.',
            'items.min' => 'Veuillez sélectionner au moins un médicament.',
        ]);

        $pharmacy = Auth::user()->pharmacy;
        $hospitalId = $pharmacy->hospital_id;

        $soldItems = [];
        $totalPrice = 0;

        // 1. Vérifier la disponibilité du stock pour tous les médicaments avant toute décrémentation
        $resolvedRows = [];
        foreach ($request->input('items') as $entry) {
            $dhId = (int) $entry['drug_hospital_id'];
            $qty = (int) $entry['quantity'];

            $drugHospital = DrugHospital::with('drug')
                ->where('id', $dhId)
                ->where('hospital_id', $hospitalId)
                ->where('status', 0)
                ->first();

            if (!$drugHospital || !$drugHospital->drug) {
                return back()->with('error', 'Un des médicaments sélectionnés est introuvable dans votre pharmacie.')->withInput();
            }

            if ($drugHospital->quantity < $qty) {
                return back()->with(
                    'error',
                    "Stock insuffisant pour « {$drugHospital->drug->name} » (disponible : {$drugHospital->quantity}, demandé : {$qty})."
                )->withInput();
            }

            $unitPrice = (int) ($drugHospital->price ?? 0);
            $subtotal = $unitPrice * $qty;
            $totalPrice += $subtotal;

            $resolvedRows[] = [
                'model' => $drugHospital,
                'quantity' => $qty,
                'item' => [
                    'drug_hospital_id' => $drugHospital->id,
                    'drug_id' => $drugHospital->drug_id,
                    'code' => $drugHospital->drug->code ?? '',
                    'name' => $drugHospital->drug->name ?? 'Médicament',
                    'unite' => $drugHospital->drug->unite ?? '',
                    'unit_price' => $unitPrice,
                    'quantity' => $qty,
                    'subtotal' => $subtotal,
                ],
            ];
            $soldItems[] = end($resolvedRows)['item'];
        }

        try {
            // 2. Décrémenter le stock de chaque médicament
            foreach ($resolvedRows as $row) {
                $dh = $row['model'];
                $dh->quantity -= $row['quantity'];
                $dh->save();
            }

            // 3. Calcul assurance (80% assurance / 20% patient si assuré, sinon 100% patient)
            $isAssure = ($request->input('statut_assurance') === 'assure');
            $assuranceAmount = $isAssure ? (int) round($totalPrice * 0.8) : 0;
            $netToPay = max(0, $totalPrice - $assuranceAmount);

            // 4. Enregistrer la vente
            $this->ensureDirectSaleColumns();
            $saleData = [
                'type' => 'direct',
                'hospital_id' => $hospitalId,
                'pharmacy_id' => $pharmacy->id,
                'price' => $netToPay,
                'status' => 'success',
            ];
            if (Schema::hasColumn('drug_sales', 'patient_name')) {
                $saleData['patient_name'] = trim((string) $request->input('patient_name')) ?: 'Client comptoir';
            }
            if (Schema::hasColumn('drug_sales', 'mode_paiement')) {
                $saleData['mode_paiement'] = $request->input('mode_paiement', 'espece');
            }
            if (Schema::hasColumn('drug_sales', 'is_assure')) {
                $saleData['is_assure'] = $isAssure;
            }
            if (Schema::hasColumn('drug_sales', 'price_normal')) {
                $saleData['price_normal'] = $totalPrice;
            }
            if (Schema::hasColumn('drug_sales', 'assurance_amount')) {
                $saleData['assurance_amount'] = $assuranceAmount;
            }
            if (Schema::hasColumn('drug_sales', 'items')) {
                $saleData['items'] = $soldItems;
            }

            $sale = DrugSale::create($saleData);

            // 5. Écriture comptable automatique (si configurée)
            try {
                \App\Services\AccountingService::recordDrugSaleEntry($sale);
            } catch (\Throwable $e) {
                Log::warning('Écriture comptable vente directe pharmacie : ' . $e->getMessage());
            }

            $msgDetails = $isAssure
                ? number_format($netToPay, 0, ',', ' ') . ' FCFA encaissé (20% patient, 80% assurance)'
                : number_format($netToPay, 0, ',', ' ') . ' FCFA';

            return redirect()->route('pharmacy.payment.direct')
                ->with('success', 'Paiement validé avec succès (' . $msgDetails . '). Stock mis à jour.')
                ->with('validated_drug_sale_id', $sale->id);
        } catch (\Throwable $e) {
            Log::error('Erreur vente directe pharmacie : ' . $e->getMessage());
            return back()->with('error', 'Erreur lors de la validation du paiement : ' . $e->getMessage())->withInput();
        }
    }

    public function payImpression(Request $request, $id)
    {
        $payment = DrugSale::with('pharmacy.hospital')->findOrFail($id);
        $phamarcy = Auth::user()->pharmacy;
        $format = strtolower((string) $request->query('format', 'a4'));

        if ($payment->type === 'direct') {
            $pdf = Pdf::loadView('users.pharmacist.pdf.direct_receipt', [
                'payment' => $payment,
                'pharmacy' => $phamarcy,
                'isThermal' => ($format === 'thermique'),
            ]);
            if ($format === 'thermique') {
                $pdf->setPaper([0, 0, 226.77, 650], 'portrait')->render();
                $filename = "ticket-pharmacie-{$id}-" . date('dmY') . ".pdf";
            } else {
                $pdf->setPaper('A4', 'portrait')->render();
                $filename = "facture-pharmacie-{$id}-" . date('dmY') . ".pdf";
            }
        } else {
            $pdf = Pdf::loadView('users.pharmacist.pdf.pay', ['payment' => $payment, 'pharmacy' => $phamarcy]);
            $pdf->setPaper('A4', 'portrait');
            $pdf->render();
            $filename = "payment_of_" . date('d-m-Y') . ".pdf";
        }

        $response = new Response();
        $response->setContent($pdf->output());
        $response->header('Content-Type', 'application/pdf');
        $response->header('Content-Disposition', 'inline; filename="' . $filename . '"');

        return $response;
    }

}
