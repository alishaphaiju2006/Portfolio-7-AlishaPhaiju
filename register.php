<?php
// register.php
// 1. Enable error reporting 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

require_once 'db.php';

$error = ""; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'] ?? '';
    $name       = $_POST['name'] ?? '';
    $password   = $_POST['password'] ?? '';

    if (empty($student_id) || empty($name) || empty($password)) {
        $error = "Please fill all fields.";
    } else {
        
        $hashed = password_hash($password, PASSWORD_BCRYPT);

        try {
            
            $stmt = $conn->prepare('INSERT INTO students (student_id, name, password) VALUES (?, ?, ?)');
            $stmt->execute([$student_id, $name, $hashed]);

            // Redirect to login page on success
            header('Location: login.php?registered=1');
            exit;
        } catch (PDOException $e) {
            
            if ($e->getCode() == 23000) {
                $error = "Registration failed: This Student ID is already registered.";
            } else {
                $error = "Registration failed: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        body { font-family: sans-serif; margin: 20px; }
        .error { color: red; margin-bottom: 10px; }
        input { margin-bottom: 10px; padding: 8px; width: 250px; }
        button { padding: 10px 20px; cursor: pointer; }
    </style>
</head>
<body>

    <h2>Register</h2>

    <?php if (!empty($error)): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="post" action="register.php">
        <label>Student ID</label><br>
        <input type="text" name="student_id" placeholder="Enter ID" required><br>

        <label>Name</label><br>
        <input type="text" name="name" placeholder="Enter Full Name" required><br>

        <label>Password</label><br>
        <input type="password" name="password" placeholder="Create Password" required><br><br>

        <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login here</a></p>

</body>
</html>
