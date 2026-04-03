<?php
require 'db.php';

// 1. Création automatique de la table si elle n'existe pas
$pdo->exec("CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY, 
    title VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// 2. Récupération des tâches (triées par date décroissante)
$tasks = $pdo->query("SELECT * FROM tasks ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager Pro | Master SIIA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <header>
        <h1>Task Manager</h1>
        <span class="count"><?= count($tasks) ?> tâches</span>
    </header>

    <form action="add_task.php" method="POST" class="add-task-form">
        <input name="title" placeholder="Quelles sont vos tâches pour aujourd’hui ?" required autofocus>
        <button type="submit" class="btn-add">Ajouter</button>
    </form>

    <ul class="task-list">
    <?php foreach ($tasks as $task): ?>
        <li>
            <div class="task-content">
                <span class="task-title"><?= htmlspecialchars($task['title']) ?></span>
                <span class="task-date">
                    Ajouté le <?= date('d/m/Y à H:i', strtotime($task['created_at'])) ?>
                </span>
            </div>
            
            <div class="task-actions">
                <a href="modifier_task.php?id=<?= $task['id'] ?>" class="btn-edit">Modifier</a>
                <a href="delete_task.php?id=<?= $task['id'] ?>" class="btn-delete" onclick="return confirm('Supprimer définitivement ?')">
                    Supprimer
                </a>
            </div>
        </li>
    <?php endforeach; ?>
    </ul>
</div>

</body>
</html>