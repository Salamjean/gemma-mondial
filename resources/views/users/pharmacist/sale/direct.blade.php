@extends('layouts.dashboard', ['title' => 'Encaisser une ordonnance'])

@section('content')
<div class="ph-pos-page">
    <form action="{{ \Illuminate\Support\Facades\Route::has('pharmacy.payment.direct.store') ? route('pharmacy.payment.direct.store') : url('/pharmacy/payment/direct') }}"
        method="POST" id="directSaleForm">
        @csrf

        <!-- 2 CARTES CÔTE À CÔTE : CATALOGUE & TICKET D'ORDONNANCE -->
        <div class="ph-top-grid">
            <!-- CARTE 1 : CATALOGUE DES MÉDICAMENTS -->
            <div class="ph-panel">
                <div class="ph-panel-head">
                    <div class="ph-head-left">
                        <span class="ph-badge-num ph-bg-teal">1</span>
                        <h5 class="ph-panel-title">Catalogue des médicaments</h5>
                    </div>
                    <span class="ph-count-pill" id="visibleDrugsCount">{{ count($drugs) }} disponible(s)</span>
                </div>

                <div class="ph-search-wrap">
                    <div class="ph-search-box">
                        <i class="fa-solid fa-magnifying-glass ph-search-icon"></i>
                        <input type="text" id="drugSearchInput" class="ph-search-input"
                            placeholder="Rechercher un médicament par nom ou code..."
                            autocomplete="off" autofocus>
                        <button type="button" id="clearDrugSearch" class="ph-search-clear" title="Effacer" style="display: none;">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                </div>

                <div class="ph-scroll-area" id="drugsCatalogList">
                    @forelse ($drugs as $item)
                        @php
                            $drugName = $item->drug->name ?? 'Médicament';
                            $drugCode = $item->drug->code ?? '';
                            $drugUnite = $item->drug->unite ?? '';
                            $stock = (int) ($item->quantity ?? 0);
                            $price = (int) ($item->price ?? 0);
                        @endphp
                        <div class="ph-drug-row drug-catalog-row {{ $stock <= 0 ? 'is-out' : '' }}"
                            data-id="{{ $item->id }}"
                            data-search="{{ strtolower($drugName . ' ' . $drugCode . ' ' . $drugUnite) }}">
                            <div class="ph-drug-left">
                                <div class="ph-drug-icon {{ $stock <= 0 ? 'out' : '' }}">
                                    <i class="fa-solid fa-capsules"></i>
                                </div>
                                <div class="ph-drug-meta">
                                    <div class="ph-drug-title-line">
                                        <span class="ph-drug-name">{{ $drugName }}</span>
                                        <span class="ph-in-cart d-none in-cart-badge" id="inCartBadge_{{ $item->id }}">
                                            ×<span>0</span>
                                        </span>
                                    </div>
                                    <div class="ph-drug-sub">
                                        @if ($drugCode)
                                            <span class="ph-code-tag">{{ $drugCode }}</span>
                                        @endif
                                        @if ($drugUnite)
                                            <span>{{ $drugUnite }}</span>
                                        @endif
                                        @if ($stock <= 0)
                                            <span class="ph-stock-out">Rupture (0)</span>
                                        @elseif ($stock < 10)
                                            <span class="ph-stock-low">Stock faible : {{ $stock }}</span>
                                        @else
                                            <span class="ph-stock-ok">Stock : {{ $stock }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="ph-drug-right">
                                <div class="ph-price-col">
                                    <span class="ph-price-val">{{ number_format($price, 0, ',', ' ') }}</span>
                                    <span class="ph-price-cur">FCFA</span>
                                </div>
                                <button type="button"
                                    class="ph-btn-add btn-add-drug"
                                    data-id="{{ $item->id }}"
                                    data-name="{{ $drugName }}"
                                    data-code="{{ $drugCode }}"
                                    data-price="{{ $price }}"
                                    data-stock="{{ $stock }}"
                                    {{ $stock <= 0 ? 'disabled' : '' }}>
                                    <i class="fa-solid fa-plus"></i>
                                    <span>Ajouter</span>
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="ph-empty-box">
                            <i class="fa-solid fa-box-open"></i>
                            <div class="ph-empty-title">Aucun médicament disponible</div>
                            <p class="ph-empty-sub">Ajoutez ou importez vos médicaments dans « Liste des médicaments ».</p>
                        </div>
                    @endforelse

                    <div id="noSearchResult" class="ph-empty-box" style="display: none;">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <div class="ph-empty-title">Aucun résultat</div>
                        <p class="ph-empty-sub">Aucun médicament ne correspond à votre recherche.</p>
                    </div>
                </div>
            </div>

            <!-- CARTE 2 : TICKET D'ORDONNANCE -->
            <div class="ph-panel">
                <div class="ph-panel-head">
                    <div class="ph-head-left">
                        <span class="ph-badge-num ph-bg-green">2</span>
                        <h5 class="ph-panel-title">Ticket d'ordonnance</h5>
                    </div>
                    <div class="ph-head-right">
                        <span class="ph-count-pill ph-pill-blue" id="cartCountBadge">0 article</span>
                        <button type="button" id="btnClearCart" class="ph-btn-clear" style="display: none;">
                            <i class="fa-solid fa-trash-can"></i> Vider
                        </button>
                    </div>
                </div>

                <div class="ph-patient-wrap">
                    <label for="patient_name" class="ph-field-label">
                        <i class="fa-regular fa-user"></i> Patient / Client <small>(optionnel)</small>
                    </label>
                    <input type="text" name="patient_name" id="patient_name"
                        class="ph-text-input"
                        placeholder="Ex: M. Kouassi Jean (ou Client comptoir)">
                </div>

                <div class="ph-scroll-area" id="cartItemsContainer">
                    <div id="emptyCartMessage" class="ph-empty-box">
                        <i class="fa-solid fa-basket-shopping"></i>
                        <div class="ph-empty-title">Ordonnance vide</div>
                        <p class="ph-empty-sub">Cliquez sur <strong>+ Ajouter</strong> dans le catalogue à gauche.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- CARTE 3 EN BAS SUR UNE MÊME LIGNE : ASSURÉ/NON ASSURÉ + MODE DE RÈGLEMENT + TOTAL + BOUTON ENCAISSER -->
        <div class="ph-checkout-bar">
            <div class="ph-checkout-group">
                <div class="ph-mode-buttons">
                    <label for="statut_assure_ph" id="lbl_statut_assure_ph" class="ph-mode-btn ph-btn-assure">
                        <input type="radio" class="d-none" name="statut_assurance" id="statut_assure_ph" value="assure">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span>Assuré (80%)</span>
                    </label>
                    <label for="statut_non_assure_ph" id="lbl_statut_non_assure_ph" class="ph-mode-btn ph-btn-assure is-active">
                        <input type="radio" class="d-none" name="statut_assurance" id="statut_non_assure_ph" value="non_assure" checked>
                        <i class="fa-solid fa-user"></i>
                        <span>Non assuré</span>
                    </label>
                </div>
            </div>

            <div class="ph-divider-v"></div>

            <div class="ph-checkout-group">
                <div class="ph-mode-buttons">
                    <label for="mode_espece_ph" id="lbl_mode_espece_ph" class="ph-mode-btn is-active">
                        <input type="radio" class="d-none" name="mode_paiement" id="mode_espece_ph" value="espece" checked>
                        <i class="fa-solid fa-money-bill-wave"></i>
                        <span>Espèces</span>
                    </label>
                    <label for="mode_momo_ph" id="lbl_mode_momo_ph" class="ph-mode-btn">
                        <input type="radio" class="d-none" name="mode_paiement" id="mode_momo_ph" value="mobile_money">
                        <i class="fa-solid fa-mobile-screen-button"></i>
                        <span>Mobile Money</span>
                    </label>
                </div>
            </div>

            <div class="ph-checkout-total">
                <div>
                    <div class="ph-total-caption">Net à encaisser</div>
                    <div class="ph-total-sub" id="cartLinesSummary">0 médicament sélectionné</div>
                </div>
                <div class="ph-total-amount" id="cartTotalDisplay">
                    0 <span>FCFA</span>
                </div>
            </div>

            <div class="ph-checkout-action">
                <button type="submit" id="btnValidateDirectSale" class="ph-btn-submit" disabled>
                    <i class="fa-solid fa-circle-check"></i>
                    <span>Encaisser</span>
                </button>
            </div>
        </div>
    </form>
</div>

@if (session('validated_drug_sale_id'))
    @php($saleId = session('validated_drug_sale_id'))
    <div class="modal fade" id="printPharmacyReceiptModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-20 border-0 shadow-lg overflow-hidden">
                <div class="modal-header border-0 text-white" style="background: linear-gradient(135deg, #059669, #047857);">
                    <h5 class="modal-title fw-bold">
                        <i class="fa-solid fa-circle-check me-2"></i> Encaissement pharmacie validé !
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body text-center py-4 px-4">
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle"
                        style="width: 68px; height: 68px; background: #ECFDF5; color: #059669; font-size: 28px;">
                        <i class="fa-solid fa-print"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-1">Imprimer le reçu de pharmacie</h5>
                    <p class="text-muted fs-13 mb-4">Choisissez le format d'impression souhaité :</p>
                    <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
                        <a href="{{ route('pharmacy.payment.payImpression', ['id' => $saleId, 'format' => 'thermique']) }}"
                            target="_blank" class="btn btn-primary btn-lg px-4 rounded-12 fw-bold shadow-sm">
                            <i class="fa-solid fa-receipt me-2"></i> Ticket Thermique (80mm)
                        </a>
                        <a href="{{ route('pharmacy.payment.payImpression', ['id' => $saleId, 'format' => 'a4']) }}"
                            target="_blank" class="btn btn-outline-dark btn-lg px-4 rounded-12 fw-bold">
                            <i class="fa-solid fa-file-pdf me-2"></i> Facture A4
                        </a>
                    </div>
                </div>
                <div class="modal-footer border-0 justify-content-center pt-0 pb-3">
                    <button type="button" class="btn btn-light rounded-10 px-4 fw-semibold" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>
@endif

<style>
    .ph-pos-page {
        padding: 8px 4px 20px;
    }

    /* Grille haute 2 colonnes égales en hauteur */
    .ph-top-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr);
        gap: 20px;
        align-items: stretch;
    }

    .ph-panel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.06);
        display: flex;
        flex-direction: column;
        height: 540px;
        overflow: hidden;
    }

    .ph-panel-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 16px 20px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        flex-shrink: 0;
    }

    .ph-head-left, .ph-head-right {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .ph-badge-num {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        color: #ffffff;
        font-size: 13px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .ph-bg-teal { background: #0d9488; }
    .ph-bg-green { background: #059669; }

    .ph-panel-title {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
    }

    .ph-count-pill {
        background: #ffffff;
        color: #475569;
        border: 1px solid #cbd5e1;
        border-radius: 999px;
        padding: 4px 12px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }
    .ph-pill-blue {
        background: #eff6ff;
        color: #1d4ed8;
        border-color: #bfdbfe;
    }

    .ph-btn-clear {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
        border-radius: 8px;
        padding: 4px 10px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }
    .ph-btn-clear:hover { background: #fee2e2; }

    /* Recherche */
    .ph-search-wrap, .ph-patient-wrap {
        padding: 14px 20px;
        border-bottom: 1px solid #f1f5f9;
        background: #ffffff;
        flex-shrink: 0;
    }

    .ph-search-box {
        position: relative;
        display: flex;
        align-items: center;
    }
    .ph-search-icon {
        position: absolute;
        left: 14px;
        color: #64748b;
        font-size: 14px;
        pointer-events: none;
    }
    .ph-search-input {
        width: 100%;
        height: 44px;
        padding: 0 38px 0 40px;
        border-radius: 12px;
        border: 1.5px solid #cbd5e1;
        font-size: 14px;
        color: #0f172a;
        background: #f8fafc;
        transition: all 0.2s ease;
    }
    .ph-search-input:focus {
        outline: none;
        background: #ffffff;
        border-color: #0d9488;
        box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.14);
    }
    .ph-search-clear {
        position: absolute;
        right: 10px;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        border: none;
        background: #e2e8f0;
        color: #475569;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .ph-field-label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 6px;
    }
    .ph-field-label small {
        font-weight: 400;
        color: #94a3b8;
    }
    .ph-text-input {
        width: 100%;
        height: 42px;
        padding: 0 14px;
        border-radius: 10px;
        border: 1.5px solid #cbd5e1;
        font-size: 14px;
        color: #0f172a;
        background: #f8fafc;
    }
    .ph-text-input:focus {
        outline: none;
        background: #ffffff;
        border-color: #0d9488;
        box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.14);
    }

    /* Zone scrollable interne */
    .ph-scroll-area {
        flex: 1 1 auto;
        overflow-y: auto;
        padding: 14px 18px;
        min-height: 0;
    }

    /* Ligne médicament */
    .ph-drug-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 14px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        margin-bottom: 10px;
        background: #ffffff;
        transition: all 0.15s ease;
    }
    .ph-drug-row:hover {
        border-color: #0d9488;
        background: #f0fdfa;
    }
    .ph-drug-row.is-out {
        opacity: 0.55;
        background: #f8fafc;
    }

    .ph-drug-left {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
        flex: 1;
    }
    .ph-drug-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: #ccfbf1;
        color: #0f766e;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }
    .ph-drug-icon.out {
        background: #fee2e2;
        color: #dc2626;
    }
    .ph-drug-meta {
        min-width: 0;
        flex: 1;
    }
    .ph-drug-title-line {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .ph-drug-name {
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .ph-in-cart {
        background: #dbeafe;
        color: #1d4ed8;
        font-size: 11px;
        font-weight: 800;
        padding: 1px 8px;
        border-radius: 999px;
        flex-shrink: 0;
    }
    .ph-drug-sub {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 4px;
        font-size: 12px;
        color: #64748b;
    }
    .ph-code-tag {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        padding: 0 6px;
        border-radius: 5px;
        font-family: monospace;
        font-size: 11px;
    }
    .ph-stock-ok { color: #059669; font-weight: 600; }
    .ph-stock-low { color: #d97706; font-weight: 700; }
    .ph-stock-out { color: #dc2626; font-weight: 700; }

    .ph-drug-right {
        display: flex;
        align-items: center;
        gap: 14px;
        flex-shrink: 0;
    }
    .ph-price-col {
        text-align: right;
        line-height: 1.15;
    }
    .ph-price-val {
        display: block;
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
    }
    .ph-price-cur {
        font-size: 10px;
        font-weight: 700;
        color: #64748b;
    }
    .ph-btn-add {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #0d9488;
        color: #ffffff;
        border: none;
        border-radius: 10px;
        padding: 8px 14px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.15s ease;
    }
    .ph-btn-add:hover:not(:disabled) { background: #0f766e; }
    .ph-btn-add:disabled { background: #cbd5e1; color: #64748b; cursor: not-allowed; }

    /* Panier */
    .ph-empty-box {
        height: 100%;
        min-height: 220px;
        border: 2px dashed #cbd5e1;
        border-radius: 14px;
        background: #f8fafc;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 24px;
        color: #64748b;
    }
    .ph-empty-box i {
        font-size: 32px;
        color: #94a3b8;
        margin-bottom: 10px;
    }
    .ph-empty-title {
        font-size: 14px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 4px;
    }
    .ph-empty-sub {
        font-size: 12px;
        margin: 0;
    }

    .ph-cart-item {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 14px;
        margin-bottom: 10px;
    }
    .ph-cart-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 8px;
    }
    .ph-cart-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 10px;
    }
    .ph-qty-box {
        display: inline-flex;
        align-items: center;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        overflow: hidden;
    }
    .ph-qty-box button {
        border: none;
        background: transparent;
        width: 30px;
        height: 30px;
        font-weight: 800;
        color: #0f172a;
        cursor: pointer;
    }
    .ph-qty-box button:hover { background: #f1f5f9; }
    .ph-qty-box input {
        width: 44px;
        border: none;
        text-align: center;
        font-weight: 700;
        font-size: 13px;
        outline: none;
    }
    .ph-remove-btn {
        border: none;
        background: transparent;
        color: #ef4444;
        cursor: pointer;
        padding: 2px 4px;
        font-size: 15px;
    }

    /* BARRE D'ENCAISSEMENT EN BAS SUR UNE MÊME LIGNE */
    .ph-checkout-bar {
        margin-top: 20px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
        padding: 16px 20px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 14px;
    }

    .ph-checkout-group {
        display: flex;
        align-items: center;
        flex-shrink: 0;
    }
    .ph-divider-v {
        width: 1px;
        height: 36px;
        background: #e2e8f0;
        flex-shrink: 0;
    }
    .ph-mode-buttons {
        display: flex;
        gap: 8px;
    }
    .ph-mode-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        height: 50px;
        padding: 0 14px;
        margin: 0;
        border-radius: 12px;
        border: 2px solid #e2e8f0;
        background: #f8fafc;
        color: #334155;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
        transition: all 0.15s ease;
    }
    .ph-mode-btn.is-active {
        border-color: #0d9488;
        background: #0d9488;
        color: #ffffff;
        box-shadow: 0 6px 14px rgba(13, 148, 136, 0.25);
    }
    .ph-btn-assure.is-active {
        border-color: #2563eb;
        background: #2563eb;
        color: #ffffff;
        box-shadow: 0 6px 14px rgba(37, 99, 235, 0.25);
    }

    .ph-checkout-total {
        flex: 1 1 230px;
        height: 50px;
        background: #0f172a;
        border-radius: 12px;
        padding: 0 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .ph-total-caption {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        color: #94a3b8;
        letter-spacing: 0.6px;
        line-height: 1.1;
    }
    .ph-total-sub {
        font-size: 11px;
        color: #e2e8f0;
        margin-top: 2px;
        line-height: 1.15;
    }
    .ph-total-amount {
        font-size: 22px;
        font-weight: 900;
        color: #ffffff;
        white-space: nowrap;
        line-height: 1;
    }
    .ph-total-amount span {
        font-size: 12px;
        font-weight: 700;
        color: #5eead4;
    }

    .ph-checkout-action {
        flex: 0 0 185px;
    }
    .ph-btn-submit {
        width: 100%;
        height: 50px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: none;
        border-radius: 12px;
        background: linear-gradient(135deg, #059669 0%, #0d9488 100%);
        color: #ffffff;
        font-size: 14px;
        font-weight: 800;
        cursor: pointer;
        box-shadow: 0 8px 18px rgba(5, 150, 105, 0.32);
        transition: all 0.18s ease;
        white-space: nowrap;
    }
    .ph-btn-submit:hover:not(:disabled) {
        transform: translateY(-1px);
        box-shadow: 0 12px 22px rgba(5, 150, 105, 0.42);
    }
    .ph-btn-submit:disabled {
        background: #cbd5e1;
        color: #64748b;
        box-shadow: none;
        cursor: not-allowed;
    }

    /* Responsive tablettes / mobiles */
    @media (max-width: 1199px) {
        .ph-divider-v { display: none; }
        .ph-checkout-action { flex: 1 1 100%; }
    }
    @media (max-width: 991px) {
        .ph-top-grid {
            grid-template-columns: 1fr;
        }
        .ph-panel {
            height: 460px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var cart = {};

        function updateCatalogBadges() {
            document.querySelectorAll('.in-cart-badge').forEach(function (badge) {
                badge.classList.add('d-none');
            });
            Object.keys(cart).forEach(function (id) {
                var b = document.getElementById('inCartBadge_' + id);
                if (b) {
                    b.classList.remove('d-none');
                    b.querySelector('span').textContent = cart[id].qty;
                }
            });
        }

        function renderCart() {
            var keys = Object.keys(cart);
            var container = document.getElementById('cartItemsContainer');
            var totalDisplay = document.getElementById('cartTotalDisplay');
            var countBadge = document.getElementById('cartCountBadge');
            var linesSummary = document.getElementById('cartLinesSummary');
            var clearCartBtn = document.getElementById('btnClearCart');
            var submitBtn = document.getElementById('btnValidateDirectSale');

            updateCatalogBadges();

            if (keys.length === 0) {
                container.innerHTML =
                    '<div id="emptyCartMessage" class="ph-empty-box">' +
                        '<i class="fa-solid fa-basket-shopping"></i>' +
                        '<div class="ph-empty-title">Ordonnance vide</div>' +
                        '<p class="ph-empty-sub">Cliquez sur <strong>+ Ajouter</strong> dans le catalogue à gauche.</p>' +
                    '</div>';
                totalDisplay.innerHTML = '0 <span>FCFA</span>';
                countBadge.textContent = '0 article';
                linesSummary.textContent = '0 médicament sélectionné';
                clearCartBtn.style.display = 'none';
                submitBtn.disabled = true;
                return;
            }

            var html = '';
            var total = 0;
            var totalQty = 0;

            keys.forEach(function (key, idx) {
                var item = cart[key];
                var sub = item.price * item.qty;
                total += sub;
                totalQty += item.qty;

                html += '<div class="ph-cart-item">' +
                    '<input type="hidden" name="items[' + idx + '][drug_hospital_id]" value="' + item.id + '">' +
                    '<input type="hidden" name="items[' + idx + '][quantity]" value="' + item.qty + '">' +
                    '<div class="ph-cart-top">' +
                        '<div style="min-width:0;">' +
                            '<div class="fw-bold text-dark" style="font-size:13px;">' + item.name + '</div>' +
                            '<small class="text-muted">' + item.price.toLocaleString('fr-FR') + ' FCFA × ' + item.qty + ' • Stock: ' + item.stock + '</small>' +
                        '</div>' +
                        '<button type="button" class="ph-remove-btn btn-remove-item" data-id="' + item.id + '" title="Retirer">' +
                            '<i class="fa-solid fa-xmark"></i>' +
                        '</button>' +
                    '</div>' +
                    '<div class="ph-cart-bottom">' +
                        '<div class="ph-qty-box">' +
                            '<button type="button" class="btn-qty-dec" data-id="' + item.id + '">−</button>' +
                            '<input type="number" min="1" max="' + item.stock + '" value="' + item.qty + '" class="input-qty" data-id="' + item.id + '">' +
                            '<button type="button" class="btn-qty-inc" data-id="' + item.id + '">+</button>' +
                        '</div>' +
                        '<strong class="text-dark" style="font-size:14px;">' + sub.toLocaleString('fr-FR') + ' FCFA</strong>' +
                    '</div>' +
                '</div>';
            });

            container.innerHTML = html;
            var isAssure = document.getElementById('statut_assure_ph') && document.getElementById('statut_assure_ph').checked;
            var partAssurance = isAssure ? Math.round(total * 0.8) : 0;
            var netAPayer = Math.max(0, total - partAssurance);

            totalDisplay.innerHTML = netAPayer.toLocaleString('fr-FR') + ' <span>FCFA</span>';
            countBadge.textContent = totalQty + ' article' + (totalQty > 1 ? 's' : '');
            if (isAssure) {
                linesSummary.textContent = 'Total: ' + total.toLocaleString('fr-FR') + ' F • Assur. 80%: -' + partAssurance.toLocaleString('fr-FR') + ' F (Part patient 20%)';
            } else {
                linesSummary.textContent = keys.length + ' médicament' + (keys.length > 1 ? 's' : '') + ' • ' + totalQty + ' unité' + (totalQty > 1 ? 's' : '');
            }
            clearCartBtn.style.display = 'inline-flex';
            submitBtn.disabled = false;
        }

        // Recherche instantanée
        var searchInput = document.getElementById('drugSearchInput');
        var clearBtn = document.getElementById('clearDrugSearch');
        var visibleCount = document.getElementById('visibleDrugsCount');
        var noResultEl = document.getElementById('noSearchResult');

        function filterCatalog() {
            var q = (searchInput.value || '').toLowerCase().trim();
            clearBtn.style.display = q ? 'flex' : 'none';
            var shown = 0;
            document.querySelectorAll('.drug-catalog-row').forEach(function (row) {
                var hay = row.getAttribute('data-search') || '';
                var match = (q === '' || hay.indexOf(q) !== -1);
                row.style.display = match ? '' : 'none';
                if (match) shown++;
            });
            visibleCount.textContent = shown + ' disponible' + (shown > 1 ? 's' : '');
            if (noResultEl) noResultEl.style.display = (shown === 0 && q !== '') ? 'flex' : 'none';
        }
        if (searchInput) searchInput.addEventListener('input', filterCatalog);
        if (clearBtn) clearBtn.addEventListener('click', function () {
            searchInput.value = '';
            filterCatalog();
            searchInput.focus();
        });

        // Ajout au panier
        document.querySelectorAll('.btn-add-drug').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var id = this.getAttribute('data-id');
                var stock = parseInt(this.getAttribute('data-stock'), 10) || 0;
                if (stock <= 0) return;

                if (cart[id]) {
                    if (cart[id].qty < stock) cart[id].qty += 1;
                } else {
                    cart[id] = {
                        id: id,
                        name: this.getAttribute('data-name'),
                        code: this.getAttribute('data-code'),
                        price: parseInt(this.getAttribute('data-price'), 10) || 0,
                        stock: stock,
                        qty: 1
                    };
                }
                renderCart();
            });
        });

        // Vider le panier
        document.getElementById('btnClearCart').addEventListener('click', function () {
            cart = {};
            renderCart();
        });

        // Quantité / suppression
        document.getElementById('cartItemsContainer').addEventListener('click', function (e) {
            var dec = e.target.closest('.btn-qty-dec');
            var inc = e.target.closest('.btn-qty-inc');
            var rem = e.target.closest('.btn-remove-item');
            if (dec) {
                var id = dec.getAttribute('data-id');
                if (cart[id] && cart[id].qty > 1) { cart[id].qty -= 1; renderCart(); }
            } else if (inc) {
                var id = inc.getAttribute('data-id');
                if (cart[id] && cart[id].qty < cart[id].stock) { cart[id].qty += 1; renderCart(); }
            } else if (rem) {
                var id = rem.getAttribute('data-id');
                delete cart[id];
                renderCart();
            }
        });

        document.getElementById('cartItemsContainer').addEventListener('change', function (e) {
            if (e.target.classList.contains('input-qty')) {
                var id = e.target.getAttribute('data-id');
                var val = parseInt(e.target.value, 10) || 1;
                if (cart[id]) {
                    if (val < 1) val = 1;
                    if (val > cart[id].stock) val = cart[id].stock;
                    cart[id].qty = val;
                    renderCart();
                }
            }
        });

        // Boutons Assuré (80%) / Non assuré
        document.querySelectorAll('input[name="statut_assurance"]').forEach(function (radio) {
            radio.addEventListener('change', function () {
                document.getElementById('lbl_statut_assure_ph').classList.toggle('is-active', this.value === 'assure');
                document.getElementById('lbl_statut_non_assure_ph').classList.toggle('is-active', this.value === 'non_assure');
                renderCart();
            });
        });

        // Boutons mode de règlement
        document.querySelectorAll('input[name="mode_paiement"]').forEach(function (radio) {
            radio.addEventListener('change', function () {
                document.getElementById('lbl_mode_espece_ph').classList.toggle('is-active', this.value === 'espece');
                document.getElementById('lbl_mode_momo_ph').classList.toggle('is-active', this.value === 'mobile_money');
            });
        });

        // Anti double soumission
        document.getElementById('directSaleForm').addEventListener('submit', function () {
            var btn = document.getElementById('btnValidateDirectSale');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> <span>Validation en cours...</span>';
        });

        // Modale d'impression automatique après encaissement
        var modalEl = document.getElementById('printPharmacyReceiptModal');
        if (modalEl && typeof bootstrap !== 'undefined') {
            new bootstrap.Modal(modalEl).show();
        } else if (modalEl && typeof $ !== 'undefined' && typeof $(modalEl).modal === 'function') {
            $(modalEl).modal('show');
        }
    });
</script>
@endsection
