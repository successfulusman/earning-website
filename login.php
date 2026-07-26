<?php
require_once 'includes/functions.php';
$pageTitle = t('login');

if (isLoggedIn()) redirect('dashboard.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken()) {
        setFlash('error', 'Invalid request. Dobara try karein.');
        redirect('login.php');
    }

    $loginKey = 'login_attempts';
    $lockoutKey = 'login_lockout';
    if (isset($_SESSION[$lockoutKey]) && $_SESSION[$lockoutKey] > time()) {
        $remaining = $_SESSION[$lockoutKey] - time();
        setFlash('error', "Bahut saari galat koshish. {$remaining} seconds wait karein.");
        redirect('login.php');
    }

    $loginInput = sanitize($_POST['email']);
    $password = $_POST['password'];

    if (filter_var($loginInput, FILTER_VALIDATE_EMAIL)) {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE phone = ?");
    }
    $stmt->bind_param("s", $loginInput);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        if ($user['is_blocked']) {
            setFlash('error', 'Aapka account block kar diya gaya hai.');
        } else {
            unset($_SESSION[$loginKey]);
            unset($_SESSION[$lockoutKey]);
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['is_admin'] = $user['is_admin'];

            if ($user['last_quiz_date'] !== date('Y-m-d')) {
                $stmt = $conn->prepare("UPDATE users SET quiz_completed_today = 0 WHERE id = ?");
                $stmt->bind_param("i", $user['id']);
                $stmt->execute();
            }

            processDailyEarnings();

            if ($user['is_admin']) {
                redirect('admin/');
            }
            redirect('dashboard.php');
        }
    } else {
        $_SESSION[$loginKey] = ($_SESSION[$loginKey] ?? 0) + 1;
        if ($_SESSION[$loginKey] >= 5) {
            $_SESSION[$lockoutKey] = time() + 300;
            $_SESSION[$loginKey] = 0;
            setFlash('error', '5 galat koshish. 5 minutes ke liye block kar diya gaya.');
        } else {
            setFlash('error', 'Email ya password galat hai.');
        }
    }
}

require_once 'includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow border-0">
                    <div class="card-body p-5">
                        <h3 class="text-center mb-4"><i class="fas fa-sign-in-alt text-primary me-2"></i><?= t('login') ?></h3>

                        <form method="POST">
                            <?= csrfField() ?>
                            <div class="mb-3">
                                <label class="form-label"><?= t('email_or_phone') ?></label>
                                <input type="text" name="email" class="form-control" required placeholder="<?= t('email_or_phone') ?>">
                            </div>
                            <div class="mb-4">
                                <label class="form-label"><?= t('password') ?></label>
                                <div class="input-group">
                                    <input type="password" name="password" class="form-control" required id="loginPass">
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePass('loginPass', this)"><i class="fas fa-eye"></i></button>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold"><i class="fas fa-sign-in-alt me-2"></i><?= t('login') ?></button>
                        </form>

                        <p class="text-center mt-3"><?= t('no_account') ?> <a href="signup.php"><?= t('signup_here') ?></a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
