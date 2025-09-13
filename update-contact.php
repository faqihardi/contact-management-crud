<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Kontak</title>
    <link rel="stylesheet" href="./css/style.css">

    <!-- Font Google -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Form Update Kontak -->
     <div id="box-update">
        <div class="exit-form-update">
            <a href="index.php" class="btn-exit-update"><button>X</button></a>   
        </div>
        <h2>Perbarui Kontak</h2>

        <?php
        session_start();
        $id = $_GET['id'] ?? '';
        $namaPertama = '';
        $namaTerakhir = '';
        $prodi = '';
        $nim = '';
        $nohp = '';
        $email = '';
        foreach ($_SESSION['contacts'] as $contact) {
            if ($contact['id'] === $id) {
                $namaPertama = $contact['namaPertama'];
                $namaTerakhir = $contact['namaTerakhir'];
                $prodi = $contact['prodi'];
                $nim = $contact['nim'];
                $nohp = $contact['nohp'];
                $email = $contact['email'];
                break;
            }
        }
        ?>

        <form action="update-contact-process.php" class="form-update" method="post">
            <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
            <div class="name-contact">
                <input type="text" class="input-form" name="first-name" placeholder="Nama Pertama" value="<?= htmlspecialchars($namaPertama) ?>">
                <input type="text" class="input-form" name="last-name" placeholder="Nama Terakhir" value="<?= htmlspecialchars($namaTerakhir) ?>">
            </div>
            <input type="text" class="input-form" name="prodi-name" placeholder="Program Studi" value="<?= htmlspecialchars($prodi) ?>">
            <input type="text" class="input-form" name="nim" placeholder="NIM" value="<?= htmlspecialchars($nim) ?>">
            <input type="text" class="input-form" name="phone-number" placeholder="Nomor Handphone" value="<?= htmlspecialchars($nohp) ?>">
            <input type="text" class="input-form" name="email-name" placeholder="Email" value="<?= htmlspecialchars($email) ?>">
            <input type="submit" value="Perbarui" class="submit-form">
        </form>
     </div>
</body>
</html>

