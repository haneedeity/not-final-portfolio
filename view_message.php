<?php
session_start();
require_once '../includes/functions.php';

// Check if user is logged in and is staff
if (!is_logged_in()) {
    set_flash_message('error', 'Please login to access this page');
    header('Location: ../login.php');
    exit();
}

// Check if user has the right role
$user_role = get_current_user_role();
if ($user_role !== 'staff') {
    set_flash_message('error', 'You do not have permission to access this page');
    header('Location: ../index.php');
    exit();
}

// Get current user
$user = get_logged_in_user();

// Check if message ID is provided
if (!isset($_GET['id'])) {
    set_flash_message('error', 'No message specified');
    header('Location: dashboard.php');
    exit();
}

$message_id = intval($_GET['id']);

// Get the message
global $conn;
$sql = "SELECT m.*, 
        sender.name as sender_name, sender.role as sender_role, sender.email as sender_email,
        receiver.name as receiver_name, receiver.role as receiver_role
        FROM messages m
        JOIN users sender ON m.sender_id = sender.id
        JOIN users receiver ON m.receiver_id = receiver.id
        WHERE m.id = '$message_id' AND (m.sender_id = '{$user['id']}' OR m.receiver_id = '{$user['id']}')";

$result = $conn->query($sql);

if ($result->num_rows === 0) {
    set_flash_message('error', 'Message not found or you do not have permission to view it');
    header('Location: dashboard.php');
    exit();
}

$message = $result->fetch_assoc();

// Mark as read if this is a received message
if ($message['receiver_id'] == $user['id'] && $message['is_read'] == 0) {
    $update_sql = "UPDATE messages SET is_read = 1 WHERE id = '$message_id'";
    $conn->query($update_sql);
    $message['is_read'] = 1;
}

// Get message thread
$thread = get_message_thread($message_id);

// Get flash message
$flash = get_flash_message();

include '../includes/staff_header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/staff_sidebar.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Message Details</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <a href="dashboard.php" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>

            <?php if ($flash): ?>
                <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show" role="alert">
                    <?php echo $flash['message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0"><?php echo htmlspecialchars($message['subject'] ? $message['subject'] : 'No Subject'); ?></h5>
                </div>
                <div class="card-body p-0">
                    <div class="message-thread">
                        <?php foreach($thread as $msg): ?>
                            <div class="message-item p-3 <?php echo ($msg['sender_id'] == $user['id']) ? 'border-start border-3 border-primary' : ''; ?> <?php echo ($msg['id'] == $message_id) ? 'bg-light' : ''; ?> border-bottom">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <strong>
                                            <?php if ($msg['sender_id'] == $user['id']): ?>
                                                <i class="fas fa-user me-1"></i> You
                                            <?php else: ?>
                                                <i class="fas fa-user me-1"></i> <?php echo htmlspecialchars($msg['sender_name']); ?> 
                                                <span class="badge bg-<?php echo ($msg['sender_role'] == 'customer') ? 'info' : (($msg['sender_role'] == 'dentist') ? 'success' : 'secondary'); ?>">
                                                    <?php echo ucfirst($msg['sender_role']); ?>
                                                </span>
                                            <?php endif; ?>
                                        </strong>
                                        <span class="text-muted ms-2"><i class="fas fa-arrow-right"></i></span>
                                        <strong class="ms-2">
                                            <?php if ($msg['receiver_id'] == $user['id']): ?>
                                                <i class="fas fa-user me-1"></i> You
                                            <?php else: ?>
                                                <i class="fas fa-user me-1"></i> <?php echo htmlspecialchars($msg['receiver_name']); ?>
                                                <span class="badge bg-<?php echo ($msg['receiver_role'] == 'customer') ? 'info' : (($msg['receiver_role'] == 'dentist') ? 'success' : 'secondary'); ?>">
                                                    <?php echo ucfirst($msg['receiver_role']); ?>
                                                </span>
                                            <?php endif; ?>
                                        </strong>
                                    </div>
                                    <div>
                                        <small class="text-muted"><?php echo date('F j, Y, g:i a', strtotime($msg['created_at'])); ?></small>
                                    </div>
                                </div>
                                <div class="message-content mt-3">
                                    <?php echo nl2br(htmlspecialchars($msg['message'])); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Reply Form -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Reply</h5>
                </div>
                <div class="card-body">
                    <form action="send_reply.php" method="post">
                        <input type="hidden" name="message_id" value="<?php echo $message_id; ?>">
                        <input type="hidden" name="receiver_id" value="<?php echo ($message['sender_id'] == $user['id']) ? $message['receiver_id'] : $message['sender_id']; ?>">
                        <input type="hidden" name="subject" value="Re: <?php echo htmlspecialchars($message['subject']); ?>">

                        <div class="mb-3">
                            <label for="reply_message" class="form-label">Your Reply</label>
                            <textarea class="form-control" id="reply_message" name="message" rows="5" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Send Reply
                        </button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../includes/staff_footer.php'; ?> 