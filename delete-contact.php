<?php
session_start();
$id = $_GET['id'] ?? '';
foreach ($_SESSION['contacts'] as $key => $contact) {
    if ($contact['id'] === $id) {
        unset($_SESSION['contacts'][$key]);
    }
}

header('Location: index.php');