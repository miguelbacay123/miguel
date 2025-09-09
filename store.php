<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once 'Student.php';

try {
    $id     = $_POST['id'] ?? '';
    $name   = $_POST['name'] ?? '';
    $email  = $_POST['email'] ?? '';
    $course = $_POST['course'] ?? '';

    $student = new Student($id, $name, $email, $course);

    if ($student->isValid()) {
        $stmt = $pdo->prepare("INSERT INTO students (id, name, email, course, grade) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $student->id,
            $student->name,
            $student->email,
            $student->course,
            $student->grade
        ]);
        header('Location: index.php');
        exit;
    } else {
        echo "Invalid student data.";
    }
} catch (Exception $e) {
    echo $e->getMessage();
}
?>
