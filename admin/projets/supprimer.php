<?php
require_once '../../fonction.php';
require_once '../include/auth.php';
if (isset($_GET['id'])) {
    supprimerProjet((int)$_GET['id']);
}
header('Location: index.php');
exit();
?>