<?php
session_start();
require_once '../includes/functions.php';
require_once '../includes/dentist_functions.php';

// Check if user is logged in and is dentist
require_role('dentist');

$page_title = "Messages";
$is_dentist = true;
$dentist_id = $_SESSION['user_id'];

// Get messages for this dentist
$messages = get_dentist_messages($dentist_id, false, 100); // Limit to 100 recent messages

// Count unread messages
$unread_count = 0;
foreach ($messages as $message) {
    if ($message['is_read'] == 0) {
        $unread_count++;
    }
}

// Get flash messages
$flash = get_flash_message();

include '../includes/dentist_header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/dentist_sidebar.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Messages</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="compose_message.php" class="btn btn-sm btn-primary">
                        <i class="fas fa-paper-plane"></i> Compose New Message
                    </a>
                </div>
            </div>

            <?php if ($flash): ?>
                <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show" role="alert">
                    <?php echo $flash['message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Messages List -->
            <div class="card">
                <div class="card-header bg-dentist text-white d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Your Messages</h5>
                    <?php if ($unread_count > 0): ?>
                    <span class="badge bg-danger"><?php echo $unread_count; ?> Unread</span>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <?php if (!empty($messages)): ?>
                        <div class="list-group">
                            <?php foreach ($messages as $message): ?>
                            <a href="view_message.php?id=<?php echo $message['id']; ?>" class="list-group-item list-group-item-action py-3 <?php echo $message['is_read'] ? '' : 'bg-light'; ?>">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1 <?php echo $message['is_read'] ? '' : 'fw-bold'; ?>"><?php echo $message['subject']; ?></h6>
                                    <small><?php echo date('M d, Y h:i A', strtotime($message['created_at'])); ?></small>
                                </div>
                                <div class="d-flex w-100 justify-content-between align-items-center">
                                    <p class="mb-1 text-truncate"><?php echo $message['message']; ?></p>
                                    <?php if (!$message['is_read']): ?>
                                        <span class="badge bg-danger">New</span>
                                    <?php endif; ?>
                                </div>
                                <small>From: <?php echo $message['sender_name']; ?> (<?php echo $message['sender_email']; ?>)</small>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i> You don't have any messages.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../includes/dentist_footer.php'; ?> 