
<?php

include 'db_connect.php';

$notification = "";

if (isset($_GET['added'])) {
    $notification = "Student added successfully!";
}
elseif (isset($_GET['updated'])) {
    $notification = "Student updated successfully!";
}
elseif (isset($_GET['deleted'])) {
    $notification = "Student deleted successfully!";
}

// Fetch all students
$sql = "SELECT * FROM students ORDER BY id ASC";
$result = mysqli_query($conn, $sql);

// Count total students
$countQuery = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM students"
);

$totalStudents = mysqli_fetch_assoc($countQuery)['total'];

?>

<!DOCTYPE html>
<html>
<head>

    <title>Student Management Dashboard</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="container">


       <?php include 'includes/sidebar.php'; ?>

    <!-- Main Content -->
    <main class="main">

        <div class="header">

            <div>
                <h1>Dashboard</h1>

                <p class="subtitle">
                    Welcome to Student Management System
                </p>
            </div>

            <a href="add_student.php"
               class="btn btn-primary">
                + Add Student
            </a>

        </div>
        <?php if ($notification != "") { ?>

        <div class="message success">
            <?php echo htmlspecialchars($notification); ?>
        </div>

        <?php } ?>

        <!-- Statistics -->
        <div class="stats">

            <div class="stat-card">

                <p>Total Students</p>

                <h2><?php echo $totalStudents; ?></h2>

            </div>

            <div class="stat-card">

                <p>System Status</p>

                <h2>Active</h2>

            </div>

            <div class="stat-card">

                <p>Management</p>

                <h2>Online</h2>

            </div>

        </div>

        <!-- Student Table -->
        <div class="table-card">

            <div class="header">

                <h2>Student Records</h2>

                <a href="search.php"
                   class="btn btn-primary">
                    Search Students
                </a>

            </div>

            <table>

                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Course</th>
                    <th>Actions</th>
                </tr>

                <?php if (mysqli_num_rows($result) > 0) { ?>

                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                        <tr>

                            <td>
                                <?php echo $row['id']; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['name']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['email']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['phone'] ?? ''); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['course']); ?>
                            </td>

                            <td>

                                <a class="btn btn-edit"
                                   href="edit_student.php?id=<?php echo $row['id']; ?>">
                                    Edit
                                </a>

                                <a class="btn btn-delete"
                                   href="delete_student.php?id=<?php echo $row['id']; ?>"
                                   onclick="return confirm('Are you sure?');">
                                    Delete
                                </a>

                            </td>

                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="6">
                            No students found.
                        </td>
                    </tr>

                <?php } ?>

            </table>

        </div>

    </main>

</div>

</body>
</html>
