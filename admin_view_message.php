<?php
include "connectdb.php";

$message_id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("SELECT * FROM contact_us WHERE id = ?");
$stmt->bind_param("i", $message_id);
$stmt->execute();
$message = $stmt->get_result()->fetch_assoc();
$stmt->close();
$conn->close();

if (!$message) {
    header("Location: admin_messages.php?error=Message not found");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>View Message - Admin Panel</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    
</head>
<body class="admin-view-message">
    <div class="message-modal">
        <button class="message-modal-close" onclick="window.close()">
            <i class="fas fa-times"></i>
        </button>
        
        <div class="message-header">
            <h2>Message Details</h2>
            <small>Received on <?php echo date('F j, Y \a\t g:i a', strtotime($message['submitted_at'])); ?></small>
        </div>
        
        <div class="message-detail">
            <label>From</label>
            <div class="value"><?php echo htmlspecialchars($message['name']); ?></div>
        </div>
        
        <div class="message-detail">
            <label>Email</label>
            <div class="value"><?php echo htmlspecialchars($message['email']); ?></div>
        </div>
        
        <div class="message-detail">
            <label>Phone</label>
            <div class="value"><?php echo htmlspecialchars($message['phone'] ?? 'Not provided'); ?></div>
        </div>
        
        <div class="message-detail">
            <label>Message</label>
            <div class="value" style="white-space: pre-wrap;"><?php echo htmlspecialchars($message['message']); ?></div>
        </div>
        
        <div class="message-actions">
            <button class="message-button message-button-secondary" onclick="window.close()">
                <i class="fas fa-times"></i> Close
            </button>
        </div>
    </div>

    <script>
        
        document.body.addEventListener('click', function(e) {
            if (e.target === document.body) {
                window.close();
            }
        });

        
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                window.close();
            }
        });
    </script>
</body>
</html>