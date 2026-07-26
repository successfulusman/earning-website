<?php require_once __DIR__ . '/functions.php'; $siteName = getSetting('site_name'); $currentLang = getLang(); ?>
<!DOCTYPE html>
<html lang="<?= $currentLang === 'ur' ? 'ur' : 'en' ?>" dir="<?= $currentLang === 'ur' ? 'rtl' : 'ltr' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= $siteName ?> - Free earning platform. Sign up, complete daily quizzes, and earn rewards.">
    <meta name="robots" content="index, follow">
    <meta http-equiv="Content-Security-Policy" content="default-src 'self' https: 'unsafe-inline' 'unsafe-eval'">
    <meta http-equiv="X-Content-Type-Options" content="nosniff">
    <meta http-equiv="X-Frame-Options" content="SAMEORIGIN">
    <title><?= isset($pageTitle) ? $pageTitle . ' - ' : '' ?><?= $siteName ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap<?= $currentLang === 'ur' ? '.rtl' : '' ?>.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <?php if ($currentLang === 'ur'): ?>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Nastaliq+Urdu:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Noto Nastaliq Urdu', serif; }
        .navbar-brand, .nav-link, .btn, h1, h2, h3, h4, h5, h6, p, label, td, th, span, div { font-family: 'Noto Nastaliq Urdu', serif; }
    </style>
    <?php endif; ?>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="fas fa-coins me-2"></i><?= $siteName ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item"><a class="nav-link" href="dashboard.php"><i class="fas fa-home me-1"></i><?= t('dashboard') ?></a></li>
                        <li class="nav-item"><a class="nav-link" href="quiz.php"><i class="fas fa-question-circle me-1"></i><?= t('daily_quiz') ?></a></li>
                        <li class="nav-item"><a class="nav-link" href="packages.php"><i class="fas fa-box me-1"></i><?= t('packages') ?></a></li>
                        <li class="nav-item"><a class="nav-link" href="withdrawal.php"><i class="fas fa-wallet me-1"></i><?= t('withdrawal') ?></a></li>
                        <?php if (isAdmin()): ?>
                            <li class="nav-item"><a class="nav-link text-warning" href="admin/"><i class="fas fa-cog me-1"></i>Admin</a></li>
                        <?php endif; ?>
                        <li class="nav-item"><a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt me-1"></i><?= t('logout') ?></a></li>
                    <?php if (!isLoggedIn()): ?>
                        <li class="nav-item"><a class="nav-link" href="login.php"><i class="fas fa-sign-in-alt me-1"></i><?= t('login') ?></a></li>
                        <li class="nav-item"><a class="nav-link btn btn-light text-primary px-3 ms-2" href="signup.php"><i class="fas fa-user-plus me-1"></i><?= t('signup') ?></a></li>
                    <?php endif; ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-language me-1"></i><?= $currentLang === 'ur' ? 'اردو' : 'English' ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item <?= $currentLang === 'ur' ? 'active' : '' ?>" href="?lang=ur">اردو</a></li>
                            <li><a class="dropdown-item <?= $currentLang === 'en' ? 'active' : '' ?>" href="?lang=en">English</a></li>
                        </ul>
                    </li>
                </ul>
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
