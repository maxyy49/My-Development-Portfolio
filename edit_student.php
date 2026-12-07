
<?php
include 'db_connect.php';

$message = "";
$messageType = "";

// Step 1: Get student ID from URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid student ID.");
}

$id = (int) $_GET['id'];

// Step 2: Update student when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $course = trim($_POST['course']);

    if ($name == "" || $email == "" || $phone == "" || $course == "") {
    $message = "Please fill all required fields.";
    $messageType = "error";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email.";
        $messageType = "error";
    }
    elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
        $message = "Please enter a valid 10-digit phone number.";
        $messageType = "error";
    }
    else {
        $sql = "UPDATE students
                SET name = ?, email = ?, phone = ?, course = ?
                WHERE id = ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssssi",
            $name,
            $email,
            $phone,
            $course,
            $id
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: view_students.php?updated=1");
            exit();
        } else {
            $message = "Unable to update student.";
            $messageType = "error";
        }

        mysqli_stmt_close($stmt);
    }
}

// Step 3: Fetch existing student details
$sql = "SELECT * FROM students WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$student) {
    die("Student not found.");
}

// Step 4: Success message
if (isset($_GET['updated'])) {
    $message = "Student updated successfully!";
    $messageType = "success";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student | StudentHub</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

    <?php include 'includes/sidebar.php'; ?>
    <main class="main">

        <div class="header">
            <div>
                <h1>Edit Student</h1>
                <p class="subtitle">
                    Update the student's information.
                </p>
            </div>
        </div>

        <div class="form-card">

            <h2>Student Information</h2>

            <br>

            <?php if ($message != "") { ?>
                <p class="message <?php echo $messageType; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </p>
            <?php } ?>

            <form method="POST">

                <div class="form-group">
                    <label>Student Name *</label>

                    <input
                        type="text"
                        name="name"
                        value="<?php echo htmlspecialchars($student['name']); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Email Address *</label>

                    <input
                        type="email"
                        name="email"
                        value="<?php echo htmlspecialchars($student['email']); ?>"
                        required
                    >
                </div>

               <div class="form-group">
                <label>Phone Number *</label>

                <input
                    type="tel"
                    name="phone"
                    value="<?php echo htmlspecialchars($student['phone'] ?? ''); ?>"
                    placeholder="Enter 10-digit phone number"
                    pattern="[0-9]{10}"
                    maxlength="10"
                    minlength="10"
                    inputmode="numeric"
                    required
                >
            </div>

                <div class="form-group">
                    <label>Course *</label>

                    <input
                        type="text"
                        name="course"
                        value="<?php echo htmlspecialchars($student['course']); ?>"
                        required
                    >
                </div>

                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Update Student
                </button>

                <a href="view_students.php" class="btn btn-edit">
                    Cancel
                </a>

            </form>

        </div>

    </main>

</div>

</body>
</html>
