<?php
session_start();
require_once '../includes/functions.php';
require_once '../includes/dentist_functions.php';

// Check if user is logged in and is dentist
require_role('dentist');

$page_title = "Compose Message";
$is_dentist = true;
$dentist_id = $_SESSION['user_id'];

// Get recipient ID and reply_to if provided
$recipient_id = isset($_GET['recipient_id']) ? intval($_GET['recipient_id']) : null;
$reply_to = isset($_GET['reply_to']) ? intval($_GET['reply_to']) : null;

// Get recipient information if provided
$recipient = null;
if ($recipient_id) {
    $rec_sql = "SELECT id, name, email, role FROM users WHERE id = $recipient_id";
    $rec_result = $conn->query($rec_sql);
    if ($rec_result && $rec_result->num_rows > 0) {
        $recipient = $rec_result->fetch_assoc();
    }
}

// Get original message if replying
$original_message = null;
if ($reply_to) {
    $msg_sql = "SELECT m.*, s.name as sender_name FROM messages m 
                LEFT JOIN users s ON m.sender_id = s.id 
                WHERE m.id = $reply_to AND m.receiver_id = $dentist_id";
    $msg_result = $conn->query($msg_sql);
    if ($msg_result && $msg_result->num_rows > 0) {
        $original_message = $msg_result->fetch_assoc();
    }
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $recipient_id = isset($_POST['recipient_id']) ? intval($_POST['recipient_id']) : null;
    $subject = isset($_POST['subject']) ? sanitize_input($_POST['subject']) : '';
    $message = isset($_POST['message']) ? sanitize_input($_POST['message']) : '';
    
    // Validate required fields
    if (!$recipient_id || empty($subject) || empty($message)) {
        set_flash_message('error', 'Please fill all required fields');
    } else {
        // Insert the message
        $sql = "INSERT INTO messages (sender_id, receiver_id, subject, message, created_at) 
                VALUES ($dentist_id, $recipient_id, '$subject', '$message', NOW())";
        
        if ($conn->query($sql)) {
            set_flash_message('success', 'Message sent successfully');
            header('Location: messages.php');
            exit();
        } else {
            set_flash_message('error', 'Failed to send message. Please try again.');
        }
    }
}

// Get all potential message recipients
$all_recipients = get_all_messaging_recipients($dentist_id, 'dentist');

// Get all patients and staff to select recipient
$patients_sql = "SELECT DISTINCT u.id, u.name, u.email, u.role 
                FROM users u
                INNER JOIN appointments a ON u.id = a.user_id
                WHERE a.dentist_id = $dentist_id AND u.role = 'patient'
                ORDER BY u.name ASC";
$patients_result = $conn->query($patients_sql);
$patients = [];
if ($patients_result && $patients_result->num_rows > 0) {
    while ($row = $patients_result->fetch_assoc()) {
        $patients[] = $row;
    }
}

$staff_sql = "SELECT id, name, email, role FROM users 
              WHERE role IN ('admin', 'receptionist') 
              ORDER BY name ASC";
