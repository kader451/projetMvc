<?php

class UserDao
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAllUsers()
    {
        $query = "SELECT id, nom, prenom FROM `user`";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $users = [];
        foreach ($data as  $user) {
            $user = new User($user["id"], $user["nom"], $user["prenom"]);
            $users[] = $user;
        }
        return $users;
    }

    public function getOneUser(int $id)
    {
        $query = "SELECT id, prenom, nom FROM `user` WHERE id = :id";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute(['id' => $id]);
        $dataUser = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($dataUser) {
            return new User($dataUser["id"], $dataUser["nom"], $dataUser["prenom"]);
        }
        return null;
    }
    public function deleteUserById(int $id)
    {
        $stmt = $this->pdo->prepare('DELETE FROM `user` WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function createUser(string $prenom, string $nom)
    {
        $stmt = $this->pdo->prepare('INSERT INTO `user` (prenom, nom) VALUES (?, ?)');
        return $stmt->execute([$prenom, $nom]);
    }

    public function updateUser(int $id, string $prenom, string $nom){
        $stmt = $this->pdo->prepare('UPDATE `user` SET prenom = ?, nom = ? WHERE id = ?');
        return $stmt->execute([$prenom, $nom, $id]);
    }
}
