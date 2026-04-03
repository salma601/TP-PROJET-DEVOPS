<?php
require 'db.php';

// 1. Vérifier si l'ID est présent
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = $_GET['id'];

// 2. Traitement de la modification (si le formulaire est soumis)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title'])) {
    $new_title = trim($_POST['title']);
    
    if (!empty($new_title)) {
        $stmt = $pdo->prepare("UPDATE tasks SET title = ? WHERE id = ?");
        $stmt->execute([$new_title, $id]);
        header('Location: index.php');
        exit();
    }
}

// 3. Récupérer les infos actuelles de la tâche
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ?");
$stmt->execute([$id]);
$task = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$task) {
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier la tâche | Task Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <header>
        <h1>Modifier la mission</h1>
        <a href="index.php" class="btn-back">Retour</a>
    </header>

    <form action="" method="POST" class="add-task-form">
        <input name="title" value="<?= htmlspecialchars($task['title']) ?>" required autofocus>
        <button type="submit" class="btn-add">Enregistrer</button>
    </form>
    
    <p style="font-size: 0.8rem; color: #94a3b8; text-align: center;">
        Initialement ajoutée le : <?= date('d/m/Y à H:i', strtotime($task['created_at'])) ?>
    </p>
</div>

</body>
</html>