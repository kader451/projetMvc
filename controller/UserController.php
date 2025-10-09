<?php
require_once __DIR__ . '/../model/User.php';
class UserController
{
    public $userDao;

    public function __construct($userDao)
    {
        $this->userDao = $userDao;
    }


    public function displayAllUsers()
    {


        $users =  $this->userDao->getAllUsers();

        require_once __DIR__ . '/../view/userView.php';
    }

    public function displayOneUser()
    {
        if (!isset($_GET['id'])) {
            echo "Aucun User selectionnné.";
            return;
        }

        $id = (int) $_GET["id"];
        $user = $this->userDao->getOneUser($id);

        if (!$user) {
            echo "User introuvable";
            return;
        }
        require_once __DIR__ . '/../view/UserProfilView.php';
    }

    public function deleteUser()
    {
        $id = (int) $_GET['id'];

        if ($this->userDao->deleteUserById($id)) {
            header("Location: index.php?page=users&action=displayAllUsers");
            exit;
        } else {
            echo "Impossible de supprimer le utilisateur";
        }
    }

    public function addUser()
    {
        if (!empty($_POST)) {
            $prenom = $_POST['prenom'];
            $nom    = $_POST['nom'];

            $this->userDao->createUser($prenom, $nom);

            header("Location: index.php?page=users&action=displayAllUsers");
            exit;
        } else {
            echo "Action n'a pas été autorisé";
        }
    }

    public function updateUser(){
        if (!empty($_POST)) {
            $id = $_POST['id'];
            $prenom = $_POST['prenom'];
            $nom    = $_POST['nom'];

            $this->userDao->updateUser($id, $prenom, $nom);
                        header("Location: index.php?page=users&action=displayAllUsers");
            exit;
        } else {
            echo "Action n'a pas été autorisé";
        }
    }
}
