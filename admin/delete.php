<?php
include("../db.php");

if (!isset($_GET['id'])) {
    die("Invalid request");
}

$id = intval($_GET['id']);

$sql = "DELETE FROM post WHERE id = $id";

mysqli_query($connection, $sql);

// redirect back to index
header("Location: index.php");
exit;
