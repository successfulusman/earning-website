<?php
$pageTitle = 'Quiz Stats';
require_once '../includes/auth.php';
if (!isAdmin()) redirect('../dashboard.php');

if (isset($_GET['delete'])) {
    $did = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM daily_quiz WHERE id = ?");
    $stmt->bind_param("i", $did);
    $stmt->execute();
    redirect('quiz.php');
}

$quizzes = $conn->query("SELECT dq.*, (SELECT COUNT(*) FROM quiz_attempts qa WHERE qa.question_id = dq.id) as attempts, (SELECT COUNT(*) FROM quiz_attempts qa WHERE qa.question_id = dq.id AND qa.is_correct = 1) as correct FROM daily_quiz dq ORDER BY quiz_date DESC LIMIT 30")->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Stats - Admin</title>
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
                    <li class="nav-item"><a class="nav-link active" href="quiz.php"><i class="fas fa-question-circle me-1"></i>Quiz</a></li>
                    <li class="nav-item"><a class="nav-link" href="stats.php"><i class="fas fa-chart-bar me-1"></i>Stats</a></li>
                    <li class="nav-item"><a class="nav-link" href="chatbot.php"><i class="fas fa-robot me-1"></i>Chatbot</a></li>
                </ul>
                <ul class="navbar-nav"><li class="nav-item"><a class="nav-link text-danger" href="../logout.php"><i class="fas fa-sign-out-alt me-1"></i>Logout</a></li></ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <h4 class="fw-bold mb-4"><i class="fas fa-question-circle me-2"></i>Quiz History (Auto-Generated)</h4>

        <div class="alert alert-info mb-4">
            <i class="fas fa-info-circle me-2"></i>
            Questions automatically generate hote hain. Admin ko manually set karne ki zaroorat nahi.
        </div>

        <div class="card border-0 shadow">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="table-dark">
                            <tr><th>Date</th><th>Question</th><th>Answer</th><th>Attempts</th><th>Correct</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($quizzes as $q): ?>
                            <tr>
                                <td><?= date('d M Y', strtotime($q['quiz_date'])) ?></td>
                                <td><?= htmlspecialchars($q['question']) ?></td>
                                <td class="text-success fw-bold"><?= $q['answer'] ?></td>
                                <td><?= $q['attempts'] ?></td>
                                <td><?= $q['correct'] ?></td>
                                <td>
                                    <a href="quiz.php?delete=<?= $q['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this quiz?')"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
