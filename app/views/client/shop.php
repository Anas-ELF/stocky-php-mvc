<?php
// app/views/client/shop.php
$pageTitle  = 'Boutique';
$activeMenu = 'shop';
require APP_PATH . '/views/shared/layout_header.php';
?>

<style>
.shop-wrap { display: grid; grid-template-columns: 1fr 320px; gap: 18px; height: calc(100vh - 106px); }
.shop-left  { display: flex; flex-direction: column; gap: 14px; overflow: hidden; }
.shop-right { display: flex; flex-direction: column; background: #0f1923; border-radius: 14px; border: 1px solid rgba(255,255,255,.07); overflow: hidden; }

/* Search + filters */
.shop-filters { background: #fff; border-radius: 12px; border: 1px solid var(--border); padding: 14px 16px; display: flex; gap: 10px; flex-shrink: 0; }
.sf-input { flex: 1; padding: 9px 13px; border: 1.5px solid var(--border); border-radius: 8px; font-size: 14px; font-family: inherit; outline: none; transition: border-color .15s; }
.sf-input:focus { border-color: var(--accent); }
.sf-select { padding: 9px 12px; border: 1.5px solid var(--border); border-radius: 8px; font-size: 13px; font-family: inherit; outline: none; background: var(--surface-2); color: var(--text); cursor: pointer; }

/* Product grid */
.shop-catalogue { background: #fff; border-radius: 12px; border: 1px solid var(--border); padding: 16px; flex: 1; overflow: hidden; display: flex; flex-direction: column; }
.cat-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; flex-shrink: 0; }
.cat-title  { font-size: 14px; font-weight: 600; color: var(--text); }
.cat-count  { font-size: 11px; background: var(--accent-light); color: var(--accent-d); padding: 3px 10px; border-radius: 99px; font-weight: 500; }

.product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 12px; overflow-y: auto; align-content: start; flex: 1; padding-right: 4px; }
.product-card {
    border: 1.5px solid var(--border); border-radius: 10px; padding: 14px;
    cursor: pointer; background: var(--surface-2);
    transition: border-color .15s, box-shadow .15s, transform .1s;
    display: flex; flex-direction: column; gap: 6px;
    position: relative;
}
.product-card:hover { border-color: var(--accent); background: #fff; box-shadow: 0 4px 12px rgba(16,185,129,.1); transform: translateY(-2px); }
.product-card.in-cart { border-color: var(--accent); background: #f0fdf9; }
.product-card.out { opacity: .38; cursor: not-allowed; pointer-events: none; }

.pc-badge { position: absolute; top: 8px; right: 8px; width: 20px; height: 20px; border-radius: 50%; background: var(--accent); color: #fff; font-size: 10px; font-weight: 700; display: none; align-items: center; justify-content: center; }
.product-card.in-cart .pc-badge { display: flex; }

.pc-cat  { font-size: 10px; color: var(--text-3); text-transform: uppercase; letter-spacing: .04em; }
.pc-name { font-size: 13px; font-weight: 600; color: var(--text); line-height: 1.3; }
.pc-desc { font-size: 11px; color: var(--text-3); line-height: 1.4; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; }
.pc-footer { display: flex; justify-content: space-between; align-items: center; margin-top: 4px; }
.pc-price  { font-size: 15px; font-weight: 700; color: var(--accent); }
.pc-stock  { font-size: 10px; color: var(--text-3); }

/* Cart (dark) */
.cart-header { padding: 16px 18px 12px; border-bottom: 1px solid rgba(255,255,255,.07); flex-shrink: 0; display: flex; align-items: center; justify-content: space-between; }
.cart-title  { font-size: 14px; font-weight: 600; color: #f1f5f9; display: flex; align-items: center; gap: 8px; }
.cart-badge  { background: var(--accent); color: #fff; font-size: 11px; font-weight: 700; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
.cart-clear  { background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.1); color: rgba(255,255,255,.4); font-size: 11px; font-family: inherit; padding: 4px 10px; border-radius: 6px; cursor: pointer; transition: all .15s; }
.cart-clear:hover { background: rgba(239,68,68,.15); color: #fca5a5; border-color: rgba(239,68,68,.3); }

.cart-scroll { flex: 1; overflow-y: auto; padding: 8px 18px; }
.cart-scroll::-webkit-scrollbar { width: 4px; }
.cart-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,.1); border-radius: 4px; }
.cart-empty { display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; gap: 10px; color: rgba(255,255,255,.2); font-size: 13px; text-align: center; }
.cart-empty-icon { font-size: 32px; opacity: .3; }

.cart-item { display: flex; align-items: center; gap: 8px; padding: 9px 0; border-bottom: 1px solid rgba(255,255,255,.05); animation: slideIn .15s ease; }
@keyframes slideIn { from { opacity:0; transform:translateX(6px); } }
.cart-item:last-child { border-bottom: none; }
.ci-name { flex: 1; font-size: 12px; font-weight: 500; color: rgba(255,255,255,.8); line-height: 1.3; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.ci-controls { display: flex; align-items: center; gap: 4px; flex-shrink: 0; }
.ci-btn { width: 22px; height: 22px; border-radius: 6px; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.1); color: rgba(255,255,255,.6); font-size: 14px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all .12s; font-family: inherit; }
.ci-btn:hover { background: var(--accent); color: #fff; border-color: var(--accent); }
.ci-qty  { width: 24px; text-align: center; font-size: 13px; font-weight: 700; color: #fff; }
.ci-sub  { width: 60px; text-align: right; font-size: 12px; font-weight: 600; color: var(--accent); flex-shrink: 0; }
.ci-del  { background: none; border: none; color: rgba(255,255,255,.2); cursor: pointer; font-size: 16px; padding: 0; transition: color .12s; }
.ci-del:hover { color: #ef4444; }

.cart-totals { padding: 12px 18px; border-top: 1px solid rgba(255,255,255,.07); flex-shrink: 0; }
.ct-row { display: flex; justify-content: space-between; font-size: 12px; color: rgba(255,255,255,.35); margin-bottom: 5px; }
.ct-row.ttc { font-size: 17px; font-weight: 700; color: var(--accent); margin-top: 8px; margin-bottom: 0; padding-top: 8px; border-top: 1px solid rgba(255,255,255,.07); }

/* Note field */
.cart-note { padding: 0 18px 10px; flex-shrink: 0; }
.cart-note textarea { width: 100%; padding: 8px 11px; background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.1); border-radius: 8px; font-size: 12px; font-family: inherit; color: rgba(255,255,255,.7); resize: none; outline: none; }
.cart-note textarea::placeholder { color: rgba(255,255,255,.25); }
.cart-note textarea:focus { border-color: rgba(16,185,129,.4); }

.cart-actions { padding: 10px 18px 16px; flex-shrink: 0; }
.btn-order { width: 100%; padding: 12px; background: linear-gradient(135deg,#0d9e6b,#10b981); color: #fff; border: none; border-radius: 10px; font-size: 14px; font-weight: 600; font-family: inherit; cursor: pointer; box-shadow: 0 4px 16px rgba(16,185,129,.3); transition: opacity .18s, transform .1s; }
.btn-order:hover:not(:disabled) { opacity: .9; transform: translateY(-1px); }
.btn-order:disabled { background: rgba(255,255,255,.08); color: rgba(255,255,255,.25); box-shadow: none; cursor: not-allowed; }
.order-msg { margin-top: 8px; padding: 10px 12px; border-radius: 8px; font-size: 12px; display: none; text-align: center; }
.order-msg.success { background: rgba(16,185,129,.15); color: #6ee7b7; border: 1px solid rgba(16,185,129,.25); }
.order-msg.error   { background: rgba(239,68,68,.15);  color: #fca5a5; border: 1px solid rgba(239,68,68,.25); }
</style>

<div class="shop-wrap">

    <!-- ══════ GAUCHE : catalogue ══════ -->
    <div class="shop-left">

        <!-- Filtres -->
        <form method="GET" action="" class="shop-filters">
            <input type="hidden" name="page" value="shop">
            <input class="sf-input" type="text" name="q" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>" placeholder="🔍 Rechercher un produit...">
            <select class="sf-select" name="cat" onchange="this.form.submit()">
                <option value="">Toutes les catégories</option>
                <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= (int)($_GET['cat'] ?? 0) === (int)$cat['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['name']) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </form>

        <!-- Grille produits -->
        <div class="shop-catalogue">
            <div class="cat-header">
                <span class="cat-title">🛍️ Produits disponibles</span>
                <span class="cat-count" id="prodCount"><?= count(array_filter($products, fn($p) => $p['quantity'] > 0)) ?> articles</span>
            </div>

            <div class="product-grid" id="productGrid">
                <?php foreach ($products as $p):
                    $inStock = (int)$p['quantity'] > 0;
                ?>
                <div class="product-card <?= $inStock ? '' : 'out' ?>"
                     id="tile-<?= $p['id'] ?>"
                     data-stock="<?= $p['quantity'] ?>"
                     onclick="addToCart(<?= $p['id'] ?>, <?= htmlspecialchars(json_encode($p['name'])) ?>, <?= $p['sell_price'] ?>, <?= $p['quantity'] ?>)">
                    <div class="pc-badge" id="badge-<?= $p['id'] ?>">0</div>
                    <div class="pc-cat"><?= htmlspecialchars($p['category_name'] ?? '') ?></div>
                    <div class="pc-name"><?= htmlspecialchars($p['name']) ?></div>
                    <?php if ($p['description']): ?>
                    <div class="pc-desc"><?= htmlspecialchars($p['description']) ?></div>
                    <?php endif; ?>
                    <div class="pc-footer">
                        <div class="pc-price"><?= number_format($p['sell_price'], 2, ',', ' ') ?> DH</div>
                        <div class="pc-stock"><?= $inStock ? 'En stock' : 'Épuisé' ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php if (empty($products)): ?>
                <p style="grid-column:1/-1;color:var(--text-3);font-size:14px;padding:20px 0">Aucun produit trouvé.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ══════ DROITE : panier ══════ -->
    <div class="shop-right">

        <div class="cart-header">
            <div class="cart-title">🛒 Mon panier <div class="cart-badge" id="cartBadge">0</div></div>
            <button class="cart-clear" id="btnClear">Vider</button>
        </div>

        <div class="cart-scroll" id="cartScroll">
            <div class="cart-empty" id="cartEmpty">
                <div class="cart-empty-icon">🛍️</div>
                <span>Votre panier est vide.<br>Cliquez sur un produit.</span>
            </div>
        </div>

        <div class="cart-totals">
            <div class="ct-row"><span>Sous-total HT</span><span id="totHT">0,00 DH</span></div>
            <div class="ct-row"><span>TVA (20%)</span><span id="totTVA">0,00 DH</span></div>
            <div class="ct-row ttc"><span>Total TTC</span><span id="totTTC">0,00 DH</span></div>
        </div>

        <div class="cart-note">
            <textarea id="orderNote" rows="2" placeholder="Note de commande (optionnel)..."></textarea>
        </div>

        <div class="cart-actions">
            <button class="btn-order" id="btnOrder" disabled>Passer la commande →</button>
            <div class="order-msg" id="orderMsg"></div>
        </div>
    </div>
</div>

<script>
const BASE_URL = document.querySelector('meta[name="base-url"]')?.content || window.location.origin;
const TAX = <?= TAX_RATE ?>;
let cart = [];

function addToCart(id, name, price, maxStock) {
    id = parseInt(id);
    const ex = cart.find(i => i.id === id);
    if (ex) {
        if (ex.qty >= ex.maxStock) return;
        ex.qty++;
    } else {
        cart.push({ id, name, price: parseFloat(price), qty: 1, maxStock: parseInt(maxStock) });
    }
    renderCart();
    updateBadge(id);
}

function changeQty(id, delta) {
    id = parseInt(id);
    const item = cart.find(i => i.id === id);
    if (!item) return;
    const nq = item.qty + delta;
    if (nq < 1) { removeFromCart(id); return; }
    if (nq > item.maxStock) return;
    item.qty = nq;
    document.getElementById(`qty-${id}`).textContent = item.qty;
    document.getElementById(`sub-${id}`).textContent = fmt(item.price * item.qty) + ' DH';
    updateTotals(); updateBadge(id);
}

function removeFromCart(id) {
    id = parseInt(id);
    cart = cart.filter(i => i.id !== id);
    const tile = document.getElementById(`tile-${id}`);
    if (tile) tile.classList.remove('in-cart');
    renderCart(); updateBadge(id);
}

function updateBadge(id) {
    const item = cart.find(i => i.id === id);
    const tile  = document.getElementById(`tile-${id}`);
    const badge = document.getElementById(`badge-${id}`);
    if (!tile || !badge) return;
    if (item && item.qty > 0) { tile.classList.add('in-cart'); badge.textContent = item.qty; }
    else { tile.classList.remove('in-cart'); badge.textContent = 0; }
}

function renderCart() {
    const scroll  = document.getElementById('cartScroll');
    const empty   = document.getElementById('cartEmpty');
    const btnOrd  = document.getElementById('btnOrder');
    const badge   = document.getElementById('cartBadge');
    const total   = cart.reduce((s, i) => s + i.qty, 0);
    badge.textContent = total;
    scroll.innerHTML = '';
    if (!cart.length) {
        empty.style.display = 'flex'; scroll.appendChild(empty);
        btnOrd.disabled = true; updateTotals(); return;
    }
    cart.forEach(item => {
        const row = document.createElement('div');
        row.className = 'cart-item';
        row.innerHTML = `
            <div class="ci-name" title="${esc(item.name)}">${esc(item.name)}</div>
            <div class="ci-controls">
                <button class="ci-btn" onclick="changeQty(${item.id},-1)">−</button>
                <div class="ci-qty" id="qty-${item.id}">${item.qty}</div>
                <button class="ci-btn" onclick="changeQty(${item.id},+1)">+</button>
            </div>
            <div class="ci-sub" id="sub-${item.id}">${fmt(item.price * item.qty)} DH</div>
            <button class="ci-del" onclick="removeFromCart(${item.id})">×</button>
        `;
        scroll.appendChild(row);
    });
    btnOrd.disabled = false; updateTotals();
}

function updateTotals() {
    const ht = cart.reduce((s, i) => s + i.price * i.qty, 0);
    document.getElementById('totHT').textContent  = fmt(ht) + ' DH';
    document.getElementById('totTVA').textContent = fmt(ht * TAX) + ' DH';
    document.getElementById('totTTC').textContent = fmt(ht * (1 + TAX)) + ' DH';
}

document.getElementById('btnOrder').addEventListener('click', async () => {
    if (!cart.length) return;
    const btn = document.getElementById('btnOrder');
    btn.disabled = true; btn.textContent = 'Traitement…';
    const note = document.getElementById('orderNote').value;
    const msg = document.getElementById('orderMsg');
    try {
        const res  = await fetch(`${BASE_URL}/index.php?page=order_place`, {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ cart: cart.map(i => ({ product_id: i.id, quantity: i.qty })), note }),
        });

        const text = await res.text();
        let data;
        try {
            data = JSON.parse(text);
        } catch {
            console.error('Réponse PHP invalide:', text.substring(0, 500));
            msg.className   = 'order-msg error';
            msg.textContent = '❌ Erreur serveur (code ' + res.status + '). Vérifiez les logs PHP.';
            msg.style.display = 'block';
            setTimeout(() => msg.style.display = 'none', 7000);
            return;
        }

        if (data.success) {
            msg.className   = 'order-msg success';
            msg.textContent = `✅ Commande #${data.order_id} passée — ${fmt(data.total_ttc)} DH TTC`;
            cart.forEach(i => { const t = document.getElementById(`tile-${i.id}`); if(t) t.classList.remove('in-cart'); });
            cart = []; renderCart();
            document.getElementById('orderNote').value = '';
        } else {
            msg.className   = 'order-msg error';
            msg.textContent = '❌ ' + (data.message || 'Erreur inconnue.');
        }
        msg.style.display = 'block';
        setTimeout(() => msg.style.display = 'none', 6000);

    } catch (err) {
        console.error('Fetch error:', err);
        msg.className   = 'order-msg error';
        msg.textContent = '❌ Connexion impossible. Vérifiez que le serveur est bien démarré.';
        msg.style.display = 'block';
        setTimeout(() => msg.style.display = 'none', 7000);
    } finally {
        btn.disabled = false; btn.textContent = 'Passer la commande →';
    }
});

document.getElementById('btnClear').addEventListener('click', () => {
    if (!cart.length) return;
    cart.forEach(i => { const t = document.getElementById(`tile-${i.id}`); if(t) t.classList.remove('in-cart'); });
    cart = []; renderCart();
});

function fmt(n) { return parseFloat(n).toFixed(2).replace('.',','); }
function esc(s) { const d = document.createElement('div'); d.textContent = s; return d.innerHTML; }
</script>

<?php require APP_PATH . '/views/shared/layout_footer.php'; ?>
