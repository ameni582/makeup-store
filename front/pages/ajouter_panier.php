<?php
session_start();
require_once __DIR__ . '/../includes/header.php';
// Redirect to panier.php with the product id
$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    header("Location: panier.php?id=$id");
} else {
    header("Location: produits.php");
}
exit;