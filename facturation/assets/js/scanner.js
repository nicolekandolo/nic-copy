/**
 * Recherche d’un produit par code-barres (data/produits.json côté serveur).
 * Le flux tactile (quantité, panier) est géré dans index.php.
 */

function apiFindProductByBarcode(barcode) {
    const cleaned = String(barcode).replace(/\s/g, '').trim();
    if (!cleaned) {
        return Promise.resolve({ success: false, error: 'Code vide' });
    }
    return fetch('/facturation/modules/produits/lire.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ barcode: cleaned }),
    }).then(function (response) {
        return response.json();
    });
}
