<?php
require "../function/function.php";
include "../admin/sidebar.php";

// ambil id film dari URL
$id = $_GET['id'];

// ambil data film sesuai id
$film = getFilmById($conn, $id);

// ambil semua genre untuk pilihan
$genres = getGenres($conn);

// ambil genre yang sudah dipilih film ini
$selectedGenres = getGenresByFilm($conn, $id);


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
        <h2>Edit Film</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        <label>Judul:</label><br>
        <input type="text" name="judul" value="<?= $film['judul']; ?>"><br><br>

        <label>Sutradara:</label><br>
        <input type="text" name="sutradara" value="<?= $film['sutradara']; ?>"><br><br>

        <label>Durasi (menit):</label><br>
        <input type="number" name="durasi" value="<?= $film['durasi']; ?>"><br><br>

        <label>Sinopsis:</label><br>
        <textarea name="sinopsis"><?= $film['sinopsis']; ?></textarea><br><br>

        <label>Status:</label><br>
        <select name="status">
            <option value="upcoming" <?= $film['status']=="upcoming" ? "selected" : "" ?>>Upcoming</option>
            <option value="now_playing" <?= $film['status']=="now_playing" ? "selected" : "" ?>>Now Playing</option>
        </select><br><br>

        <label>Poster (kosongkan jika tidak ganti):</label><br>
        <img src="../uploads/<?= $film['poster']; ?>" width="120"><br>
        <input type="file" name="poster"><br><br>

        <label>Genre:</label><br>
        <?php foreach ($genres as $g): ?>
            <input type="checkbox" name="genre[]" value="<?= $g['id_genre']; ?>"
                <?= in_array($g['id_genre'], $selectedGenres) ? "checked" : "" ?>>
                <?= $g['nama_genre']; ?><br>
        <?php endforeach; ?>
        <br>

        <button type="submit" name="update">Update Film</button>
        <button><a href="film.php">Batal Edit</a></button>
    </form>
</body>
</html>
    </div>
</body>
</html>