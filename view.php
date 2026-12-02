<?php
require_once 'config.php';

// Read the ID from the link and make sure it is a positive integer
$id = 0;
if (isset($_GET['id']) && ctype_digit($_GET['id'])) {
    $id = (int) $_GET['id'];
}

$record = false;
if ($id > 0) {
    $stmt = $pdo->prepare('SELECT id, student_number, full_name, email, course, year_level FROM students WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Details</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Student Details</h1>

    <?php if (!$record) { ?>
        <p>Record not found</p>
        <p><a href="index.php">Back</a></p>
    <?php } else { ?>
        <table>
            <tr><th>ID</th><td><?php echo htmlspecialchars($record['id'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
            <tr><th>Student Number</th><td><?php echo htmlspecialchars($record['student_number'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
            <tr><th>Full Name</th><td><?php echo htmlspecialchars($record['full_name'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
            <tr><th>Email</th><td><?php echo htmlspecialchars($record['email'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
            <tr><th>Course</th><td><?php echo htmlspecialchars($record['course'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
            <tr><th>Year Level</th><td><?php echo htmlspecialchars($record['year_level'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
        </table>

        <p><a href="index.php">Back</a></p>
    <?php } ?>
</body>
</html>
