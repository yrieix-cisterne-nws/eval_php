<?php
session_start();
require '../config/db.php';
$success = $_SESSION['success'] ?? null;
$errors = $_SESSION['errors'] ?? null;
$studioQuery = $conn->prepare("SELECT nom FROM studios WHERE id = ?");
$studioQuery->execute(["id"]);
$studio = $studioQuery->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire</title>
</head>
<body>
    <?php

    ?>
    <form method="post" action="../verification/verifierajouter.php">
        <?php 
        if (isset($errors["titre"])) {
            echo "<p>{$errors["titre"]}</p>";
        }
        ?>
        <input type="text" name="titre" placeholder="Titre" required />
        <?php 
        if (isset($errors["studio"])) {
            echo "<p>{$errors["studio"]}</p>";
        }
        ?>
        <select name="studio" required>
            <option value="1">Pixel Forge</option>
            <option value="2">Neon Dragon Games</option>
            <option value="3">Avalanche Interactive</option>
            <option value="4">Quantum Gear Studios</option>
        </select>
        <!-- <php 
         foreach ($studio as $studio): ?> 
            <option value="<?=$studio["id"]?>"><?= $studio["nom"] ?></option>";
        <php endforeach; ?> -->
        <?php 
        if (isset($errors["sortie"])) {
            echo "<p>{$errors["sortie"]}</p>";
        } elseif (isset($errors["sortievieux"])) {
            echo "<p>{$errors["sortievieux"]}</p>";
        }
        ?>
        <input type="text" name="sortie" placeholder="Année de sortie" required />
        <?php 
        if (isset($errors["plateforme"])) {
            echo "<p>{$errors["plateforme"]}</p>";
        } elseif (isset($errors["plateformeinvalide"])) {
            echo "<p>{$errors["plateformeinvalide"]}</p>";
        }
        ?>
        <select name="plateforme" required>
            <option value="PC">PC</option>
            <option value="PlayStation">PlayStation</option>
            <option value="Xbox">Xbox</option>
            <option value="Nintendo">Nintendo</option>
            <option value="Switch">Switch</option>
        </select>
        <?php 
        if (isset($errors["genre"])) {
            echo "<p>{$errors["genre"]}</p>";
        } elseif (isset($errors["genreinvalide"])) {
            echo "<p>{$errors["genreinvalide"]}</p>";
        }
        ?>
        <select name="genre" required>
            <option value="RPG">RPG</option>
            <option value="Action">Action</option>
            <option value="Narration">Narration</option>
            <option value="Survie">Survie</option>
            <option value="Puzzle">Puzzle</option>
        </select>
        <?php 
        if (isset($errors["note"])) {
            echo "<p>{$errors["note"]}</p>";
        } elseif (isset($errors["notepg"])) {
            echo "<p>{$errors["notepg"]}</p>";
        }
        ?>
        <label>
            <input type="radio" name="note" value="1" required> 1
        </label>
        <label>
            <input type="radio" name="note" value="2" required> 2
        </label>
        <label>
            <input type="radio" name="note" value="3" required> 3
        </label>
        <label>
            <input type="radio" name="note" value="4" required> 4
        </label>
        <label>
            <input type="radio" name="note" value="5" required> 5
        </label>
        <input type="text" name="description" placeholder="Description du jeu" minlength="20"/>
        <button type="submit">Envoyer</button>
    </form>
    <?php
    unset($_SESSION['errors']);
    ?>
</body>
</html>