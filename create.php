<?php
require_once 'config.php';

$errors = [];
$student_number = '';
$full_name = '';
$email = '';
$course = '';
$year_level = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_number = trim($_POST['student_number']);
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $course = trim($_POST['course']);
    $year_level = trim($_POST['year_level']);

    if ($student_number == '' || strlen($student_number) > 30) {
        $errors[] = 'Student Number is required (maximum 30 characters).';
    }
    if ($full_name == '' || strlen($full_name) > 100) {
        $errors[] = 'Full Name is required (maximum 100 characters).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        $errors[] = 'Enter a valid email address (maximum 100 characters).';
    }
    if ($course == '' || strlen($course) > 100) {
        $errors[] = 'Course is required (maximum 100 characters).';
    }
    if (!in_array($year_level, ['1', '2', '3', '4'], true)) {
        $errors[] = 'Year Level must be 1, 2, 3, or 4.';
    }

    if (count($errors) == 0) {
        $stmt = $pdo->prepare('INSERT INTO students (student_number, full_name, email, course, year_level) VALUES (:student_number, :full_name, :email, :course, :year_level)');
        $stmt->execute([':student_number' => $student_number, ':full_name' => $full_name, ':email' => $email, ':course' => $course, ':year_level' => $year_level]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Add Student</h1>

    <?php if (count($errors) > 0) { ?>
        <ul>
            <?php foreach ($errors as $error) { ?>
                <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
            <?php } ?>
        </ul>
    <?php } ?>

    <!-- novalidate lets PHP do the checking, so you can test invalid values -->
    <form method="post" action="create.php" novalidate>
        <p>
            <label>Student Number:
                <input type="text" name="student_number" maxlength="30" required value="<?php echo htmlspecialchars($student_number, ENT_QUOTES, 'UTF-8'); ?>">
            </label>
        </p>
        <p>
            <label>Full Name:
                <input type="text" name="full_name" maxlength="100" required value="<?php echo htmlspecialchars($full_name, ENT_QUOTES, 'UTF-8'); ?>">
            </label>
        </p>
        <p>
            <label>Email:
                <input type="email" name="email" maxlength="100" required value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">
            </label>
        </p>
        <p>
            <label>Course:
                <input type="text" name="course" maxlength="100" required value="<?php echo htmlspecialchars($course, ENT_QUOTES, 'UTF-8'); ?>">
            </label>
        </p>
        <p>
            <label>Year Level:
                <select name="year_level" required>
                    <option value="">-- Select --</option>
                    <?php for ($i = 1; $i <= 4; $i++) { ?>
                        <option value="<?php echo $i; ?>" <?php if ($year_level == $i) echo 'selected'; ?>><?php echo $i; ?></option>
                    <?php } ?>
                </select>
            </label>
        </p>
        <p><button type="submit">Save</button> <a href="index.php">Cancel</a></p>
    </form>
</body>
</html>
