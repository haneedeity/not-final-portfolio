<?php
session_start();
require_once '../includes/functions.php';
require_once '../includes/dentist_functions.php';

// Check if user is logged in and is dentist
require_role('dentist');

$page_title = "Add Medical Record";
$is_dentist = true;
$dentist_id = $_SESSION['user_id'];

// Get patient ID and/or appointment ID from URL if provided
$patient_id = isset($_GET['patient_id']) ? intval($_GET['patient_id']) : null;
$appointment_id = isset($_GET['appointment_id']) ? intval($_GET['appointment_id']) : null;

// Get patient info if patient_id is provided
$patient = null;
if ($patient_id) {
    $patient_result = get_dentist_patients($dentist_id, $patient_id);
    if (!empty($patient_result)) {
        $patient = $patient_result[0];
    } else {
        // If patient not found or not associated with this dentist
        set_flash_message('error', 'Patient not found or you do not have permission to add records for this patient');
        header('Location: medical_records.php');
        exit();
    }
}

// If appointment_id is provided, get appointment details and patient info
$appointment = null;
if ($appointment_id) {
    $app_sql = "SELECT a.*, u.name as patient_name, u.id as patient_id 
                FROM appointments a 
                LEFT JOIN users u ON a.user_id = u.id 
                WHERE a.id = $appointment_id AND a.dentist_id = $dentist_id";
    $app_result = $conn->query($app_sql);
    
    if ($app_result && $app_result->num_rows > 0) {
        $appointment = $app_result->fetch_assoc();
        
        // If patient_id wasn't provided, get it from appointment
        if (!$patient_id) {
            $patient_id = $appointment['patient_id'];
            
            // Now get patient details
            $patient_result = get_dentist_patients($dentist_id, $patient_id);
            if (!empty($patient_result)) {
                $patient = $patient_result[0];
            }
        }
    } else {
        // If appointment not found or not associated with this dentist
        set_flash_message('error', 'Appointment not found or you do not have permission to access it');
        header('Location: medical_records.php');
        exit();
    }
}

