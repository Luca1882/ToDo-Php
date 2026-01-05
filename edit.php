<?php

// Connessione al database
require_once 'Database.php';

// 1. Se arrivo tramite GET, devo mostrare il form con i dati esistenti
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {

    $id = $_GET['id'];

    // Recupero il task dal database
    $stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $task = $stmt->fetch();

    // Se il task non esiste, torno all'index
    if (!$task) {
        header('Location: index.php');
        exit;
    }
}

// 2. Se arrivo tramite POST, devo aggiornare il task
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = $_POST['id'];
    $description = trim($_POST['description']);

    if ($description !== '') {

        // Aggiorno il task
        $stmt = $pdo->prepare("UPDATE tasks SET description = :description, updated_at = NOW() WHERE id = :id");
        $stmt->execute([
            'description' => $description,
            'id' => $id
        ]);

        // Torno all'index
        header('Location: index.php');
        exit;
    }

    // Se la descrizione è vuota, mostro un errore
    $error = "La descrizione non può essere vuota.";
}

?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Modifica Task</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<h1>✏️ Modifica Task</h1>

<!-- Mostro eventuale errore -->
<?php if (!empty($error)): ?>
    <p style="color: red;"><?= $error ?></p>
<?php endif; ?>

<!-- Form di modifica -->
<form action="" method="POST">
    <input type="hidden" name="id" value="<?= $task['id'] ?>">

    <label for="description">Descrizione:</label><br>
    <input type="text" id="description" name="description" value="<?= htmlspecialchars($task['description']) ?>" required>
    <br><br>

    <button type="submit">Salva Modifiche</button>
</form>

<br>
<a href="index.php">⬅ Torna alla lista</a>

</body>
</html>
