<?php
session_start();
foreach ($_SESSION['contacts'] as &$contact) {
    if ($contact['id'] === $_POST['id']) {
        $contact['namaPertama'] = $_POST['first-name'];
        $contact['namaTerakhir'] = $_POST['last-name'];
        $contact['prodi'] = $_POST['prodi-name'];
        $contact['nim'] = $_POST['nim'];
        $contact['nohp'] = $_POST['phone-number'];
        $contact['email'] = $_POST['email-name'];
        break;
    }
}

header('Location: index.php');