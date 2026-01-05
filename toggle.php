<?php

// Connessione al database
require_once 'Database.php';

// Controllo che la richiesta arrivi tramite POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Recupero l'ID del task
    $id = $_POST['id'];

    // Se la checkbox è presente nel POST, significa che è stata spuntata
    $isDone = isset($_POST['is_done']) ? 1 : 0;

    // Query per aggiornare lo stato del task
    $stmt = $pdo->prepare("UPDATE tasks SET is_done = :is_done, updated_at = NOW() WHERE id = :id");
    $stmt->execute([
        'is_done' => $isDone,
        'id' => $id
    ]);
}

// Dopo l'aggiornamento torno all'index
header('Location: index.php');
exit;
