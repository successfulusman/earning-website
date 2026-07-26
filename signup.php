<?php
require_once 'includes/functions.php';
$pageTitle = t('signup');

if (isLoggedIn()) redirect('dashboard.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken()) {
        setFlash('error', 'Invalid request. Dobara try karein.');
        redirect('signup.php');
    }

    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];
    $phone = sanitize($_POST['phone']);
    $referralCode = sanitize($_POST['referral_code']);

    $errors = [];

    if (empty($name) || empty($password)) {
        $errors[] = 'Name aur Password zaroori hain.';
    }

    if (empty($email) && empty($phone)) {
        $errors[] = 'Email ya Phone Number mein se koi ek zaroori hai.';
    }

    if (strlen($password) < 6) {
        $errors[] = 'Password kam se kam 6 characters ka hona chahiye.';
    }

    if ($password !== $confirmPassword) {
        $errors[] = 'Passwords match nahi kar rahe.';
    }

    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email daalein.';
    }

    if (!empty($email)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $errors[] = 'Ye email pehle se registered hai.';
        }
    }

    if (!empty($phone)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE phone = ?");
        $stmt->bind_param("s", $phone);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $errors[] = 'Ye phone number pehle se registered hai.';
        }
    }

    $referredBy = null;
    if (!empty($referralCode)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE referral_code = ?");
        $stmt->bind_param("s", $referralCode);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows === 0) {
            $errors[] = 'Invalid referral code.';
        } else {
            $ref = $result->fetch_assoc();
            $referredBy = $ref['id'];
        }
    }

    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $myReferralCode = generateReferralCode($name);
        $emailVal = !empty($email) ? $email : null;
        $phoneVal = !empty($phone) ? $phone : null;

        if ($emailVal) {
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, phone, referral_code, referred_by, balance) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $bonus = SIGNUP_BONUS;
            $stmt->bind_param("sssssid", $name, $emailVal, $hashedPassword, $phoneVal, $myReferralCode, $referredBy, $bonus);
        } else {
            $stmt = $conn->prepare("INSERT INTO users (name, password, phone, referral_code, referred_by, balance) VALUES (?, ?, ?, ?, ?, ?)");
            $bonus = SIGNUP_BONUS;
            $stmt->bind_param("ssssid", $name, $hashedPassword, $phoneVal, $myReferralCode, $referredBy, $bonus);
        }
        $stmt->execute();

        $userId = $conn->insert_id;

        addTransaction($userId, 'signup_bonus', $bonus, 'Signup bonus');

        if ($referredBy) {
            $stmt = $conn->prepare("INSERT INTO referrals (referrer_id, referred_id) VALUES (?, ?)");
            $stmt->bind_param("ii", $referredBy, $userId);
            $stmt->execute();

            $stmt = $conn->prepare("UPDATE users SET total_referrals = total_referrals + 1 WHERE id = ?");
            $stmt->bind_param("i", $referredBy);
            $stmt->execute();
        }

        $_SESSION['user_id'] = $userId;
        $_SESSION['is_admin'] = 0;
        session_regenerate_id(true);

        setFlash('success', 'Account ban gaya! Rs.' . $bonus . ' bonus mil gaya. Welcome!');
        redirect('dashboard.php');
    }
}

require_once 'includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow border-0">
                    <div class="card-body p-5">
                        <h3 class="text-center mb-4"><i class="fas fa-user-plus text-primary me-2"></i><?= t('signup') ?></h3>

                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <?php foreach ($errors as $e): ?>
                                    <p class="mb-0"><?= $e ?></p>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <div class="alert alert-success text-center">
                            <i class="fas fa-gift me-2"></i><strong>Rs. <?= SIGNUP_BONUS ?> Free Bonus!</strong> Sign up karein aur turant paayein.
                        </div>

                        <form method="POST">
                            <?= csrfField() ?>
                            <div class="mb-3">
                                <label class="form-label"><?= t('full_name') ?></label>
                                <input type="text" name="name" class="form-control" required value="<?= isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '' ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><?= t('email') ?> <small class="text-muted"><?= t('email_optional') ?></small></label>
                                <input type="email" name="email" class="form-control" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><?= t('phone_number') ?> <small class="text-muted"><?= t('phone_optional') ?></small></label>
                                <input type="text" name="phone" class="form-control" placeholder="03XXXXXXXXX" value="<?= isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : '' ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><?= t('password') ?></label>
                                <div class="input-group">
                                    <input type="password" name="password" class="form-control" required minlength="6" id="signupPass">
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePass('signupPass', this)"><i class="fas fa-eye"></i></button>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><?= t('confirm_password') ?></label>
                                <div class="input-group">
                                    <input type="password" name="confirm_password" class="form-control" required id="signupConfirmPass">
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePass('signupConfirmPass', this)"><i class="fas fa-eye"></i></button>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label"><?= t('referral_code_optional') ?></label>
                                <input type="text" name="referral_code" class="form-control" placeholder="<?= t('referral_code') ?>" value="<?= isset($_POST['referral_code']) ? htmlspecialchars($_POST['referral_code']) : (isset($_GET['ref']) ? htmlspecialchars($_GET['ref']) : '') ?>">
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold"><i class="fas fa-rocket me-2"></i><?= t('create_account') ?></button>
                        </form>

                        <p class="text-center mt-3"><?= t('already_account') ?> <a href="login.php"><?= t('login_here') ?></a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
