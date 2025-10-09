<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List</title>
</head>

<body>
    <h1>Détails du produit</h1>
    <p>
        id: <?= htmlspecialchars($product->getId(), ENT_QUOTES, "UTF-8") ?><br>
        Produit : <?= htmlspecialchars($product->getNom(), ENT_QUOTES, 'UTF-8') ?> <br>
        Prix : <?= htmlspecialchars(number_format($product->getPrix(), 2), ENT_QUOTES, 'UTF-8') ?> € <br>
        Description : <?= htmlspecialchars($product->getDescription(), ENT_QUOTES, 'UTF-8') ?>
    </p>

    <form action="/projetMvc/index.php?page=products&action=updateProduct" method="post">
        <input type="hidden" name="id" value="<?= $product->getId() ?>">

        <label for="nom">Produit :</label>
        <input name="nom" id="nom" type="text" value="<?= htmlspecialchars($product->getNom()) ?>" required>
        <br><br>

        <label for="prix">Prix :</label>
        <input name="prix" id="prix" type="number" value="<?= htmlspecialchars($product->getPrix()) ?>" required>
        <br><br>

        <label for="description">Description :</label>
        <input name="description" id="description" type="text" value="<?= htmlspecialchars($product->getDescription()) ?>" required>
        <br><br>
        <button type="submit">Modifier produit</button>
    </form>
<a href="/projetMvc/index.php">retour a l'accueil</a>
</body>

</html>