$staff_result = $conn->query($staff_sql);
$staff = [];
if ($staff_result && $staff_result->num_rows > 0) {
    while ($row = $staff_result->fetch_assoc()) {
        $staff[] = $row;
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
                <h1 class="h2">Compose Message</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="messages.php" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Messages
                    </a>
                </div>
            </div>

            <?php if ($flash): ?>
                <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show" role="alert">
                    <?php echo $flash['message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-lg-8">
                    <!-- Message Form -->
                    <div class="card">
                        <div class="card-header bg-dentist text-white">
                            <h5 class="card-title mb-0">New Message</h5>
                        </div>
                        <div class="card-body">
                            <form action="compose_message.php" method="POST">
                                <div class="mb-3">
                                    <label for="recipient_id" class="form-label">Recipient <span class="text-danger">*</span></label>
                                    <select class="form-select" id="recipient_id" name="recipient_id" required <?php echo $recipient ? 'disabled' : ''; ?>>
                                        <option value="">-- Select Recipient --</option>
                                        
                                        <?php if (!empty($all_recipients['patients'])): ?>
                                        <optgroup label="Your Patients">
                                            <?php foreach ($all_recipients['patients'] as $patient): ?>
                                            <option value="<?php echo $patient['id']; ?>" <?php echo ($recipient && $recipient['id'] == $patient['id']) ? 'selected' : ''; ?>>
                                                <?php echo $patient['name']; ?> (Patient)
                                            </option>
                                            <?php endforeach; ?>
                                        </optgroup>
                                        <?php endif; ?>
                                        
                                        <?php if (!empty($all_recipients['staff'])): ?>
                                        <option value="<?php echo $all_recipients['staff'][0]['id']; ?>" <?php echo ($recipient && $recipient['id'] == $all_recipients['staff'][0]['id']) ? 'selected' : ''; ?>>
                                            Clinic Staff
                                        </option>
                                        <?php endif; ?>
                                    </select>
                                    <?php if ($recipient): ?>
                                    <input type="hidden" name="recipient_id" value="<?php echo $recipient['id']; ?>">
                                    <?php endif; ?>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="subject" class="form-label">Subject <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="subject" name="subject" required
                                           value="<?php echo $original_message ? 'Re: ' . $original_message['subject'] : ''; ?>">
                                </div>
                                
                                <div class="mb-3">
                                    <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="message" name="message" rows="10" required><?php
                                    if ($original_message) {
                                        echo "\n\n\n----- Original Message from {$original_message['sender_name']} -----\n";
                                        echo $original_message['message'];
                                    }
                                    ?></textarea>
                                </div>
                                
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <button type="reset" class="btn btn-outline-secondary">Clear</button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-paper-plane me-2"></i> Send Message
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <!-- Selected Recipient Information -->
                    <?php if ($recipient): ?>
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Recipient Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex gap-3 mb-3">
                                <div class="avatar avatar-lg rounded-circle bg-primary text-white d-flex align-items-center justify-content-center">
                                    <span class="fs-4"><?php echo substr($recipient['name'], 0, 1); ?></span>
                                </div>
                                <div>
                                    <h5 class="mb-0"><?php echo $recipient['name']; ?></h5>
                                    <p class="text-muted"><?php echo ucfirst($recipient['role']); ?></p>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <i class="fas fa-envelope text-muted me-2"></i> <?php echo $recipient['email']; ?>
                            </div>
                            
                            <?php if($recipient['role'] == 'patient'): ?>
                            <div class="mt-4">
                                <a href="view_patient.php?id=<?php echo $recipient['id']; ?>" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-user me-2"></i> View Patient Profile
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Tips for Messaging</h5>
                        </div>
                        <div class="card-body">
                            <ul class="fa-ul mb-0">
                                <li class="mb-2">
                                    <span class="fa-li"><i class="fas fa-check-circle text-success"></i></span>
                                    Select a recipient from your patients or staff.
                                </li>
                                <li class="mb-2">
                                    <span class="fa-li"><i class="fas fa-check-circle text-success"></i></span>
                                    Use clear subject lines that indicate the purpose of your message.
                                </li>
                                <li class="mb-2">
                                    <span class="fa-li"><i class="fas fa-check-circle text-success"></i></span>
                                    Be concise and specific in your message content.
                                </li>
                                <li class="mb-2">
                                    <span class="fa-li"><i class="fas fa-check-circle text-success"></i></span>
                                    For urgent matters, it's best to call instead of messaging.
                                </li>
                                <li>
                                    <span class="fa-li"><i class="fas fa-exclamation-triangle text-warning"></i></span>
                                    Remember that messages are stored in the system and can be accessed by administrators.
                                </li>
                            </ul>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Original Message (if replying) -->
                    <?php if ($original_message): ?>
                    <div class="card">
                        <div class="card-header bg-light">
                            <h5 class="card-title mb-0">Original Message</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <strong>From:</strong> <?php echo $original_message['sender_name']; ?>
                            </div>
                            <div class="mb-3">
                                <strong>Subject:</strong> <?php echo $original_message['subject']; ?>
                            </div>
                            <div class="mb-3">
                                <strong>Date:</strong> <?php echo date('M d, Y h:i A', strtotime($original_message['created_at'])); ?>
                            </div>
                            <div class="original-message p-3 bg-light rounded" style="max-height: 200px; overflow-y: auto;">
                                <?php echo nl2br($original_message['message']); ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../includes/dentist_footer.php'; ?> 