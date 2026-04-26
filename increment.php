<?php
include "db.php";

$id = (int)$_GET["id"];

// Fetch current episode and total
$result = mysqli_query($conn, "SELECT current_episode, total_episodes, status FROM watchlist WHERE id=$id");
$row = mysqli_fetch_assoc($result);

$current = (int)$row["current_episode"];
$total   = (int)$row["total_episodes"];
$new_ep  = $current + 1;

// Auto-update status: if hit total, mark completed
$new_status = $row["status"];
if ($total > 0 && $new_ep >= $total) {
    $new_ep = $total;
    $new_status = "Completed";
} elseif ($row["status"] === "Plan to Watch") {
    $new_status = "Watching";
}

mysqli_query($conn, "UPDATE watchlist SET current_episode=$new_ep, status=\"$new_status\" WHERE id=$id");

// Redirect back, preserving any filters
$ref = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';
header("Location: $ref");
exit;
?>