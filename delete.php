<?php
include "db.php";

$id = (int)$_GET["id"];
mysqli_query($conn, "DELETE FROM watchlist WHERE id=$id");

header("Location: index.php");
exit;
?>