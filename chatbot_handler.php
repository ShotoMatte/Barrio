<?php
session_start();
include 'includes/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

$user_id = $_SESSION['user_id'];
$message = $_POST['message'] ?? '';

if (empty(trim($message))) {
    echo json_encode(['success' => false, 'message' => 'Empty message']);
    exit();
}

// Save user message
$stmt = $conn->prepare("INSERT INTO chat_messages (user_id, sender, message) VALUES (?, 'user', ?)");
$stmt->bind_param("is", $user_id, $message);
$stmt->execute();
$stmt->close();

// Generate bot response
$bot_reply = generateBotResponse($message, $conn);

// Save bot response
$stmt = $conn->prepare("INSERT INTO chat_messages (user_id, sender, message) VALUES (?, 'bot', ?)");
$stmt->bind_param("is", $user_id, $bot_reply);
$stmt->execute();
$stmt->close();

echo json_encode(['success' => true, 'reply' => $bot_reply]);

function generateBotResponse($message, $conn) {
    $message_trim = trim($message);
    $message_lower = strtolower($message_trim);

    // 1) Check FAQ table for similar questions
    $threshold = 60.0; // similarity percent threshold
    $stmt = $conn->prepare("SELECT question, answer FROM faq WHERE status='active'");
    if ($stmt) {
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) {
            $q = strtolower($row['question']);
            similar_text($message_lower, $q, $percent);
            if ($percent >= $threshold) {
                $stmt->close();
                return $row['answer'];
            }
            // also check if message contains keywords from the FAQ question
            $words = preg_split('/\s+/', $q);
            foreach ($words as $w) {
                if (strlen($w) > 3 && strpos($message_lower, $w) !== false) {
                    // small boost: compute percent again and accept if reasonable
                    similar_text($message_lower, $q, $p2);
                    if ($p2 >= ($threshold - 10)) {
                        $stmt->close();
                        return $row['answer'];
                    }
                }
            }
        }
        $stmt->close();
    }

    // 2) Check answered LGU questions for similar ones
    $stmt2 = $conn->prepare("SELECT question, answer FROM lgu_questions WHERE status='answered' AND answer IS NOT NULL");
    if ($stmt2) {
        $stmt2->execute();
        $res2 = $stmt2->get_result();
        while ($row = $res2->fetch_assoc()) {
            $q = strtolower($row['question']);
            similar_text($message_lower, $q, $percent);
            if ($percent >= $threshold) {
                $stmt2->close();
                return $row['answer'];
            }
            // keyword fallback for LGU questions too
            $words = preg_split('/\s+/', $q);
            foreach ($words as $w) {
                if (strlen($w) > 3 && strpos($message_lower, $w) !== false) {
                    similar_text($message_lower, $q, $p2);
                    if ($p2 >= ($threshold - 10)) {
                        $stmt2->close();
                        return $row['answer'];
                    }
                }
            }
        }
        $stmt2->close();
    }

    // 3) Existing basic keyword matching (keeps previous behavior)
    // Basic keyword matching
    if (strpos($message_lower, 'hello') !== false || strpos($message_lower, 'hi') !== false) {
        return "Hello! How can I assist you today?";
    }
    
    if (strpos($message_lower, 'certificate') !== false) {
        return "You can request certificates like Barangay Clearance, Certificate of Residency, and more from the Certificates section in the dashboard.";
    }
    
    if (strpos($message_lower, 'news') !== false) {
        return "You can view the latest news and updates in the News section. Stay informed about community events!";
    }
    
    if (strpos($message_lower, 'announcement') !== false) {
        return "Check the Announcements section for important community updates and events.";
    }
    
    if (strpos($message_lower, 'marketplace') !== false) {
        return "Visit the Marketplace to buy or sell items within the community. You can list your products or browse available items.";
    }
    
    if (strpos($message_lower, 'help') !== false || strpos($message_lower, 'support') !== false) {
        return "I'm here to help! You can ask me about certificates, news, announcements, marketplace, or general navigation. What would you like to know?";
    }
    
    if (strpos($message_lower, 'fundraising') !== false || strpos($message_lower, 'donate') !== false) {
        return "You can support community projects through our Fundraising section. Check active campaigns and contribute!";
    }
    
    if (strpos($message_lower, 'contact') !== false) {
        return "You can contact us at barangay@example.com or visit the Contact section for more information.";
    }
    
    // Default response
    return "I'm not sure I understand. You can ask me about certificates, news, announcements, marketplace, fundraising, or general help. How can I assist you?";
}
?>
