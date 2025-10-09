<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List</title>
</head>

<body>
    <h1>Nos Produits</h1>
    <?php
    foreach ($products as $product) { ?>
        <p>
            Produit : <?= htmlspecialchars($product->getNom(), ENT_QUOTES, 'UTF-8') ?> —
            Prix : <?= htmlspecialchars(number_format((float)$product->getPrix(), 2), ENT_QUOTES, 'UTF-8') ?> €
            <button><a href="index.php?page=products&action=displayOneProduct&id=<?= $product->getId() ?>"> Afficher Détail du Produit</a></button>
            <button><a href="index.php?page=products&action=deleteProduct&id=<?= $product->getId() ?>">Supprimer le Produit</a></button>
        </p>

    <?php } ?>

    <form action="/projetMvc/index.php?page=products&action=addProduct" method="POST">
        <label for="nom">Produit :</label>
        <input name="nom" id="nom" type="text" required>

        <label for="prix">Prix :</label>
        <input name="prix" id="prix" type="number" required>

        <label for="description">description :</label>
        <input name="description" id="description" type="text" required>

        <button type="submit">Ajouter un produit</button>
    </form>

    <a href="/projetMvc/index.php">retour a l'accueil</a>
</body>

</html>