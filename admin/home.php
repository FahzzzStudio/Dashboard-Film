<?php
require "../function/function.php";
include "../admin/sidebar.php";

$search = isset($_GET['search']) ? $_GET['search'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';
$genre  = isset($_GET['genre']) ? $_GET['genre'] : '';

$films = getFilmFilter($conn, $search, $status, $genre);
$genres = getGenres($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Overview</title>
</head>
<body>
    <div class="main-content">
        <h1>Overview</h1>  <h1>🎬 Daftar Film</h1>

        <form class="filter" method="get">
            <input type="text" name="search" placeholder="Cari judul..." value="<?= htmlspecialchars($search) ?>">

            <select name="status">
            <option value="">-- Semua Status --</option>
            <option value="upcoming" <?= $status=='upcoming'?'selected':''; ?>>Upcoming</option>
            <option value="now_playing" <?= $status=='now_playing'?'selected':''; ?>>Now Playing</option>
            </select>

            <select name="genre">
            <option value="">-- Semua Genre --</option>
            <?php foreach ($genres as $g): ?>
                <option value="<?= $g['id_genre'] ?>" <?= $genre==$g['id_genre']?'selected':''; ?>>
                <?= $g['nama_genre'] ?>
                </option>
            <?php endforeach; ?>
            </select>

            <button type="submit">Cari</button>
        </form>

        <div class="container">
            <?php foreach ($films as $f): ?>
            <div class="card">
                <img src="uploads/<?= $f['poster'] ?>" alt="<?= $f['judul'] ?>">
                <h3><?= $f['judul'] ?></h3>
                <p><b>Status:</b> <?= $f['status'] ?></p>
                <p><b>Durasi:</b> <?= $f['durasi'] ?> menit</p>
                <p><b>Genre:</b> <?= $f['genres'] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>