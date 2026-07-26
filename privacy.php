<?php
require_once 'includes/functions.php';
$pageTitle = 'Privacy Policy';
require_once 'includes/header.php';
?>

<section class="py-5">
    <div class="container" style="max-width: 800px;">
        <h2 class="fw-bold mb-4">Privacy Policy</h2>
        <p class="text-muted">Last updated: <?= date('d M Y') ?></p>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <h5>1. Information We Collect</h5>
                <p>We collect information you provide directly, including:</p>
                <ul>
                    <li>Name and contact information (email, phone number)</li>
                    <li>Account credentials (password stored in encrypted form)</li>
                    <li>Payment transaction details for package purchases</li>
                    <li>Payment method details for withdrawal processing (EasyPaisa/JazzCash account numbers)</li>
                </ul>

                <h5>2. How We Use Your Information</h5>
                <p>We use your information to:</p>
                <ul>
                    <li>Provide and maintain our earning platform services</li>
                    <li>Process package purchases and withdrawal requests</li>
                    <li>Track referral commissions and quiz performance</li>
                    <li>Send account-related notifications</li>
                    <li>Prevent fraud and abuse</li>
                </ul>

                <h5>3. Data Security</h5>
                <p>We implement appropriate security measures including:</p>
                <ul>
                    <li>Encrypted password storage using bcrypt</li>
                    <li>CSRF protection on all forms</li>
                    <li>Session-based authentication with automatic timeout</li>
                    <li>Upload validation to prevent malicious file uploads</li>
                </ul>

                <h5>4. Payment Information</h5>
                <p>Payment screenshots are stored securely and accessed only by administrators for verification purposes. We do not store credit/debit card information directly.</p>

                <h5>5. Referral System</h5>
                <p>When you refer other users, we track referral relationships to calculate and distribute referral commissions as per our platform rules.</p>

                <h5>6. Data Retention</h5>
                <p>We retain your account information and transaction history as long as your account is active. You may request account deletion by contacting support.</p>

                <h5>7. Third-Party Services</h5>
                <p>We use third-party CDN services (Bootstrap, Font Awesome, Google Fonts) for website functionality. These services may collect anonymous usage data.</p>

                <h5>8. Changes to This Policy</h5>
                <p>We may update this privacy policy from time to time. Changes will be reflected on this page with an updated date.</p>

                <h5>9. Contact Us</h5>
                <p>If you have questions about this Privacy Policy, please contact us through our support channel.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>