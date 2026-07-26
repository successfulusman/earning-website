function copyReferral() {
    var code = document.getElementById('referralCode');
    code.select();
    document.execCommand('copy');
    alert('Referral code copy ho gaya!');
}

function toggleChatbot() {
    var box = document.getElementById('chatbot-box');
    if (box.style.display === 'none' || box.style.display === '') {
        box.style.display = 'block';
        loadFAQs();
    } else {
        box.style.display = 'none';
    }
}

function loadFAQs() {
    var faqList = document.getElementById('chatbot-faq-list');
    if (faqList.children.length > 0) return;

    fetch('api/chatbot.php?action=get_faqs')
        .then(r => r.json())
        .then(data => {
            data.forEach(faq => {
                var btn = document.createElement('button');
                btn.className = 'faq-btn';
                btn.textContent = faq.question;
                btn.onclick = function() {
                    askFAQ(faq.question, faq.answer);
                };
                faqList.appendChild(btn);
            });
        });
}

function askFAQ(question, answer) {
    var messages = document.getElementById('chatbot-messages');

    var userMsg = document.createElement('div');
    userMsg.className = 'user-message';
    userMsg.textContent = question;
    messages.appendChild(userMsg);

    var botMsg = document.createElement('div');
    botMsg.className = 'bot-reply';
    botMsg.textContent = answer;
    messages.appendChild(botMsg);

    messages.scrollTop = messages.scrollHeight;
}
