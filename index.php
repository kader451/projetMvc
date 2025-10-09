<?php
require_once 'controller/UserController.php';
require_once 'controller/ProductController.php';
require_once 'DataBase.php';
require_once 'model/dao/UserDao.php';
require_once 'model/dao/ProductDao.php';


$pdo = DataBase::getConnection();

$page = isset($_GET['page']) ? htmlspecialchars($_GET['page']) : 'home';
$action = isset($_GET['action']) ? htmlspecialchars($_GET['action']) : null;
$id     = isset($_GET['id'])     ? (int) $_GET['id']                 : null;


switch ($page) {

    case 'users':
        $userDao = new UserDao($pdo);
        $userController = new UserController($userDao);

        switch ($action) {
            case 'displayAllUsers':
                $userController->displayAllUsers();
                break;

            case 'displayOneUser':
                $userController->displayOneUser();
                break;

            case 'deleteUser':
                $userController->deleteUser();
                break;

            case 'addUser':
                $userController->addUser();
                break;

            case 'updateUser':
                $userController->updateUser();
                break;

            default:
                echo "<h1>Action utilisateurs inconnue</h1>";
                break;
        }
        break;

    case 'products':
        $productDao = new ProductDao($pdo);
        $productController = new ProductController($productDao);

        switch ($action) {
            case 'displayProducts':
                $productController->displayProducts();
                break;

            case 'displayOneProduct':
                $productController->displayOneProduct();
                break;

            case 'deleteProduct':
                $productController->deleteProduct();
                break;

            case 'addProduct':
                $productController->addProduct();
                break;
            
            case 'updateProduct':
                $productController->updateProduct();
                break;

            default:
                echo "<h1>Action produits inconnue</h1>";
                break;
        }
        break;

    case 'home':
        echo "<h1>Bienvenue sur la page d'accueil</h1>";
        echo "<p>Choisissez une section :
                <a href='?page=users&action=displayAllUsers'>Utilisateurs</a> |
                <a href='?page=products&action=displayProducts'>Produits</a></p>";
        break;

    default:
        echo "<h1>404 - Page non trouvée</h1>";
        break;
}
