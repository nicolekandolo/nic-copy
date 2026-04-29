<?php

/**
 * API — Calcul Total HT / TVA / TTC à partir de lignes d'articles
 */
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/fonctions.php';
require_once __DIR__ . '/../../includes/fonctions-auth.php';
require_once __DIR__ . '/../../includes/fonctions-factures.php';

header('Content-Type: application/json; charset=utf-8');

try {
    auth_api_check();
    $data = json_decode(file_get_contents('php://input'), true);
    $articles = $data['articles'] ?? $data['items'] ?? null;
    if (!is_array($articles) || $articles === []) {
        echo json_encode(['success' => false, 'error' => 'Articles manquants']);
        exit;
    }

    $normalized = [];
    foreach ($articles as $row) {
        $normalized[] = [
            'prix_unitaire_ht' => (float)($row['prix_unitaire_ht'] ?? $row['price'] ?? 0),
            'quantite' => (int)($row['quantite'] ?? $row['quantity'] ?? 0),
        ];
    }

    $totals = invoice_compute_totals($normalized);

    echo json_encode([
        'success' => true,
        'taux_tva' => VAT_PERCENTAGE,
        'total_ht' => $totals['total_ht'],
        'tva' => $totals['tva'],
        'total_ttc' => $totals['total_ttc'],
    ], JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
