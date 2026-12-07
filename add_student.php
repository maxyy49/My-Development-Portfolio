
<?php

include 'db_connect.php';

$message = "";
$messageType = "";

if (isset($_POST['submit'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $course = trim($_POST['course']);

    if ($name == "" || $email == "" || $phone == "" || $course == "") {

        $message = "Please fill all required fields.";
        $messageType = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email.";
        $messageType = "error";

    }
    elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
    $message = "Please enter a valid 10-digit phone number.";
    $messageType = "error";
    }
    else {

        $sql = "INSERT INTO students (name, email, phone, course)
                VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssss",
            $name,
            $email,
            $phone,
            $course
        );

        if (mysqli_stmt_execute($stmt)) {

            header("Location: view_students.php?added=1");
            exit();

        } else {

            $message = "Unable to add student.";
            $messageType = "error";
        }

        mysqli_stmt_close($stmt);
    }
}

if (isset($_GET['success'])) {
    $message = "Student added successfully!";
    $messageType = "success";
}

?>

<!DOCTYPE html>
<html>
<head>

    <title>Add Student</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="container">

    <?php include 'includes/sidebar.php'; ?>

    <main class="main">

        <div class="header">

            <div>
                <h1>Add New Student</h1>
                <p class="subtitle">
                    Register a new student in the system.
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
                        placeholder="Enter student name"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>Email Address *</label>

                    <input
                        type="email"
                        name="email"
                        placeholder="Enter email address"
                        required
                    >

                </div>

               <div class="form-group">
                <label>Phone Number *</label>

                <input
                    type="tel"
                    name="phone"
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
                        placeholder="Enter course name"
                        required
                    >

                </div>

                <button
                    type="submit"
                    name="submit"
                    class="btn btn-primary">
                    Add Student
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
