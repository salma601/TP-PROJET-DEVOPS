<?php
require 'db.php';

if (!empty($_POST['title'])) {
        $stmt = $pdo->prepare("INSERT INTO tasks (title) VALUES (?)");
        $stmt->execute([$_POST["title"]]);
        
        header("Location: index.php");
        exit;
    } else {
        $erreur = "Le titre est obligatoire.";
    }
?>