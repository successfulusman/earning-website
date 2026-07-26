<?php
$pageTitle = 'Manage Chatbot FAQ';
require_once '../includes/auth.php';
if (!isAdmin()) redirect('../dashboard.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken()) {
        setFlash('error', 'Invalid request. Dobara try karein.');
        redirect('chatbot.php');
    }

    if (isset($_POST['add_faq'])) {
        $question = sanitize($_POST['question']);
        $answer = sanitize($_POST['answer']);
        if (!empty($question) && !empty($answer)) {
            $stmt = $conn->prepare("INSERT INTO chatbot_faq (question, answer) VALUES (?, ?)");
            $stmt->bind_param("ss", $question, $answer);
            $stmt->execute();
            setFlash('success', 'FAQ add ho gaya!');
        }
    }
    redirect('chatbot.php');
}

if (isset($_GET['delete'])) {
    $fid = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM chatbot_faq WHERE id = ?");
    $stmt->bind_param("i", $fid);
    $stmt->execute();
    redirect('chatbot.php');
}

if (isset($_GET['toggle'])) {
    $fid = (int)$_GET['toggle'];
    $stmt = $conn->prepare("UPDATE chatbot_faq SET is_active = NOT is_active WHERE id = ?");
    $stmt->bind_param("i", $fid);
    $stmt->execute();
    redirect('chatbot.php');
}

$faqs = $conn->query("SELECT * FROM chatbot_faq ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Chatbot - Admin</title>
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
                    <li class="nav-item"><a class="nav-link" href="stats.php"><i class="fas fa-chart-bar me-1"></i>Stats</a></li>
                    <li class="nav-item"><a class="nav-link active" href="chatbot.php"><i class="fas fa-robot me-1"></i>Chatbot</a></li>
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
        <div class="row">
            <!-- Add FAQ -->
            <div class="col-md-5 mb-4">
                <div class="card border-0 shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Add FAQ</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <?= csrfField() ?>
                            <input type="hidden" name="add_faq" value="1">
                            <div class="mb-3">
                                <label class="form-label">Question</label>
                                <input type="text" name="question" class="form-control" placeholder="e.g. Package kaise activate karein?" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Answer</label>
                                <textarea name="answer" class="form-control" rows="4" placeholder="Answer yahan likhein..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100"><i class="fas fa-save me-2"></i>Add FAQ</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- FAQ List -->
            <div class="col-md-7 mb-4">
                <div class="card border-0 shadow">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0"><i class="fas fa-list me-2"></i>All FAQs (<?= count($faqs) ?>)</h5>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm table-hover mb-0">
                            <thead><tr><th>Question</th><th>Answer</th><th>Status</th><th>Actions</th></tr></thead>
                            <tbody>
                                <?php foreach ($faqs as $faq): ?>
                                <tr class="<?= $faq['is_active'] ? '' : 'table-secondary' ?>">
                                    <td><strong><?= htmlspecialchars($faq['question']) ?></strong></td>
                                    <td><?= htmlspecialchars(substr($faq['answer'], 0, 60)) ?>...</td>
                                    <td><span class="badge bg-<?= $faq['is_active'] ? 'success' : 'secondary' ?>"><?= $faq['is_active'] ? 'Active' : 'Inactive' ?></span></td>
                                    <td>
                                        <a href="chatbot.php?toggle=<?= $faq['id'] ?>" class="btn btn-sm btn-outline-<?= $faq['is_active'] ? 'warning' : 'success' ?>"><i class="fas fa-<?= $faq['is_active'] ? 'eye-slash' : 'eye' ?>"></i></a>
                                        <a href="chatbot.php?delete=<?= $faq['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this FAQ?')"><i class="fas fa-trash"></i></a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
