<?php
// Démarrer la session
session_start();

// Détruire la session
session_destroy();

// Rediriger vers la page index.php
header("Location: index.php");
exit();
?>
