<?php
$pageTitle = 'Admin Dashboard';
require_once '../includes/auth.php';

if (!isAdmin()) redirect('../dashboard.php');

$totalUsers = $conn->query("SELECT COUNT(*) as cnt FROM users WHERE is_admin = 0")->fetch_assoc()['cnt'];
$totalPackages = $conn->query("SELECT COUNT(*) as cnt FROM user_packages WHERE status = 'active'")->fetch_assoc()['cnt'];
$pendingWithdrawals = $conn->query("SELECT COUNT(*) as cnt FROM withdrawals WHERE status = 'pending'")->fetch_assoc()['cnt'];
$pendingPayments = $conn->query("SELECT COUNT(*) as cnt FROM package_payments WHERE status = 'pending'")->fetch_assoc()['cnt'];
$todayQuiz = getTodayQuiz();
$recentWithdrawals = $conn->query("SELECT w.*, u.name FROM withdrawals w JOIN users u ON w.user_id = u.id ORDER BY w.id DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
$recentPayments = $conn->query("SELECT pp.*, u.name, p.name as package_name FROM package_payments pp JOIN users u ON pp.user_id = u.id JOIN packages p ON pp.package_id = p.id ORDER BY pp.id DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - <?= getSetting('site_name') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="index.php"><i class="fas fa-cog me-2"></i>Admin Panel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="adminNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link active" href="index.php"><i class="fas fa-tachometer-alt me-1"></i>Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="users.php"><i class="fas fa-users me-1"></i>Users</a></li>
                    <li class="nav-item"><a class="nav-link" href="packages.php"><i class="fas fa-box me-1"></i>Packages</a></li>
                    <li class="nav-item"><a class="nav-link" href="withdrawals.php"><i class="fas fa-money-bill me-1"></i>Withdrawals <span class="badge bg-danger"><?= $pendingWithdrawals ?></span></a></li>
                    <li class="nav-item"><a class="nav-link" href="payments.php"><i class="fas fa-credit-card me-1"></i>Payments <span class="badge bg-warning text-dark"><?= $pendingPayments ?></span></a></li>
                    <li class="nav-item"><a class="nav-link" href="quiz.php"><i class="fas fa-question-circle me-1"></i>Quiz</a></li>
                    <li class="nav-item"><a class="nav-link" href="stats.php"><i class="fas fa-chart-bar me-1"></i>Stats</a></li>
                    <li class="nav-item"><a class="nav-link" href="chatbot.php"><i class="fas fa-robot me-1"></i>Chatbot</a></li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link text-danger" href="../logout.php"><i class="fas fa-sign-out-alt me-1"></i>Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <h4 class="fw-bold mb-4"><i class="fas fa-tachometer-alt me-2"></i>Admin Dashboard</h4>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card bg-primary text-white border-0 shadow">
                    <div class="card-body text-center">
                        <i class="fas fa-users fa-2x mb-2"></i>
                        <h6>Total Users</h6>
                        <h3 class="fw-bold"><?= $totalUsers ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card bg-success text-white border-0 shadow">
                    <div class="card-body text-center">
                        <i class="fas fa-box fa-2x mb-2"></i>
                        <h6>Active Packages</h6>
                        <h3 class="fw-bold"><?= $totalPackages ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card bg-warning text-dark border-0 shadow">
                    <div class="card-body text-center">
                        <i class="fas fa-money-bill fa-2x mb-2"></i>
                        <h6>Pending Withdrawals</h6>
                        <h3 class="fw-bold"><?= $pendingWithdrawals ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card bg-danger text-white border-0 shadow">
                    <div class="card-body text-center">
                        <i class="fas fa-credit-card fa-2x mb-2"></i>
                        <h6>Pending Payments</h6>
                        <h3 class="fw-bold"><?= $pendingPayments ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Today's Quiz -->
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5><i class="fas fa-question-circle me-2"></i>Today's Quiz</h5>
                        <?php if ($todayQuiz): ?>
                            <p>Question: <strong><?= htmlspecialchars($todayQuiz['question']) ?></strong></p>
                            <p>Answer: <strong class="text-success"><?= $todayQuiz['answer'] ?></strong></p>
                        <?php else: ?>
                            <p class="text-danger">Aaj ka question set nahi hua! <a href="quiz.php">Abhi set karein</a></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Recent Withdrawals -->
            <div class="col-md-6 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-dark text-white">
                        <h6 class="mb-0"><i class="fas fa-money-bill me-2"></i>Recent Withdrawals</h6>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm table-hover mb-0">
                            <thead><tr><th>User</th><th>Amount</th><th>Status</th></tr></thead>
                            <tbody>
                                <?php foreach ($recentWithdrawals as $w): ?>
                                <tr>
                                    <td><?= htmlspecialchars($w['name']) ?></td>
                                    <td>Rs. <?= number_format($w['amount']) ?></td>
                                    <td><span class="badge bg-<?= $w['status'] === 'pending' ? 'warning' : ($w['status'] === 'approved' ? 'success' : 'danger') ?>"><?= ucfirst($w['status']) ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer text-center">
                        <a href="withdrawals.php" class="btn btn-sm btn-outline-dark">View All</a>
                    </div>
                </div>
            </div>

            <!-- Recent Payments -->
            <div class="col-md-6 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-dark text-white">
                        <h6 class="mb-0"><i class="fas fa-credit-card me-2"></i>Recent Package Payments</h6>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm table-hover mb-0">
                            <thead><tr><th>User</th><th>Package</th><th>Status</th></tr></thead>
                            <tbody>
                                <?php foreach ($recentPayments as $pp): ?>
                                <tr>
                                    <td><?= htmlspecialchars($pp['name']) ?></td>
                                    <td><?= $pp['package_name'] ?></td>
                                    <td><span class="badge bg-<?= $pp['status'] === 'pending' ? 'warning' : ($pp['status'] === 'approved' ? 'success' : 'danger') ?>"><?= ucfirst($pp['status']) ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer text-center">
                        <a href="payments.php" class="btn btn-sm btn-outline-dark">View All</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
