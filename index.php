<?php
session_start();
if (!isset($_SESSION['contacts'])) {
    $_SESSION['contacts'] = [
        [
            'id' => uniqid(),
            'namaPertama' => 'Faqih',
            'namaTerakhir' => 'Ardiansyah',
            'prodi' => 'Informatika',
            'nim' => 'H1D024047',
            'nohp' => '089524248666',
            'email' => 'faqihpbg@gmail.com'
        ],
    ];
}


$contacts = $_SESSION['contacts'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact App - Faqih 047</title>
    <link rel="stylesheet" href="./css/style.css">

    <!-- Font Google -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header dan Aksi Menambahkan Kontak -->
    <header class="header-menu">
        <h1>Hallo, Selamat Datang di Kontak Mahasiswa Unsoed</h1>
        <button id="btn-add">Tambahkan Kontak</button>
    </header>

    <!-- Card untuk kontak -->
    <section class="section-menu">
        <?php
        foreach ($contacts as $contact):
            if (!empty($contact['id'])):
        ?>
        <div class="contact-card">
            <div class="img-profile">
                <img src="./img/profile.jpg" alt="profile-photo">
            </div>
            <div class="info-box">
                <div class="info-profile">
                    <p class="name"><b>Nama :</b> <?= htmlspecialchars($contact['namaPertama']) ." " . htmlspecialchars($contact['namaTerakhir']) ?></p>
                    <p class="prodi"><b>Prodi :</b> <?= htmlspecialchars($contact['prodi']) ?></p>
                    <p class="nim"><b>NIM :</b> <?= htmlspecialchars($contact['nim']) ?></p>
                    <p class="number"><b>No. HP :</b> <?= htmlspecialchars($contact['nohp']) ?></p>
                    <p class="email"><b>Email :</b> <?= htmlspecialchars($contact['email']) ?></p>
                </div>
                <div class="btn-menu">
                    <a href="update-contact.php?id=<?= $contact['id'] ?>" class="btn-action btn-update">Perbarui</a>
                    <button class="btn-action btn-delete" data-id="<?= $contact['id'] ?>">Hapus</button>
                    
                </div>
            </div>
        </div>
        <?php
            endif;
        endforeach;
        ?>
    </section>

    <!-- Modals Form Tambah Kontak -->
    <dialog id="dialog">
        <div class="exit-form">
            <button id="btn-exit">X</button>
        </div>
        <h2>Tambah Kontak</h2>
        
        <form action="create-contact.php" class="form-add" method="post">
            <div class="name-contact">
                <input type="text" class="input-form" name="first-name" placeholder="Nama Pertama">
                <input type="text" class="input-form" name="last-name" placeholder="Nama Terakhir">
            </div>
            <input type="text" class="input-form" name="prodi-name" placeholder="Program Studi">
            <input type="text" class="input-form" name="nim" placeholder="NIM">
            <input type="text" class="input-form" name="phone-number" placeholder="Nomor Handphone">
            <input type="email" class="input-form" name="email-name" placeholder="Email">
            <input type="submit" value="Tambahkan" class="submit-form">
        </form>
    </dialog>

    <!-- Modals Hapus Contact -->
    <dialog id="dialog-delete">
        <div class="exit-delete">
            <button id="btn-exit-delete">X</button>
        </div>
        <h2>Hapus Kontak</h2>
        <p>Yakin ingin menghapus kontak?</p>

        <div class="confirmation-box">
            <div class="btn-yes">
                <a href="" id="delete-link"><p>Iya</p></a> 
            </div>
            <div class="btn-no">
                <a href="index.php"><p>Tidak</p></a>             
            </div>       
        </div>
    </dialog>
    <script src="./js/script.js"></script>
</body>
</html>