<?php
$pageTitle = 'Manage Users';
require_once '../includes/auth.php';
if (!isAdmin()) redirect('../dashboard.php');

if (isset($_GET['toggle'])) {
    $uid = (int)$_GET['toggle'];
    $stmt = $conn->prepare("UPDATE users SET is_blocked = NOT is_blocked WHERE id = ? AND is_admin = 0");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    header("Location: users.php");
    exit();
}

$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
if ($search) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE is_admin = 0 AND (name LIKE ? OR email LIKE ? OR referral_code LIKE ?) ORDER BY id DESC");
    $like = "%$search%";
    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();
    $users = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
} else {
    $users = $conn->query("SELECT * FROM users WHERE is_admin = 0 ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin</title>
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
                    <li class="nav-item"><a class="nav-link active" href="users.php"><i class="fas fa-users me-1"></i>Users</a></li>
                    <li class="nav-item"><a class="nav-link" href="packages.php"><i class="fas fa-box me-1"></i>Packages</a></li>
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

    <div class="container-fluid py-4">
        <h4 class="fw-bold mb-4"><i class="fas fa-users me-2"></i>Manage Users (<?= count($users) ?>)</h4>

        <form class="row mb-3" method="GET">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Search name, email, referral code..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary"><i class="fas fa-search me-1"></i>Search</button>
                <a href="users.php" class="btn btn-secondary">Clear</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover table-bordered">
                <thead class="table-dark">
                    <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Balance</th><th>Referral Code</th><th>Referrals</th><th>Joined</th><th>Status</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr class="<?= $u['is_blocked'] ? 'table-danger' : '' ?>">
                        <td><?= $u['id'] ?></td>
                        <td><strong><?= htmlspecialchars($u['name']) ?></strong></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td><?= $u['phone'] ?></td>
                        <td>Rs. <?= number_format($u['balance'], 2) ?></td>
                        <td><code><?= $u['referral_code'] ?></code></td>
                        <td><?= $u['total_referrals'] ?></td>
                        <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                        <td><span class="badge bg-<?= $u['is_blocked'] ? 'danger' : 'success' ?>"><?= $u['is_blocked'] ? 'Blocked' : 'Active' ?></span></td>
                        <td>
                            <a href="users.php?toggle=<?= $u['id'] ?>" class="btn btn-sm btn-<?= $u['is_blocked'] ? 'success' : 'warning' ?>" onclick="return confirm('Are you sure?')">
                                <i class="fas fa-<?= $u['is_blocked'] ? 'unlock' : 'lock' ?>"></i>
                            </a>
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
