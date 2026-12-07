<?php
class ShopController extends Controller
{
    public function index(): void
    {
        $categories = (new CategorieModel())->findAllOrdered();
        $produits = (new ProduitModel())->search();
        $this->render('shop/index', [
            'title' => 'Aurum Haute Joaillerie — Bijoux en Or 18K',
            'categories' => $categories,
            'produits' => $produits,
        ]);
    }

    public function detail(): void
    {
        $ref = $_GET['ref'] ?? '';
        $produit = (new ProduitModel())->findWithCategorie($ref);
        if (!$produit) {
            $this->redirect('index.php?controller=shop&action=index');
        }
        $this->render('shop/detail', [
            'title' => $produit['designation'] . ' — Aurum',
            'produit' => $produit,
        ]);
    }

    public function panier(): void
    {
        $panier = $_SESSION['panier'] ?? [];
        $total = 0;
        foreach ($panier as $item) {
            $total += $item['prix'] * $item['qte'];
        }
        $this->render('shop/panier', [
            'title' => 'Mon Écrin (Panier) — Aurum',
            'panier' => $panier,
            'total' => $total,
        ]);
    }

    public function commander(): void
    {
        $this->requireClient();
        $panier = $_SESSION['panier'] ?? [];
        if (empty($panier)) {
            $this->redirect('index.php?controller=shop&action=panier');
        }

        $total = 0;
        foreach ($panier as $item) {
            $total += $item['prix'] * $item['qte'];
        }

        $cmdModel = new CommandeModel();
        $idCommande = $cmdModel->creerCommande((int)$_SESSION['user']['id'], $panier, $total);
        unset($_SESSION['panier']);

        $this->redirect("index.php?controller=shop&action=mesCommandes&msg=ok&id=$idCommande");
    }

    public function mesCommandes(): void
    {
        $this->requireClient();
        $cmdModel = new CommandeModel();
        $commandes = $cmdModel->findByClient((int)$_SESSION['user']['id']);
        foreach ($commandes as &$cmd) {
            $cmd['lignes'] = $cmdModel->findLignes((int)$cmd['id']);
        }
        $this->render('shop/mes_commandes', [
            'title' => 'Mes Commandes — Aurum',
            'commandes' => $commandes,
        ]);
    }
}
