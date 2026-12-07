function filtrerParCategorie(codeCat) {
    const select = document.getElementById('filterCat');
    if (select) {
        select.value = codeCat;
        filtrerBijoux();
    }
}

async function filtrerBijoux() {
    const cat = document.getElementById('filterCat')?.value || 0;
    const promo = document.getElementById('filterPromo')?.checked ? 1 : 0;
    const q = document.getElementById('filterSearch')?.value || '';
    const zone = document.getElementById('catalogue-grid');
    if (!zone) return;

    try {
        const url = `index.php?controller=api&action=produits&cat=${encodeURIComponent(cat)}&promo=${promo}&q=${encodeURIComponent(q)}`;
        const response = await fetch(url);
        if (!response.ok) throw new Error('Erreur HTTP ' + response.status);
        const produits = await response.json();

        if (produits.length === 0) {
            zone.innerHTML = `<div class="col-12 text-center py-5 text-muted">Aucun bijou ne correspond à vos critères.</div>`;
            return;
        }

        zone.innerHTML = produits.map(p => {
            const prixHtml = (p.en_promotion == 1 && p.prix_promo)
                ? `<span class="text-decoration-line-through text-muted small me-2">${Number(p.prix).toFixed(3)} DT</span><span class="text-gold fw-bold">${Number(p.prix_promo).toFixed(3)} DT</span>`
                : `<span class="text-gold fw-bold">${Number(p.prix).toFixed(3)} DT</span>`;
            const badgePromo = p.en_promotion == 1 ? `<span class="badge-gold">OFFRE PRIVÉE</span>` : '';
            const btnPanier = p.qte_stock > 0
                ? `<button onclick="majPanier('add', '${p.reference}', 1)" class="btn btn-gold btn-sm"><i class="bi bi-bag-plus"></i></button>`
                : `<span class="badge bg-secondary align-self-center">Épuisé</span>`;

            return `
            <div class="col-md-6 col-lg-3">
                <div class="jewel-card h-100 d-flex flex-column">
                    <div class="jewel-img-wrap">
                        ${badgePromo}
                        <img src="${p.photo}" alt="${p.designation}" onerror="this.src='https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=600'">
                    </div>
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <small class="text-uppercase tracking-wide text-muted">${p.categorie_nom} • ${p.carat}</small>
                        <h6 class="font-serif fs-5 my-1">${p.designation}</h6>
                        <div class="mb-3">${prixHtml}</div>
                        <div class="mt-auto d-flex gap-2">
                            <a href="index.php?controller=shop&action=detail&ref=${encodeURIComponent(p.reference)}" class="btn btn-outline-dark btn-sm flex-grow-1">Détails</a>
                            ${btnPanier}
                        </div>
                    </div>
                </div>
            </div>`;
        }).join('');
    } catch (err) {
        zone.innerHTML = `<div class="alert alert-danger">Erreur : ${err.message}</div>`;
    }
}

async function majPanier(op, ref = '', qte = 1) {
    try {
        const response = await fetch('index.php?controller=api&action=panier', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ op, ref, qte })
        });
        const data = await response.json();
        const badge = document.getElementById('cart-count');
        if (badge) badge.textContent = data.count;

        if (op === 'add') {
            const toastEl = document.getElementById('cartToast');
            if (toastEl) new bootstrap.Toast(toastEl).show();
        } else {
            location.reload();
        }
    } catch (e) {
        console.error(e);
    }
}
