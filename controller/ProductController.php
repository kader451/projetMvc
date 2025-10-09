<?php

require_once __DIR__ . '/../model/Product.php';
class ProductController
{
    private ProductDao $productDao;

    public function __construct($productDao)
    {
        $this->productDao = $productDao;
    }


    public function displayProducts()
    {
        try{ $products = $this->productDao->getAllProducts();
        require_once __DIR__ . '/../view/productListView.php';
    }catch(Throwable $e){
        echo 'Probleme au displayProducts' . $e->getMessage();
    }
  
    }


    public function displayOneProduct()
    {
        if (!isset($_GET['id'])) {
            echo "Aucun produit selectionnné.";
            return;
        }

        $id = (int) $_GET["id"];
        $product = $this->productDao->getOneProduct($id);

        if (!$product) {
            echo "Produit introuvable";
            return;
        }
        require_once __DIR__ . '/../view/productDetailView.php';
    }

    public function deleteProduct()
    {
        if (!isset($_GET['id'])) {
            echo "Aucun produit selectionné.";
            return;
        }
        $id = (int) $_GET["id"];

        if ($this->productDao->deleteProductById($id)) {
            header("Location: index.php?page=products&action=displayProducts");
            exit;
        } else {
            echo "Impossible de supprimer le produit";
        }
    }

    public function addProduct()
    {
        if (!empty($_POST)) {
            $nom = $_POST['nom'];
            $prix    = $_POST['prix'];
            $description = $_POST['description'];

            $this->productDao->createProduct($nom, $prix, $description);

            header("Location: index.php?page=products&action=displayProducts");
            exit;
        } else {
            echo "Action n'a pas été autorisé";
        }
    }

        public function updateProduct(){
        if (!empty($_POST)) {
                $id    = $_POST['id'];
                $nom    = $_POST['nom'];
            $prix = $_POST['prix'];
            $description = $_POST['description'];

            $this->productDao->updateProduct($id,$nom,$prix,  $description);
                        header("Location: index.php?page=products&action=displayProducts");
            exit;
        } else {
            echo "Action n'a pas été autorisé";
        }
    }
}
