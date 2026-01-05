<?php
// Includo la connessione al database
require_once 'Database.php';

// Controllo se il form è stato inviato
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Recupero la descrizione del task
    $description = trim($_POST['description']);

    // Validazione semplice: il campo non deve essere vuoto
    if ($description !== '') {

        // Query di inserimento
        $stmt = $pdo->prepare("INSERT INTO tasks (description) VALUES (:description)");
        $stmt->execute(['description' => $description]);

        // Dopo l'inserimento torno alla pagina principale
        header('Location: index.php');
        exit;
    }

    // Se la descrizione è vuota, salvo un messaggio di errore
    $error = "Il campo descrizione non può essere vuoto.";
}
?>
<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <title>Crea nuovo task</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <h1>➕ Crea un nuovo task</h1>

    <!-- Mostro l'errore se presente -->
    <?php if (!empty($error)): ?>
        <p style="color: red;"><?= $error ?></p>
    <?php endif; ?>

    <!-- Form per creare un nuovo task -->
    <form action="" method="POST">
        <label for="description">Descrizione del task:</label><br>
        <input type="text" id="description" name="description" required>
        <br><br>

        <button type="submit">Crea Task</button>
    </form>

    <br>
    <a href="index.php">⬅ Torna alla lista</a>

</body>

</html>