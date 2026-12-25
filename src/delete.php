<?php
require_once __DIR__ . '/config/database.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if($id <= 0 || $id === null || $id === false){
        die('ID Invalide');
    }
    

    $sql = "DELETE FROM formations WHERE id = :id";
    

    $stmt = $pdo->prepare($sql);

    $stmt->execute(['id' => $id]);
    
    header("Location: index.php");
    exit;
}

?>