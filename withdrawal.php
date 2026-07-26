<?php
require_once 'includes/auth.php';
$pageTitle = t('withdrawal');

$user = getCurrentUser();
$userWithdrawals = getWithdrawals($user['id']);
$dailyEarningBalance = (float)$user['balance'];
$referralCommission = getReferralCommission($user['id']);
$maxWithdrawal = min($dailyEarningBalance, $referralCommission);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken()) {
        setFlash('error', 'Invalid request. Dobara try karein.');
        redirect('withdrawal.php');
    }

    $amount = (float)$_POST['amount'];
    $paymentMethod = sanitize($_POST['payment_method']);
    $accountNumber = sanitize($_POST['account_number']);

    $errors = [];
    $minWithdrawal = (float)getSetting('min_withdrawal');
    $dailyEarningBalance = (float)$user['balance'];
    $referralCommission = getReferralCommission($user['id']);
    $maxWithdrawal = min($dailyEarningBalance, $referralCommission);

    if ($amount < $minWithdrawal) {
        $errors[] = "Minimum withdrawal Rs. $minWithdrawal hai.";
    }

    if ($amount > $maxWithdrawal) {
        $errors[] = "Insufficient balance. Aap maximum Rs. " . number_format($maxWithdrawal, 2) . " hi withdraw kar sakte hain.";
    }

    if ($dailyEarningBalance <= 0) {
        $errors[] = "Aapke paas daily earning balance nahi hai.";
    }

    if (!hasActiveReferralForWithdrawal($user['id'])) {
        $errors[] = "Aapke paas active referral nahi hai. Kam se kam 1 referral chahiye jisne package kharida ho.";
    }

    if (empty($paymentMethod) || empty($accountNumber)) {
        $errors[] = "Payment method aur account number zaroori hai.";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO withdrawals (user_id, amount, payment_method, account_number) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("idsi", $user['id'], $amount, $paymentMethod, $accountNumber);
        $stmt->execute();

        useReferralForWithdrawal($user['id']);

        setFlash('success', "Withdrawal request Rs. " . number_format($amount, 2) . " send ho gayi! Admin approve karega.");
        redirect('withdrawal.php');
    } else {
        setFlash('error', implode(' ', $errors));
    }
}

require_once 'includes/header.php';
?>

<section class="py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">

                <!-- Withdrawal Form -->
                <div class="card border-0 shadow">
                    <div class="card-header text-white text-center py-3" style="background: var(--gradient-success);">
                        <h4 class="mb-0"><i class="fas fa-money-bill-wave me-2"></i><?= t('withdrawal') ?></h4>
                    </div>
                    <div class="card-body p-4">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong><?= t('min_withdrawal') ?>: Rs. <?= getSetting('min_withdrawal') ?></strong><br>
                            <div class="row mt-2">
                                <div class="col-6">
                                    <small class="text-muted">Daily Earning Balance:</small><br>
                                    <strong class="text-primary">Rs. <?= number_format($dailyEarningBalance, 2) ?></strong>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted">Referral Commission:</small><br>
                                    <strong class="text-success">Rs. <?= number_format($referralCommission, 2) ?></strong>
                                </div>
                            </div>
                            <hr class="my-2">
                            <strong class="text-danger">Maximum Withdrawal: Rs. <?= number_format($maxWithdrawal, 2) ?></strong>
                            <br><small class="text-muted">(Dono mein se jo kam hai wo withdrawal hoga)</small>
                        </div>

                        <form method="POST">
                            <?= csrfField() ?>
                            <div class="mb-3">
                                <label class="form-label">Withdrawal Amount (Rs.)</label>
                                <input type="number" name="amount" class="form-control" min="<?= getSetting('min_withdrawal') ?>" max="<?= $maxWithdrawal ?>" step="0.01" required placeholder="Amount likhein..." value="<?= $maxWithdrawal > 0 ? $maxWithdrawal : '' ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Payment Method</label>
                                <select name="payment_method" class="form-select" required>
                                    <option value="">Select...</option>
                                    <option value="easypaisa">EasyPaisa</option>
                                    <option value="jazzcash">JazzCash</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Apna Account Number</label>
                                <input type="text" name="account_number" class="form-control" required placeholder="EasyPaisa ya JazzCash number">
                            </div>
                            <button type="submit" class="btn btn-success w-100 py-2 fw-bold"><i class="fas fa-paper-plane me-2"></i>Withdrawal Request Bhejein</button>
                        </form>
                    </div>
                </div>

                <!-- Withdrawal History -->
                <?php if (!empty($userWithdrawals)): ?>
                <div class="card border-0 shadow mt-4">
                    <div class="card-header"><h5 class="mb-0"><i class="fas fa-history me-2"></i>Withdrawal History</h5></div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr><th>Amount</th><th>Method</th><th>Account</th><th>Status</th><th>Date</th></tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($userWithdrawals as $w): ?>
                                    <tr>
                                        <td class="fw-bold">Rs. <?= number_format($w['amount'], 2) ?></td>
                                        <td><span class="badge bg-info"><?= ucfirst($w['payment_method']) ?></span></td>
                                        <td><?= htmlspecialchars($w['account_number']) ?></td>
                                        <td>
                                            <?php
                                            $statusClass = ['pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger'];
                                            ?>
                                            <span class="badge bg-<?= $statusClass[$w['status']] ?>"><?= ucfirst($w['status']) ?></span>
                                        </td>
                                        <td><?= date('d M Y', strtotime($w['created_at'])) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
