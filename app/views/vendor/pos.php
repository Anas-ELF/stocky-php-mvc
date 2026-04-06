<?php
// app/views/vendor/pos.php
$pageTitle  = 'Interface Caisse';
$activeMenu = 'pos';
require APP_PATH . '/views/shared/layout_header.php';

$productModel      = new Product();
$allProducts       = $productModel->getAll();
$availableProducts = array_filter($allProducts, fn($p) => $p['quantity'] > 0);
?>

<style>
/* ── LAYOUT ── */
.pos-wrap {
    display: grid;
    grid-template-columns: 1fr 340px;
    gap: 18px;
    height: calc(100vh - 106px);
}
.pos-left  { display:flex; flex-direction:column; gap:14px; overflow:hidden; min-width:0; }
.pos-right {
    display: flex; flex-direction: column;
    background: #0f1923;
    border-radius: 14px;
    border: 1px solid rgba(255,255,255,.07);
    overflow: hidden;
}

/* ── SEARCH BAR ── */
.pos-search-bar {
    background: #fff;
    border-radius: 12px;
    border: 1px solid var(--border);
    padding: 14px 16px;
    flex-shrink: 0;
    position: relative;
}
.pos-search-bar input {
    width: 100%;
    padding: 9px 14px 9px 38px;
    border: 1.5px solid var(--border);
    border-radius: 8px;
    font-size: 14px; font-family: inherit;
    background: var(--surface-2); color: var(--text);
    outline: none; transition: border-color .15s, box-shadow .15s;
}
.pos-search-bar input:focus {
    border-color: var(--accent);
    box-shadow: 0 0 0 3px var(--accent-glow);
    background: #fff;
}
.search-icon {
    position: absolute; left: 30px; top: 50%; transform: translateY(-50%);
    font-size: 15px; opacity: .4; pointer-events: none;
}
.search-drop {
    position: absolute; z-index: 200; left: 16px; right: 16px;
    background: #fff; border: 1px solid var(--border);
    border-radius: 10px; max-height: 220px; overflow-y: auto;
    box-shadow: 0 8px 24px rgba(0,0,0,.12); display: none;
    top: calc(100% - 4px);
}
.search-drop.show { display: block; }
.sd-item {
    padding: 10px 14px; cursor: pointer;
    display: flex; justify-content: space-between; align-items: center;
    font-size: 13px; border-bottom: 1px solid var(--border);
    transition: background .1s;
}
.sd-item:hover { background: #f0fdf9; }
.sd-item:last-child { border-bottom: none; }
.sd-price { color: var(--accent); font-weight: 600; }

/* ── PRODUCT GRID ── */
.pos-catalogue {
    background: #fff;
    border-radius: 12px;
    border: 1px solid var(--border);
    padding: 16px;
    flex: 1; overflow: hidden;
    display: flex; flex-direction: column;
}
.catalogue-header {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 14px; flex-shrink: 0;
}
.catalogue-title { font-size: 14px; font-weight: 600; color: var(--text); }
.catalogue-count {
    font-size: 11px; font-weight: 500;
    background: var(--accent-light); color: var(--accent-d);
    padding: 3px 10px; border-radius: 99px;
}

.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
    gap: 10px;
    overflow-y: auto;
    align-content: start;          /* ← clé : tuiles ne s'étirent pas */
    padding-right: 4px;
    flex: 1;
}

.product-tile {
    border: 1.5px solid var(--border);
    border-radius: 10px;
    padding: 12px;
    cursor: pointer;
    background: var(--surface-2);
    transition: border-color .15s, box-shadow .15s, transform .1s, background .15s;
    height: 88px;                  /* ← hauteur fixe */
    display: flex; flex-direction: column; justify-content: space-between;
    position: relative; overflow: hidden;
}
.product-tile::after {
    content: '';
    position: absolute; bottom: 0; left: 0; right: 0; height: 2px;
    background: var(--accent); transform: scaleX(0);
    transition: transform .2s; transform-origin: left;
}
.product-tile:hover {
    border-color: var(--accent);
    background: #fff;
    box-shadow: 0 4px 12px rgba(16,185,129,.1);
    transform: translateY(-2px);
}
.product-tile:hover::after { transform: scaleX(1); }
.product-tile:active { transform: translateY(0); }

.product-tile.in-cart {
    border-color: var(--accent);
    background: #f0fdf9;
}
.product-tile.out {
    opacity: .38; cursor: not-allowed; pointer-events: none;
}

