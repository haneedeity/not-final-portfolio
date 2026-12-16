<?php
session_start();
require_once '../includes/functions.php';
require_once '../includes/dentist_functions.php';

// Check if user is logged in and is dentist
require_role('dentist');

$page_title = "Patient Search";
$is_dentist = true;
$dentist_id = $_SESSION['user_id'];

// Check for search query
$search_term = isset($_GET['query']) ? sanitize_input($_GET['query']) : '';
$patients = [];

if (!empty($search_term)) {
    $patients = search_dentist_patients($dentist_id, $search_term);
}

// Check for flash messages
$flash = get_flash_message();

include '../includes/dentist_header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/dentist_sidebar.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Patient Search</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="dashboard.php" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                    </a>
                </div>
            </div>

            <?php if ($flash): ?>
                <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show" role="alert">
                    <?php echo $flash['message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Search Form -->
            <div class="card mb-4">
                <div class="card-body">
                    <form action="patient_search.php" method="GET" class="row g-3">
                        <div class="col-md-10">
                            <div class="input-group">
                                <span class="input-group-text bg-dentist text-white">
                                    <i class="fas fa-search"></i>
                                </span>
                                <input type="text" class="form-control" placeholder="Search by name, email or phone" name="query" value="<?php echo $search_term; ?>">
                                <button class="btn btn-dentist" type="submit">Search</button>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <a href="patient_search.php" class="btn btn-outline-secondary w-100">Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Search Results -->
            <?php if (!empty($search_term)): ?>
                <div class="card">
                    <div class="card-header bg-dentist text-white">
                        <h5 class="card-title mb-0">Search Results for "<?php echo htmlspecialchars($search_term); ?>"</h5>
                    </div>
                    <div class="card-body">
                        <?php if (count($patients) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Contact Information</th>
                                            <th>Last Visit</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($patients as $patient): ?>
                                            <tr>
                                                <td><?php echo $patient['name']; ?></td>
                                                <td>
                                                    <div><?php echo $patient['email']; ?></div>
                                                    <div><?php echo $patient['phone']; ?></div>
                                                </td>
                                                <td>
                                                    <?php if ($patient['last_visit']): ?>
                                                        <?php echo date('M d, Y', strtotime($patient['last_visit'])); ?>
                                                    <?php else: ?>
                                                        <span class="text-muted">No previous visits</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <a href="view_patient.php?id=<?php echo $patient['id']; ?>" class="btn btn-sm btn-primary" title="View Patient Details">
                                                            <i class="fas fa-user"></i> View Profile
                                                        </a>
                                                        <a href="medical_records.php?patient_id=<?php echo $patient['id']; ?>" class="btn btn-sm btn-info text-white" title="View Medical Records">
                                                            <i class="fas fa-notes-medical"></i> Records
                                                        </a>
                                                        <a href="add_medical_record.php?patient_id=<?php echo $patient['id']; ?>" class="btn btn-sm btn-success" title="Add New Medical Record">
                                                            <i class="fas fa-plus"></i> Add Record
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i> No patients found matching "<?php echo htmlspecialchars($search_term); ?>". Try a different search term.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="card">
                    <div class="card-body text-center p-5">
                        <i class="fas fa-search fa-4x text-muted mb-4"></i>
                        <h4>Enter a search term to find patients</h4>
                        <p class="text-muted">You can search by patient name, email, or phone number</p>
                    </div>
                </div>
            <?php endif; ?>
        </main>
    </div>
</div>

<?php include '../includes/dentist_footer.php'; ?> 