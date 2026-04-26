<?php
$title = "Edit Show";

include "db.php";

$id = (int)$_GET["id"];

$result = mysqli_query($conn, "SELECT * FROM watchlist WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if (isset($_POST["update"])) {
    $title_val       = mysqli_real_escape_string($conn, $_POST["title"]);
    $genre           = mysqli_real_escape_string($conn, $_POST["genre"]);
    $type            = mysqli_real_escape_string($conn, $_POST["type"]);
    $status          = mysqli_real_escape_string($conn, $_POST["status"]);
    $current_episode = (int)$_POST["current_episode"];
    $total_episodes  = (int)$_POST["total_episodes"];
    $rating          = !empty($_POST["rating"]) ? (int)$_POST["rating"] : "NULL";
    $notes           = mysqli_real_escape_string($conn, $_POST["notes"]);

    mysqli_query($conn, "UPDATE watchlist SET
        title=\"$title_val\",
        genre=\"$genre\",
        type=\"$type\",
        status=\"$status\",
        current_episode=$current_episode,
        total_episodes=$total_episodes,
        rating=$rating,
        notes=\"$notes\"
        WHERE id=$id");

    header("Location: index.php");
    exit;
}
?>

<?php include "views/edit.view.php"; ?>