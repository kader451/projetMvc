<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil de l'utilisateur</title>
</head>

<body>
    <h1>Profil de l'utilisateur</h1>
    <p>
        id: <?= htmlspecialchars($user->getId(), ENT_QUOTES, "UTF-8") ?><br>
        Nom : <?= htmlspecialchars($user->getNom(), ENT_QUOTES, 'UTF-8') ?> <br>
        Prenom : <?= htmlspecialchars($user->getPrenom(), ENT_QUOTES, 'UTF-8') ?>
    </p>

        <form action="/projetMvc/index.php?page=users&action=updateUser" method="post">
            <input type="hidden" name="id" value="<?= $user->getId() ?>">

        <label for="nom">Nom :</label>
        <input name="nom" id="nom" type="text" value="<?= htmlspecialchars($user->getNom()) ?>" required> <br>

        <label for="prenom">Votre prenom :</label>
        <input name="prenom" id="prenom" type="text" value="<?= htmlspecialchars($user->getPrenom()) ?>" required>
<br>
        <button type="submit">Modifier utilisateur</button>
    </form>
    <a href="/projetMvc/index.php">retour a l'accueil</a>
            <!-- <button><a href="index.php?page=users&action=modifyUser&id=<?= $user->getId() ?>">Modifier un utilisateur</a></button> -->
</body>

</html>