<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Handle bankslip upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['bankslip'])) {
    $application_id = $_POST['application_id'];
    $upload_dir = 'Uploads/';
    $upload_file = $upload_dir . basename($_FILES['bankslip']['name']);
    $file_type = strtolower(pathinfo($upload_file, PATHINFO_EXTENSION));
    $allowed_types = ['pdf', 'jpg', 'jpeg', 'png'];

    if (in_array($file_type, $allowed_types)) {
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        if (move_uploaded_file($_FILES['bankslip']['tmp_name'], $upload_file)) {
            $sql = "INSERT INTO bankslips (application_id, file_path, upload_date) VALUES (?, ?, NOW())";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("is", $application_id, $upload_file);
            $upload_message = $stmt->execute() ? "Bankslip uploaded successfully!" : "Error: " . $conn->error;
            $stmt->close();
        } else {
            $upload_message = "Error uploading bankslip.";
        }
    } else {
        $upload_message = "Invalid file type. Only PDF, JPG, JPEG, PNG allowed.";
    }
}

// Fetch applications
$sql = "SELECT application_id, bursary_name, constituency, status, amount FROM applications WHERE student_id = ? ORDER BY application_id DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$app_result = $stmt->get_result();

// Fetch messages
$sql = "SELECT m.message, m.sent_at, a.firstname FROM messages m JOIN admins a ON m.sender_id = a.admin_id WHERE m.recipient_id = ? ORDER BY m.sent_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$msg_result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Inbox - Machakos County Bursary System</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/style.css">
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
                    <li><a href="application.php">APPLICATION</a></li>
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
    <h2>Your Machakos County Bursary Applications</h2>
    <?php if (isset($upload_message)) echo "<div class='alert alert-" . (strpos($upload_message, 'successfully') !== false ? 'success' : 'danger') . "'>$upload_message</div>"; ?>
    <?php if ($app_result->num_rows > 0): ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Bursary Name</th>
                    <th>Constituency</th>
                    <th>Status</th>
                    <th>Amount (KSh)</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $app_result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['bursary_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['constituency']); ?></td>
                        <td class="status-<?php echo strtolower($row['status']); ?>"><?php echo htmlspecialchars($row['status']); ?></td>
                        <td><?php echo number_format($row['amount'], 2); ?></td>
                        <td>
                            <?php if ($row['status'] == 'Accepted'): ?>
                                <?php
                                $sql = "SELECT * FROM bankslips WHERE application_id = ?";
                                $check_stmt = $conn->prepare($sql);
                                $check_stmt->bind_param("i", $row['application_id']);
                                $check_stmt->execute();
                                $check_result = $check_stmt->get_result();
                                if ($check_result->num_rows == 0): ?>
                                    <form method="post" enctype="multipart/form-data">
                                        <input type="hidden" name="application_id" value="<?php echo $row['application_id']; ?>">
                                        <input type="file" name="bankslip" accept=".pdf,.jpg,.jpeg,.png" required>
                                        <button type="submit" class="upload-btn">Upload Bankslip</button>
                                    </form>
                                <?php else: ?>
                                    <span class="text-muted">Bankslip uploaded</span>
                                <?php endif; $check_stmt->close(); ?>
                            <?php else: ?>
                                <span class="text-muted">No action required</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info">No applications found.</div>
    <?php endif; ?>
    <h2>Inbox - Messages from Machakos County Admin</h2>
    <?php if ($msg_result->num_rows > 0): ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>From</th>
                    <th>Message</th>
                    <th>Sent At</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $msg_result->fetch_assoc()): ?>
                    <tr>
                        <td>Admin (<?php echo htmlspecialchars($row['firstname']); ?>)</td>
                        <td><?php echo nl2br(htmlspecialchars($row['message'])); ?></td>
                        <td><?php echo htmlspecialchars($row['sent_at']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info">No messages found.</div>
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