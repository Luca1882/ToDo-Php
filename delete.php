<?php

// Connessione al database
require_once 'Database.php';

// Controllo che sia stato passato un ID tramite GET
if (isset($_GET['id'])) {

    $id = $_GET['id'];

    // Query per eliminare il task
    $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = :id");
    $stmt->execute(['id' => $id]);
}

// Dopo l'eliminazione torno all'index
header('Location: index.php');
exit;
