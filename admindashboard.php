<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $application_id = $_POST['application_id'];
    $status = $_POST['status'];
    $amount = $_POST['amount'];

    $sql = "UPDATE applications SET status = ?, amount = ? WHERE application_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sdi", $status, $amount, $application_id);
    $stmt->execute();
    $stmt->close();
}

$sql = "SELECT a.application_id, a.bursary_name, a.constituency, a.status, a.amount, s.firstname, s.lastname FROM applications a JOIN students s ON a.student_id = s.student_id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Machakos County</title>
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
                    <li><a href="admin_message.php">SEND MESSAGE</a></li>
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
    <h2>Manage Machakos County Bursary Applications</h2>
    <?php if ($result->num_rows > 0): ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Bursary Name</th>
                    <th>Constituency</th>
                    <th>Status</th>
                    <th>Amount (KSh)</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['firstname'] . ' ' . $row['lastname']); ?></td>
                        <td><?php echo htmlspecialchars($row['bursary_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['constituency']); ?></td>
                        <td><?php echo htmlspecialchars($row['status']); ?></td>
                        <td><?php echo number_format($row['amount'], 2); ?></td>
                        <td>
                            <form method="post">
                                <input type="hidden" name="application_id" value="<?php echo $row['application_id']; ?>">
                                <select name="status" class="form-control" style="display: inline; width: auto;">
                                    <option value="Pending" <?php echo $row['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="Accepted" <?php echo $row['status'] == 'Accepted' ? 'selected' : ''; ?>>Accepted</option>
                                    <option value="Rejected" <?php echo $row['status'] == 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
                                </select>
                                <input type="number" name="amount" value="<?php echo $row['amount']; ?>" class="form-control" style="display: inline; width: auto;" step="0.01">
                                <button type="submit" class="btn btn-primary">Update</button>
                            </form>
                        </td>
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
<?php $conn->close(); ?>