<?php
require_once 'includes/functions.php';
$pageTitle = 'Terms & Conditions';
require_once 'includes/header.php';
?>

<section class="py-5">
    <div class="container" style="max-width: 800px;">
        <h2 class="fw-bold mb-4">Terms & Conditions</h2>
        <p class="text-muted">Last updated: <?= date('d M Y') ?></p>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <h5>1. Acceptance of Terms</h5>
                <p>By accessing and using Earning Hub, you agree to be bound by these Terms and Conditions. If you do not agree, please do not use our platform.</p>

                <h5>2. Eligibility</h5>
                <ul>
                    <li>You must be at least 18 years old to use this platform</li>
                    <li>You must provide accurate and complete registration information</li>
                    <li>One account per person - duplicate accounts will be banned</li>
                </ul>

                <h5>3. Account Rules</h5>
                <ul>
                    <li>You are responsible for maintaining the security of your account</li>
                    <li>Do not share your login credentials with anyone</li>
                    <li>Report any suspicious activity on your account immediately</li>
                    <li>We reserve the right to suspend accounts that violate our terms</li>
                </ul>

                <h5>4. Package Purchases</h5>
                <ul>
                    <li>All package purchases are verified manually by our admin team</li>
                    <li>Package activation occurs only after payment verification and approval</li>
                    <li>Once activated, package duration cannot be extended or paused</li>
                    <li>Earnings are capped at the package's defined profit limit</li>
                </ul>

                <h5>5. Earnings & Withdrawals</h5>
                <ul>
                    <li>Daily quiz participation determines your earning rate (correct: 100%, wrong: 50%)</li>
                    <li>Minimum withdrawal amount applies as displayed on the platform</li>
                    <li>Each withdrawal requires at least one active referral with a purchased package</li>
                    <li>Withdrawal requests are processed within 24-48 hours after submission</li>
                    <li>We reserve the right to reject withdrawal requests that violate our terms</li>
                </ul>

                <h5>6. Referral Program</h5>
                <ul>
                    <li>Referral commissions are earned when your referred user purchases a package</li>
                    <li>Commission percentage is as defined on the platform (currently 30%)</li>
                    <li>Self-referral and fake referral activities are strictly prohibited</li>
                </ul>

                <h5>7. Prohibited Activities</h5>
                <ul>
                    <li>Creating multiple accounts</li>
                    <li>Using bots or automated tools</li>
                    <li>Attempting to exploit or manipulate the earning system</li>
                    <li>Sharing false or misleading information about the platform</li>
                </ul>

                <h5>8. Limitation of Liability</h5>
                <p>Earning Hub is not liable for any indirect, incidental, or consequential damages. Our total liability shall not exceed the amount you have paid for packages.</p>

                <h5>9. Modifications</h5>
                <p>We reserve the right to modify these terms at any time. Continued use of the platform after changes constitutes acceptance of the new terms.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>