<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    header("Location: ../ajouter.php");
    exit;
}

$titre = trim(htmlspecialchars($_POST["titre"] ?? ""));
$studio = trim(htmlspecialchars($_POST["studio"] ?? ""));
$sortie = trim(htmlspecialchars($_POST["sortie"] ?? ""));
$plateforme = trim(htmlspecialchars($_POST["plateforme"] ?? ""));
$genre = trim(htmlspecialchars($_POST["genre"] ?? ""));
$note = $_POST["note"] ?? "";
$description = trim(htmlspecialchars($_POST["description"] ?? ""));


$plateformeValide = ["PC", "PlayStation", "Xbox", "Nintendo", "Switch"];
$genreValide = ["RPG", "Action", "Narration", "Survie", "Puzzle"];

$errors = [];
if ($titre === "") {
    $errors["titre"] = "Le titre est requis";
}  
if ($studio === "") {
    $errors["studio"] = "Le studio est requis";
}
if ($sortie === "") {
    $errors["sortie"] = "L'année de sortie est requise";
} elseif ($sortie < 1970) {
    $errors["sortievieux"] = "L'année de sortie doit être supérieure à 1970";
}
if ($plateforme === "") {
    $errors["plateforme"] = "La plateforme est requise";
} elseif (!in_array($plateforme, $plateformeValide, true)) {
    $errors["plateformeinvalide"] = "La plateforme n'est pas valide";
}
if ($genre === "") {
    $errors["genre"] = "Le genre est requis";
}  elseif (!in_array($genre, $genreValide, true)) {
    $errors["genreinvalide"] = "Le genre n'est pas valide";
}
if ($note === "") {
    $errors["note"] = "La note est requise";
} elseif ($note < 0 || $note > 5) {
    $errors["notepg"] = "La note doit être comprise entre 0 et 5";
}

if($errors != []) {
    $_SESSION["errors"] = $errors;
    header("Location: ../ajouter.php");
    exit;
}

$_SESSION["success"] = [
    "titre" => $titre,
    "studio" => $studio,
    "sortie" => $sortie,
    "plateforme" => $plateforme,
    "genre" => $genre,
    "note" => $note,
    "description" => $description
];

// $ajout = "INSERT INTO jeux (titre, studio_id, annee_sortie, plateforme, genre, note, description) VALUES (?, ?, ?, ?, ?, ?, ?)";
// $conn->prepare($ajout);
header("Location: ../liste.php");
exit;

?>