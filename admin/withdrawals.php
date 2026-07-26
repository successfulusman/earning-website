<?php
$pageTitle = 'Manage Withdrawals';
require_once '../includes/auth.php';
if (!isAdmin()) redirect('../dashboard.php');

if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $wid = (int)$_GET['id'];
    if (in_array($action, ['approve', 'reject'])) {
        $status = $action === 'approve' ? 'approved' : 'rejected';
        $stmt = $conn->prepare("UPDATE withdrawals SET status = ?, processed_at = NOW() WHERE id = ? AND status = 'pending'");
        $stmt->bind_param("si", $status, $wid);
        $stmt->execute();
        header("Location: withdrawals.php");
        exit();
    }
}

$withdrawals = getWithdrawals();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Withdrawals - Admin</title>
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
                    <li class="nav-item"><a class="nav-link active" href="withdrawals.php"><i class="fas fa-money-bill me-1"></i>Withdrawals</a></li>
                    <li class="nav-item"><a class="nav-link" href="payments.php"><i class="fas fa-credit-card me-1"></i>Payments</a></li>
                    <li class="nav-item"><a class="nav-link" href="quiz.php"><i class="fas fa-question-circle me-1"></i>Quiz</a></li>
                    <li class="nav-item"><a class="nav-link" href="stats.php"><i class="fas fa-chart-bar me-1"></i>Stats</a></li>
                    <li class="nav-item"><a class="nav-link" href="chatbot.php"><i class="fas fa-robot me-1"></i>Chatbot</a></li>
                </ul>
                <ul class="navbar-nav"><li class="nav-item"><a class="nav-link text-danger" href="../logout.php"><i class="fas fa-sign-out-alt me-1"></i>Logout</a></li></ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <h4 class="fw-bold mb-4"><i class="fas fa-money-bill-wave me-2"></i>Withdrawal Requests</h4>

        <div class="table-responsive">
            <table class="table table-hover table-bordered">
                <thead class="table-dark">
                    <tr><th>ID</th><th>User</th><th>Amount</th><th>Method</th><th>Account</th><th>Status</th><th>Date</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($withdrawals as $w): ?>
                    <tr class="<?= $w['status'] === 'pending' ? 'table-warning' : '' ?>">
                        <td><?= $w['id'] ?></td>
                        <td><strong><?= htmlspecialchars($w['name']) ?></strong><br><small><?= $w['email'] ?></small></td>
                        <td class="fw-bold">Rs. <?= number_format($w['amount'], 2) ?></td>
                        <td><span class="badge bg-info"><?= ucfirst($w['payment_method']) ?></span></td>
                        <td><code><?= htmlspecialchars($w['account_number']) ?></code></td>
                        <td><span class="badge bg-<?= $w['status'] === 'pending' ? 'warning' : ($w['status'] === 'approved' ? 'success' : 'danger') ?>"><?= ucfirst($w['status']) ?></span></td>
                        <td><?= date('d M Y', strtotime($w['created_at'])) ?></td>
                        <td>
                            <?php if ($w['status'] === 'pending'): ?>
                                <a href="withdrawals.php?action=approve&id=<?= $w['id'] ?>" class="btn btn-sm btn-success" onclick="return confirm('Approve this withdrawal? You will send Rs. <?= $w['amount'] ?> to <?= $w['account_number'] ?>')"><i class="fas fa-check"></i> Approve</a>
                                <a href="withdrawals.php?action=reject&id=<?= $w['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Reject this withdrawal?')"><i class="fas fa-times"></i></a>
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
