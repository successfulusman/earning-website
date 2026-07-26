    <footer class="text-white text-center py-4 mt-5">
        <div class="container">
            <p class="mb-2">
                <a href="about.php" class="text-white text-decoration-none me-3">About Us</a>
                <a href="privacy.php" class="text-white text-decoration-none me-3">Privacy Policy</a>
                <a href="terms.php" class="text-white text-decoration-none me-3">Terms & Conditions</a>
            </p>
            <p class="mb-0">&copy; <?= date('Y') ?> <?= getSetting('site_name') ?>. <?= t('all_rights') ?>.</p>
        </div>
    </footer>

    <!-- FAQ Chatbot Widget -->
    <div id="chatbot-widget">
        <div id="chatbot-toggle" onclick="toggleChatbot()">
            <i class="fas fa-comments"></i>
        </div>
        <div id="chatbot-box" style="display:none;">
            <div class="chatbot-header">
                <span><i class="fas fa-robot me-2"></i>FAQ Support</span>
                <button onclick="toggleChatbot()" class="btn-close-chat">&times;</button>
            </div>
            <div id="chatbot-messages">
                <div class="bot-message">Salam! Main aapki kaise madad kar sakta hoon? Neeche se koi sawaal chunein:</div>
            </div>
            <div id="chatbot-faq-list"></div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
    <script>
    function togglePass(id, btn) {
        var input = document.getElementById(id);
        var icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
    </script>
</body>
</html>
