<?php

// Connessione tra PHP e DB
require_once 'Database.php';

// Recupero tramite query l'elenco delle task
$stmt = $pdo->query("SELECT * FROM tasks ORDER BY created_at DESC");
$tasks = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
    <title>Cose da Fare(Forse)</title>
</head>

<body>
    <div class="container">
        <h1>La mia ToDo list</h1>

        <!--Link per aggiungere una nuova task-->
        <a class="add-task" href="create.php">➕ Aggiungi nuovo task</a>

        <!--Tabella per visualizzare le task-->
        <table>
            <thead>
                <tr>
                    <th>
                        ✔
                    </th>
                    <th>
                        Descrizione
                    </th>
                    <th>
                        Creato il
                    </th>
                    <th>
                        Modificato il
                    </th>
                    <th>
                        Azioni
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tasks as $task): ?>
                    <tr class="<?= $task['is_done'] ? 'done' : '' ?>">
                        <td>
                            <!-- Checkbox per completamento -->
                            <form action="toggle.php" method="POST">
                                <input type="hidden" name="id" value="<?= $task['id'] ?>">
                                <input type="checkbox" name="is_done" onchange="this.form.submit()" <?= $task['is_done'] ? 'checked' : '' ?>>
                            </form>
                        </td>

                        <!-- Descrizione del task -->
                        <td><?= htmlspecialchars($task['description']) ?></td>

                        <!-- Data di creazione -->
                        <td><?= $task['created_at'] ?></td>

                        <!-- Data di modifica (solo se diversa dalla creazione) -->
                        <td>
                            <?php if ($task['created_at'] !== $task['updated_at']): ?>
                                <?= $task['updated_at'] ?>
                            <?php endif; ?>
                        </td>

                        <!-- Azioni disponibili -->
                        <td>
                            <a href="edit.php?id=<?= $task['id'] ?>">✏️ Modifica</a>
                            <a href="delete.php?id=<?= $task['id'] ?>" onclick="return confirm('Vuoi davvero eliminare questo task?')">🗑️ Elimina</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>


</body>

</html>