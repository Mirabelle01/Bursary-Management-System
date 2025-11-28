<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $constituency = $_POST['constituency'];
    $schoolidfile = NULL;

    if (isset($_FILES['schoolidfile']['name']) && $_FILES['schoolidfile']['name']) {
        $upload_dir = 'Uploads/';
        $schoolidfile = $upload_dir . basename($_FILES['schoolidfile']['name']);
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        move_uploaded_file($_FILES['schoolidfile']['tmp_name'], $schoolidfile);
    }

    $sql = "INSERT INTO students (username, password, firstname, lastname, email, constituency, schoolidfile) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss", $username, $password, $firstname, $lastname, $email, $constituency, $schoolidfile);
    
    if ($stmt->execute()) {
        $_SESSION['student_id'] = $conn->insert_id;
        header("Location: application.php");
        exit;
    } else {
        $error = "Registration failed: " . $conn->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Machakos County Bursary System</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
</head>
<body class="hold-transition skin-blue layout-top-nav">
<div class="container" style="margin-top: 30px;">
    <h2>Machakos County Bursary Registration</h2>
    <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <form method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="form-group">
            <label>First Name</label>
            <input type="text" name="firstname" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Last Name</label>
            <input type="text" name="lastname" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Constituency</label>
            <select name="constituency" class="form-control" required>
                <option value="Machakos Town">Machakos Town</option>
                <option value="Mavoko">Mavoko</option>
                <option value="Masinga">Masinga</option>
                <option value="Yatta">Yatta</option>
                <option value="Kangundo">Kangundo</option>
                <option value="Kathiani">Kathiani</option>
                <option value="Matungulu">Matungulu</option>
                <option value="Mwala">Mwala</option>
            </select>
        </div>
        <div class="form-group">
            <label>School ID File (Optional)</label>
            <input type="file" name="schoolidfile" accept=".pdf,.jpg,.jpeg,.png">
        </div>
        <button type="submit" class="btn btn-primary">Register</button>
        <a href="login.php" class="btn btn-link">Already registered? Login</a>
    </form>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</body>
</html>
<?php $conn->close(); ?>