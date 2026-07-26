<?php
require_once 'includes/auth.php';
$pageTitle = t('daily_quiz');

$todayQuiz = getTodayQuiz();
$activePackage = getActivePackage($user['id']);

if (!$activePackage) {
    $hasQuizDone = hasQuizToday($user['id']);
    $result = null;

    require_once 'includes/header.php';
    ?>
    <section class="py-4">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card border-0 shadow">
                        <div class="card-header bg-warning text-dark text-center py-3">
                            <h4 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i><?= t('no_active_package_quiz') ?></h4>
                        </div>
                        <div class="card-body p-5 text-center">
                            <div class="display-1 text-warning mb-3"><i class="fas fa-box-open"></i></div>
                            <h4><?= t('no_active_package_quiz') ?></h4>
                            <p class="text-muted"><?= t('no_active_package_desc') ?></p>
                            <a href="packages.php" class="btn btn-primary btn-lg mt-3"><i class="fas fa-shopping-cart me-2"></i><?= t('buy_package') ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php
    require_once 'includes/footer.php';
    exit();
}

if (!$todayQuiz) {
    $operators = ['+', '-', '*'];
    $operator = $operators[array_rand($operators)];

    if ($operator === '*') {
        $a = rand(2, 12);
        $b = rand(2, 12);
    } elseif ($operator === '-') {
        $a = rand(10, 50);
        $b = rand(1, $a);
    } else {
        $a = rand(5, 50);
        $b = rand(5, 50);
    }

    $question = "$a $operator $b = ?";
    $answer = (string) eval("return $a $operator $b;");
    $today = date('Y-m-d');

    $stmt = $conn->prepare("INSERT INTO daily_quiz (question, answer, quiz_date) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $question, $answer, $today);
    $stmt->execute();

    $todayQuiz = getTodayQuiz();
}

$hasQuizDone = hasQuizToday($user['id']);
$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $todayQuiz && !$hasQuizDone) {
    if (!verifyCsrfToken()) {
        setFlash('error', 'Invalid request. Dobara try karein.');
        redirect('quiz.php');
    }

    $userAnswer = trim($_POST['answer']);
    $isCorrect = ($userAnswer == $todayQuiz['answer']) ? 1 : 0;
    $earningPercent = $isCorrect ? 100 : 50;

    $today = date('Y-m-d');
    $stmt = $conn->prepare("INSERT INTO quiz_attempts (user_id, question_id, user_answer, is_correct, attempt_date) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iisis", $user['id'], $todayQuiz['id'], $userAnswer, $isCorrect, $today);
    $stmt->execute();

    $stmt = $conn->prepare("UPDATE users SET quiz_completed_today = 1, last_quiz_date = ? WHERE id = ?");
    $stmt->bind_param("si", $today, $user['id']);
    $stmt->execute();

    $activePackage = getActivePackage($user['id']);
    $earnedAmount = 0;
    if ($activePackage) {
        $earnedAmount = $activePackage['daily_earning'] * ($earningPercent / 100);

        if ($earnedAmount > 0) {
            $newTotal = $activePackage['total_earned'] + $earnedAmount;
            if ($newTotal >= $activePackage['profit_limit']) {
                $uStmt = $conn->prepare("UPDATE user_packages SET total_earned = ?, status = 'completed' WHERE id = ?");
                $uStmt->bind_param("di", $activePackage['profit_limit'], $activePackage['id']);
                $uStmt->execute();
                $earnedAmount = $activePackage['profit_limit'] - $activePackage['total_earned'];
            } else {
                $uStmt = $conn->prepare("UPDATE user_packages SET total_earned = ? WHERE id = ?");
                $uStmt->bind_param("di", $newTotal, $activePackage['id']);
                $uStmt->execute();
            }

            if ($earnedAmount > 0) {
                updateBalance($user['id'], $earnedAmount);
                addTransaction($user['id'], 'package_earning', $earnedAmount, "Daily earning from quiz ({$activePackage['name']})");
            }
        }
    }

    $result = [
        'is_correct' => $isCorrect,
        'correct_answer' => $todayQuiz['answer'],
        'earning_percent' => $earningPercent,
        'earned_amount' => $earnedAmount
    ];
}

