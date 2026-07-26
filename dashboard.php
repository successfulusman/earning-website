<?php
require_once 'includes/auth.php';
autoGenerateQuiz();
$pageTitle = t('dashboard');

$activePackage = getActivePackage($user['id']);
$userPackages = getUserPackages($user['id']);
$myReferrals = getReferrals($user['id']);
$transactions = getTransactions($user['id']);
$hasQuizDone = hasQuizToday($user['id']);
$todayQuiz = getTodayQuiz();
$myReferralCode = $user['referral_code'];
$signupBonus = getSetting('signup_bonus');
$minWithdrawal = getSetting('min_withdrawal');
$todayEarning = getTodayEarning($user['id']);
$dailyEarningBalance = (float)$user['balance'];
$referralCommission = getReferralCommission($user['id']);
?>

<?php require_once 'includes/header.php'; ?>

<section class="py-4">
    <div class="container">
        <div class="row mb-4">
            <div class="col-lg-12">
                <h4 class="fw-bold"><i class="fas fa-tachometer-alt me-2"></i><?= t('welcome') ?>, <?= htmlspecialchars($user['name']) ?>!</h4>
            </div>
        </div>

        <!-- Balance Cards -->
        <div class="row mb-4">
            <div class="col-md-2 col-6 mb-3">
                <div class="card bg-primary text-white border-0 shadow" style="background: linear-gradient(135deg, #00C853 0%, #009624 100%) !important;">
                    <div class="card-body text-center">
                        <i class="fas fa-wallet fa-2x mb-2"></i>
                        <h6><?= t('total_balance') ?></h6>
                        <h3 class="fw-bold">Rs. <?= number_format($dailyEarningBalance, 2) ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-6 mb-3">
                <div class="card bg-warning text-white border-0 shadow">
                    <div class="card-body text-center">
                        <i class="fas fa-coins fa-2x mb-2"></i>
                        <h6><?= t('today_earning') ?></h6>
                        <h3 class="fw-bold">Rs. <?= number_format($todayEarning, 2) ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-6 mb-3">
                <div class="card bg-success text-white border-0 shadow">
                    <div class="card-body text-center">
                        <i class="fas fa-gift fa-2x mb-2"></i>
                        <h6><?= t('signup_bonus') ?></h6>
                        <h3 class="fw-bold">Rs. <?= $signupBonus ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-6 mb-3">
                <div class="card bg-info text-white border-0 shadow">
                    <div class="card-body text-center">
                        <i class="fas fa-user-friends fa-2x mb-2"></i>
                        <h6><?= t('total_referrals') ?></h6>
                        <h3 class="fw-bold"><?= $user['total_referrals'] ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-6 mb-3">
                <div class="card text-white border-0 shadow" style="background: linear-gradient(135deg, #00C853 0%, #009624 100%);">
                    <div class="card-body text-center">
                        <i class="fas fa-hand-holding-usd fa-2x mb-2"></i>
                        <h6>Referral Commission</h6>
                        <h3 class="fw-bold">Rs. <?= number_format($referralCommission, 2) ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quiz Status -->
        <div class="row mb-4">
            <div class="col-md-6 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5><i class="fas fa-question-circle me-2 text-primary"></i><?= t('todays_quiz') ?></h5>
                        <?php if ($hasQuizDone): ?>
                            <span class="badge bg-success"><i class="fas fa-check me-1"></i><?= t('completed_today') ?></span>
                        <?php elseif ($todayQuiz): ?>
                            <a href="quiz.php" class="btn btn-warning mt-2"><i class="fas fa-play me-2"></i><?= t('solve_quiz') ?></a>
                        <?php else: ?>
                            <span class="badge bg-secondary"><?= t('not_set_yet') ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5><i class="fas fa-share-alt me-2 text-success"></i><?= t('your_referral_code') ?></h5>
                        <div class="input-group">
                            <input type="text" class="form-control fw-bold" value="<?= $myReferralCode ?>" readonly id="referralCode">
                            <button class="btn btn-primary" onclick="copyReferral()"><i class="fas fa-copy"></i></button>
                        </div>
                        <small class="text-muted">Link: <?= BASE_URL ?>/signup.php?ref=<?= $myReferralCode ?></small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Package -->
        <?php if ($activePackage): ?>
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5><i class="fas fa-box me-2 text-primary"></i><?= t('active_package') ?></h5>
                        <div class="row">
                            <div class="col-md-3"><strong><?= t('package') ?>:</strong> <?= $activePackage['name'] ?></div>
                            <div class="col-md-3"><strong>Price:</strong> Rs. <?= $activePackage['price'] ?></div>
                            <div class="col-md-3"><strong><?= t('daily_earning') ?>:</strong> Rs. <?= $activePackage['daily_earning'] ?></div>
                            <div class="col-md-3"><strong><?= t('total_earned') ?>:</strong> Rs. <?= number_format($activePackage['total_earned'], 2) ?></div>
                        </div>
                        <div class="progress mt-3" style="height: 20px;">
                            <?php $percent = ($activePackage['total_earned'] / $activePackage['profit_limit']) * 100; ?>
                            <div class="progress-bar bg-success" style="width: <?= min($percent, 100) ?>%"><?= number_format($percent, 1) ?>%</div>
                        </div>
                        <small class="text-muted">Target: Rs. <?= number_format($activePackage['profit_limit']) ?> | <?= t('expires') ?>: <?= $activePackage['end_date'] ?></small>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- My Referrals -->
        <?php if (!empty($myReferrals)): ?>
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5><i class="fas fa-user-friends me-2 text-success"></i><?= t('my_referrals') ?></h5>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr><th><?= t('full_name') ?></th><th><?= t('email') ?></th><th><?= t('package') ?></th><th>Commission</th></tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($myReferrals as $ref): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($ref['name']) ?></td>
                                        <td><?= htmlspecialchars($ref['email'] ?? '-') ?></td>
                                        <td><?= $ref['package_name'] ? $ref['package_name'] : '-' ?></td>
                                        <td class="text-success fw-bold">Rs. <?= number_format($ref['commission'], 2) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Recent Transactions -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5><i class="fas fa-history me-2 text-info"></i><?= t('recent_transactions') ?></h5>
                        <?php if (empty($transactions)): ?>
                            <p class="text-muted"><?= t('no_data') ?></p>
                        <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr><th>Date</th><th><?= t('status') ?></th><th>Amount</th><th>Description</th></tr>
                                </thead>
                                <tbody>
                                    <?php foreach (array_slice($transactions, 0, 10) as $tx): ?>
                                    <tr>
                                        <td><?= date('d M Y', strtotime($tx['created_at'])) ?></td>
                                        <td>
                                            <?php
                                            $typeLabels = [
                                                'signup_bonus' => [t('signup_bonus'), 'success'],
                                                'package_earning' => [t('daily_earning'), 'primary'],
                                                'referral_commission' => ['Referral Commission', 'info'],
                                                'withdrawal' => [t('withdrawal'), 'danger'],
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
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
