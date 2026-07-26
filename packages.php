<?php
require_once 'includes/auth.php';
$pageTitle = t('packages');

$packages = getActivePackages();
$activePackage = getActivePackage($user['id']);
$paymentDetails = getPaymentDetails();
$userPayments = [];

$stmt = $conn->prepare("SELECT pp.*, p.name as package_name FROM package_payments pp JOIN packages p ON pp.package_id = p.id WHERE pp.user_id = ? ORDER BY pp.id DESC");
$stmt->bind_param("i", $user['id']);
$stmt->execute();
$userPayments = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$allTransactions = getTransactions($user['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['buy_package'])) {
    if (!verifyCsrfToken()) {
        setFlash('error', 'Invalid request. Dobara try karein.');
        redirect('packages.php');
    }

    $packageId = (int)$_POST['package_id'];
    $paymentMethod = sanitize($_POST['payment_method']);
    $transactionId = sanitize($_POST['transaction_id']);

    $errors = [];
    if ($activePackage) {
        $errors[] = 'Aapke paas pehle se active package hai. Pehle wo complete hone dein.';
    }

    $stmt = $conn->prepare("SELECT * FROM packages WHERE id = ? AND is_active = 1");
    $stmt->bind_param("i", $packageId);
    $stmt->execute();
    $pkg = $stmt->get_result()->fetch_assoc();
    if (!$pkg) {
        $errors[] = 'Package not found.';
    }

    if (empty($transactionId)) {
        $errors[] = 'Transaction ID / Mobile Number zaroori hai.';
    }

    if (empty($paymentMethod)) {
        $errors[] = 'Payment method select karein.';
    }

    $screenshot = null;
    if (!isset($_FILES['screenshot']) || $_FILES['screenshot']['error'] !== 0) {
        $errors[] = 'Payment screenshot upload karna zaroori hai.';
    } else {
        $allowed = ['image/jpeg', 'image/png', 'image/gif'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $realMime = finfo_file($finfo, $_FILES['screenshot']['tmp_name']);
        finfo_close($finfo);

        $maxSize = 5 * 1024 * 1024;
        if (!in_array($realMime, $allowed)) {
            $errors[] = 'Sirf JPG, PNG, GIF file upload karein.';
        } elseif ($_FILES['screenshot']['size'] > $maxSize) {
            $errors[] = 'File size 5MB se kam hona chahiye.';
        } else {
            $extMap = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif'];
            $ext = $extMap[$realMime];
            $screenshot = 'uploads/' . time() . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
            if (!is_dir('uploads')) mkdir('uploads', 0755, true);
            move_uploaded_file($_FILES['screenshot']['tmp_name'], $screenshot);
        }
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO package_payments (user_id, package_id, payment_method, transaction_id, screenshot, status) VALUES (?, ?, ?, ?, ?, 'pending')");
        $stmt->bind_param("iisss", $user['id'], $packageId, $paymentMethod, $transactionId, $screenshot);
        $stmt->execute();

        if ($user['referred_by']) {
            $stmt = $conn->prepare("SELECT referred_by FROM users WHERE id = ?");
            $stmt->bind_param("i", $user['id']);
            $stmt->execute();
            $userData = $stmt->get_result()->fetch_assoc();

            if ($userData && $userData['referred_by']) {
                $commission = $pkg['price'] * (REFERRAL_COMMISSION / 100);
                $stmt = $conn->prepare("UPDATE referrals SET package_id = ?, commission = ? WHERE referrer_id = ? AND referred_id = ?");
                $stmt->bind_param("idii", $packageId, $commission, $userData['referred_by'], $user['id']);
                $stmt->execute();
                $stmt = $conn->prepare("UPDATE users SET referral_earnings = referral_earnings + ? WHERE id = ?");
                $stmt->bind_param("di", $commission, $userData['referred_by']);
                $stmt->execute();
                addTransaction($userData['referred_by'], 'referral_commission', $commission, "Commission from referral's package purchase");
            }
        }

        setFlash('success', 'Payment screenshot submit ho gaya! Admin jald hi approve karega, phir package activate hoga.');
        redirect('packages.php');
    } else {
        setFlash('error', implode(' ', $errors));
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_package']) && $activePackage) {
    redirect('dashboard.php');
}

require_once 'includes/header.php';
?>

<section class="py-4">
    <div class="container">
        <!-- Active Package Alert -->
        <?php if ($activePackage): ?>
        <div class="alert alert-success d-flex align-items-center mb-4">
            <i class="fas fa-check-circle fa-2x me-3"></i>
            <div>
                <h5 class="mb-0"><?= t('active_package') ?>: <?= $activePackage['name'] ?> (Rs. <?= $activePackage['price'] ?>)</h5>
                <small><?= t('daily_earning') ?>: Rs. <?= $activePackage['daily_earning'] ?> | <?= t('expires') ?>: <?= $activePackage['end_date'] ?></small>
            </div>
        </div>
        <?php endif; ?>

        <h4 class="fw-bold mb-4"><i class="fas fa-box me-2"></i><?= t('choose_packages') ?></h4>

        <div class="row">
            <?php foreach ($packages as $pkg): ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card package-card border-0 shadow-sm h-100 <?= ($activePackage && $activePackage['package_id'] == $pkg['id']) ? 'border-success border-2' : '' ?>">
                    <div class="card-header text-white text-center py-3" style="background: var(--gradient-primary);">
                        <h5 class="mb-0"><?= $pkg['name'] ?></h5>
                    </div>
                    <div class="card-body text-center">
                        <h2 class="fw-bold text-primary">Rs. <?= number_format($pkg['price']) ?></h2>
                        <hr>
                        <p><i class="fas fa-calendar-day text-success me-2"></i><?= t('daily_earning') ?>: <strong>Rs. <?= $pkg['daily_earning'] ?></strong></p>
                        <p><i class="fas fa-clock text-warning me-2"></i><?= t('expires') ?>: <strong><?= $pkg['duration_days'] ?> din</strong></p>
                        <p><i class="fas fa-coins text-info me-2"></i>Max Earning: <strong>Rs. <?= number_format($pkg['profit_limit']) ?></strong></p>
                    </div>
                    <div class="card-footer text-center bg-transparent border-0 pb-4">
                        <?php if ($activePackage): ?>
                            <button class="btn btn-secondary w-100" disabled><?= t('package_active') ?></button>
                        <?php else: ?>
                            <button class="btn btn-primary w-100 py-2" data-bs-toggle="modal" data-bs-target="#buyModal<?= $pkg['id'] ?>">
                                <i class="fas fa-shopping-cart me-2"></i><?= t('buy_now') ?>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Buy Modal -->
                <?php if (!$activePackage): ?>
                <div class="modal fade" id="buyModal<?= $pkg['id'] ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header text-white text-center">
                                <h5 class="modal-title w-100"><?= $pkg['name'] ?> - Rs. <?= number_format($pkg['price']) ?></h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST" enctype="multipart/form-data">
                                <?= csrfField() ?>
                                <div class="modal-body">
                                    <input type="hidden" name="buy_package" value="1">
                                    <input type="hidden" name="package_id" value="<?= $pkg['id'] ?>">

                                    <div class="bg-light rounded p-4 mb-3 text-center">
                                        <h6 class="text-muted mb-1"><?= t('send_amount_to') ?>:</h6>
                                        <h3 class="text-primary fw-bold mb-1">03439373389</h3>
                                        <p class="mb-1"><strong>EasyPaisa / JazzCash</strong></p>
                                        <p class="text-muted mb-0">Name: <strong>Basmida</strong></p>
                                    </div>

                                    <div class="bg-success bg-opacity-10 rounded p-3 mb-3 text-center">
                                        <i class="fas fa-check-circle me-2 text-success"></i><?= t('amount_send_message') ?> <strong>Rs. <?= number_format($pkg['price']) ?></strong>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold"><?= t('payment_method') ?></label>
                                        <select name="payment_method" class="form-select" required>
                                            <option value=""><?= t('select') ?>...</option>
                                            <option value="easypaisa">EasyPaisa</option>
                                            <option value="jazzcash">JazzCash</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold"><?= t('transaction_id') ?></label>
                                        <input type="text" name="transaction_id" class="form-control" required placeholder="<?= t('transaction_id_placeholder') ?>">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold"><?= t('payment_screenshot') ?></label>
                                        <input type="file" name="screenshot" class="form-control" accept="image/*" required>
                                        <small class="text-muted"><?= t('screenshot_note') ?></small>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?= t('cancel') ?></button>
                                    <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane me-2"></i><?= t('submit_payment') ?></button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Payment History -->
        <?php if (!empty($userPayments)): ?>
        <h4 class="fw-bold mb-3 mt-5"><i class="fas fa-history me-2"></i><?= t('payment_history') ?></h4>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr><th>Package</th><th>Amount</th><th>Method</th><th>Transaction ID</th><th>Status</th><th>Date</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($userPayments as $pp): ?>
                    <tr>
                        <td><?= $pp['package_name'] ?></td>
                        <td>Rs. <?= number_format($pp['price'] ?? 0) ?></td>
                        <td><span class="badge bg-info"><?= ucfirst($pp['payment_method']) ?></span></td>
                        <td><?= htmlspecialchars($pp['transaction_id']) ?></td>
                        <td>
                            <?php
                            $statusClass = ['pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger'];
                            ?>
                            <span class="badge bg-<?= $statusClass[$pp['status']] ?>"><?= ucfirst($pp['status']) ?></span>
                        </td>
                        <td><?= date('d M Y', strtotime($pp['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

        <!-- Earning Transaction History -->
        <?php if (!empty($allTransactions)): ?>
        <h4 class="fw-bold mb-3 mt-5"><i class="fas fa-coins me-2"></i>Earning Transaction History</h4>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr><th>Date</th><th>Type</th><th>Amount</th><th>Description</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($allTransactions as $tx): ?>
                    <tr>
                        <td><?= date('d M Y H:i', strtotime($tx['created_at'])) ?></td>
                        <td>
                            <?php
                            $typeLabels = [
                                'signup_bonus' => ['Signup Bonus', 'success'],
                                'package_earning' => ['Package Earning', 'primary'],
                                'referral_commission' => ['Referral Commission', 'info'],
                                'withdrawal' => ['Withdrawal', 'danger'],
                                'quiz_bonus' => ['Quiz Bonus', 'warning']
                            ];
                            $label = $typeLabels[$tx['type']] ?? ['Unknown', 'secondary'];
                            ?>
                            <span class="badge bg-<?= $label[1] ?>"><?= $label[0] ?></span>
                        </td>
                        <td class="<?= $tx['type'] === 'withdrawal' ? 'text-danger' : 'text-success' ?> fw-bold">
                            <?= $tx['type'] === 'withdrawal' ? '-' : '+' ?>Rs. <?= number_format($tx['amount'], 2) ?>
                        </td>
                        <td class="text-muted"><?= htmlspecialchars($tx['description']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="alert alert-info mt-5">
            <i class="fas fa-info-circle me-2"></i>Abhi koi earning transaction nahi hua. Package kharidne ke baad quiz solve karein, earning yahan dikhegi.
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
