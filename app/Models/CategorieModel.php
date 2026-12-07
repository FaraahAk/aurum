<?php
class CategorieModel extends Model
{
    protected string $table = 'categorie';
    protected string $primaryKey = 'code';

    public function findAllOrdered(): array
    {
        return $this->db->query("SELECT * FROM categorie ORDER BY code ASC")->fetchAll();
    }
}