// If no patient_id is provided at this point, redirect to patient selection
if (!$patient_id) {
    header('Location: patients.php');
    exit();
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $diagnosis = isset($_POST['diagnosis']) ? sanitize_input($_POST['diagnosis']) : '';
    $treatment = isset($_POST['treatment']) ? sanitize_input($_POST['treatment']) : '';
    $notes = isset($_POST['notes']) ? sanitize_input($_POST['notes']) : '';
    $affected_teeth = isset($_POST['affected_teeth']) ? sanitize_input($_POST['affected_teeth']) : '';
    
    // Append affected teeth to diagnosis if selected
    if (!empty($affected_teeth)) {
        $teeth_array = explode(',', $affected_teeth);
        $teeth_text = count($teeth_array) == 1 
            ? "Affected tooth: #" . $affected_teeth 
            : "Affected teeth: #" . str_replace(',', ', #', $affected_teeth);
        
        // Add teeth info to diagnosis if not already mentioned
        if (strpos($diagnosis, 'tooth') === false && strpos($diagnosis, 'teeth') === false) {
            $diagnosis .= " - " . $teeth_text;
        }
    }
    
    // Validate required fields
    if (empty($diagnosis) || empty($treatment)) {
        set_flash_message('error', 'Diagnosis and treatment are required fields');
    } else {
        // Create record data
        $record_data = [
            'patient_id' => $patient_id,
            'dentist_id' => $dentist_id,
            'appointment_id' => $appointment_id ?: 'NULL',
            'diagnosis' => $diagnosis,
            'treatment' => $treatment,
            'notes' => $notes
        ];
        
        // Add the medical record
        $result = add_medical_record($record_data);
        
        if ($result) {
            set_flash_message('success', 'Medical record added successfully');
            
            // If coming from an appointment and it's still active, mark it as completed
            if ($appointment_id && isset($appointment['status']) && $appointment['status'] != 'completed' && $appointment['status'] != 'cancelled') {
                complete_appointment($appointment_id, $dentist_id);
            }
            
            // Redirect based on context
            if ($appointment_id) {
                header("Location: view_appointment.php?id=$appointment_id");
            } else {
                header("Location: medical_records.php?patient_id=$patient_id");
            }
            exit();
        } else {
            set_flash_message('error', 'Failed to add medical record. Please try again.');
        }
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
                <h1 class="h2">Add Medical Record</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <?php if ($appointment_id): ?>
                        <a href="view_appointment.php?id=<?php echo $appointment_id; ?>" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Appointment
                        </a>
                        <?php elseif ($patient_id): ?>
                        <a href="view_patient.php?id=<?php echo $patient_id; ?>" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Patient
                        </a>
                        <?php else: ?>
                        <a href="medical_records.php" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Records
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <?php if ($flash): ?>
                <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show" role="alert">
                    <?php echo $flash['message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-md-8">
                    <!-- Medical Record Form -->
                    <div class="card">
                        <div class="card-header bg-dentist text-white">
                            <h5 class="card-title mb-0">Medical Record Details</h5>
                        </div>
                        <div class="card-body">
                            <form action="add_medical_record.php?patient_id=<?php echo $patient_id; ?><?php echo $appointment_id ? "&appointment_id=$appointment_id" : ""; ?>" method="POST">
                                <div class="mb-3">
                                    <label for="diagnosis" class="form-label">Diagnosis <span class="text-danger">*</span></label>
                                    
                                    <div class="mb-2">
                                        <label for="diagnosis-type" class="form-label">Common Diagnoses</label>
                                        <select class="form-select" id="diagnosis-type">
                                            <option value="">-- Select Diagnosis --</option>
                                            <optgroup label="Caries/Decay">
                                                <option value="Caries-Enamel">Enamel Caries (Incipient)</option>
                                                <option value="Caries-Dentin">Dentin Caries (Moderate)</option>
                                                <option value="Caries-Pulp">Deep Caries (Pulp Involvement)</option>
                                                <option value="Caries-Root">Root Caries</option>
                                                <option value="Caries-Secondary">Secondary/Recurrent Caries</option>
                                                <option value="Caries-Rampant">Rampant Caries</option>
                                            </optgroup>
                                            <optgroup label="Pulpal Conditions">
                                                <option value="Pulpitis-Reversible">Reversible Pulpitis</option>
                                                <option value="Pulpitis-Irreversible">Irreversible Pulpitis</option>
                                                <option value="Pulp-Necrosis">Pulp Necrosis</option>
                                                <option value="Pulp-Exposure">Pulp Exposure</option>
                                            </optgroup>
                                            <optgroup label="Periapical Conditions">
                                                <option value="Abscess-Periapical">Periapical Abscess</option>
                                                <option value="Abscess-Periodontal">Periodontal Abscess</option>
                                                <option value="Granuloma">Periapical Granuloma</option>
                                                <option value="Cyst-Periapical">Periapical Cyst</option>
                                            </optgroup>
                                            <optgroup label="Periodontal Conditions">
                                                <option value="Gingivitis">Gingivitis</option>
                                                <option value="Periodontitis-Mild">Mild Periodontitis</option>
                                                <option value="Periodontitis-Moderate">Moderate Periodontitis</option>
                                                <option value="Periodontitis-Severe">Severe Periodontitis</option>
                                                <option value="Recession">Gingival Recession</option>
                                                <option value="Pericoronitis">Pericoronitis</option>
                                            </optgroup>
                                            <optgroup label="Trauma">
                                                <option value="Fracture-Enamel">Enamel Fracture</option>
                                                <option value="Fracture-Dentin">Dentin Fracture</option>
                                                <option value="Fracture-Crown">Crown Fracture with Pulp Exposure</option>
                                                <option value="Fracture-Root">Root Fracture</option>
                                                <option value="Avulsion">Avulsion (Knocked-out Tooth)</option>
                                                <option value="Luxation">Luxation (Loose Tooth)</option>
                                            </optgroup>
                                            <optgroup label="Tooth Surface Loss">
                                                <option value="Attrition">Attrition (Tooth-to-tooth Wear)</option>
                                                <option value="Abrasion">Abrasion (Foreign Object Wear)</option>
                                                <option value="Erosion">Erosion (Chemical Wear)</option>
                                                <option value="Abfraction">Abfraction (Cervical Lesion)</option>
                                            </optgroup>
                                            <optgroup label="Occlusal Issues">
                                                <option value="Malocclusion-Class1">Class I Malocclusion</option>
                                                <option value="Malocclusion-Class2">Class II Malocclusion</option>
                                                <option value="Malocclusion-Class3">Class III Malocclusion</option>
                                                <option value="Crossbite">Crossbite</option>
                                                <option value="Openbite">Open Bite</option>
                                                <option value="Deepbite">Deep Bite</option>
                                                <option value="TMD">Temporomandibular Disorder</option>
                                                <option value="Bruxism">Bruxism (Teeth Grinding)</option>
                                            </optgroup>
                                            <optgroup label="Common Conditions">
                                                <option value="Impaction">Impacted Tooth</option>
                                                <option value="Missing-Tooth">Missing Tooth</option>
                                                <option value="Hypersensitivity">Dental Hypersensitivity</option>
                                                <option value="Discoloration">Tooth Discoloration</option>
                                                <option value="Diastema">Diastema (Gap Between Teeth)</option>
                                                <option value="Mobility">Tooth Mobility</option>
                                            </optgroup>
                                            <optgroup label="Restorative Concerns">
                                                <option value="Failed-Restoration">Failed Restoration</option>
                                                <option value="Defective-Margin">Defective Margin</option>
                                                <option value="Overhanging-Restoration">Overhanging Restoration</option>
                                                <option value="Open-Contact">Open Contact</option>
                                                <option value="Failing-Endodontic">Failing Endodontic Treatment</option>
                                            </optgroup>
                                        </select>
                                    </div>
                                    
                                    <input type="text" class="form-control" id="diagnosis" name="diagnosis" required>
                                    <div class="form-text">Detailed description of the diagnosed condition.</div>
                                </div>
                                
                                <!-- Dental Chart Selection -->
                                <div class="mb-3">
                                    <label class="form-label">Affected Teeth</label>
                                    <div class="dental-chart-container p-3 border rounded">
                                        <style>
                                            .dental-chart-container {
                                                background-color: #f8f9fa;
                                            }
                                            .teeth-row {
                                                display: flex;
                                                justify-content: center;
                                                margin-bottom: 15px;
                                            }
                                            .tooth-select {
                                                width: 35px;
                                                height: 45px;
                                                margin: 0 2px;
                                                font-size: 10px;
                                                display: flex;
                                                flex-direction: column;
                                                align-items: center;
                                                justify-content: center;
                                                cursor: pointer;
                                                position: relative;
                                                border: 1px solid #ddd;
                                                background-color: #fff;
                                                border-radius: 4px;
                                                transition: all 0.2s;
                                            }
                                            .tooth-select:hover {
                                                border-color: #0d6efd;
                                                background-color: #f0f7ff;
                                            }
                                            .tooth-select.selected {
                                                border-color: #dc3545;
                                                background-color: rgba(220, 53, 69, 0.1);
                                            }
                                            .tooth-select.selected .tooth-icon {
                                                color: #dc3545;
                                            }
                                            .tooth-icon {
                                                font-size: 18px;
                                                color: #6c757d;
                                            }
                                            .tooth-number {
                                                font-weight: bold;
                                                margin-top: 2px;
                                            }
                                            .chart-instructions {
                                                margin-bottom: 10px;
                                                font-size: 14px;
                                            }
                                            #selected-teeth-text {
                                                font-size: 14px;
                                                margin-top: 10px;
                                            }
                                            .mouth-outline {
                                                border: 2px solid #ccc;
                                                border-radius: 100% 100% 70% 70%;
                                                padding: 20px 10px;
                                                margin: 0 auto;
                                                background-color: #fff;
                                            }
                                            .upper-teeth-row {
                                                border-bottom: 1px dashed #ccc;
                                                padding-bottom: 15px;
                                            }
                                            .lower-teeth-row {
                                                padding-top: 15px;
                                            }
                                            .teeth-labels {
                                                font-size: 14px;
                                                font-weight: bold;
                                                color: #444;
                                                margin-bottom: 5px;
                                            }
                                            .quadrant-label {
                                                font-size: 11px;
                                                color: #666;
                                                margin-bottom: 5px;
                                            }
                                        </style>
                                        
                                        <div class="chart-instructions text-muted">
                                            <i class="fas fa-info-circle me-1"></i> Click on teeth to select/deselect affected areas
                                        </div>
                                        
                                        <input type="hidden" name="affected_teeth" id="affected-teeth-input" value="">
                                        
                                        <div class="mouth-outline">
                                            <div class="teeth-labels">Upper Teeth</div>
                                            <div class="d-flex justify-content-between mb-1">
                                                <div class="quadrant-label">Q1 (Right)</div>
                                                <div class="quadrant-label">Q2 (Left)</div>
                                            </div>
                                            <div class="teeth-row upper-teeth-row">
                                                <div class="d-flex justify-content-center" style="width: 100%;">
                                                    <?php for($i = 8; $i >= 1; $i--): ?>
                                                        <div class="tooth-select" data-tooth="<?php echo $i; ?>">
                                                            <span class="tooth-icon"><i class="fas fa-tooth"></i></span>
                                                            <span class="tooth-number"><?php echo $i; ?></span>
                                                        </div>
                                                    <?php endfor; ?>
                                                    
                                                    <?php for($i = 9; $i <= 16; $i++): ?>
                                                        <div class="tooth-select" data-tooth="<?php echo $i; ?>">
                                                            <span class="tooth-icon"><i class="fas fa-tooth"></i></span>
                                                            <span class="tooth-number"><?php echo $i; ?></span>
                                                        </div>
                                                    <?php endfor; ?>
                                                </div>
                                            </div>
                                            
                                            <div class="teeth-labels">Lower Teeth</div>
                                            <div class="d-flex justify-content-between mb-1">
                                                <div class="quadrant-label">Q4 (Right)</div>
                                                <div class="quadrant-label">Q3 (Left)</div>
                                            </div>
                                            <div class="teeth-row lower-teeth-row">
                                                <div class="d-flex justify-content-center" style="width: 100%;">
                                                    <?php for($i = 32; $i >= 25; $i--): ?>
                                                        <div class="tooth-select" data-tooth="<?php echo $i; ?>">
                                                            <span class="tooth-icon"><i class="fas fa-tooth"></i></span>
                                                            <span class="tooth-number"><?php echo $i; ?></span>
                                                        </div>
                                                    <?php endfor; ?>
                                                    
                                                    <?php for($i = 24; $i >= 17; $i--): ?>
                                                        <div class="tooth-select" data-tooth="<?php echo $i; ?>">
                                                            <span class="tooth-icon"><i class="fas fa-tooth"></i></span>
                                                            <span class="tooth-number"><?php echo $i; ?></span>
                                                        </div>
                                                    <?php endfor; ?>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div id="selected-teeth-text" class="text-center text-muted">
                                            No teeth selected
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="treatment-type" class="form-label">Treatment Type</label>
                                    <select class="form-select" id="treatment-type">
                                        <option value="">-- Select Treatment Type --</option>
                                        <optgroup label="Restorative Procedures">
                                            <option value="Filling-Amalgam">Amalgam Filling</option>
                                            <option value="Filling-Composite">Composite Filling</option>
                                            <option value="Filling-GIC">Glass Ionomer Filling</option>
                                            <option value="Inlay">Dental Inlay</option>
                                            <option value="Onlay">Dental Onlay</option>
                                        </optgroup>
                                        <optgroup label="Endodontic Procedures">
                                            <option value="RootCanal">Root Canal Treatment</option>
                                            <option value="Pulpotomy">Pulpotomy</option>
                                            <option value="Pulpectomy">Pulpectomy</option>
                                            <option value="Apicoectomy">Apicoectomy</option>
                                        </optgroup>
                                        <optgroup label="Extractions">
                                            <option value="Extraction-Simple">Simple Extraction</option>
                                            <option value="Extraction-Surgical">Surgical Extraction</option>
                                            <option value="Extraction-Impacted">Impacted Tooth Extraction</option>
                                        </optgroup>
                                        <optgroup label="Periodontal Treatments">
                                            <option value="Cleaning">Dental Cleaning</option>
                                            <option value="Scaling">Scaling and Root Planing</option>
                                            <option value="Curettage">Gingival Curettage</option>
                                            <option value="GumSurgery">Gum Surgery</option>
                                        </optgroup>
                                        <optgroup label="Prosthodontic Treatments">
                                            <option value="Crown-PFM">Porcelain Fused to Metal Crown</option>
                                            <option value="Crown-Ceramic">All-Ceramic Crown</option>
                                            <option value="Crown-Gold">Gold Crown</option>
                                            <option value="Bridge">Dental Bridge</option>
                                            <option value="Dentures-Complete">Complete Dentures</option>
                                            <option value="Dentures-Partial">Partial Dentures</option>
                                            <option value="Implant">Dental Implant</option>
                                            <option value="Implant-Crown">Implant-Supported Crown</option>
                                        </optgroup>
                                        <optgroup label="Orthodontic Treatments">
                                            <option value="Braces-Metal">Metal Braces</option>
                                            <option value="Braces-Ceramic">Ceramic Braces</option>
                                            <option value="Braces-Lingual">Lingual Braces</option>
                                            <option value="Invisalign">Invisalign/Clear Aligners</option>
                                            <option value="Retainer">Retainer</option>
                                            <option value="SpaceMainatiner">Space Maintainer</option>
                                        </optgroup>
                                        <optgroup label="Preventive Procedures">
                                            <option value="Sealant">Dental Sealant</option>
                                            <option value="Fluoride">Fluoride Treatment</option>
                                            <option value="OralHygiene">Oral Hygiene Instruction</option>
                                        </optgroup>
                                        <optgroup label="Cosmetic Procedures">
                                            <option value="Whitening">Teeth Whitening</option>
                                            <option value="Veneer">Dental Veneers</option>
                                            <option value="Bonding">Dental Bonding</option>
                                            <option value="Contouring">Dental Contouring</option>
                                        </optgroup>
                                        <optgroup label="Diagnostic Procedures">
                                            <option value="Examination">Comprehensive Examination</option>
                                            <option value="XRay">Dental X-Ray</option>
                                            <option value="CT-Scan">CT Scan</option>
                                        </optgroup>
                                        <optgroup label="Other Procedures">
                                            <option value="TMJ">TMJ Treatment</option>
                                            <option value="NightGuard">Night Guard</option>
                                            <option value="MouthGuard">Sports Mouth Guard</option>
                                            <option value="Custom">Custom Treatment</option>
                                        </optgroup>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="treatment" class="form-label">Treatment <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="treatment" name="treatment" rows="3" required></textarea>
                                    <div class="form-text">Describe the treatment provided or to be provided.</div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="notes" class="form-label">Additional Notes</label>
                                    <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                                    <div class="form-text">Optional notes or observations related to this record</div>
                                </div>
                                
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <button type="reset" class="btn btn-outline-secondary">Reset</button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i> Save Medical Record
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <!-- Patient Information -->
                    <?php if ($patient): ?>
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Patient Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex gap-3 mb-3">
                                <div class="avatar avatar-lg rounded-circle bg-primary text-white d-flex align-items-center justify-content-center">
                                    <span class="fs-4"><?php echo substr($patient['name'], 0, 1); ?></span>
                                </div>
                                <div>
                                    <h5 class="mb-0"><?php echo $patient['name']; ?></h5>
                                    <p class="text-muted">Patient</p>
                                </div>
                            </div>
                            
                            <div class="mt-3">
                                <div class="mb-3">
                                    <i class="fas fa-envelope text-muted me-2"></i> <?php echo $patient['email']; ?>
                                </div>
                                <div class="mb-3">
                                    <i class="fas fa-phone text-muted me-2"></i> <?php echo $patient['phone']; ?>
                                </div>
                                <?php if(!empty($patient['last_visit'])): ?>
                                <div class="mb-3">
                                    <i class="fas fa-calendar-check text-muted me-2"></i> Last Visit: <?php echo date('M d, Y', strtotime($patient['last_visit'])); ?>
                                </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="mt-4">
                                <a href="view_patient.php?id=<?php echo $patient_id; ?>" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-user me-2"></i> View Patient Profile
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Appointment Information (if applicable) -->
                    <?php if ($appointment): ?>
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Appointment Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <h6 class="text-muted mb-1">Date & Time</h6>
                                <p class="mb-0">
                                    <i class="fas fa-calendar-alt text-dentist me-2"></i> 
                                    <?php echo date('M d, Y', strtotime($appointment['appointment_date'])); ?><br>
                                    <i class="fas fa-clock text-dentist me-2"></i>
                                    <?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?>
                                </p>
                            </div>
                            
                            <div class="mb-3">
                                <h6 class="text-muted mb-1">Service</h6>
                                <p class="mb-0"><i class="fas fa-tooth text-dentist me-2"></i> <?php echo $appointment['service']; ?></p>
                            </div>
                            
                            <div class="mb-3">
                                <h6 class="text-muted mb-1">Status</h6>
                                <p class="mb-0">
                                    <span class="badge bg-<?php 
                                        echo $appointment['status'] == 'pending' ? 'warning' : 
                                            ($appointment['status'] == 'confirmed' ? 'primary' : 
                                            ($appointment['status'] == 'completed' ? 'success' : 'danger')); 
                                    ?>">
                                        <?php echo ucfirst($appointment['status']); ?>
                                    </span>
                                </p>
                            </div>
                            
                            <?php if (!empty($appointment['notes'])): ?>
                            <div class="mb-3">
                                <h6 class="text-muted mb-1">Appointment Notes</h6>
                                <p class="mb-0"><i class="fas fa-sticky-note text-dentist me-2"></i> <?php echo $appointment['notes']; ?></p>
                            </div>
                            <?php endif; ?>
                            
                            <div class="mt-4">
                                <a href="view_appointment.php?id=<?php echo $appointment_id; ?>" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-calendar-check me-2"></i> View Appointment Details
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- JavaScript for Dental Chart Selection -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const toothSelectors = document.querySelectorAll('.tooth-select');
    const selectedTeethInput = document.getElementById('affected-teeth-input');
    const selectedTeethText = document.getElementById('selected-teeth-text');
    const treatmentField = document.getElementById('treatment');
    const diagnosisField = document.getElementById('diagnosis');
    const treatmentTypeSelect = document.getElementById('treatment-type');
    const diagnosisTypeSelect = document.getElementById('diagnosis-type');
    
    // Array to track selected teeth
    let selectedTeeth = [];
    
    // Define treatment descriptions
    const treatmentDescriptions = {
        // Restorative Procedures
        'Filling-Amalgam': 'Amalgam filling to restore tooth structure and function. Silver-colored material used for its durability and strength, particularly suitable for posterior teeth.',
        'Filling-Composite': 'Tooth-colored composite resin filling to restore tooth structure. Material matched to natural tooth color for aesthetic results, ideal for visible teeth.',
        'Filling-GIC': 'Glass Ionomer Cement filling to restore tooth structure. Releases fluoride and bonds chemically to tooth structure. Good option for non-stress bearing areas and root caries.',
        'Inlay': 'Custom-made dental inlay to restore tooth structure. Made from porcelain or composite resin, fabricated in lab for precise fit.',
        'Onlay': 'Custom-made dental onlay to restore tooth structure including cusps. More conservative than a crown while providing excellent strength and aesthetics.',
        
        // Endodontic Procedures
        'RootCanal': 'Root canal treatment to remove infected pulp tissue, clean and shape canals, and seal with gutta-percha. May require crown for protection.',
        'Pulpotomy': 'Pulpotomy procedure to remove infected coronal pulp while maintaining vital radicular pulp. Often used in primary teeth or as emergency treatment.',
        'Pulpectomy': 'Complete removal of pulp tissue from both crown and root. Canals cleaned, shaped and filled with resorbable material (for primary teeth) or permanent material.',
        'Apicoectomy': 'Surgical procedure to remove infected root tip and surrounding tissue. Retrograde filling placed to seal the canal. Performed when conventional root canal fails.',
        
        // Extractions
        'Extraction-Simple': 'Simple extraction of tooth using forceps and elevators. Relatively straightforward procedure with visible and accessible tooth.',
        'Extraction-Surgical': 'Surgical extraction involving tissue incision and possibly bone removal. Required due to tooth breakage, impaction, or complex root structure.',
        'Extraction-Impacted': 'Surgical removal of impacted tooth that has failed to erupt properly. Often involves bone removal and sectioning of tooth structure.',
        
        // Periodontal Treatments
        'Cleaning': 'Professional dental cleaning (prophylaxis) to remove plaque and calculus. Includes polishing to reduce surface stains and smooth tooth surfaces.',
        'Scaling': 'Deep scaling and root planing to remove calculus below the gumline and smooth root surfaces. Treatment for periodontal disease with regular follow-up recommended.',
        'Curettage': 'Gingival curettage to remove diseased soft tissue lining of periodontal pockets. Promotes healing and reattachment of healthy gingival tissue.',
        'GumSurgery': 'Periodontal surgery to reduce pocket depths, eliminate infection, and promote regeneration of supporting structures.',
        
        // Prosthodontic Treatments
        'Crown-PFM': 'Porcelain-fused-to-metal crown to restore form and function. Metal substructure provides strength while porcelain exterior offers aesthetics.',
        'Crown-Ceramic': 'All-ceramic crown to restore form and function with optimal aesthetics. Excellent choice for front teeth with natural translucency.',
        'Crown-Gold': 'Gold crown to restore form and function. Extremely durable with minimal wear to opposing teeth. Ideal for posterior teeth with heavy chewing forces.',
        'Bridge': 'Fixed dental bridge to replace missing tooth/teeth. Adjacent teeth prepared as abutments to support pontic (replacement tooth).',
        'Dentures-Complete': 'Complete denture to replace all teeth in an arch. Resting on soft tissue with necessary adjustments for comfort and function.',
        'Dentures-Partial': 'Removable partial denture to replace some missing teeth. Supported by remaining teeth and soft tissue with clasps for retention.',
        'Implant': 'Dental implant placement. Titanium post surgically placed into jawbone to serve as artificial tooth root. Requires osseointegration period.',
        'Implant-Crown': 'Implant-supported crown placement. Custom-made crown attached to dental implant via abutment to restore form and function.',
        
        // Orthodontic Treatments
        'Braces-Metal': 'Conventional metal braces to correct malocclusion. Stainless steel brackets and wires to gradually shift teeth into proper alignment.',
        'Braces-Ceramic': 'Ceramic braces to correct malocclusion. Tooth-colored brackets for improved aesthetics with same effectiveness as metal braces.',
        'Braces-Lingual': 'Lingual braces attached to inner surfaces of teeth. Completely invisible from outside while providing effective orthodontic treatment.',
        'Invisalign': 'Invisalign/clear aligner therapy using transparent, removable trays to gradually shift teeth. Changed every 1-2 weeks based on treatment plan.',
        'Retainer': 'Orthodontic retainer to maintain tooth position after active treatment. Must be worn as directed to prevent relapse.',
        'SpaceMainatiner': 'Space maintainer to preserve space for permanent tooth eruption following premature loss of primary tooth.',
        
        // Preventive Procedures
        'Sealant': 'Dental sealant applied to pits and fissures to prevent decay. Resin material creates protective barrier against plaque and acids.',
        'Fluoride': 'Professional fluoride treatment to strengthen enamel and prevent decay. High-concentration application enhances resistance to acid attacks.',
        'OralHygiene': 'Comprehensive oral hygiene instruction including proper brushing and flossing techniques. Customized recommendations for home care.',
        
        // Cosmetic Procedures
        'Whitening': 'Professional teeth whitening to remove stains and discoloration. Results in lighter, brighter smile with proper maintenance.',
        'Veneer': 'Dental veneer to improve appearance of front tooth. Thin porcelain shell bonded to front surface for enhanced aesthetics.',
        'Bonding': 'Dental bonding to repair minor defects. Tooth-colored composite resin applied and shaped to improve appearance.',
        'Contouring': 'Dental contouring to reshape tooth by removing small amounts of enamel. Improves appearance and sometimes alignment.',
        
        // Diagnostic Procedures
        'Examination': 'Comprehensive oral examination including evaluation of teeth, gums, bite, jaw joints, and oral tissues. Risk assessment and treatment planning.',
        'XRay': 'Dental radiograph to evaluate structures not visible during clinical examination. Detects caries, bone levels, and pathology.',
        'CT-Scan': 'Cone beam CT scan for detailed 3D imaging of oral structures. Used for implant planning, evaluation of pathology, and complex cases.',
        
        // Other Procedures
        'TMJ': 'Treatment for temporomandibular joint disorder including splint therapy, exercises, and stress management techniques.',
        'NightGuard': 'Custom-fitted night guard to protect teeth from grinding and clenching during sleep. Reduces risk of tooth damage and muscular pain.',
        'MouthGuard': 'Custom-fitted sports mouth guard to protect teeth during athletic activities. Provides superior protection compared to over-the-counter options.',
        'Custom': 'Custom treatment plan developed specifically for patient\'s unique needs.'
    };
    
    // Define diagnosis descriptions
    const diagnosisDescriptions = {
        // Caries/Decay
        'Caries-Enamel': 'Incipient caries limited to enamel layer. White spot lesion visible on clinical examination. No cavitation present. Remineralization possible with proper intervention.',
        'Caries-Dentin': 'Moderate caries extending into dentin layer. Cavitation present requiring restorative intervention. No apparent pulpal involvement.',
        'Caries-Pulp': 'Deep caries with likely pulpal involvement. Possible symptoms include pain to hot/cold or spontaneous pain. Endodontic treatment may be necessary.',
        'Caries-Root': 'Root surface caries due to gingival recession exposing root surface. Often seen in elderly patients or those with periodontal disease.',
        'Caries-Secondary': 'Secondary/recurrent caries around existing restoration. Marginal breakdown allowing bacterial invasion. Requires replacement of restoration.',
        'Caries-Rampant': 'Rampant caries affecting multiple teeth. Rapid progression indicating high caries risk. Comprehensive treatment plan needed including dietary and oral hygiene counseling.',
        
        // Pulpal Conditions
        'Pulpitis-Reversible': 'Reversible pulpitis with mild to moderate symptoms. Pain typically to thermal stimuli that subsides when stimulus is removed. Conservative treatment indicated.',
        'Pulpitis-Irreversible': 'Irreversible pulpitis with moderate to severe symptoms. Spontaneous pain or lingering pain after stimulus removal. Root canal treatment indicated.',
        'Pulp-Necrosis': 'Pulp necrosis with non-vital tooth. May be asymptomatic or associated with periapical pathology. Root canal treatment indicated.',
        'Pulp-Exposure': 'Pulp exposure due to caries or trauma. Direct communication between oral cavity and pulp chamber. Requires immediate intervention.',
        
        // Periapical Conditions
        'Abscess-Periapical': 'Periapical abscess with purulent infection at root apex. May present with pain, swelling, or draining fistula. Requires endodontic treatment and possible antibiotic therapy.',
        'Abscess-Periodontal': 'Periodontal abscess with infection in supporting structures. Usually associated with deep periodontal pockets. Treatment includes drainage and periodontal therapy.',
        'Granuloma': 'Periapical granuloma showing chronic inflammatory tissue at root apex. Usually asymptomatic and detected radiographically. Endodontic treatment indicated.',
        'Cyst-Periapical': 'Periapical cyst developing from untreated periapical granuloma. Epithelial-lined pathological cavity. May require surgical intervention if large.',
        
        // Periodontal Conditions
        'Gingivitis': 'Gingivitis with gingival inflammation but no attachment loss. Reversible with improved oral hygiene. Characterized by redness, swelling, and bleeding on probing.',
        'Periodontitis-Mild': 'Mild periodontitis with early attachment loss and pocket formation. 1-2mm clinical attachment loss. Requires professional cleaning and improved home care.',
        'Periodontitis-Moderate': 'Moderate periodontitis with 3-4mm clinical attachment loss. Increased mobility and furcation involvement may be present. Requires scaling and root planing.',
        'Periodontitis-Severe': 'Severe periodontitis with advanced attachment loss (≥5mm). Significant mobility and furcation involvement. May require surgical intervention.',
        'Recession': 'Gingival recession with exposed root surface. May cause sensitivity and aesthetic concerns. Monitor for progression and address contributing factors.',
        'Pericoronitis': 'Pericoronitis with inflammation of gingiva surrounding partially erupted tooth. Common with third molars. Treatment includes irrigation, antibiotics if indicated, and possible extraction.',
        
        // Trauma
        'Fracture-Enamel': 'Enamel fracture limited to outer layer. No dentin exposure. Minimal sensitivity. May require smoothing or bonding for aesthetics.',
        'Fracture-Dentin': 'Dentin fracture with exposed dentin. May cause sensitivity. Requires restoration to protect pulp and restore function.',
        'Fracture-Crown': 'Crown fracture with pulp exposure. Immediate pulp protection needed. Endodontic treatment often required followed by restoration.',
        'Fracture-Root': 'Root fracture below gingival margin. Poor prognosis depending on location. May require extraction if unfavorable.',
        'Avulsion': 'Complete avulsion with tooth displaced from socket. Immediate replantation indicated when possible. Endodontic treatment and splinting required.',
        'Luxation': 'Luxation with tooth loosened but not displaced from socket. Requires splinting and monitoring for pulp vitality.',
        
        // Tooth Surface Loss
        'Attrition': 'Attrition with wear from tooth-to-tooth contact. Often related to bruxism or aging. May require occlusal guard and restorative treatment.',
        'Abrasion': 'Abrasion from mechanical forces other than mastication. Often due to improper brushing or habits. Address cause and consider restoration if severe.',
        'Erosion': 'Erosion from chemical dissolution of tooth structure. Related to acid exposure from diet, GERD, or bulimia. Requires identifying and eliminating cause.',
        'Abfraction': 'Abfraction lesion at cervical area due to occlusal forces. V-shaped notches often seen. Consider occlusal adjustment and restoration.',
        
        // Occlusal Issues
        'Malocclusion-Class1': 'Class I malocclusion with normal molar relationship but crowding, rotation, or spacing issues. Orthodontic treatment indicated for alignment.',
        'Malocclusion-Class2': 'Class II malocclusion with retrognathic mandible. Overjet greater than normal. May require orthodontic treatment with or without orthognathic surgery.',
        'Malocclusion-Class3': 'Class III malocclusion with prognathic mandible. Anterior crossbite often present. May require comprehensive orthodontic and possibly surgical treatment.',
        'Crossbite': 'Crossbite with abnormal buccolingual relationship. May be anterior or posterior. Correction important to prevent abnormal wear and TMJ issues.',
        'Openbite': 'Open bite with lack of vertical overlap between anterior or posterior teeth. Often related to habits or skeletal patterns. Requires identification of cause.',
        'Deepbite': 'Deep bite with excessive vertical overlap of anterior teeth. May cause palatal trauma and TMJ issues. Orthodontic correction indicated.',
        'TMD': 'Temporomandibular disorder with dysfunction of joint and/or muscles. Symptoms may include pain, limited opening, and joint sounds. Multifactorial treatment approach needed.',
        'Bruxism': 'Bruxism with habitual grinding or clenching. Causes wear facets, possibly fractures, and muscle fatigue. Occlusal guard and stress management recommended.',
        
        // Common Conditions
        'Impaction': 'Impacted tooth unable to erupt into normal position. Often seen with third molars or canines. Extraction or surgical exposure with orthodontic traction may be needed.',
        'Missing-Tooth': 'Congenitally missing tooth or previous extraction site. Consider replacement options including implant, bridge, or partial denture.',
        'Hypersensitivity': 'Dental hypersensitivity to thermal or tactile stimuli. Often related to exposed dentin. Consider desensitizing agents and addressing underlying cause.',
        'Discoloration': 'Tooth discoloration that may be intrinsic or extrinsic. Evaluate cause before determining treatment. Options include whitening, microabrasion, or restorative coverage.',
        'Diastema': 'Diastema with space between teeth, most commonly maxillary central incisors. Treatment options include orthodontics, direct bonding, or veneers based on size and preference.',
        'Mobility': 'Tooth mobility beyond physiological limits. May be due to periodontal disease, trauma, or occlusal forces. Address underlying cause and consider splinting if indicated.',
        
        // Restorative Concerns
        'Failed-Restoration': 'Failed restoration requiring replacement. Evaluate reason for failure to ensure success of new restoration.',
        'Defective-Margin': 'Defective margin of existing restoration. Risk of recurrent caries and sensitivity. Requires replacement or repair of restoration.',
        'Overhanging-Restoration': 'Overhanging restoration margin causing plaque trap and gingival inflammation. Requires recontouring or replacement.',
        'Open-Contact': 'Open contact between teeth allowing food impaction. Can lead to caries and periodontal issues. Restoration required to establish proper contact.',
        'Failing-Endodontic': 'Failing endodontic treatment with persistent infection. May require retreatment, apicoectomy, or extraction.'
    };
    
    // Add click event to each tooth element
    toothSelectors.forEach(tooth => {
        tooth.addEventListener('click', function() {
            const toothNumber = this.getAttribute('data-tooth');
            
            // Toggle selection
            if (this.classList.contains('selected')) {
                // Remove from selection
                this.classList.remove('selected');
                selectedTeeth = selectedTeeth.filter(num => num !== toothNumber);
            } else {
                // Add to selection
                this.classList.add('selected');
                selectedTeeth.push(toothNumber);
            }
            
            // Sort teeth numerically
            selectedTeeth.sort((a, b) => parseInt(a) - parseInt(b));
            
            // Update hidden input field with comma-separated tooth numbers
            selectedTeethInput.value = selectedTeeth.join(',');
            
            // Update the display text
            if (selectedTeeth.length > 0) {
                selectedTeethText.textContent = `Selected teeth: ${selectedTeeth.join(', ')}`;
                selectedTeethText.classList.remove('text-muted');
                selectedTeethText.classList.add('text-primary');
                
                // Auto-update diagnosis field if a diagnosis type is selected
                if (diagnosisTypeSelect.value) {
                    updateDiagnosisText();
                }
            } else {
                selectedTeethText.textContent = 'No teeth selected';
                selectedTeethText.classList.add('text-muted');
                selectedTeethText.classList.remove('text-primary');
            }
        });
    });
    
    // Add change event to diagnosis type dropdown
    diagnosisTypeSelect.addEventListener('change', function() {
        updateDiagnosisText();
    });
    
    // Function to update diagnosis text based on selections
    function updateDiagnosisText() {
        const diagnosisType = diagnosisTypeSelect.value;
        if (!diagnosisType) return;
        
        // Get the selected teeth for inclusion in the diagnosis
        const teethText = selectedTeeth.length > 0 ? ` affecting tooth/teeth #${selectedTeeth.join(', #')}` : '';
        
        // Set diagnosis text based on selection
        const diagnosisText = diagnosisDescriptions[diagnosisType] || '';
        if (diagnosisText) {
            // Extract just the beginning part before the first period for shorter text
            const shortDescription = diagnosisType.split('-')[0];
            diagnosisField.value = shortDescription + teethText + '. ' + diagnosisText;
        }
    }
    
    // Add change event to treatment type dropdown
    treatmentTypeSelect.addEventListener('change', function() {
        updateTreatmentText();
    });
    
    // Function to update treatment text based on selections
    function updateTreatmentText() {
        const treatmentType = treatmentTypeSelect.value;
        if (!treatmentType) return;
        
        const teethText = selectedTeeth.length > 0 ? formatTeethList(selectedTeeth) : "affected teeth";
        
        if (treatmentType === 'Custom') {
            // For custom treatment, just provide the teeth numbers as a starting point
            treatmentField.value = `Treatment for ${teethText}.`;
        } else {
            // For predefined treatments, use the template
            const description = treatmentDescriptions[treatmentType] || '';
            treatmentField.value = `${treatmentType.split('-')[0]} for ${teethText}. ${description}`;
        }
    }
    
    // Helper function to format teeth list in a readable way
    function formatTeethList(teethArray) {
        if (teethArray.length === 0) return 'affected teeth';
        if (teethArray.length === 1) return `tooth #${teethArray[0]}`;
        
        // Check if teeth are consecutive
        let isConsecutive = true;
        for (let i = 1; i < teethArray.length; i++) {
            if (parseInt(teethArray[i]) !== parseInt(teethArray[i-1]) + 1) {
                isConsecutive = false;
                break;
            }
        }
        
        if (isConsecutive && teethArray.length > 2) {
            return `teeth #${teethArray[0]} to #${teethArray[teethArray.length-1]}`;
        } else {
            return `teeth #${teethArray.join(', #')}`;
        }
    }
});
</script>

<?php include '../includes/dentist_footer.php'; ?> 