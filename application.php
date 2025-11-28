<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Get student's constituency
$sql = "SELECT constituency FROM students WHERE student_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$constituency = $student['constituency'];
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $bursary_name = $_POST['bursary_name'];

    $sql = "INSERT INTO applications (student_id, bursary_name, constituency) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iss", $user_id, $bursary_name, $constituency);
    
    if ($stmt->execute()) {
        $success = "Application submitted successfully!";
    } else {
        $error = "Application failed: " . $conn->error;
    }
    $stmt->close();
}

$sql = "SELECT application_id, bursary_name, constituency, status, amount FROM applications WHERE student_id = ? ORDER BY application_id DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Apply for Bursary - Machakos County</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body class="hold-transition skin-blue layout-top-nav">
<header class="main-header">
    <nav class="navbar navbar-static-top">
        <div class="container">
            <div class="navbar-header">
                <a href="index.php" class="navbar-brand"><b>Machakos County Bursary System</b></a>
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse">
                    <i class="fa fa-bars"></i>
                </button>
            </div>
            <div class="collapse navbar-collapse pull-left" id="navbar-collapse">
                <ul class="nav navbar-nav">
                    <li><a href="index.php">HOME</a></li>
                    <li><a href="inbox.php">INBOX</a></li>
                </ul>
            </div>
            <div class="navbar-custom-menu">
                <ul class="nav navbar-nav">
                    <li><a href="logout.php"><i class="fa fa-sign-out"></i> LOGOUT</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>
<div class="container" style="margin-top: 30px;">
    <h2>Apply for Machakos County Bursary</h2>
    <?php if (isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
    <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <form method="post">
        <div class="form-group">
            <label>Bursary Name (e.g., Machakos County Education Fund)</label>
            <input type="text" name="bursary_name" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Constituency</label>
            <input type="text" class="form-control" value="<?php echo htmlspecialchars($constituency); ?>" readonly>
        </div>
        <button type="submit" class="btn btn-primary">Apply</button>
    </form>
    <h3>Your Applications</h3>
    <?php if ($result->num_rows > 0): ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Application ID</th>
                    <th>Bursary Name</th>
                    <th>Constituency</th>
                    <th>Status</th>
                    <th>Amount (KSh)</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['application_id']); ?></td>
                        <td><?php echo htmlspecialchars($row['bursary_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['constituency']); ?></td>
                        <td><?php echo htmlspecialchars($row['status']); ?></td>
                        <td><?php echo number_format($row['amount'], 2); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info">No applications found.</div>
    <?php endif; ?>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>