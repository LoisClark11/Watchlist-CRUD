<?php
$title = "Dashboard";

include "db.php";

// Build query with filters
$where = [];
$params = [];

if (!empty($_GET['genre'])) {
    $genre = mysqli_real_escape_string($conn, $_GET['genre']);
    $where[] = "genre = '$genre'";
}

if (!empty($_GET['status'])) {
    $status = mysqli_real_escape_string($conn, $_GET['status']);
    $where[] = "status = '$status'";
}

if (!empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $where[] = "title LIKE '%$search%'";
}

$sql = "SELECT * FROM watchlist";
if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY status, title";

$result = mysqli_query($conn, $sql);
?>

<?php require "views/index.view.php"; ?>