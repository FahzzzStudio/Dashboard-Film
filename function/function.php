<?php
$conn = mysqli_connect("localhost", "root", "", "db_film");

// Tampil Film
function film($conn) {
    $query = "SELECT f.*, GROUP_CONCAT(g.nama_genre SEPARATOR ', ') as genres FROM film f
    LEFT JOIN film_genre fg ON f.id_film = fg.id_film
    LEFT JOIN genre g ON fg.id_genre = g.id_genre
    GROUP BY f.id_film";
    
    $result = mysqli_query($conn, $query);

    $films = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $films[] = $row;
    }
    return $films;
}

// Tampil Genre
function getGenres($conn) {
    $query = "SELECT * FROM genre";
    $result = mysqli_query($conn, $query);
    $genres = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $genres[] = $row;
    }
    return $genres;
}

// Tambah Film
function tambahfilm($conn, $data) {
    $judul = htmlspecialchars($data['judul']);
    $sutradara = htmlspecialchars($data['sutradara']);
    $durasi = htmlspecialchars($data['durasi']);
    $sinopsis = htmlspecialchars($data['sinopsis']);
    $status = htmlspecialchars($data['status']);
    $poster = $_FILES['poster']['name'];
    $tmp = $_FILES['poster']['tmp_name'];
    move_uploaded_file($tmp, "../uploads/" . $poster);

    $query = "INSERT INTO film (judul, sutradara, durasi, poster, sinopsis, status)
                VALUES ('$judul', '$sutradara', '$durasi', '$poster', '$sinopsis', '$status')";
    mysqli_query($conn, $query);

    $id_film = mysqli_insert_id($conn);

    foreach ($data['genre'] as $id_genre) {
        
        mysqli_query($conn, "INSERT INTO film_genre (id_film, id_genre) VALUES ('$id_film', '$id_genre')");
    }

    return mysqli_affected_rows($conn);
}

// Hapus Film
function hapusfilm($conn, $id) {
    $query = "DELETE FROM film WHERE id_film=$id";
    return mysqli_query($conn, $query);
}

function getFilmFilter($conn, $search='', $status='', $genre='') {
    $query = "SELECT f.*, GROUP_CONCAT(g.nama_genre SEPARATOR ', ') as genres
            FROM film f
            LEFT JOIN film_genre fg ON f.id_film = fg.id_film
            LEFT JOIN genre g ON fg.id_genre = g.id_genre
            WHERE 1=1";

    if ($search != '') {
        $search = mysqli_real_escape_string($conn, $search);
        $query .= " AND f.judul LIKE '%$search%'";
    }

    if ($status != '') {
        $status = mysqli_real_escape_string($conn, $status);
        $query .= " AND f.status='$status'";
    }

    if ($genre != '') {
        $genre = (int)$genre;
        $query .= " AND f.id_film IN (
                    SELECT id_film FROM film_genre WHERE id_genre=$genre
        )";
    }

    $query .= " GROUP BY f.id_film";

    $result = mysqli_query($conn, $query);
    $films = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $films[] = $row;
    }
    return $films;
}
?>