require_once 'includes/header.php';
?>

<section class="py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow">
                    <div class="card-header bg-primary text-white text-center py-3">
                        <h4 class="mb-0"><i class="fas fa-brain me-2"></i><?= t('maths_question') ?></h4>
                        <small><?= date('d M Y') ?></small>
                    </div>
                    <div class="card-body p-5">
                        <?php if ($result): ?>
                            <!-- Result -->
                            <div class="text-center mb-4">
                                <?php if ($result['is_correct']): ?>
                                    <div class="display-1 text-success mb-3"><i class="fas fa-check-circle"></i></div>
                                    <h3 class="text-success fw-bold"><?= t('sahi_jawab') ?></h3>
                                    <p class="lead"><?= t('earn_100_percent') ?></p>
                                <?php else: ?>
                                    <div class="display-1 text-warning mb-3"><i class="fas fa-times-circle"></i></div>
                                    <h3 class="text-warning fw-bold"><?= t('galat_jawab') ?></h3>
                                    <p class="lead"><?= t('correct_was') ?>: <strong><?= $result['correct_answer'] ?></strong></p>
                                    <p><?= t('earn_50_percent') ?></p>
                                <?php endif; ?>

                                <?php if ($result['earned_amount'] > 0): ?>
                                    <div class="alert alert-success mt-3">
                                        <i class="fas fa-coins me-2"></i><?= t('todays_earning') ?>: <strong>Rs. <?= number_format($result['earned_amount'], 2) ?></strong>
                                    </div>
                                <?php else: ?>
                                    <div class="alert alert-info mt-3">
                                        <?= t('no_active_package_quiz') ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="text-center">
                                <a href="dashboard.php" class="btn btn-primary px-4"><i class="fas fa-home me-2"></i><?= t('dashboard') ?></a>
                            </div>

                        <?php elseif ($hasQuizDone): ?>
                            <div class="text-center">
                                <div class="display-1 text-success mb-3"><i class="fas fa-check-double"></i></div>
                                <h4><?= t('quiz_already_done') ?></h4>
                                <p class="text-muted"><?= t('try_tomorrow') ?></p>
                                <a href="dashboard.php" class="btn btn-primary mt-3"><i class="fas fa-home me-2"></i><?= t('dashboard') ?></a>
                            </div>

                        <?php elseif ($todayQuiz): ?>
                            <!-- Show Question -->
                            <div class="text-center mb-4">
                                <div class="bg-light rounded p-4 mb-4">
                                    <h1 class="display-4 fw-bold text-primary"><?= htmlspecialchars($todayQuiz['question']) ?></h1>
                                </div>
                                <form method="POST" id="quizForm">
                                    <?= csrfField() ?>
                                    <div class="row justify-content-center">
                                        <div class="col-md-6">
                                            <div class="input-group input-group-lg mb-3">
                                                <span class="input-group-text bg-primary text-white"><i class="fas fa-calculator"></i></span>
                                                <input type="text" name="answer" class="form-control text-center fw-bold" placeholder="<?= t('your_answer') ?>" required autofocus id="quizAnswer">
                                            </div>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-success btn-lg px-5" id="submitBtn"><i class="fas fa-paper-plane me-2"></i><?= t('submit_answer') ?></button>
                                </form>
                            </div>

                            <div class="text-center mt-3">
                                <small class="text-muted"><i class="fas fa-info-circle me-1"></i><?= t('correct_100') ?>, <?= t('wrong_50') ?></small>
                            </div>

                        <?php else: ?>
                            <div class="text-center">
                                <div class="display-1 text-secondary mb-3"><i class="fas fa-clock"></i></div>
                                <h4><?= t('question_not_set') ?></h4>
                                <p class="text-muted"><?= t('question_not_set_desc') ?></p>
                                <a href="dashboard.php" class="btn btn-primary mt-3"><i class="fas fa-home me-2"></i><?= t('dashboard') ?></a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
