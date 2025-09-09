<?php
require_once '../includes/db.php';
require_once 'Student.php';

$search = strtolower($_GET['search'] ?? '');
$students = [];

try {
    $query = "SELECT * FROM students";
    if ($search !== '') {
        $query .= " WHERE LOWER(name) LIKE ?";
        $stmt = $pdo->prepare($query);
        $stmt->execute(["%$search%"]);
    } else {
        $stmt = $pdo->query($query);
    }

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $student = new Student($row['id'], $row['name'], $row['email'], $row['course']);
        $student->grade = $row['grade'];
        $students[] = $student;
    }
} catch (Exception $e) {
    echo $e->getMessage();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Records</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 40px;
            color: #333;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
        }

        .top-bar {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        form {
            display: flex;
            gap: 10px;
        }

        input[type="text"] {
            padding: 8px;
            width: 250px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            padding: 8px 16px;
            background-color: #333;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #555;
        }

        .add-button {
            background-color: #007bff;
            color: white;
            font-weight: bold;
        }

        .add-button i {
            margin-right: 6px;
        }

        .student-list {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            margin-top: 30px;
        }

        .student-card {
            background-color: white;
            border: 2px solid #ccc;
            border-radius: 8px;
            padding: 20px;
            width: 280px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.08);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .student-card:hover {
            transform: scale(1.02);
            box-shadow: 0 6px 12px rgba(0,0,0,0.12);
        }

        .student-card h3 {
            margin-top: 0;
            margin-bottom: 10px;
        }

        .student-card p {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <h1>Student Records</h1>

    <div class="top-bar">
        <form method="GET" action="index.php">
            <input type="text" name="search" placeholder="Search by name..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
            <button type="submit">Search</button>
        </form>
        <a href="create.php"><button class="add-button"><i class="fas fa-user-plus"></i> Add Student</button></a>
        <a href="summary.php"><button>View Grade Summary</button></a>
    </div>

    <div class="student-list">
        <?php
        if (count($students)) {
            foreach ($students as $student) {
                echo "<div class='student-card'>
                        <h3>" . htmlspecialchars($student->name) . "</h3>
                        <p><strong>Email:</strong> " . htmlspecialchars($student->email) . "</p>
                        <p><strong>Student ID:</strong> " . htmlspecialchars($student->id) . "</p>
                        <p><strong>Program:</strong> " . htmlspecialchars($student->course) . "</p>
                      </div>";
            }
        } else {
            echo "<p>No student records found.</p>";
        }
        ?>
    </div>

    <script src="../data/students.js"></script>
    <script src="../script.js"></script>
</body>
</html>
