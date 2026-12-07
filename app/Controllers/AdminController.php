<?php
class AdminController extends Controller
{
    public function __construct()
    {
        $this->requireAdmin();
    }

    // --- GESTION DES PRODUITS ---
    public function produits(): void
    {
        $produits = (new ProduitModel())->findAllWithCategorie();
        $this->render('admin/produits', [
            'title' => 'Gestion des Bijoux — Back Office',
            'produits' => $produits,
        ], 'admin');
    }

    public function produitForm(): void
    {
        $ref = $_GET['ref'] ?? null;
        $produit = $ref ? (new ProduitModel())->find($ref) : null;
        $categories = (new CategorieModel())->findAllOrdered();

        $this->render('admin/produit_form', [
            'title' => $produit ? 'Modifier un Bijou' : 'Nouveau Bijou',
            'produit' => $produit,
            'categories' => $categories,
        ], 'admin');
    }

    public function produitSave(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=admin&action=produits');
        }

        $isEdit = ($_POST['is_edit'] ?? '0') === '1';
        $reference = trim($_POST['reference']);
        $photo = trim($_POST['photo_url'] ?? 'default.jpg');

        // Upload fichier image si fourni
        if (!empty($_FILES['photo_file']['name'])) {
            $ext = pathinfo($_FILES['photo_file']['name'], PATHINFO_EXTENSION);
            $filename = uniqid('bijou_') . '.' . $ext;
            if (!is_dir('uploads')) {
                mkdir('uploads', 0777, true);
            }
            if (move_uploaded_file($_FILES['photo_file']['tmp_name'], 'uploads/' . $filename)) {
                $photo = 'uploads/' . $filename;
            }
        }

        $data = [
            'designation' => trim($_POST['designation']),
            'description' => trim($_POST['description']),
            'prix' => (float)$_POST['prix'],
            'qte_stock' => (int)$_POST['qte_stock'],
            'photo' => $photo ?: 'default.jpg',
            'disponible' => isset($_POST['disponible']) ? 1 : 0,
            'en_promotion' => isset($_POST['en_promotion']) ? 1 : 0,
            'prix_promo' => !empty($_POST['prix_promo']) ? (float)$_POST['prix_promo'] : null,
            'carat' => trim($_POST['carat'] ?? '18K'),
            'poids_grammes' => (float)($_POST['poids_grammes'] ?? 4.5),
            'code_categorie' => (int)$_POST['code_categorie'],
        ];

        $model = new ProduitModel();
        if ($isEdit) {
            $model->update($reference, $data);
            $msg = 'modifie';
        } else {
            $data['reference'] = $reference;
            $model->create($data);
            $msg = 'ajoute';
        }

        $this->redirect("index.php?controller=admin&action=produits&msg=$msg");
    }

    public function produitDelete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['reference'])) {
            (new ProduitModel())->delete($_POST['reference']);
        }
        $this->redirect('index.php?controller=admin&action=produits&msg=supprime');
    }

    // --- GESTION DES CATÉGORIES ---
    public function categories(): void
    {
        $editCat = null;
        if (isset($_GET['edit'])) {
            $editCat = (new CategorieModel())->find((int)$_GET['edit']);
        }
        $categories = (new CategorieModel())->findAllOrdered();
        $this->render('admin/categories', [
            'title' => 'Gestion des Catégories — Back Office',
            'categories' => $categories,
            'editCat' => $editCat,
        ], 'admin');
    }

    public function categorieSave(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $model = new CategorieModel();
            $data = [
                'nom' => trim($_POST['nom']),
                'description' => trim($_POST['description']),
            ];
            if (!empty($_POST['code'])) {
                $model->update((int)$_POST['code'], $data);
            } else {
                $model->create($data);
            }
        }
        $this->redirect('index.php?controller=admin&action=categories&msg=ok');
    }

    public function categorieDelete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['code'])) {
            (new CategorieModel())->delete((int)$_POST['code']);
        }
        $this->redirect('index.php?controller=admin&action=categories&msg=supprime');
    }

    // --- SUIVI DES COMMANDES + ENVOI EMAIL ---
    public function commandes(): void
    {
        $cmdModel = new CommandeModel();
        $commandes = $cmdModel->findAllWithClient();
        foreach ($commandes as &$cmd) {
            $cmd['lignes'] = $cmdModel->findLignes((int)$cmd['id']);
        }
        $this->render('admin/commandes', [
            'title' => 'Suivi des Commandes — Back Office',
            'commandes' => $commandes,
        ], 'admin');
    }

    public function validerCommande(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)$_POST['id'];
            $dateLivraison = $_POST['date_livraison'];
            $emailClient = $_POST['client_email'];
            $nomClient = $_POST['client_nom'];

            $model = new CommandeModel();
            if ($model->validerCommande($id, $dateLivraison)) {
                $sujet = "Confirmation de votre commande Aurum Bijoux #$id";
                $message = "Bonjour $nomClient,

Nous avons le plaisir de vous informer que votre commande #$id a été validée par notre maison.
Date de livraison estimée : $dateLivraison.

Cordialement,
Aurum Haute Joaillerie";
                $headers = "From: contact@aurum-bijoux.tn
Content-Type: text/plain; charset=UTF-8";
                @mail($emailClient, $sujet, $message, $headers);
            }
        }
        $this->redirect('index.php?controller=admin&action=commandes&msg=validee');
    }
}
