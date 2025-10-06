<?php

require_once "./controller/UserController.php";
require_once "./controller/ProductController.php";


$page = $_GET['page'] ?? 'user'; 
switch ($page) {
    case 'user':
        (new UserController())->showUser();
        break;

    case 'product':      // affiche UN produit
        (new ProductController())->showProduct();
        break;

    case 'products':     // affiche la LISTE de produits
        (new ProductController())->showProductList();
        break;

    default:
        echo 'Page non trouvée.';
        break;
}