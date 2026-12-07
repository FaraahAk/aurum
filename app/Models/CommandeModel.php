<?php
class CommandeModel extends Model
{
    protected string $table = 'commande';
    protected string $primaryKey = 'id';

    public function creerCommande(int $idClient, array $panier, float $total): int
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare("INSERT INTO commande (id_client, total) VALUES (?, ?)");
            $stmt->execute([$idClient, $total]);
            $idCommande = (int)$this->db->lastInsertId();

            $stmtLigne = $this->db->prepare(
                "INSERT INTO ligne_commande (id_commande, ref_produit, quantite, prix_unitaire) VALUES (?, ?, ?, ?)"
            );
            $stmtStock = $this->db->prepare(
                "UPDATE produit SET qte_stock = GREATEST(0, qte_stock - ?) WHERE reference = ?"
            );

            foreach ($panier as $ref => $item) {
                $stmtLigne->execute([$idCommande, $ref, $item['qte'], $item['prix']]);
                $stmtStock->execute([$item['qte'], $ref]);
            }

            $this->db->commit();
            return $idCommande;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function findAllWithClient(): array
    {
        $sql = "SELECT cmd.*, u.nom AS client_nom, u.email AS client_email, u.telephone, u.adresse 
                FROM commande cmd 
                JOIN utilisateur u ON cmd.id_client = u.id 
                ORDER BY cmd.date_commande DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function findByClient(int $idClient): array
    {
        $stmt = $this->db->prepare("SELECT * FROM commande WHERE id_client = ? ORDER BY date_commande DESC");
        $stmt->execute([$idClient]);
        return $stmt->fetchAll();
    }

    public function findLignes(int $idCommande): array
    {
        $sql = "SELECT lc.*, p.designation, p.photo 
                FROM ligne_commande lc 
                JOIN produit p ON lc.ref_produit = p.reference 
                WHERE lc.id_commande = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$idCommande]);
        return $stmt->fetchAll();
    }

    public function validerCommande(int $id, string $dateLivraison): bool
    {
        $stmt = $this->db->prepare("UPDATE commande SET statut = 'validee', date_livraison = ? WHERE id = ?");
        return $stmt->execute([$dateLivraison, $id]);
    }
}
