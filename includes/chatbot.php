<!-- Chatbot Bubble -->
<div id="chatbot-bubble" class="chatbot-bubble">
    <i class="bi bi-chat-dots-fill"></i>
</div>

<!-- Chatbot Window -->
<div id="chatbot-window" class="chatbot-window">
    <div class="chatbot-header">
        <h5><i class="bi bi-robot"></i> Barrio Assistant</h5>
        <button id="chatbot-close" class="chatbot-close-btn">&times;</button>
    </div>
    <div class="chatbot-messages" id="chatbot-messages">
        <div class="bot-message">
            <div class="message-bubble bot">
                Hello! I'm your Barrio assistant. How can I help you today?
            </div>
        </div>
    </div>
    <div class="chatbot-input-area">
        <input type="text" id="chatbot-input" class="chatbot-input" placeholder="Type your message...">
        <button id="chatbot-send" class="chatbot-send-btn">
            <i class="bi bi-send-fill"></i>
        </button>
    </div>
</div>

<style>
.chatbot-bubble {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #1e90ff, #0b6dcc);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 4px 15px rgba(30, 144, 255, 0.4);
    z-index: 9999;
    transition: all 0.3s ease;
}

.chatbot-bubble:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 20px rgba(30, 144, 255, 0.6);
}

.chatbot-bubble i {
    font-size: 28px;
    color: white;
}

.chatbot-window {
    position: fixed;
    bottom: 100px;
    right: 30px;
    width: 380px;
    height: 500px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
    display: none;
    flex-direction: column;
    z-index: 9998;
    overflow: hidden;
}

.chatbot-window.active {
    display: flex;
}

.chatbot-header {
    background: linear-gradient(135deg, #1e90ff, #0b6dcc);
    color: white;
    padding: 15px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.chatbot-header h5 {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
}

.chatbot-close-btn {
    background: none;
    border: none;
    color: white;
    font-size: 24px;
    cursor: pointer;
    padding: 0;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.2s;
}

.chatbot-close-btn:hover {
    transform: rotate(90deg);
}

.chatbot-messages {
    flex: 1;
    padding: 20px;
    overflow-y: auto;
    background: #f8f9fa;
}

.bot-message, .user-message {
    margin-bottom: 15px;
    display: flex;
    animation: fadeIn 0.3s ease;
}

.user-message {
    justify-content: flex-end;
}

.message-bubble {
    max-width: 70%;
    padding: 10px 15px;
    border-radius: 15px;
    word-wrap: break-word;
}

.message-bubble.bot {
    background: white;
    color: #333;
    border-bottom-left-radius: 5px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

.message-bubble.user {
    background: linear-gradient(135deg, #1e90ff, #0b6dcc);
    color: white;
    border-bottom-right-radius: 5px;
}

.chatbot-input-area {
    padding: 15px;
    background: white;
    border-top: 1px solid #e0e0e0;
    display: flex;
    gap: 10px;
}

.chatbot-input {
    flex: 1;
    border: 1px solid #ddd;
    border-radius: 25px;
    padding: 10px 15px;
    outline: none;
    font-size: 14px;
}

.chatbot-input:focus {
    border-color: #1e90ff;
}

.chatbot-send-btn {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #1e90ff, #0b6dcc);
    border: none;
    border-radius: 50%;
    color: white;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.chatbot-send-btn:hover {
    transform: scale(1.1);
}

.chatbot-send-btn i {
    font-size: 16px;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@media (max-width: 576px) {
    .chatbot-window {
        width: 90%;
        right: 5%;
        bottom: 90px;
        height: 450px;
    }
    
    .chatbot-bubble {
        bottom: 20px;
        right: 20px;
        width: 55px;
        height: 55px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const bubble = document.getElementById('chatbot-bubble');
    const window = document.getElementById('chatbot-window');
    const closeBtn = document.getElementById('chatbot-close');
    const sendBtn = document.getElementById('chatbot-send');
    const input = document.getElementById('chatbot-input');
    const messagesContainer = document.getElementById('chatbot-messages');

    // Toggle chatbot window
    bubble.addEventListener('click', function() {
        window.classList.toggle('active');
        if (window.classList.contains('active')) {
            input.focus();
            loadChatHistory();
        }
    });

    closeBtn.addEventListener('click', function() {
        window.classList.remove('active');
    });

    // Send message
    sendBtn.addEventListener('click', sendMessage);
    input.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') sendMessage();
    });

    function sendMessage() {
        const message = input.value.trim();
        if (!message) return;

        // Display user message
        addMessage(message, 'user');
        input.value = '';

        // Send to backend
        fetch('../chatbot_handler.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'message=' + encodeURIComponent(message)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                addMessage(data.reply, 'bot');
            } else {
                addMessage('Sorry, I encountered an error. Please try again.', 'bot');
            }
        })
        .catch(err => {
            console.error(err);
            addMessage('Sorry, I am having trouble connecting. Please try again.', 'bot');
        });
    }

    function addMessage(text, sender) {
        const messageDiv = document.createElement('div');
        messageDiv.className = sender === 'user' ? 'user-message' : 'bot-message';
        messageDiv.innerHTML = `<div class="message-bubble ${sender}">${text}</div>`;
        messagesContainer.appendChild(messageDiv);
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    function loadChatHistory() {
        fetch('../get_chat_history.php')
        .then(res => res.json())
        .then(data => {
            if (data.success && data.messages.length > 0) {
                messagesContainer.innerHTML = '';
                data.messages.forEach(msg => {
                    addMessage(msg.message, msg.sender);
                });
            }
        })
        .catch(err => console.error(err));
    }
});
</script>
