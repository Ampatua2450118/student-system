<?php
require_once 'config.php';

// The ID comes from the hidden field (POST) or from the link (GET)
$id = 0;
if (isset($_POST['id']) && ctype_digit($_POST['id'])) {
    $id = (int) $_POST['id'];
} elseif (isset($_GET['id']) && ctype_digit($_GET['id'])) {
    $id = (int) $_GET['id'];
}

$record = false;
if ($id > 0) {
    $stmt = $pdo->prepare('SELECT id, student_number, full_name, email, course, year_level FROM students WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();
}

$errors = [];
$student_number = '';
$full_name = '';
$email = '';
$course = '';
$year_level = '';
if ($record) {
    $student_number = $record['student_number'];
    $full_name = $record['full_name'];
    $email = $record['email'];
    $course = $record['course'];
    $year_level = $record['year_level'];
}

if ($record && $_SERVER['REQUEST_METHOD'] == 'POST') {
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
        $stmt = $pdo->prepare('UPDATE students SET student_number = :student_number, full_name = :full_name, email = :email, course = :course, year_level = :year_level WHERE id = :id');
        $stmt->execute([':student_number' => $student_number, ':full_name' => $full_name, ':email' => $email, ':course' => $course, ':year_level' => $year_level, ':id' => $id]);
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
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Edit Student</h1>

    <?php if (!$record) { ?>
        <p>Record not found</p>
        <p><a href="index.php">Back</a></p>
    <?php } else { ?>
        <?php if (count($errors) > 0) { ?>
            <ul>
                <?php foreach ($errors as $error) { ?>
                    <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                <?php } ?>
            </ul>
        <?php } ?>
        <form method="post" action="edit.php" novalidate>
            <input type="hidden" name="id" value="<?php echo (int) $record['id']; ?>">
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
            <p><button type="submit">Update</button> <a href="index.php">Cancel</a></p>
        </form>
    <?php } ?>
</body>
</html>
