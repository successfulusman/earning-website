CREATE DATABASE IF NOT EXISTS earning_website;
USE earning_website;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    balance DECIMAL(10,2) DEFAULT 0.00,
    referral_code VARCHAR(20) UNIQUE NOT NULL,
    referred_by INT DEFAULT NULL,
    total_referrals INT DEFAULT 0,
    referral_earnings DECIMAL(10,2) DEFAULT 0.00,
    quiz_completed_today TINYINT(1) DEFAULT 0,
    last_quiz_date DATE DEFAULT NULL,
    is_blocked TINYINT(1) DEFAULT 0,
    is_admin TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (referred_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS packages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    daily_earning DECIMAL(10,2) NOT NULL,
    duration_days INT DEFAULT 60,
    profit_limit DECIMAL(10,2) NOT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS user_packages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    package_id INT NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    total_earned DECIMAL(10,2) DEFAULT 0.00,
    status ENUM('active','completed','expired') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS daily_quiz (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question VARCHAR(255) NOT NULL,
    answer VARCHAR(50) NOT NULL,
    quiz_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS quiz_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    question_id INT NOT NULL,
    user_answer VARCHAR(50) NOT NULL,
    is_correct TINYINT(1) DEFAULT 0,
    attempt_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (question_id) REFERENCES daily_quiz(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS referrals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    referrer_id INT NOT NULL,
    referred_id INT NOT NULL,
    package_id INT DEFAULT NULL,
    commission DECIMAL(10,2) DEFAULT 0.00,
    has_active_referral TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (referrer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (referred_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS withdrawals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('easypaisa','jazzcash') NOT NULL,
    account_number VARCHAR(20) NOT NULL,
    status ENUM('pending','approved','rejected') DEFAULT 'pending',
    admin_note TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    processed_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    type ENUM('signup_bonus','package_earning','referral_commission','withdrawal','quiz_bonus') NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS chatbot_faq (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question VARCHAR(255) NOT NULL,
    answer TEXT NOT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS site_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS payment_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    method ENUM('easypaisa','jazzcash') NOT NULL,
    account_number VARCHAR(20) NOT NULL,
    account_name VARCHAR(100) NOT NULL,
    is_active TINYINT(1) DEFAULT 1,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS package_payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    package_id INT NOT NULL,
    payment_method ENUM('easypaisa','jazzcash') NOT NULL,
    transaction_id VARCHAR(100),
    screenshot VARCHAR(255),
    status ENUM('pending','approved','rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    processed_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE
);

INSERT INTO packages (name, price, daily_earning, duration_days, profit_limit) VALUES
('Package 1', 150.00, 20.00, 60, 1200.00),
('Package 2', 200.00, 26.67, 60, 1600.00),
('Package 3', 300.00, 40.00, 60, 2400.00),
('Package 4', 500.00, 66.67, 60, 4000.00),
('Package 5', 700.00, 93.33, 60, 5600.00);

INSERT INTO site_settings (setting_key, setting_value) VALUES
('site_name', 'Earning Hub'),
('total_users_display', '48'),
('total_packages_display', '12'),
('total_paid_display', '4,800'),
('min_withdrawal', '150'),
('signup_bonus', '15'),
('referral_commission_percent', '30');

INSERT INTO payment_details (method, account_number, account_name) VALUES
('easypaisa', '03439373389', 'Basmida');

INSERT INTO chatbot_faq (question, answer) VALUES
('Package kaise activate karein?', 'Packages page pe jaake apna package select karein. EasyPaisa ya JazzCash se payment karein. Screenshot upload karein. Admin approve karega.'),
('Withdrawal kaise karein?', 'Withdrawal page pe amount likhein aur apna EasyPaisa/JazzCash number dein. Minimum withdrawal Rs.150 hai. Admin approve karega.'),
('Referral commission kya hai?', 'Jab aapka referral package kharidta hai toh aapko 30% commission milta hai.'),
('Daily quiz kya hai?', 'Roz ek maths question aata hai. Sahi jawab pe 100% earning, galat pe 50% earning.'),
('Mera balance kahan dikhega?', 'Dashboard pe aapka poora balance dikhega.'),
('Minimum withdrawal kitna hai?', 'Minimum withdrawal Rs.150 hai. Kam se kam 1 active referral hona chahiye.'),
('Account kaise banayein?', 'Sign up page pe jaake apna naam, email ya phone number, aur password daalein. Free mein account ban jayega.'),
('Payment kitne time mein approve hota hai?', 'Payment verification 24-48 ghante mein ho jata hai. Admin approve karne ke baad package activate ho jayega.');

INSERT INTO users (name, email, password, referral_code, is_admin, balance) VALUES
('Admin', 'admin@admin.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ADMIN001', 1, 0.00);
