<?php
require_once 'setup.php';
require_once 'includes/functions.php';
autoGenerateQuiz();
$pageTitle = t('home');
require_once 'includes/header.php';
$packages = getActivePackages();
$totalUsers = getSetting('total_users_display');
$totalPackages = getSetting('total_packages_display');
$totalPaid = getSetting('total_paid_display');
$paymentDetails = getPaymentDetails();
?>

<!-- Hero Section -->
<section class="hero-section text-white text-center py-5">
    <div class="container py-5">
        <h1 class="display-4 fw-bold mb-3"><?= t('home') ?>! <?= t('today_earning') ?></h1>
        <p class="lead mb-4"><?= t('amount_send_message') ?></p>
        <?php if (!isLoggedIn()): ?>
            <a href="signup.php" class="btn btn-signup-hero"><i class="fas fa-rocket me-2"></i><?= t('signup') ?></a>
        <?php else: ?>
            <a href="dashboard.php" class="btn btn-dashboard-hero"><i class="fas fa-tachometer-alt me-2"></i><?= t('dashboard') ?></a>
        <?php endif; ?>
    </div>
</section>

<!-- Stats Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-4 mb-3">
                <div class="card stat-card border-0 shadow-sm">
                    <div class="card-body py-4">
                        <i class="fas fa-users fa-3x mb-3" style="color: var(--primary);"></i>
                        <h2 class="fw-bold" style="color: var(--primary);"><?= $totalUsers ?></h2>
                        <p class="text-muted mb-0"><?= t('total_referrals') ?></p>
                        <small class="text-muted">Verified Members</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card stat-card border-0 shadow-sm">
                    <div class="card-body py-4">
                        <i class="fas fa-box fa-3x mb-3" style="color: var(--success);"></i>
                        <h2 class="fw-bold" style="color: var(--success);"><?= $totalPackages ?></h2>
                        <p class="text-muted mb-0"><?= t('packages') ?> <?= t('approved') ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card stat-card border-0 shadow-sm">
                    <div class="card-body py-4">
                        <i class="fas fa-indian-rupee-sign fa-3x mb-3" style="color: var(--warning);"></i>
                        <h2 class="fw-bold" style="color: #FF8C00;">Rs. <?= $totalPaid ?></h2>
                        <p class="text-muted mb-0"><?= t('withdrawal') ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-5" style="color: var(--dark);">Kaise Kaam Karta Hai?</h2>
        <div class="row">
            <div class="col-md-3 mb-4 text-center">
                <div class="step-circle mx-auto mb-3" style="background: var(--gradient-primary);">1</div>
                <h5 style="color: var(--primary);"><?= t('signup') ?></h5>
                <p class="text-muted">Free mein account banayein</p>
            </div>
            <div class="col-md-3 mb-4 text-center">
                <div class="step-circle mx-auto mb-3" style="background: var(--gradient-success);">2</div>
                <h5 style="color: var(--success);"><?= t('packages') ?></h5>
                <p class="text-muted">Apna suitable package select karein</p>
            </div>
            <div class="col-md-3 mb-4 text-center">
                <div class="step-circle mx-auto mb-3" style="background: var(--gradient-gold);">3</div>
                <h5 style="color: #FF8C00;"><?= t('daily_quiz') ?></h5>
                <p class="text-muted">Roz maths solve karein aur earning karein</p>
            </div>
            <div class="col-md-3 mb-4 text-center">
                <div class="step-circle mx-auto mb-3" style="background: var(--gradient-danger);">4</div>
                <h5 style="color: var(--danger);"><?= t('withdrawal') ?></h5>
                <p class="text-muted">EasyPaisa/JazzCash mein paise nikalein</p>
            </div>
        </div>
    </div>
</section>

<!-- Packages Section -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center fw-bold mb-2" style="color: var(--dark);"><?= t('choose_packages') ?></h2>
        <p class="text-center text-muted mb-5">Apni salahiyat ke mutabiq package chunein</p>
        <div class="row">
            <?php foreach ($packages as $pkg): ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card package-card border-0 shadow-sm h-100">
                    <div class="card-header text-white text-center py-3" style="background: var(--gradient-primary);">
                        <h4 class="mb-0"><?= $pkg['name'] ?></h4>
                    </div>
                    <div class="card-body text-center">
                        <h2 class="fw-bold" style="color: var(--primary);">Rs. <?= number_format($pkg['price']) ?></h2>
                        <hr>
                        <p><i class="fas fa-calendar-day me-2" style="color: var(--success);"></i><?= t('daily_earning') ?>: <strong>Rs. <?= $pkg['daily_earning'] ?></strong></p>
                        <p><i class="fas fa-clock me-2" style="color: var(--warning);"></i><?= t('expires') ?>: <strong><?= $pkg['duration_days'] ?> din</strong></p>
                        <p><i class="fas fa-percentage me-2" style="color: var(--primary);"></i>Total Earning: <strong>Rs. <?= number_format($pkg['daily_earning'] * $pkg['duration_days']) ?></strong></p>
                    </div>
                    <div class="card-footer text-center bg-transparent border-0 pb-4">
                        <?php if (isLoggedIn()): ?>
                            <a href="packages.php" class="btn btn-primary w-100 py-2"><?= t('buy_now') ?></a>
                        <?php else: ?>
                            <a href="signup.php" class="btn btn-primary w-100 py-2"><?= t('signup') ?> & <?= t('buy_now') ?></a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Payment Methods -->
<section class="py-5">
    <div class="container text-center">
        <h2 class="fw-bold mb-4" style="color: var(--dark);">Payment Methods</h2>
        <div class="row justify-content-center">
            <?php foreach ($paymentDetails as $pd): ?>
            <div class="col-md-4 mb-3">
                <div class="card border-0 shadow-sm stat-card">
                    <div class="card-body">
                        <h5><i class="fas fa-mobile-alt me-2" style="color: var(--success);"></i><?= ucfirst($pd['method']) ?></h5>
                        <p class="mb-0 text-muted"><?= $pd['account_number'] ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Referral Section -->
<section class="py-5" style="background: var(--gradient-primary);">
    <div class="container text-center text-white">
        <h2 class="fw-bold mb-3"><i class="fas fa-user-friends me-2"></i>Refer & Earn</h2>
        <p class="lead mb-4">Apne doston ko invite karein aur commission paayein!</p>
        <div class="row justify-content-center">
            <div class="col-md-4 mb-3">
                <div class="card bg-white text-dark stat-card">
                    <div class="card-body">
                        <h3 style="color: var(--primary);">30%</h3>
                        <p class="mb-0">Referral Commission</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card bg-white text-dark stat-card">
                    <div class="card-body">
                        <h3 style="color: var(--success);">Limited</h3>
                        <p class="mb-0">Active Referrals Per Withdrawal</p>
                    </div>
                </div>
            </div>
        </div>
        <?php if (!isLoggedIn()): ?>
            <a href="signup.php" class="btn btn-light btn-lg mt-3 px-5 fw-bold"><?= t('signup') ?></a>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
