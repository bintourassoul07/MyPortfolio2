<?php
require_once '../../fonction.php';
require_once '../include/auth.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // Sécurité : On empêche la suppression du compte principal (ID 1)
    if ($id !== 1) {
        $stmt = $pdo->prepare("DELETE FROM administrateurs WHERE id = ?");
        $stmt->execute([$id]);
    }
}
header('Location: index.php');
exit();