.pt-top { display: flex; justify-content: space-between; align-items: flex-start; }
.pt-name { font-size: 12.5px; font-weight: 600; color: var(--text); line-height: 1.3; flex: 1; }
.pt-badge {
    font-size: 10px; font-weight: 600;
    background: #f1f5f9; color: var(--text-3);
    padding: 1px 6px; border-radius: 99px; margin-left: 4px; flex-shrink: 0;
    white-space: nowrap;
}
.pt-badge.low { background: #fef3c7; color: #92400e; }
.pt-badge.critical { background: #fee2e2; color: #991b1b; }

.pt-bottom { display: flex; justify-content: space-between; align-items: center; }
.pt-price { font-size: 14px; font-weight: 700; color: var(--accent); }
.pt-qty-indicator {
    width: 20px; height: 20px; border-radius: 50%;
    background: var(--accent); color: #fff;
    font-size: 10px; font-weight: 700;
    display: none; align-items: center; justify-content: center;
}
.product-tile.in-cart .pt-qty-indicator { display: flex; }

/* ── CART PANEL (dark) ── */
.cart-header {
    padding: 16px 18px 12px;
    border-bottom: 1px solid rgba(255,255,255,.07);
    flex-shrink: 0;
    display: flex; align-items: center; justify-content: space-between;
}
.cart-header-title {
    font-size: 14px; font-weight: 600; color: #f1f5f9;
    display: flex; align-items: center; gap: 8px;
}
.cart-count-badge {
    background: var(--accent); color: #fff;
    font-size: 11px; font-weight: 700;
    width: 20px; height: 20px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
}
.cart-clear-btn {
    background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.1);
    color: rgba(255,255,255,.4); font-size: 11px; font-family: inherit;
    padding: 4px 10px; border-radius: 6px; cursor: pointer;
    transition: all .15s;
}
.cart-clear-btn:hover { background: rgba(239,68,68,.15); color: #fca5a5; border-color: rgba(239,68,68,.3); }

.cart-scroll {
    flex: 1; overflow-y: auto; padding: 8px 18px;
}
.cart-scroll::-webkit-scrollbar { width: 4px; }
.cart-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,.1); border-radius: 4px; }

.cart-empty {
    display: flex; flex-direction: column; align-items: center;
    justify-content: center; height: 100%; gap: 10px;
    color: rgba(255,255,255,.2); font-size: 13px; text-align: center;
}
.cart-empty-icon { font-size: 32px; opacity: .3; }

.cart-item {
    display: flex; align-items: center; gap: 10px;
    padding: 10px 0;
    border-bottom: 1px solid rgba(255,255,255,.05);
    animation: slideIn .15s ease;
}
@keyframes slideIn { from { opacity:0; transform:translateX(6px); } }
.cart-item:last-child { border-bottom: none; }

