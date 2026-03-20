<?php
require 'config/db.php';
include 'func/functions.php';
$jeuxQuery = $conn->query("SELECT * FROM jeux INNER JOIN studios ON jeux.studio_id = studios.id ORDER BY jeux.note DESC");
$jeux = $jeuxQuery->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border="1">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Studio</th>
                <th>Pays du studio</th>
                <th>Année</th>
                <th>Plateforme</th>
                <th>Genre</th>
                <th>Note</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $NombreDeJeux = count($jeux);
            foreach ($jeux as $jeux) : 
                $couleur = couleurnote($jeux['note']);
                ?>
                <tr>
                    <td><?= htmlspecialchars($jeux['titre']) ?></td>
                    <td><?= htmlspecialchars($jeux['nom']) ?></td>
                    <td><?= htmlspecialchars($jeux['pays']) ?></td>
                    <td><?= htmlspecialchars($jeux['annee_sortie']) ?></td>
                    <td><?= htmlspecialchars($jeux['plateforme']) ?></td>
                    <td><?= htmlspecialchars($jeux['genre']) ?></td>
                    <td style="color: <?= $couleur ?>"><?= genererEtoiles($jeux['note']) ?></td>
                    <td><a href="modifier.php?id=<?= $jeux['id'] ?>">Modifier</a><a href="supprimer.php?id=<?=$jeux["id"] ?>"> Supprimer</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p>Nombre de jeux : <?= $NombreDeJeux ?></p>
    <p></p>
    <p>Moyenne générale des notes : <?= number_format(array_sum(array_column($jeux, 'note')) / $NombreDeJeux, 2) ?></p>
    <p></p>
    <p>Nombre de jeux par studio : 
        <!-- <php 
        foreach
        <php endforeach; ?> -->
    </p>
</body>
</html>