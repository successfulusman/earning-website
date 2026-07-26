<?php
$pageTitle = 'Site Stats';
require_once '../includes/auth.php';
if (!isAdmin()) redirect('../dashboard.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken()) {
        setFlash('error', 'Invalid request. Dobara try karein.');
        redirect('stats.php');
    }

    setSetting('total_users_display', sanitize($_POST['total_users']));
    setSetting('total_packages_display', sanitize($_POST['total_packages']));
    setSetting('total_paid_display', sanitize($_POST['total_paid']));
    setSetting('min_withdrawal', sanitize($_POST['min_withdrawal']));
    setSetting('signup_bonus', sanitize($_POST['signup_bonus']));
    setSetting('referral_commission_percent', sanitize($_POST['referral_commission_percent']));
    setSetting('site_name', sanitize($_POST['site_name']));

    if (!empty($_POST['admin_number']) && !empty($_POST['admin_name'])) {
        $stmt = $conn->prepare("UPDATE payment_details SET account_number = ?, account_name = ? WHERE is_active = 1");
        $adminNumber = sanitize($_POST['admin_number']);
        $adminName = sanitize($_POST['admin_name']);
        $stmt->bind_param("ss", $adminNumber, $adminName);
        $stmt->execute();
    }

    setFlash('success', 'Settings updated!');
    redirect('stats.php');
}

$settings = [];
$result = $conn->query("SELECT * FROM site_settings");
while ($row = $result->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
$payment = $conn->query("SELECT * FROM payment_details WHERE is_active = 1 LIMIT 1")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site Settings - Admin</title>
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
                    <li class="nav-item"><a class="nav-link" href="payments.php"><i class="fas fa-credit-card me-1"></i>Payments</a></li>
                    <li class="nav-item"><a class="nav-link" href="quiz.php"><i class="fas fa-question-circle me-1"></i>Quiz</a></li>
                    <li class="nav-item"><a class="nav-link active" href="stats.php"><i class="fas fa-chart-bar me-1"></i>Stats</a></li>
                    <li class="nav-item"><a class="nav-link" href="chatbot.php"><i class="fas fa-robot me-1"></i>Chatbot</a></li>
                </ul>
                <ul class="navbar-nav"><li class="nav-item"><a class="nav-link text-danger" href="../logout.php"><i class="fas fa-sign-out-alt me-1"></i>Logout</a></li></ul>
            </div>
        </div>
    </nav>

    <?php $flash = getFlash(); if ($flash): ?>
    <div class="container mt-3">
        <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : $flash['type'] ?> alert-dismissible fade show">
            <?= htmlspecialchars($flash['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
    <?php endif; ?>

    <div class="container-fluid py-4">
        <h4 class="fw-bold mb-4"><i class="fas fa-cogs me-2"></i>Site Settings</h4>

        <form method="POST">
            <?= csrfField() ?>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card border-0 shadow">
                        <div class="card-header bg-primary text-white"><h6 class="mb-0">Homepage Stats</h6></div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Site Name</label>
                                <input type="text" name="site_name" class="form-control" value="<?= htmlspecialchars($settings['site_name'] ?? '') ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Total Users Display</label>
                                <input type="text" name="total_users" class="form-control" value="<?= htmlspecialchars($settings['total_users_display'] ?? '') ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Total Packages Display</label>
                                <input type="text" name="total_packages" class="form-control" value="<?= htmlspecialchars($settings['total_packages_display'] ?? '') ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Total Paid Out Display</label>
                                <input type="text" name="total_paid" class="form-control" value="<?= htmlspecialchars($settings['total_paid_display'] ?? '') ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-4">
                    <div class="card border-0 shadow">
                        <div class="card-header bg-success text-white"><h6 class="mb-0">Rules Settings</h6></div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Min Withdrawal (Rs.)</label>
                                <input type="number" name="min_withdrawal" class="form-control" value="<?= htmlspecialchars($settings['min_withdrawal'] ?? '60') ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Signup Bonus (Rs.)</label>
                                <input type="number" name="signup_bonus" class="form-control" value="<?= htmlspecialchars($settings['signup_bonus'] ?? '15') ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Referral Commission (%)</label>
                                <input type="number" name="referral_commission_percent" class="form-control" value="<?= htmlspecialchars($settings['referral_commission_percent'] ?? '40') ?>">
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow mt-3">
                        <div class="card-header bg-warning text-dark"><h6 class="mb-0">Payment Numbers</h6></div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">EasyPaisa/JazzCash Number</label>
                                <input type="text" name="admin_number" class="form-control" value="<?= htmlspecialchars($payment['account_number'] ?? '') ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Account Name</label>
                                <input type="text" name="admin_name" class="form-control" value="<?= htmlspecialchars($payment['account_name'] ?? '') ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-primary btn-lg px-5"><i class="fas fa-save me-2"></i>Save All Settings</button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