.ci-name {
    flex: 1; font-size: 12.5px; font-weight: 500;
    color: rgba(255,255,255,.8); line-height: 1.3;
    min-width: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.ci-controls { display: flex; align-items: center; gap: 4px; flex-shrink: 0; }
.ci-btn {
    width: 22px; height: 22px; border-radius: 6px;
    background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.1);
    color: rgba(255,255,255,.6); font-size: 14px; line-height: 1;
    cursor: pointer; display: flex; align-items: center; justify-content: center;
    transition: all .12s; font-family: inherit;
}
.ci-btn:hover { background: var(--accent); color: #fff; border-color: var(--accent); }
.ci-qty-val {
    width: 26px; text-align: center;
    font-size: 13px; font-weight: 700; color: #fff;
}
.ci-sub {
    width: 62px; text-align: right;
    font-size: 12px; font-weight: 600; color: var(--accent);
    flex-shrink: 0;
}
.ci-del {
    background: none; border: none; color: rgba(255,255,255,.2);
    cursor: pointer; font-size: 16px; line-height: 1; padding: 0;
    transition: color .12s; flex-shrink: 0;
}
.ci-del:hover { color: #ef4444; }

/* ── TOTAUX ── */
.cart-totals {
    padding: 12px 18px;
    border-top: 1px solid rgba(255,255,255,.07);
    flex-shrink: 0;
}
.ct-row {
    display: flex; justify-content: space-between;
    font-size: 12.5px; color: rgba(255,255,255,.35);
    margin-bottom: 5px;
}
.ct-row.ttc {
    font-size: 18px; font-weight: 700;
    color: var(--accent); margin-top: 8px; margin-bottom: 0;
    padding-top: 8px; border-top: 1px solid rgba(255,255,255,.07);
}
.ct-row.ttc span:last-child { letter-spacing: -.3px; }

/* ── ACTIONS ── */
.cart-actions {
    padding: 12px 18px 16px;
    flex-shrink: 0;
}
.btn-validate {
    width: 100%; padding: 12px;
    background: linear-gradient(135deg, #0d9e6b, #10b981);
    color: #fff; border: none; border-radius: 10px;
    font-size: 14px; font-weight: 600; font-family: inherit;
    cursor: pointer; letter-spacing: .01em;
    box-shadow: 0 4px 16px rgba(16,185,129,.3);
    transition: opacity .18s, transform .1s;
    position: relative; overflow: hidden;
}
.btn-validate::after {
    content: '';
    position: absolute; inset: 0;
    background: linear-gradient(180deg, rgba(255,255,255,.1), transparent);
    pointer-events: none;
}
.btn-validate:hover:not(:disabled) { opacity: .9; transform: translateY(-1px); }
.btn-validate:active:not(:disabled) { transform: translateY(0); }
.btn-validate:disabled {
    background: rgba(255,255,255,.08);
    color: rgba(255,255,255,.25);
    box-shadow: none; cursor: not-allowed;
}

.sale-msg {
    margin-top: 8px; padding: 10px 12px; border-radius: 8px;
    font-size: 12.5px; display: none; text-align: center;
}
.sale-msg.success { background: rgba(16,185,129,.15); color: #6ee7b7; border: 1px solid rgba(16,185,129,.25); }
.sale-msg.error   { background: rgba(239,68,68,.15);  color: #fca5a5; border: 1px solid rgba(239,68,68,.25); }
</style>

<div class="pos-wrap">

    <!-- ══════ GAUCHE : catalogue ══════ -->
    <div class="pos-left">

        <!-- Recherche -->
        <div class="pos-search-bar">
            <span class="search-icon">🔍</span>
            <input type="text" id="searchInput" placeholder="Rechercher un produit..." autocomplete="off">
            <div class="search-drop" id="searchDrop"></div>
        </div>

        <!-- Grille produits -->
        <div class="pos-catalogue">
            <div class="catalogue-header">
                <span class="catalogue-title">📦 Produits disponibles</span>
                <span class="catalogue-count" id="catalogueCount"><?= count($availableProducts) ?> en stock</span>
            </div>

            <div class="product-grid" id="productGrid">
                <?php foreach ($availableProducts as $p):
                    $stock = (int)$p['quantity'];
                    $badgeClass = $stock <= 2 ? 'critical' : ($stock <= 5 ? 'low' : '');
                ?>
                <div class="product-tile"
                     id="tile-<?= $p['id'] ?>"
                     data-stock="<?= $stock ?>"
                     onclick="addToCart(<?= $p['id'] ?>, <?= htmlspecialchars(json_encode($p['name'])) ?>, <?= $p['sell_price'] ?>, <?= $stock ?>)">
                    <div class="pt-top">
                        <div class="pt-name"><?= htmlspecialchars($p['name']) ?></div>
                        <div class="pt-badge <?= $badgeClass ?>" id="stock-badge-<?= $p['id'] ?>"><?= $stock ?></div>
                    </div>
                    <div class="pt-bottom">
                        <div class="pt-price"><?= number_format($p['sell_price'], 2, ',', ' ') ?> DH</div>
                        <div class="pt-qty-indicator" id="qty-indicator-<?= $p['id'] ?>">0</div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php if (empty($availableProducts)): ?>
                    <p style="color:var(--text-3);font-size:14px;grid-column:1/-1;padding:20px 0;">
                        Aucun produit en stock actuellement.
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ══════ DROITE : panier sombre ══════ -->
    <div class="pos-right">

        <div class="cart-header">
            <div class="cart-header-title">
                🛒 Panier
                <div class="cart-count-badge" id="cartCountBadge">0</div>
            </div>
            <button class="cart-clear-btn" id="btnClear">Vider</button>
        </div>

        <div class="cart-scroll" id="cartScroll">
            <div class="cart-empty" id="cartEmpty">
                <div class="cart-empty-icon">🛒</div>
                <span>Cliquez sur un produit<br>pour l'ajouter</span>
            </div>
        </div>

        <div class="cart-totals">
            <div class="ct-row"><span>Sous-total HT</span><span id="totHT">0,00 DH</span></div>
            <div class="ct-row"><span>TVA (20%)</span><span id="totTVA">0,00 DH</span></div>
            <div class="ct-row ttc"><span>Total TTC</span><span id="totTTC">0,00 DH</span></div>
        </div>

        <div class="cart-actions">
            <button class="btn-validate" id="btnValidate" disabled>Valider la vente →</button>
            <div class="sale-msg" id="saleMsg"></div>
        </div>
    </div>
</div>

<script>
const BASE_URL = document.querySelector('meta[name="base-url"]')?.content || window.location.origin;
const TAX = <?= TAX_RATE ?>;
let cart = [];

// ── RECHERCHE ────────────────────────────────────────────────
const searchInput = document.getElementById('searchInput');
const searchDrop  = document.getElementById('searchDrop');
let timer;

searchInput.addEventListener('input', () => {
    clearTimeout(timer);
    const q = searchInput.value.trim();
    if (q.length < 2) { searchDrop.classList.remove('show'); return; }
    timer = setTimeout(async () => {
        const res  = await fetch(`${BASE_URL}/index.php?page=product_search&q=${encodeURIComponent(q)}`);
        const data = await res.json();
        searchDrop.innerHTML = '';
        if (!data.length) {
            searchDrop.innerHTML = '<div style="padding:12px 14px;color:#94a3b8;font-size:13px">Aucun résultat</div>';
        } else {
            data.forEach(p => {
                const d = document.createElement('div');
                d.className = 'sd-item';
                d.innerHTML = `<span>${esc(p.name)}</span><span class="sd-price">${fmt(p.sell_price)} DH</span>`;
                d.onclick = () => {
                    addToCart(parseInt(p.id), p.name, parseFloat(p.sell_price), parseInt(p.quantity));
                    searchInput.value = '';
                    searchDrop.classList.remove('show');
                };
                searchDrop.appendChild(d);
            });
        }
        searchDrop.classList.add('show');
    }, 280);
});
document.addEventListener('click', e => {
    if (!searchInput.contains(e.target)) searchDrop.classList.remove('show');
});

// ── AJOUTER AU PANIER ────────────────────────────────────────
function addToCart(id, name, price, maxStock) {
    id = parseInt(id);
    const existing = cart.find(i => i.id === id);
    if (existing) {
        if (existing.qty >= existing.maxStock) return;
        existing.qty++;
    } else {
        cart.push({ id, name, price: parseFloat(price), qty: 1, maxStock: parseInt(maxStock) });
    }
    renderCart();
    updateTileIndicator(id);
}

// ── +/- BOUTONS ──────────────────────────────────────────────
function changeQty(id, delta) {
    id = parseInt(id);
    const item = cart.find(i => i.id === id);
    if (!item) return;
    const newQty = item.qty + delta;
    if (newQty < 1) { removeFromCart(id); return; }
    if (newQty > item.maxStock) return;
    item.qty = newQty;
    // Mise à jour inline sans re-render
    document.getElementById(`qty-val-${id}`).textContent = item.qty;
    document.getElementById(`sub-${id}`).textContent = fmt(item.price * item.qty) + ' DH';
    updateTotals();
    updateTileIndicator(id);
}

// ── SUPPRIMER ────────────────────────────────────────────────
function removeFromCart(id) {
    id = parseInt(id);
    cart = cart.filter(i => i.id !== id);
    // Retirer la classe in-cart de la tuile
    const tile = document.getElementById(`tile-${id}`);
    if (tile) tile.classList.remove('in-cart');
    renderCart();
    updateTileIndicator(id);
}

// ── RENDU PANIER ─────────────────────────────────────────────
function renderCart() {
    const scroll   = document.getElementById('cartScroll');
    const empty    = document.getElementById('cartEmpty');
    const btnVal   = document.getElementById('btnValidate');
    const badge    = document.getElementById('cartCountBadge');
    const totalItems = cart.reduce((s, i) => s + i.qty, 0);

    badge.textContent = totalItems;
    scroll.innerHTML  = '';

    if (!cart.length) {
        scroll.appendChild(empty);
        empty.style.display = 'flex';
        btnVal.disabled = true;
        updateTotals();
        return;
    }

    cart.forEach(item => {
        const row = document.createElement('div');
        row.className = 'cart-item';
        row.id = `cart-row-${item.id}`;
        row.innerHTML = `
            <div class="ci-name" title="${esc(item.name)}">${esc(item.name)}</div>
            <div class="ci-controls">
                <button class="ci-btn" onclick="changeQty(${item.id}, -1)">−</button>
                <div class="ci-qty-val" id="qty-val-${item.id}">${item.qty}</div>
                <button class="ci-btn" onclick="changeQty(${item.id}, +1)">+</button>
            </div>
            <div class="ci-sub" id="sub-${item.id}">${fmt(item.price * item.qty)} DH</div>
            <button class="ci-del" onclick="removeFromCart(${item.id})" title="Retirer">×</button>
        `;
        scroll.appendChild(row);
    });

    btnVal.disabled = false;
    updateTotals();
}

// ── INDICATEUR SUR LA TUILE ───────────────────────────────────
function updateTileIndicator(id) {
    id = parseInt(id);
    const tile = document.getElementById(`tile-${id}`);
    const indicator = document.getElementById(`qty-indicator-${id}`);
    if (!tile || !indicator) return;
    const item = cart.find(i => i.id === id);
    if (item && item.qty > 0) {
        tile.classList.add('in-cart');
        indicator.textContent = item.qty;
    } else {
        tile.classList.remove('in-cart');
        indicator.textContent = '0';
    }
}

// ── TOTAUX ───────────────────────────────────────────────────
function updateTotals() {
    const ht  = cart.reduce((s, i) => s + i.price * i.qty, 0);
    const tva = ht * TAX;
    document.getElementById('totHT').textContent  = fmt(ht)       + ' DH';
    document.getElementById('totTVA').textContent = fmt(tva)      + ' DH';
    document.getElementById('totTTC').textContent = fmt(ht + tva) + ' DH';
}

// ── VALIDER ──────────────────────────────────────────────────
document.getElementById('btnValidate').addEventListener('click', async () => {
    if (!cart.length) return;
    const btn = document.getElementById('btnValidate');
    btn.disabled = true; btn.textContent = 'Traitement…';

    const msg = document.getElementById('saleMsg');
    try {
        const res  = await fetch(`${BASE_URL}/index.php?page=sale_process`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ cart: cart.map(i => ({ product_id: i.id, quantity: i.qty })) }),
        });

        // Vérifier que la réponse est bien du JSON avant de parser
        const text = await res.text();
        let data;
        try {
            data = JSON.parse(text);
        } catch {
            // PHP a renvoyé une erreur HTML — afficher un message lisible
            console.error('Réponse PHP invalide:', text.substring(0, 500));
            msg.className   = 'sale-msg error';
            msg.textContent = '❌ Erreur serveur (code ' + res.status + '). Vérifiez les logs PHP.';
            msg.style.display = 'block';
            setTimeout(() => msg.style.display = 'none', 7000);
            return;
        }

        if (data.success) {
            msg.className   = 'sale-msg success';
            msg.textContent = `✅ Vente #${data.sale_id} — ${fmt(data.total_ttc)} DH TTC`;
            cart.forEach(item => {
                const tile  = document.getElementById(`tile-${item.id}`);
                const badge = document.getElementById(`stock-badge-${item.id}`);
                if (!tile) return;
                const newStock = Math.max(0, parseInt(tile.dataset.stock) - item.qty);
                tile.dataset.stock = newStock;
                if (badge) {
                    badge.textContent = newStock;
                    badge.className = 'pt-badge' + (newStock <= 2 ? ' critical' : newStock <= 5 ? ' low' : '');
                }
                if (newStock <= 0) tile.classList.add('out');
                tile.classList.remove('in-cart');
            });
            cart = [];
            renderCart();
        } else {
            msg.className   = 'sale-msg error';
            msg.textContent = '❌ ' + (data.message || 'Erreur inconnue.');
        }
        msg.style.display = 'block';
        setTimeout(() => msg.style.display = 'none', 5000);

    } catch (err) {
        // Vraie erreur réseau (offline, timeout, CORS)
        console.error('Fetch error:', err);
        msg.className   = 'sale-msg error';
        msg.textContent = '❌ Connexion impossible. Vérifiez que le serveur est bien démarré.';
        msg.style.display = 'block';
        setTimeout(() => msg.style.display = 'none', 7000);
    } finally {
        btn.disabled = false; btn.textContent = 'Valider la vente →';
    }
});

// ── VIDER ────────────────────────────────────────────────────
document.getElementById('btnClear').addEventListener('click', () => {
    if (!cart.length) return;
    if (!confirm('Vider le panier ?')) return;
    cart.forEach(i => {
        const tile = document.getElementById(`tile-${i.id}`);
        if (tile) tile.classList.remove('in-cart');
    });
    cart = [];
    renderCart();
});

// ── HELPERS ──────────────────────────────────────────────────
function fmt(n) { return parseFloat(n).toFixed(2).replace('.', ','); }
function esc(s) { const d = document.createElement('div'); d.textContent = s; return d.innerHTML; }
</script>

<?php require APP_PATH . '/views/shared/layout_footer.php'; ?>
