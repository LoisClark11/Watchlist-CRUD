<?php
$title = "Add Show";

include "db.php";

if (isset($_POST["submit"])) {
    $title_val       = mysqli_real_escape_string($conn, $_POST["title"]);
    $genre           = mysqli_real_escape_string($conn, $_POST["genre"]);
    $type            = mysqli_real_escape_string($conn, $_POST["type"]);
    $status          = mysqli_real_escape_string($conn, $_POST["status"]);
    $current_episode = (int)$_POST["current_episode"];
    $total_episodes  = (int)$_POST["total_episodes"];
    $rating          = !empty($_POST["rating"]) ? (int)$_POST["rating"] : "NULL";
    $notes           = mysqli_real_escape_string($conn, $_POST["notes"]);

    mysqli_query($conn, "INSERT INTO watchlist (title, genre, type, status, current_episode, total_episodes, rating, notes)
        VALUES (\"$title_val\", \"$genre\", \"$type\", \"$status\", $current_episode, $total_episodes, $rating, \"$notes\")");

    header("Location: index.php");
    exit;
}
?>

<?php include "views/create.view.php"; ?>