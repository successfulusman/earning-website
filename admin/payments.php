<?php
$pageTitle = 'Manage Payments';
require_once '../includes/auth.php';
if (!isAdmin()) redirect('../dashboard.php');

if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $pid = (int)$_GET['id'];
    if (in_array($action, ['approve', 'reject'])) {
        $status = $action === 'approve' ? 'approved' : 'rejected';
        $stmt = $conn->prepare("UPDATE package_payments SET status = ?, processed_at = NOW() WHERE id = ? AND status = 'pending'");
        $stmt->bind_param("si", $status, $pid);
        $stmt->execute();

        if ($action === 'approve') {
            $stmt = $conn->prepare("SELECT * FROM package_payments WHERE id = ?");
            $stmt->bind_param("i", $pid);
            $stmt->execute();
            $payment = $stmt->get_result()->fetch_assoc();
            if ($payment) {
                $pkg = $conn->prepare("SELECT * FROM packages WHERE id = ?");
                $pkg->bind_param("i", $payment['package_id']);
                $pkg->execute();
                $pkgData = $pkg->get_result()->fetch_assoc();
                if ($pkgData) {
                    $startDate = date('Y-m-d');
                    $endDate = date('Y-m-d', strtotime("+{$pkgData['duration_days']} days"));
                    $checkExisting = $conn->prepare("SELECT id FROM user_packages WHERE user_id = ? AND package_id = ? AND status = 'active'");
                    $checkExisting->bind_param("ii", $payment['user_id'], $payment['package_id']);
                    $checkExisting->execute();
                    if ($checkExisting->get_result()->num_rows === 0) {
                        $up = $conn->prepare("INSERT INTO user_packages (user_id, package_id, start_date, end_date) VALUES (?, ?, ?, ?)");
                        $up->bind_param("iiis", $payment['user_id'], $payment['package_id'], $startDate, $endDate);
                        $up->execute();
                    }
                }
            }
        }

        if ($action === 'reject') {
            $stmt = $conn->prepare("SELECT * FROM package_payments WHERE id = ?");
            $stmt->bind_param("i", $pid);
            $stmt->execute();
            $payment = $stmt->get_result()->fetch_assoc();
            if ($payment) {
                $stmt = $conn->prepare("UPDATE user_packages SET status = 'expired' WHERE user_id = ? AND package_id = ? AND status = 'active'");
                $stmt->bind_param("ii", $payment['user_id'], $payment['package_id']);
                $stmt->execute();
            }
        }
        header("Location: payments.php");
        exit();
    }
}

$payments = $conn->query("SELECT pp.*, u.name, u.email, p.name as package_name, p.price FROM package_payments pp JOIN users u ON pp.user_id = u.id JOIN packages p ON pp.package_id = p.id ORDER BY pp.id DESC")->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Payments - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="index.php"><i class="fas fa-cog me-2"></i>Admin Panel</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php"><i class="fas fa-tachometer-alt me-1"></i>Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="users.php"><i class="fas fa-users me-1"></i>Users</a></li>
                    <li class="nav-item"><a class="nav-link" href="packages.php"><i class="fas fa-box me-1"></i>Packages</a></li>
                    <li class="nav-item"><a class="nav-link" href="withdrawals.php"><i class="fas fa-money-bill me-1"></i>Withdrawals</a></li>
                    <li class="nav-item"><a class="nav-link active" href="payments.php"><i class="fas fa-credit-card me-1"></i>Payments</a></li>
                    <li class="nav-item"><a class="nav-link" href="quiz.php"><i class="fas fa-question-circle me-1"></i>Quiz</a></li>
                    <li class="nav-item"><a class="nav-link" href="stats.php"><i class="fas fa-chart-bar me-1"></i>Stats</a></li>
                    <li class="nav-item"><a class="nav-link" href="chatbot.php"><i class="fas fa-robot me-1"></i>Chatbot</a></li>
                </ul>
                <ul class="navbar-nav"><li class="nav-item"><a class="nav-link text-danger" href="../logout.php"><i class="fas fa-sign-out-alt me-1"></i>Logout</a></li></ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <h4 class="fw-bold mb-4"><i class="fas fa-credit-card me-2"></i>Package Payments</h4>

        <div class="table-responsive">
            <table class="table table-hover table-bordered">
                <thead class="table-dark">
                    <tr><th>ID</th><th>User</th><th>Package</th><th>Amount</th><th>Method</th><th>Transaction ID</th><th>Screenshot</th><th>Status</th><th>Date</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($payments as $pp): ?>
                    <tr class="<?= $pp['status'] === 'pending' ? 'table-warning' : '' ?>">
                        <td><?= $pp['id'] ?></td>
                        <td><?= htmlspecialchars($pp['name']) ?><br><small><?= $pp['email'] ?></small></td>
                        <td><?= $pp['package_name'] ?></td>
                        <td>Rs. <?= number_format($pp['price']) ?></td>
                        <td><span class="badge bg-info"><?= ucfirst($pp['payment_method']) ?></span></td>
                        <td><code><?= htmlspecialchars($pp['transaction_id']) ?></code></td>
                        <td>
                            <?php if ($pp['screenshot']): ?>
                                <a href="../<?= $pp['screenshot'] ?>" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fas fa-image"></i> View</a>
                            <?php else: ?>
                                <span class="text-muted">N/A</span>
                            <?php endif; ?>
                        </td>
                        <td><span class="badge bg-<?= $pp['status'] === 'pending' ? 'warning' : ($pp['status'] === 'approved' ? 'success' : 'danger') ?>"><?= ucfirst($pp['status']) ?></span></td>
                        <td><?= date('d M Y', strtotime($pp['created_at'])) ?></td>
                        <td>
                            <?php if ($pp['status'] === 'pending'): ?>
                                <a href="payments.php?action=approve&id=<?= $pp['id'] ?>" class="btn btn-sm btn-success" onclick="return confirm('Approve this payment? Package will be activated!')"><i class="fas fa-check"></i> Approve</a>
                                <a href="payments.php?action=reject&id=<?= $pp['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Reject this payment?')"><i class="fas fa-times"></i> Reject</a>
                            <?php else: ?>
                                <span class="text-muted">Processed</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
