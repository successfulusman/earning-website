<?php
$pageTitle = 'Manage Packages';
require_once '../includes/auth.php';
if (!isAdmin()) redirect('../dashboard.php');

if (isset($_GET['toggle'])) {
    $pid = (int)$_GET['toggle'];
    $stmt = $conn->prepare("UPDATE packages SET is_active = NOT is_active WHERE id = ?");
    $stmt->bind_param("i", $pid);
    $stmt->execute();
    redirect('packages.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_package'])) {
    if (!verifyCsrfToken()) {
        setFlash('error', 'Invalid request. Dobara try karein.');
        redirect('packages.php');
    }

    $pid = (int)$_POST['package_id'];
    $dailyEarning = (float)$_POST['daily_earning'];
    $stmt = $conn->prepare("UPDATE packages SET daily_earning = ? WHERE id = ?");
    $stmt->bind_param("di", $dailyEarning, $pid);
    $stmt->execute();
    setFlash('success', 'Package updated!');
    redirect('packages.php');
}

$packages = getAllPackages();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Packages - Admin</title>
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
                    <li class="nav-item"><a class="nav-link active" href="packages.php"><i class="fas fa-box me-1"></i>Packages</a></li>
                    <li class="nav-item"><a class="nav-link" href="withdrawals.php"><i class="fas fa-money-bill me-1"></i>Withdrawals</a></li>
                    <li class="nav-item"><a class="nav-link" href="payments.php"><i class="fas fa-credit-card me-1"></i>Payments</a></li>
                    <li class="nav-item"><a class="nav-link" href="quiz.php"><i class="fas fa-question-circle me-1"></i>Quiz</a></li>
                    <li class="nav-item"><a class="nav-link" href="stats.php"><i class="fas fa-chart-bar me-1"></i>Stats</a></li>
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
        <h4 class="fw-bold mb-4"><i class="fas fa-box me-2"></i>Manage Packages</h4>

        <div class="row">
            <?php foreach ($packages as $pkg): ?>
            <div class="col-lg-4 mb-4">
                <div class="card border-0 shadow <?= $pkg['is_active'] ? 'border-success border-2' : 'border-danger border-2' ?>">
                    <div class="card-header <?= $pkg['is_active'] ? 'bg-success' : 'bg-danger' ?> text-white text-center">
                        <h5 class="mb-0"><?= $pkg['name'] ?></h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Price:</strong> Rs. <?= number_format($pkg['price']) ?></p>
                        <p><strong>Duration:</strong> <?= $pkg['duration_days'] ?> din</p>
                        <p><strong>Profit Limit:</strong> Rs. <?= number_format($pkg['profit_limit']) ?></p>

                        <form method="POST" class="mb-3">
                            <?= csrfField() ?>
                            <input type="hidden" name="update_package" value="1">
                            <input type="hidden" name="package_id" value="<?= $pkg['id'] ?>">
                            <div class="input-group">
                                <span class="input-group-text">Daily: Rs.</span>
                                <input type="number" name="daily_earning" class="form-control" value="<?= $pkg['daily_earning'] ?>" step="0.01" required>
                                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i></button>
                            </div>
                        </form>

                        <div class="d-flex justify-content-between">
                            <span class="badge bg-<?= $pkg['is_active'] ? 'success' : 'danger' ?>"><?= $pkg['is_active'] ? 'Active' : 'Inactive' ?></span>
                            <a href="packages.php?toggle=<?= $pkg['id'] ?>" class="btn btn-sm btn-<?= $pkg['is_active'] ? 'outline-danger' : 'outline-success' ?>" onclick="return confirm('Toggle this package?')">
                                <i class="fas fa-<?= $pkg['is_active'] ? 'eye-slash' : 'eye' ?>"></i> <?= $pkg['is_active'] ? 'Deactivate' : 'Activate' ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
