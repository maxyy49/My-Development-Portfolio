
<?php

include 'db_connect.php';

// Check whether student ID exists
if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die("Invalid student ID.");
}

$id = (int) $_GET['id'];

// Prepare DELETE query
$sql = "DELETE FROM students WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);

// Execute query
if (mysqli_stmt_execute($stmt)) {

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        header("Location: view_students.php?deleted=1");
        exit();
    } else {
        echo "Student not found.";
    }

} else {
    echo "Error deleting student.";
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

?>
