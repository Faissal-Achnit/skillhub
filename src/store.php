<?php

require_once __DIR__ . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $insitule_formation = trim($_POST['insitule_formation'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $categorie = trim($_POST['categorie'] ?? '');
    $nom_formateur = trim($_POST['nom_formateur'] ?? '');
    $duree_heures = trim($_POST['duree_heures'] ?? 0);
    $prix = trim($_POST['prix']?? 0);
    $date_debut = trim($_POST['date_debut'] ?? '');
    $nomber_places = trim($_POST['nomber_places'] ?? 0);
    $image = trim($_POST['image'] ?? '');
    $statut = trim($_POST['statut'] ?? '');

    $sql = "INSERT INTO formations (
        insitule_formation,
        description,
        categorie,
        nom_formateur,
        duree_heures,
        prix,
        date_debut,
        nomber_places,
        image,
        statut
    ) VALUES (
        :insitule_formation,
        :description,
        :categorie,
        :nom_formateur,
        :duree_heures,
        :prix,
        :date_debut,
        :nomber_places,
        :image,
        :statut
    )";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'insitule_formation' => $insitule_formation,
        'description' => $description,
        'categorie' => $categorie,
        'nom_formateur' => $nom_formateur,
        'duree_heures' => $duree_heures,
        'prix' => $prix,
        'date_debut' => $date_debut,
        'nomber_places' => $nomber_places,
        'image' => $image,
        'statut' => $statut
    ]);

    header("Location: index.php");
    exit;
}