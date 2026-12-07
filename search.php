
<?php
include 'db_connect.php';

$search = "";
$result = null;
$searched = false;

if (isset($_GET['search'])) {

    $search = trim($_GET['search']);
    $searched = true;

    $sql = "SELECT * FROM students
            WHERE name LIKE ?
            OR CAST(id AS CHAR) LIKE ?
            ORDER BY id DESC";

    $stmt = mysqli_prepare($conn, $sql);

    $searchTerm = "%" . $search . "%";

    mysqli_stmt_bind_param(
        $stmt,
        "ss",
        $searchTerm,
        $searchTerm
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Student | StudentHub</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

    <?php include 'includes/sidebar.php'; ?>

    <main class="main">

        <div class="header">
            <div>
                <h1>Search Students</h1>
                <p class="subtitle">
                    Find students by their name or ID.
                </p>
            </div>
        </div>

        <div class="form-card">

            <h2>Search Student</h2>
            <br>

            <form method="GET" class="search-form">

                <input
                    type="text"
                    name="search"
                    placeholder="Enter student name or ID..."
                    value="<?php echo htmlspecialchars($search); ?>"
                    required
                >

                <button type="submit" class="btn btn-primary">
                    Search
                </button>

                <a href="search.php" class="btn btn-edit">
                    Reset
                </a>

            </form>

        </div>

        <?php if ($searched) { ?>

            <div class="table-card">

                <h2>Search Results</h2>
                <br>

                <?php if (mysqli_num_rows($result) > 0) { ?>

                    <table>

                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Course</th>
                            <th>Actions</th>
                        </tr>

                        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                            <tr>
                                <td><?php echo $row['id']; ?></td>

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
                                    <a
                                        href="edit_student.php?id=<?php echo $row['id']; ?>"
                                        class="btn btn-edit"
                                    >
                                        Edit
                                    </a>

                                    <a
                                        href="delete_student.php?id=<?php echo $row['id']; ?>"
                                        class="btn btn-delete"
                                        onclick="return confirm('Are you sure you want to delete this student?');"
                                    >
                                        Delete
                                    </a>
                                </td>
                            </tr>

                        <?php } ?>

                    </table>

                <?php } else { ?>

                    <p>No student found!</p>

                <?php } ?>

            </div>

        <?php } ?>

    </main>

</div>

</body>
</html>
