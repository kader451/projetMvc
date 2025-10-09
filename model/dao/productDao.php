<?php

class ProductDao
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAllProducts()
    {
        $query = "SELECT id, nom, prix FROM `product`";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute();
        $dataProduct = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $products = [];
        foreach ($dataProduct as  $product) {
            $product = new Product($product["id"], $product["nom"], $product["prix"]);
            $products[] = $product;
        }
        return $products;
    }
    public function getOneProduct(int $id)
    {
        $query = "SELECT id, nom, prix, description FROM product WHERE id = :id";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute(['id' => $id]);
        $dataProduct = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($dataProduct) {
            return new Product($dataProduct["id"], $dataProduct["nom"], $dataProduct["prix"], $dataProduct["description"]);
        }
        return null;
    }

    public function deleteProductById(int $id)
    {
        $stmt = $this->pdo->prepare('DELETE FROM `product` WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function createProduct(string $nom, float $prix, string $description)
    {
        $stmt = $this->pdo->prepare('INSERT INTO product (nom, prix, description) VALUES (?, ?, ?)');
        return $stmt->execute([$nom, $prix, $description]);
    }

    public function updateProduct(int $id, string $nom, float $prix, string $description){
        $stmt = $this->pdo->prepare('UPDATE `product` SET nom = ?, prix = ?, description = ? WHERE id = ?');
        return $stmt->execute([$nom, $prix, $description, $id]);
    }
}
