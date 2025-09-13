<?php
session_start();
if (isset($_POST['first-name'])) {
    $id = uniqid();
    $namaPertama = trim($_POST['first-name']);
    $namaTerakhir = trim($_POST['last-name']);
    $prodi = trim($_POST['prodi-name']);
    $nim = trim($_POST['nim']);
    $nohp = trim($_POST['phone-number']);
    $email = trim($_POST['email-name']);
    $_SESSION['contacts'][] = [
        'id' => $id,
        'namaPertama' => $namaPertama,
        'namaTerakhir' => $namaTerakhir,
        'prodi' => $prodi,
        'nim' => $nim,
        'nohp' => $nohp,
        'email' => $email
    ];
}


header('Location: index.php');

