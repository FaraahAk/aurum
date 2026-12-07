<?php
class ApiController extends Controller
{
    public function produits(): void
    {
        $cat = isset($_GET['cat']) ? (int)$_GET['cat'] : null;
        $promo = ($_GET['promo'] ?? '0') === '1';
        $q = trim($_GET['q'] ?? '');

        $produits = (new ProduitModel())->search($cat, $promo, $q);
        $this->json($produits);
    }

    public function panier(): void
    {
        $input = json_decode(file_get_contents('php://input'), true) ?? [];
        $op = $input['op'] ?? 'get';
        $ref = $input['ref'] ?? '';
        $qte = max(1, (int)($input['qte'] ?? 1));

        if (!isset($_SESSION['panier'])) {
            $_SESSION['panier'] = [];
        }

        if ($op === 'add' && $ref !== '') {
            $p = (new ProduitModel())->find($ref);
            if ($p && $p['qte_stock'] > 0) {
                $prixEffectif = ($p['en_promotion'] && $p['prix_promo']) ? (float)$p['prix_promo'] : (float)$p['prix'];
                $nouvelleQte = ($_SESSION['panier'][$ref]['qte'] ?? 0) + $qte;
                $_SESSION['panier'][$ref] = [
                    'reference' => $p['reference'],
                    'designation' => $p['designation'],
                    'photo' => $p['photo'],
                    'prix' => $prixEffectif,
                    'qte' => min($nouvelleQte, (int)$p['qte_stock']),
                    'stock_max' => (int)$p['qte_stock'],
                ];
            }
        } elseif ($op === 'update' && isset($_SESSION['panier'][$ref])) {
            $_SESSION['panier'][$ref]['qte'] = min($qte, $_SESSION['panier'][$ref]['stock_max']);
        } elseif ($op === 'remove') {
            unset($_SESSION['panier'][$ref]);
        }

        $total = 0;
        $count = 0;
        foreach ($_SESSION['panier'] as $item) {
            $total += $item['prix'] * $item['qte'];
            $count += $item['qte'];
        }

        $this->json([
            'items' => array_values($_SESSION['panier']),
            'total' => number_format($total, 3, '.', ' '),
            'count' => $count,
        ]);
    }
}
