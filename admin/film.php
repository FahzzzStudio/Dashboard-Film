<?php
require "../function/function.php";
include "../admin/sidebar.php";

if (isset($_POST['tambah'])) {
    if (tambahfilm($conn, $_POST) > 0) {
        header("location: dashboard.php");
    } else {
        echo ("Gagal menambah film");
    }
    exit;
}

if (isset($_GET['hapus'])) {
    hapusfilm($conn, $_GET['hapus']);
    header("Location: dashboard.php");
    exit;
}

$genres = getGenres($conn);
$films = film($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="main-content">
        <h2>Tambah Film</h2>
        <form action="" method="post" enctype="multipart/form-data">
            <label for="judul">Judul Film</label><br>
            <input type="text" name="judul" id="judul" placeholder="Judul Buku" required><br><br>

            <label for="sutradara">Sutradara</label><br>
            <input type="text" name="sutradara" id="sutradara" placeholder="Sutradara" required><br><br>

            <label for="durasi">Durasi</label><br>
            <input type="number" name="durasi" id="durasi" placeholder="Durasi (menit)" required><br><br>

            <label for="poster">Poster</label><br>
            <input type="file" name="poster" id="poster" placeholder="Poster" required><br><br>

            <label for="sinopsis">Sinopsis</label><br>
            <textarea name="sinopsis" id="sinopsis" placeholder="Sinopsis"></textarea><br><br>

            <label for="status">Status</label><br>
            <select name="status" id="status">
                <option value="upcoming">Upcoming</option>
                <option value="now_playing">Now Playing</option>
            </select><br><br>

            <label for="genre">Genre</label><br>
            <?php foreach ($genres as $g): ?>
                <input type="checkbox" name="genre[]" value="<?= $g['id_genre'] ?>"> <?= $g['nama_genre'] ?> <br>
            <?php endforeach; ?><br>

            <!-- <label for="genre">Genre</label><br>
            <select name="genre[]" id="genre" multiple required>
                <option value="">Pilih Genre</option>
                <?php foreach ($genres as $g): ?>
                    <option value="<?= $g['id_genre'] ?>"><?= $g['nama_genre'] ?></option>
                <?php endforeach; ?>
            </select><br><br> -->

            <button type="submit" name="tambah">Tambah Film</button>
        </form>

        <h2>Daftar Film</h2>

        <table border="1">
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Sutradara</th>
                <th>Durasi</th>
                <th>Status</th>
                <th>Genre</th>
                <th>Poster</th>
                <th>Aksi</th>
            </tr>
            <?php foreach ($films as $f):?>
            <tr>
                <td><?= $f['id_film'] ?></td>
                <td><?= $f['judul'] ?></td>
                <td><?= $f['sutradara'] ?></td>
                <td><?= $f['durasi'] ?></td>
                <td><?= $f['status'] ?></td>
                <td><?= $f['genres'] ?></td>
                <td><img src="../uploads/<?= $f['poster'] ?>" width="80" alt=""></td>
                <td>
                    <a href="edit.php?id=<?= $f['id_film']; ?>">Edit</a>
                    <a href="?hapus=<?= $f['id_film']; ?>">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>