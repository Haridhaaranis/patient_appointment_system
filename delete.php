<?php
include "db.php";

$id = intval($_GET['id']);

mysqli_query($conn, "DELETE FROM patients WHERE id = $id");

// Go back to main page after deleting
header("Location: index.php");
?>
