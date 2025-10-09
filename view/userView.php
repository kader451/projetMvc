<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Utilsateur</title>
</head>

<body>
    <p style="font-weight: bolder;">Liste des users</p>
    <?php
    foreach ($users as $user) : ?>
        <p>User : <?= htmlspecialchars($user->getPrenom(), ENT_QUOTES, 'UTF-8') ?>
            <?= htmlspecialchars($user->getNom(), ENT_QUOTES, 'UTF-8') ?>
            <button><a href="index.php?page=users&action=displayOneUser&id=<?= $user->getId() ?>"> Afficher Profil</a></button>
            <button><a href="index.php?page=users&action=deleteUser&id=<?= $user->getId() ?>">Supprimer un utilisateur</a></button>

        </p>
    <?php endforeach ?>


    <form action="/projetMvc/index.php?page=users&action=addUser" method="post">
        <label for="nom">Nom :</label>
        <input name="nom" id="nom" type="text" required>

        <label for="prenom">Votre prenom :</label>
        <input name="prenom" id="prenom" type="text" required>

        <button type="submit">Créer User</button>
    </form>
    <a href="/projetMvc/index.php">retour a l'accueil</a>
</body>

</html>