<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

$courses = [];

try {
    $stmt = $pdo->query("SELECT course, AVG(grade) AS average FROM students GROUP BY course");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $courses[$row['course']] = round($row['average'], 2);
    }
} catch (Exception $e) {
    echo $e->getMessage();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Course Grade Summary</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <h1>Average Grade per Course</h1>
    <a href="index.php"><button>Back to Records</button></a>

    <div class="summary-list">
        <?php
        if (count($courses)) {
            foreach ($courses as $course => $avg) {
                echo "<div class='course-summary'>
                        <p><strong>Course:</strong> {$course}</p>
                        <p><strong>Average Grade:</strong> {$avg}</p>
                      </div>";
            }
        } else {
            echo "<p>No course data available.</p>";
        }
        ?>
    </div>
</body>
</html>
