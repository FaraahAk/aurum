<?php
class ProduitModel extends Model
{
    protected string $table = 'produit';
    protected string $primaryKey = 'reference';

    public function findAllWithCategorie(): array
    {
        $sql = "SELECT p.*, c.nom AS categorie_nom 
                FROM produit p 
                JOIN categorie c ON p.code_categorie = c.code 
                ORDER BY p.reference ASC";
        return $this->db->query($sql)->fetchAll();
    }

    public function findWithCategorie(string $ref): ?array
    {
        $sql = "SELECT p.*, c.nom AS categorie_nom 
                FROM produit p 
                JOIN categorie c ON p.code_categorie = c.code 
                WHERE p.reference = :ref";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['ref' => $ref]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function search(?int $cat = null, bool $promoOnly = false, string $q = ''): array
    {
        $sql = "SELECT p.*, c.nom AS categorie_nom 
                FROM produit p 
                JOIN categorie c ON p.code_categorie = c.code 
                WHERE p.disponible = 1";
        $params = [];

        if ($cat && $cat > 0) {
            $sql .= " AND p.code_categorie = :cat";
            $params['cat'] = $cat;
        }
        if ($promoOnly) {
            $sql .= " AND p.en_promotion = 1";
        }
        if ($q !== '') {
            $sql .= " AND (p.designation LIKE :q OR p.reference LIKE :q OR p.description LIKE :q)";
            $params['q'] = "%$q%";
        }

        $sql .= " ORDER BY p.en_promotion DESC, p.reference ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
