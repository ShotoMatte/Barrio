<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Get conversation ID from URL if starting a conversation about a listing
$listing_id = isset($_GET['listing_id']) ? intval($_GET['listing_id']) : null;
$conversation_id = isset($_GET['conversation_id']) ? intval($_GET['conversation_id']) : null;

// If starting from a listing, create or find conversation
if ($listing_id) {
    // Get listing owner
    $stmt = $conn->prepare("SELECT user_id FROM marketplace WHERE id = ?");
    $stmt->bind_param("i", $listing_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $listing = $result->fetch_assoc();
    $stmt->close();
    
    if ($listing && $listing['user_id'] != $user_id) {
        // Check if conversation already exists
        $stmt = $conn->prepare("SELECT id FROM conversations 
                                WHERE item_id = ? 
                                AND ((user1_id = ? AND user2_id = ?) OR (user1_id = ? AND user2_id = ?))");
        $stmt->bind_param("iiiii", $listing_id, $user_id, $listing['user_id'], $listing['user_id'], $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $conv = $result->fetch_assoc();
            $conversation_id = $conv['id'];
        } else {
            // Create new conversation
            $stmt2 = $conn->prepare("INSERT INTO conversations (user1_id, user2_id, item_id) VALUES (?, ?, ?)");
            $stmt2->bind_param("iii", $user_id, $listing['user_id'], $listing_id);
            $stmt2->execute();
            $conversation_id = $stmt2->insert_id;
            $stmt2->close();
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Messages - Barrio</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<link rel="stylesheet" href="dashboard.css">
<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #1c1c1c, #2a2a2a, #1c1c1c);
    background-size: 300% 300%;
    animation: gradientBG 12s ease-in-out infinite;
    color: #f0f0f0;
    min-height: 100vh;
}

@keyframes gradientBG {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.messages-container {
    padding-top: 120px;
    padding-bottom: 60px;
    max-width: 1400px;
    margin: 0 auto;
}

.conversations-list {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    padding: 20px;
    height: 70vh;
    overflow-y: auto;
}

.conversation-item {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 10px;
    padding: 15px;
    margin-bottom: 10px;
    cursor: pointer;
    transition: all 0.3s;
}

.conversation-item:hover, .conversation-item.active {
    background: rgba(30, 144, 255, 0.3);
}

.conversation-item.unread {
    border-left: 4px solid #1e90ff;
}

.chat-window {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    padding: 20px;
    height: 70vh;
    display: flex;
    flex-direction: column;
}

.messages-area {
    flex: 1;
    overflow-y: auto;
    margin-bottom: 20px;
    padding: 10px;
}

.message {
    margin-bottom: 15px;
    display: flex;
    align-items: flex-end;
    flex-direction: column;
}

.message.sent {
    align-items: flex-end;
}

.message.received {
    align-items: flex-start;
}

.message-bubble {
    max-width: 70%;
    padding: 10px 15px;
    border-radius: 15px;
    word-wrap: break-word;
}

.message.sent .message-bubble {
    background: #1e90ff;
    color: white;
}

.message.received .message-bubble {
    background: rgba(255, 255, 255, 0.2);
    color: white;
}

.message-time {
    font-size: 0.7rem;
    opacity: 0.6;
    margin-top: 3px;
    padding: 0 5px;
}

.message-input {
    display: flex;
    gap: 10px;
}

.message-input input {
    flex: 1;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: white;
    border-radius: 25px;
    padding: 10px 20px;
}

.message-input input::placeholder {
    color: rgba(255, 255, 255, 0.5);
}

.message-input button {
    background: #1e90ff;
    border: none;
    color: white;
    border-radius: 50%;
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100%;
    opacity: 0.5;
}

.profile-pic-small {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #fff;
}

.listing-info {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 10px;
    padding: 10px;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.listing-info img {
    width: 50px;
    height: 50px;
    border-radius: 5px;
    object-fit: cover;
}
</style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="messages-container">
    <div class="row g-3">
        <!-- Conversations List -->
        <div class="col-md-4">
            <div class="conversations-list">
                <h5 class="mb-3">Messages</h5>
                <div id="conversations-container"></div>
            </div>
        </div>

        <!-- Chat Window -->
        <div class="col-md-8">
            <div class="chat-window" id="chat-window">
                <div class="empty-state">
                    <i class="bi bi-chat-dots" style="font-size: 4rem;"></i>
                    <p class="mt-3">Select a conversation to start messaging</p>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="bg-dark text-white text-center py-3">
    <p>&copy; 2025 Barrio. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
let currentConversationId = <?php echo $conversation_id ? $conversation_id : 'null'; ?>;
let messageRefreshInterval;

// Format timestamp - show only time if today, otherwise show date
function formatMessageTime(dateString) {
    const msgDate = new Date(dateString);
    const today = new Date();
    
    // Check if message is from today
    const isToday = msgDate.getDate() === today.getDate() &&
                    msgDate.getMonth() === today.getMonth() &&
                    msgDate.getFullYear() === today.getFullYear();
    
    if (isToday) {
        // Show only hours and minutes for today's messages
        return msgDate.toLocaleTimeString('en-US', { 
            hour: 'numeric', 
            minute: '2-digit',
            hour12: true 
        });
    } else {
        // Show full date and time for older messages
        return msgDate.toLocaleString('en-US', {
            month: 'short',
            day: 'numeric',
            hour: 'numeric',
            minute: '2-digit',
            hour12: true
        });
    }
}

// Load conversations
function loadConversations() {
    fetch('get_conversations.php')
        .then(r => r.json())
        .then(data => {
            if (!data.success) return;
            
            const container = document.getElementById('conversations-container');
            if (data.conversations.length === 0) {
                container.innerHTML = '<p class="text-center opacity-50">No conversations yet</p>';
                return;
            }

            container.innerHTML = data.conversations.map(conv => `
                <div class="conversation-item ${conv.unread_count > 0 ? 'unread' : ''} ${conv.id == currentConversationId ? 'active' : ''}" 
                     onclick="loadConversation(${conv.id})">
                    <div class="d-flex align-items-center">
                        <img src="${conv.other_user_pic || '../images/default.jpg'}" class="profile-pic-small me-2" alt="Profile">
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between">
                                <strong>${conv.other_user_name}</strong>
                                ${conv.unread_count > 0 ? `<span class="badge bg-primary">${conv.unread_count}</span>` : ''}
                            </div>
                            ${conv.listing_title ? `<small class="text-muted">Re: ${conv.listing_title}</small>` : ''}
                            <div><small class="opacity-75">${conv.last_message || 'No messages yet'}</small></div>
                        </div>
                    </div>
                </div>
            `).join('');
        });
}

// Load conversation messages
function loadConversation(conversationId) {
    currentConversationId = conversationId;
    
    fetch(`get_conversation_messages.php?conversation_id=${conversationId}`)
        .then(r => r.json())
        .then(data => {
            if (!data.success) return;
            
            const chatWindow = document.getElementById('chat-window');
            chatWindow.innerHTML = `
                ${data.listing ? `
                    <div class="listing-info">
                        <img src="${data.listing.image || '../images/placeholder.png'}" alt="Listing">
                        <div>
                            <strong>${data.listing.title}</strong>
                            <div><small>₱${parseFloat(data.listing.price).toLocaleString()}</small></div>
                        </div>
                    </div>
                ` : ''}
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">${data.other_user_name}</h5>
                </div>
                <div class="messages-area" id="messages-area">
                    ${data.messages.map(msg => `
                        <div class="message ${msg.sender_id == <?php echo $user_id; ?> ? 'sent' : 'received'}">
                            <div class="message-bubble">
                                ${msg.message}
                            </div>
                            <div class="message-time">${formatMessageTime(msg.created_at)}</div>
                        </div>
                    `).join('')}
                </div>
                <div class="message-input">
                    <input type="text" id="message-input" placeholder="Type a message..." onkeypress="if(event.key==='Enter')sendMessage()">
                    <button onclick="sendMessage()">➤</button>
                </div>
            `;
            
            // Scroll to bottom
            const messagesArea = document.getElementById('messages-area');
            messagesArea.scrollTop = messagesArea.scrollHeight;
            
            // Mark as seen
            fetch('mark_messages_seen.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'conversation_id=' + conversationId
            });
            
            // Refresh conversations to update unread count
            loadConversations();
            
            // Auto-refresh messages
            clearInterval(messageRefreshInterval);
            messageRefreshInterval = setInterval(() => {
                refreshMessages();
            }, 3000);
        });
}

// Refresh messages without reloading entire conversation
function refreshMessages() {
    if (!currentConversationId) return;
    
    fetch(`get_conversation_messages.php?conversation_id=${currentConversationId}`)
        .then(r => r.json())
        .then(data => {
            if (!data.success) return;
            
            const messagesArea = document.getElementById('messages-area');
            if (!messagesArea) return;
            
            const previousScrollHeight = messagesArea.scrollHeight;
            const wasAtBottom = messagesArea.scrollTop >= messagesArea.scrollHeight - messagesArea.clientHeight - 50;
            
            messagesArea.innerHTML = data.messages.map(msg => `
                <div class="message ${msg.sender_id == <?php echo $user_id; ?> ? 'sent' : 'received'}">
                    <div class="message-bubble">
                        ${msg.message}
                    </div>
                    <div class="message-time">${formatMessageTime(msg.created_at)}</div>
                </div>
            `).join('');
            
            if (wasAtBottom) {
                messagesArea.scrollTop = messagesArea.scrollHeight;
            }
        });
}

// Send message
function sendMessage() {
    const input = document.getElementById('message-input');
    const message = input.value.trim();
    
    if (!message || !currentConversationId) return;
    
    fetch('send_message.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `conversation_id=${currentConversationId}&message=${encodeURIComponent(message)}`
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            input.value = '';
            refreshMessages();
            loadConversations();
        }
    });
}

// Initial load
loadConversations();
if (currentConversationId) {
    loadConversation(currentConversationId);
}

// Refresh conversations periodically
setInterval(loadConversations, 10000);
</script>

<?php include '../includes/chatbot.php'; ?>
</body>
</html>
